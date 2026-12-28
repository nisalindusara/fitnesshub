<?php

/**
 * Workout plans across all clients (Assigned Plans), and how well members stick
 * to their workout and meal plans (Adherence). Both read real data.
 */
class ActionPlanController extends Controller
{
    public function showAssignedPlansScreen(): void
    {
        // Instructors see the plans they wrote; managers see every plan
        $isInstructor = Gate::allows('view_own_clients');
        $data = (new PlanOverviewService())->assignedPlans((int) $_SESSION['user_id'], $isInstructor);
        $summary = $data['summary'];

        $stages = [
            'active'   => ['tag' => 'Active', 'tone' => 'success'],
            'upcoming' => ['tag' => 'Upcoming', 'tone' => 'success'],
            'finished' => ['tag' => 'Finished', 'tone' => 'neutral'],
            'draft'    => ['tag' => 'Draft', 'tone' => 'warning'],
            'archived' => ['tag' => 'Archived', 'tone' => 'neutral'],
        ];
        $dates = fn($p) => date('M j', strtotime($p['start_date'])) . ' – ' . date('M j, Y', strtotime($p['end_date']));

        $this->render('staff/preview-screen', 'staff-layout', [
            'pageTitle' => 'Assigned Plans',
            'subtitle'  => $isInstructor
                ? 'The workout plans you have written for your clients. Open one to edit it.'
                : 'Workout plans instructors have given to members.',
            'isSample'  => false,
            'actions'   => [
                ['label' => 'Adherence', 'href' => '/portal/adherence', 'permission' => 'view_adherence'],
                ['label' => 'My clients', 'href' => '/portal/clients', 'primary' => true, 'permission' => 'view_own_clients'],
            ],
            'stats' => [
                ['label' => 'Active plans', 'value' => $summary['active'],
                 'meta' => $summary['published_this_week'] . ' published in the last 7 days'],
                ['label' => 'Drafts', 'value' => $summary['drafts'], 'meta' => 'Not visible to members yet'],
                ['label' => 'Ending in ' . PlanOverviewService::ENDING_SOON_DAYS . ' days', 'value' => $summary['ending_soon'],
                 'meta' => $summary['ending_soon'] > 0 ? 'Plan the next block' : 'Nothing ending soon',
                 'alert' => $summary['ending_soon'] > 0],
            ],
            'table' => [
                // An instructor's own list doesn't need an Instructor column
                'columns' => $isInstructor
                    ? ['Member', 'Plan', 'Dates', 'Status']
                    : ['Member', 'Plan', 'Instructor', 'Dates', 'Status'],
                'rows'    => array_map(fn($p) => array_values(array_filter([
                    ['text' => $p['member_first_name'] . ' ' . $p['member_last_name'], 'sub' => $p['member_email']],
                    ['text' => $p['name'], 'sub' => $p['goal'] . ' · ' . $p['duration_weeks'] . ' weeks'],
                    $isInstructor ? null : $p['instructor_first_name'] . ' ' . $p['instructor_last_name'],
                    $dates($p),
                    $stages[$p['stage']],
                ], fn($cell) => $cell !== null)), $data['plans']),
                'links' => array_map(fn($p) => $p['can_edit'] ? '/portal/clients/workout-plan?member=' . (int) $p['member_id'] : null, $data['plans']),
                'empty' => $isInstructor
                    ? 'No workout plans yet. Open a client from My Clients to build one.'
                    : 'No workout plans yet.',
            ],
        ]);
    }

    public function showAdherenceScreen(): void
    {
        // Instructors see members with a plan from them; managers see everyone with a plan
        $isInstructor = Gate::allows('view_own_clients');
        $data = (new PlanOverviewService())->adherence((int) $_SESSION['user_id'], $isInstructor);
        $summary = $data['summary'];

        // Colour carries the meaning: on track, slipping, needs attention
        $score = function (?int $percent): array|string {
            if ($percent === null) {
                return ['text' => '—', 'sub' => 'Nothing to measure yet'];
            }
            $tone = $percent >= PlanOverviewService::GOOD ? 'success' : ($percent >= PlanOverviewService::LOW ? 'warning' : 'danger');
            return ['tag' => $percent . '%', 'tone' => $tone];
        };
        $average = fn(?int $v) => $v === null ? '—' : $v . '%';
        $basedOn = fn(int $n) => $n === 0 ? 'No one to measure yet' : 'Based on ' . $n . ' member' . ($n === 1 ? '' : 's');
        $lastActive = fn(?string $d) => $d ? date('M j', strtotime($d)) : 'Never';

        $this->render('staff/preview-screen', 'staff-layout', [
            'pageTitle' => 'Adherence Tracking',
            'subtitle'  => 'How much of their planned workouts and meals members ticked off in the last '
                . PlanOverviewService::WINDOW_DAYS . ' days. Lowest first.',
            'isSample'  => false,
            'actions'   => [
                ['label' => 'Assigned plans', 'href' => '/portal/action-plans', 'permission' => 'manage_action_plans'],
            ],
            'stats' => [
                ['label' => 'Average workout adherence', 'value' => $average($summary['workouts']),
                 'meta' => $basedOn($summary['workouts_measured'])],
                ['label' => 'Average meal adherence', 'value' => $average($summary['meals']),
                 'meta' => $basedOn($summary['meals_measured'])],
                ['label' => 'Below ' . PlanOverviewService::LOW . '%', 'value' => $summary['low'],
                 'meta' => $summary['low'] > 0 ? 'Check in or adjust their plan' : 'Everyone is on track',
                 'alert' => $summary['low'] > 0],
            ],
            'table' => [
                'columns' => ['Member', 'Workout plan', 'Workouts', 'Meals', 'Last active'],
                'rows'    => array_map(fn($m) => [
                    ['text' => $m['first_name'] . ' ' . $m['last_name'], 'sub' => $m['email']],
                    $m['plan_name'] ?? 'No published plan',
                    $score($m['workouts']),
                    $score($m['meals']),
                    $lastActive($m['last_active']),
                ], $data['members']),
                // The plan editor only opens for the instructor's current clients
                'links' => array_map(fn($m) => (int) $m['is_client'] === 1 ? '/portal/clients/workout-plan?member=' . (int) $m['id'] : null, $data['members']),
                'empty' => 'No member has a published workout plan or a meal plan yet.',
            ],
        ]);
    }
}
