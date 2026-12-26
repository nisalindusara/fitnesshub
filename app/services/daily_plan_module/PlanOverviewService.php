<?php

/**
 * Staff overviews of the workout plans given to members (the Assigned Plans screen).
 *
 * Who sees what:
 *  - An instructor (has view_own_clients) sees only the plans they wrote.
 *  - Everyone else with access (e.g. a manager) sees every plan.
 *
 * A plan's "stage" comes from its status and dates:
 *  draft → Draft, archived → Archived, and a published plan is
 *  Upcoming (starts later), Active (running now) or Finished (end date passed).
 */
class PlanOverviewService
{
    public const ENDING_SOON_DAYS = 14;

    private WorkoutPlan $plans;

    public function __construct(?WorkoutPlan $plans = null)
    {
        $this->plans = $plans ?? new WorkoutPlan();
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
}
