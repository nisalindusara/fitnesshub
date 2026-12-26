<?php

/**
 * Workout plans across all clients (real data), and how well members stick to
 * them (Adherence: still sample data).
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
        $members = [
            ['user example', 'Hypertrophy Block A', '92%', '88%'],
            ['user2 example', 'Group Strength Basics', '75%', '60%'],
            ['Kasun Perera', 'Fat Loss Phase 1', '48%', '35%'],
            ['Nimali Fernando', 'Marathon Prep', '81%', '70%'],
            ['Ruwan Bandara', 'Strength Foundations', '22%', '10%'],
        ];

        $this->render('staff/preview-screen', 'staff-layout', [
            'pageTitle' => 'Adherence Tracking',
            'subtitle'  => 'How much of their workouts and meals members completed in the last 30 days.',
            'actions'   => [
                ['label' => 'Assigned plans', 'href' => '/portal/action-plans', 'permission' => 'manage_action_plans'],
            ],
            'stats' => [
                ['label' => 'Average workout adherence', 'value' => '68%', 'meta' => '+5% vs last month'],
                ['label' => 'Average meal adherence', 'value' => '59%', 'meta' => '−2% vs last month'],
                ['label' => 'Below 60%', 'value' => 2, 'meta' => 'Need a plan review', 'alert' => true],
            ],
            'table' => [
                'columns' => ['Member', 'Plan', 'Workouts', 'Meals'],
                'rows'    => array_map(fn($m) => [
                    ['text' => $m[0]],
                    $m[1],
                    $m[2],
                    $m[3],
                ], $members),
            ],
        ]);
    }
}
