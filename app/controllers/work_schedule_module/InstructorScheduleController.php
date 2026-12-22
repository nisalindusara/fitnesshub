<?php

/** Instructor: read their own schedule. */
class InstructorScheduleController extends Controller
{
    public function mySchedule(): void
    {
        $week = (new WorkScheduleService())->instructorWeek(
            (int) $_SESSION['user_id'],
            is_string($_GET['week'] ?? null) ? $_GET['week'] : null
        );
        $this->render('work_schedule_module/instructor/my_schedule', 'staff-layout', $week + [
            'pageTitle' => 'My Schedule',
            'types' => WorkScheduleService::TYPES,
        ]);
    }
}
