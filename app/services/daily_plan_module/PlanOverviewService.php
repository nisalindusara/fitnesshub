<?php

/**
 * Staff overviews of the plans given to members: Assigned Plans and Adherence.
 *
 * Who sees what:
 *  - An instructor (has view_own_clients) sees only the plans they wrote.
 *  - Everyone else with access (e.g. a manager) sees every plan.
 *
 * A plan's "stage" comes from its status and dates:
 *  draft → Draft, archived → Archived, and a published plan is
 *  Upcoming (starts later), Active (running now) or Finished (end date passed).
 *
 * Adherence is the share of planned workouts and meals a member ticked off,
 * over the last 30 days up to yesterday (today isn't over yet):
 *  - Workouts: exercises done / exercises scheduled (WorkoutPlanService::adherence).
 *  - Meals: meals ticked / meals planned, one per meal slot per day (a member
 *    picks one option for each breakfast, lunch, ...). Counting starts no earlier
 *    than the day the current meal plan was saved.
 */
class PlanOverviewService
{
    public const ENDING_SOON_DAYS = 14;
    public const WINDOW_DAYS = 30;
    public const LOW = 50;   // under this: needs attention
    public const GOOD = 80;  // this or more: on track

    private WorkoutPlan $plans;
    private WorkoutPlanService $workouts;
    private MealPlanItem $meals;
    private MealLog $mealLogs;
    private WorkoutLog $workoutLogs;

    public function __construct(
        ?WorkoutPlan $plans = null,
        ?WorkoutPlanService $workouts = null,
        ?MealPlanItem $meals = null,
        ?MealLog $mealLogs = null,
        ?WorkoutLog $workoutLogs = null
    ) {
        $this->plans = $plans ?? new WorkoutPlan();
        $this->workouts = $workouts ?? new WorkoutPlanService();
        $this->meals = $meals ?? new MealPlanItem();
        $this->mealLogs = $mealLogs ?? new MealLog();
        $this->workoutLogs = $workoutLogs ?? new WorkoutLog();
    }

    /** Returns ['plans' => rows with stage and end_date added, 'summary' => counts]. */
    public function assignedPlans(int $viewerId, bool $ownPlansOnly): array
    {
        $today = new DateTimeImmutable('today');
        $soon = $today->modify('+' . self::ENDING_SOON_DAYS . ' days');
        $weekAgo = $today->modify('-7 days');

        $summary = ['active' => 0, 'upcoming' => 0, 'drafts' => 0, 'ending_soon' => 0, 'published_this_week' => 0];
        $rows = [];

        foreach ($this->plans->listForStaff($ownPlansOnly ? $viewerId : null) as $plan) {
            $start = new DateTimeImmutable($plan['start_date']);
            // The last day of the plan: duration in weeks, counting the start day
            $end = $start->modify('+' . ((int) $plan['duration_weeks'] * 7 - 1) . ' days');

            $stage = match (true) {
                $plan['status'] === 'draft'    => 'draft',
                $plan['status'] === 'archived' => 'archived',
                $start > $today                => 'upcoming',
                $end < $today                  => 'finished',
                default                        => 'active',
            };

            if ($stage === 'active') {
                $summary['active']++;
                if ($end <= $soon) {
                    $summary['ending_soon']++;
                }
            }
            if ($stage === 'upcoming') {
                $summary['upcoming']++;
            }
            if ($stage === 'draft') {
                $summary['drafts']++;
            }
            if ($plan['status'] === 'published' && $plan['published_at'] && new DateTimeImmutable($plan['published_at']) >= $weekAgo) {
                $summary['published_this_week']++;
            }

            $rows[] = $plan + [
                'stage'    => $stage,
                'end_date' => $end->format('Y-m-d'),
                // The plan editor only opens for the instructor's current clients
                'can_edit' => $ownPlansOnly && (int) $plan['instructor_id'] === $viewerId && (int) $plan['is_client'] === 1,
            ];
        }

        return ['plans' => $rows, 'summary' => $summary];
    }

    /**
     * One row per member with a plan: workout and meal adherence (null when there is
     * nothing to measure yet), last active date. Lowest first, so struggling members are on top.
     */
    public function adherence(int $viewerId, bool $ownMembersOnly): array
    {
        $rows = [];
        foreach ($this->plans->membersWithPlans($ownMembersOnly ? $viewerId : null) as $member) {
            $memberId = (int) $member['id'];
            $plan = $this->plans->findForMember($memberId, 'published') ?: null;

            $lastWorkout = $this->workoutLogs->lastLogDate($memberId);
            $lastMeal = $this->mealLogs->lastLogDate($memberId);

            $rows[] = $member + [
                'plan_name'   => $plan['name'] ?? null,
                'workouts'    => $plan ? $this->workouts->adherence($memberId, $plan) : null,
                'meals'       => $this->mealAdherence($memberId),
                'last_active' => max($lastWorkout, $lastMeal) ?: null,
            ];
        }

        // Lowest score first; members with nothing measured yet go last
        $score = fn($r) => min(array_filter([$r['workouts'], $r['meals']], fn($v) => $v !== null) ?: [101]);
        usort($rows, fn($a, $b) => $score($a) <=> $score($b) ?: strcmp($a['first_name'], $b['first_name']));

        $workoutScores = array_values(array_filter(array_column($rows, 'workouts'), fn($v) => $v !== null));
        $mealScores = array_values(array_filter(array_column($rows, 'meals'), fn($v) => $v !== null));
        $average = fn(array $v) => $v ? (int) round(array_sum($v) / count($v)) : null;

        return [
            'members' => $rows,
            'summary' => [
                'workouts' => $average($workoutScores),
                'meals'    => $average($mealScores),
                // How many members each average is based on
                'workouts_measured' => count($workoutScores),
                'meals_measured'    => count($mealScores),
                'low'      => count(array_filter($rows, fn($r) => $score($r) < self::LOW)),
                'members'  => count($rows),
            ],
        ];
    }

    /** Meals ticked / meals planned over the window, as a whole percent, or null if nothing was planned yet. */
    private function mealAdherence(int $memberId): ?int
    {
        $savedOn = $this->meals->savedOn($memberId);
        if ($savedOn === null) {
            return null;
        }

        $yesterday = new DateTimeImmutable('yesterday');
        $from = max(
            new DateTimeImmutable($savedOn),
            $yesterday->modify('-' . (self::WINDOW_DAYS - 1) . ' days')
        );
        if ($from > $yesterday) {
            return null;
        }

        $slots = $this->meals->mealSlotsPerDay($memberId);
        $planned = 0;
        for ($date = $from; $date <= $yesterday; $date = $date->modify('+1 day')) {
            $planned += $slots[(int) $date->format('N')] ?? 0;
        }
        if ($planned === 0) {
            return null;
        }

        $done = $this->mealLogs->countMealsBetween($memberId, $from->format('Y-m-d'), $yesterday->format('Y-m-d'));
        return min(100, (int) round($done / $planned * 100));
    }
}
