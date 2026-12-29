<?php

/**
 * Applies reporting rules to the data returned by the Report model.
 * Controllers pass the returned data to views; views do not query the DB.
 */
class ReportingService
{
    private ?Report $reportModel;

    public function __construct(?Report $report = null)
    {
        // Lazy construction keeps existing dashboard sections working until
        // they begin using the new report queries.
        $this->reportModel = $report;
    }

    /**
     * Raw summaries for the staff Reports overview.
     * The caller chooses and displays the date range.
     */
    public function getReportsOverviewData(string $fromDate, string $toDate, ?string $asOfDate = null): array
    {
        $asOfDate ??= $toDate;

        return [
            'fromDate'       => $fromDate,
            'toDate'         => $toDate,
            'revenue'        => $this->report()->getVerifiedRevenueSummary($fromDate, $toDate),
            'memberships'    => $this->report()->getMembershipSummary($asOfDate),
            'attendance'     => $this->report()->getAttendanceSummary($fromDate, $toDate),
            'classOccupancy' => $this->report()->getClassOccupancySummary($fromDate, $toDate),
            'atRiskMembers'  => count($this->getAtRiskMembers($asOfDate)),
        ];
    }

    /**
     * Visit counts for the manager dashboard's weekday/hour heatmap.
     */
    public function getAttendanceHeatmap(string $fromDate, string $toDate): array
    {
        return $this->report()->getAttendanceHeatmap($fromDate, $toDate);
    }

    /**
     * Build the first version of the at-risk list from attendance and
     * membership signals. Workout/meal adherence rules can be added when
     * their planned-versus-logged queries are introduced.
     */
    public function getAtRiskMembers(string $asOfDate): array
    {
        $asOf = $this->parseDate($asOfDate);
        $recentStart = $asOf->modify('-29 days');
        $previousStart = $asOf->modify('-59 days');

        $rows = $this->report()->getAttendanceRiskSignals(
            $previousStart->format('Y-m-d'),
            $recentStart->format('Y-m-d'),
            $asOf->format('Y-m-d')
        );

        $members = [];

        foreach ($rows as $row) {
            $flags = [];
            $recentVisits = (int) ($row['recent_visits'] ?? 0);
            $previousVisits = (int) ($row['previous_visits'] ?? 0);
            $lastVisit = $row['last_visit_at'] ?? null;
            $daysSinceVisit = $lastVisit === null
                ? null
                : max(0, (int) $this->parseDate(substr((string) $lastVisit, 0, 10))->diff($asOf)->format('%r%a'));

            if ($daysSinceVisit === null) {
                $flags[] = 'No visits recorded';
            } elseif ($daysSinceVisit >= 10) {
                $flags[] = 'No visit in ' . $daysSinceVisit . ' days';
            }

            if ($previousVisits >= 4 && $recentVisits * 2 <= $previousVisits) {
                $flags[] = 'Attendance dropped from ' . $previousVisits . ' to ' . $recentVisits . ' visits';
            }

            $membershipStatus = (string) ($row['membership_status'] ?? '');
            $membershipEndDate = $row['membership_end_date'] ?? null;
            $membershipExpired = $membershipStatus === 'EXPIRED'
                || ($membershipEndDate !== null && $membershipEndDate < $asOf->format('Y-m-d')
                    && $membershipStatus !== 'CANCELLED');

            if ($membershipExpired) {
                $flags[] = 'Membership expired';
            } elseif (
                $membershipStatus === 'ACTIVE'
                && $membershipEndDate !== null
                && $membershipEndDate >= $asOf->format('Y-m-d')
                && $membershipEndDate <= $asOf->modify('+7 days')->format('Y-m-d')
            ) {
                $flags[] = 'Membership ends within 7 days';
            }

            if (!$flags) {
                continue;
            }

            $highRisk = $membershipExpired
                || ($daysSinceVisit !== null && $daysSinceVisit >= 14)
                || ($previousVisits >= 6 && $recentVisits === 0);

            $members[] = [
                'member_id'           => (int) $row['member_id'],
                'name'                => trim($row['first_name'] . ' ' . $row['last_name']),
                'email'               => $row['email'],
                'last_visit_at'       => $lastVisit,
                'days_since_last_visit' => $daysSinceVisit,
                'recent_visits'       => $recentVisits,
                'previous_visits'     => $previousVisits,
                'membership_status'   => $membershipStatus ?: null,
                'membership_end_date' => $membershipEndDate,
                'flags'               => $flags,
                'risk_level'          => $highRisk ? 'high' : 'medium',
            ];
        }

        usort($members, static function (array $a, array $b): int {
            $riskOrder = ['high' => 0, 'medium' => 1];
            $riskDifference = $riskOrder[$a['risk_level']] <=> $riskOrder[$b['risk_level']];
            if ($riskDifference !== 0) {
                return $riskDifference;
            }

            return ($b['days_since_last_visit'] ?? PHP_INT_MAX)
                <=> ($a['days_since_last_visit'] ?? PHP_INT_MAX);
        });

        return $members;
    }

    /**
     * Instructor activity metrics for a selected period.
     */
    public function getInstructorPerformance(string $fromDate, string $toDate): array
    {
        $rows = $this->report()->getInstructorActivitySummary($fromDate, $toDate);

        foreach ($rows as &$row) {
            $completedPt = (int) $row['completed_pt_sessions'];
            $noShows = (int) $row['pt_no_shows'];
            $bookedOutcomes = $completedPt + $noShows;

            $row['total_sessions_delivered'] = $completedPt + (int) $row['completed_classes'];
            $row['pt_no_show_rate_percent'] = $bookedOutcomes > 0
                ? round(100 * $noShows / $bookedOutcomes, 1)
                : 0.0;
        }
        unset($row);

        return $rows;
    }

    /**
     * Daily source rows for an individual member's performance charts.
     */
    public function getMemberPerformanceActivity(int $memberId, string $fromDate, string $toDate): array
    {
        if ($memberId < 1) {
            throw new InvalidArgumentException('A valid member ID is required.');
        }

        return [
            'attendance' => $this->report()->getMemberAttendanceByDay($memberId, $fromDate, $toDate),
            'workouts'   => $this->report()->getMemberWorkoutLogsByDay($memberId, $fromDate, $toDate),
            'meals'      => $this->report()->getMemberMealLogsByDay($memberId, $fromDate, $toDate),
        ];
    }

    public function getMemberOptions(): array
    {
        return $this->report()->getMemberOptions();
    }

    /** Dashboard section methods are retained for DashboardController. */
    public function getDailyOverview(): array
    {
        // TODO: populate when the daily overview is implemented in its own stage.
        return ['placeholder' => 'daily overview data'];
    }

    public function getEcommerceOverview(): array
    {
        // TODO: populate when the ecommerce overview is implemented in its own stage.
        return ['placeholder' => 'ecommerce overview data'];
    }

    public function getSystemOverview(): array
    {
        // TODO: populate when the system overview is implemented in its own stage.
        return ['placeholder' => 'system overview data'];
    }

    public function getManagerSummary(): array
    {
        // TODO: wire the manager dashboard view to the reporting methods above in Stage 2.
        return ['placeholder' => 'manager summary data'];
    }

    private function report(): Report
    {
        return $this->reportModel ??= new Report();
    }

    private function parseDate(string $date): DateTimeImmutable
    {
        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        $errors = DateTimeImmutable::getLastErrors();

        if (
            $parsed === false
            || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))
            || $parsed->format('Y-m-d') !== $date
        ) {
            throw new InvalidArgumentException('Report dates must use the YYYY-MM-DD format.');
        }

        return $parsed;
    }
}
