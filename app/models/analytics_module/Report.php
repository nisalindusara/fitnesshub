<?php

/**
 * Read-only data access for staff reports and analytics.
 *
 * Keep report definitions and risk thresholds in ReportingService.
 * This model only fetches and aggregates database records.
 */
class Report extends Model
{
    /**
     * Verified payments only count toward revenue.
     */
    public function getVerifiedRevenueSummary(string $fromDate, string $toDate): array
    {
        $this->assertDateRange($fromDate, $toDate);

        $query = "SELECT
                      COUNT(*) AS payment_count,
                      COALESCE(SUM(amount), 0) AS total_revenue
                  FROM payments
                  WHERE verification_status = 'verified'
                    AND created_at >= :from_date
                    AND created_at < DATE_ADD(:to_date, INTERVAL 1 DAY)";

        return $this->fetchOne($query, [
            ':from_date' => $fromDate,
            ':to_date'   => $toDate,
        ]);
    }

    /**
     * Membership status is stored by the account module.
     * Dates are included to avoid counting memberships outside their term.
     */
    public function getMembershipSummary(string $asOfDate): array
    {
        $this->assertDate($asOfDate);

        $query = "SELECT
                      COUNT(*) AS active_membership_count,
                      COUNT(DISTINCT user_id) AS active_member_count,
                      SUM(
                          CASE
                              WHEN end_date BETWEEN :expiring_from
                                  AND DATE_ADD(:expiring_to, INTERVAL 7 DAY)
                              THEN 1 ELSE 0
                          END
                      ) AS expiring_within_7_days
                  FROM user_memberships
                  WHERE status = 'ACTIVE'
                    AND start_date <= :active_from
                    AND end_date >= :active_through";

        return $this->fetchOne($query, [
            ':expiring_from' => $asOfDate,
            ':expiring_to'   => $asOfDate,
            ':active_from'   => $asOfDate,
            ':active_through' => $asOfDate,
        ]);
    }

    /**
     * Check-ins include open visits. Average duration only uses visits
     * that have a checkout time.
     */
    public function getAttendanceSummary(string $fromDate, string $toDate): array
    {
        $this->assertDateRange($fromDate, $toDate);

        $query = "SELECT
                      COUNT(*) AS check_in_count,
                      COUNT(DISTINCT user_id) AS unique_members,
                      AVG(
                          CASE
                              WHEN check_out_at IS NOT NULL
                              THEN TIMESTAMPDIFF(MINUTE, check_in_at, check_out_at)
                              ELSE NULL
                          END
                      ) AS average_visit_minutes
                  FROM attendance
                  WHERE check_in_at >= :from_date
                    AND check_in_at < DATE_ADD(:to_date, INTERVAL 1 DAY)";

        return $this->fetchOne($query, [
            ':from_date' => $fromDate,
            ':to_date'   => $toDate,
        ]);
    }

    /**
     * Counts visits by weekday and hour for the manager dashboard heatmap.
     * MySQL DAYOFWEEK values are Sunday = 1 through Saturday = 7.
     */
    public function getAttendanceHeatmap(string $fromDate, string $toDate): array
    {
        $this->assertDateRange($fromDate, $toDate);

        $query = "SELECT
                      DAYOFWEEK(check_in_at) AS weekday_number,
                      HOUR(check_in_at) AS hour_of_day,
                      COUNT(*) AS check_in_count
                  FROM attendance
                  WHERE check_in_at >= :from_date
                    AND check_in_at < DATE_ADD(:to_date, INTERVAL 1 DAY)
                  GROUP BY DAYOFWEEK(check_in_at), HOUR(check_in_at)
                  ORDER BY weekday_number, hour_of_day";

        return $this->fetchAll($query, [
            ':from_date' => $fromDate,
            ':to_date'   => $toDate,
        ]);
    }

    /**
     * Class occupancy is confirmed bookings divided by session capacity.
     * Cancelled sessions are excluded.
     */
    public function getClassOccupancySummary(string $fromDate, string $toDate): array
    {
        $this->assertDateRange($fromDate, $toDate);

        $query = "SELECT
                      COUNT(*) AS session_count,
                      COALESCE(SUM(s.capacity), 0) AS total_seats,
                      COALESCE(SUM(b.confirmed_bookings), 0) AS confirmed_bookings,
                      CASE
                          WHEN SUM(s.capacity) > 0
                          THEN ROUND(
                              100 * SUM(COALESCE(b.confirmed_bookings, 0))
                              / SUM(s.capacity),
                              1
                          )
                          ELSE 0
                      END AS fill_rate_percent
                  FROM class_sessions s
                  LEFT JOIN (
                      SELECT class_session_id, COUNT(*) AS confirmed_bookings
                      FROM class_bookings
                      WHERE status = 'CONFIRMED'
                      GROUP BY class_session_id
                  ) b ON b.class_session_id = s.id
                  WHERE s.session_date BETWEEN :from_date AND :to_date
                    AND s.status <> 'CANCELLED'";

        return $this->fetchOne($query, [
            ':from_date' => $fromDate,
            ':to_date'   => $toDate,
        ]);
    }

    /**
     * Returns attendance signals for active member accounts.
     *
     * The reporting service can compare recent_visits with previous_visits
     * and apply the agreed risk thresholds. Membership data is the member's
     * most recently created membership row, if one exists.
     */
    public function getAttendanceRiskSignals(
        string $previousStartDate,
        string $recentStartDate,
        string $throughDate
    ): array {
        $this->assertDateRange($previousStartDate, $throughDate);

        if ($recentStartDate < $previousStartDate || $recentStartDate > $throughDate) {
            throw new InvalidArgumentException('Attendance comparison dates are out of order.');
        }

        $query = "SELECT
                      u.id AS member_id,
                      u.first_name,
                      u.last_name,
                      u.email,
                      MAX(a.check_in_at) AS last_visit_at,
                      SUM(
                          CASE
                              WHEN a.check_in_at >= :previous_start
                               AND a.check_in_at < :previous_end
                              THEN 1 ELSE 0
                          END
                      ) AS previous_visits,
                      SUM(
                          CASE
                              WHEN a.check_in_at >= :recent_start
                               AND a.check_in_at < DATE_ADD(:through_date, INTERVAL 1 DAY)
                              THEN 1 ELSE 0
                          END
                      ) AS recent_visits,
                      um.status AS membership_status,
                      um.end_date AS membership_end_date
                  FROM users u
                  LEFT JOIN attendance a ON a.user_id = u.id
                  LEFT JOIN user_memberships um
                    ON um.id = (
                        SELECT um2.id
                        FROM user_memberships um2
                        WHERE um2.user_id = u.id
                        ORDER BY um2.created_at DESC, um2.id DESC
                        LIMIT 1
                    )
                  WHERE u.role_id IS NULL
                    AND u.status = 'active'
                  GROUP BY
                      u.id,
                      u.first_name,
                      u.last_name,
                      u.email,
                      um.status,
                      um.end_date
                  ORDER BY last_visit_at ASC, u.last_name, u.first_name";

        return $this->fetchAll($query, [
            ':previous_start' => $previousStartDate,
            'previous_end'   => $recentStartDate,
            ':recent_start'  => $recentStartDate,
            ':through_date'  => $throughDate,
        ]);
    }

    /**
     * Operational instructor metrics for a date range.
     *
     * PT completion/no-show counts come from pt_bookings.
     * Class delivery counts come from completed class_sessions.
     * Active client counts come from instructor_clients.
     */
    public function getInstructorActivitySummary(string $fromDate, string $toDate): array
    {
        $this->assertDateRange($fromDate, $toDate);

        $query = "SELECT
                      u.id AS instructor_id,
                      u.first_name,
                      u.last_name,
                      COALESCE(clients.active_clients, 0) AS active_clients,
                      COALESCE(pt.completed_pt_sessions, 0) AS completed_pt_sessions,
                      COALESCE(pt.pt_no_shows, 0) AS pt_no_shows,
                      COALESCE(classes.completed_classes, 0) AS completed_classes
                  FROM users u
                  JOIN roles r ON r.id = u.role_id AND r.name = 'instructor'
                  LEFT JOIN (
                      SELECT instructor_id, COUNT(DISTINCT member_id) AS active_clients
                      FROM instructor_clients
                      WHERE status = 'active'
                      GROUP BY instructor_id
                  ) clients ON clients.instructor_id = u.id
                  LEFT JOIN (
                      SELECT
                          ws.instructor_id,
                          SUM(CASE WHEN pb.status = 'completed' THEN 1 ELSE 0 END)
                              AS completed_pt_sessions,
                          SUM(CASE WHEN pb.status = 'no_show' THEN 1 ELSE 0 END)
                              AS pt_no_shows
                      FROM pt_bookings pb
                      JOIN work_sessions ws
                        ON ws.id = COALESCE(pb.active_work_session_id, pb.work_session_id)
                      WHERE ws.session_date BETWEEN :pt_from_date AND :pt_to_date
                      GROUP BY ws.instructor_id
                  ) pt ON pt.instructor_id = u.id
                  LEFT JOIN (
                      SELECT
                          COALESCE(ws.instructor_id, c.instructor_id) AS instructor_id,
                          COUNT(*) AS completed_classes
                      FROM class_sessions cs
                      JOIN classes c ON c.id = cs.class_id
                      LEFT JOIN work_sessions ws ON ws.id = cs.work_session_id
                      WHERE cs.status = 'COMPLETED'
                        AND cs.session_date BETWEEN :class_from_date AND :class_to_date
                      GROUP BY COALESCE(ws.instructor_id, c.instructor_id)
                  ) classes ON classes.instructor_id = u.id
                  ORDER BY u.last_name, u.first_name";

        return $this->fetchAll($query, [
            ':pt_from_date'    => $fromDate,
            ':pt_to_date'      => $toDate,
            ':class_from_date' => $fromDate,
            ':class_to_date'   => $toDate,
        ]);
    }

    /**
     * Daily check-in counts for an individual member's performance report.
     */
    public function getMemberAttendanceByDay(
        int $memberId,
        string $fromDate,
        string $toDate
    ): array {
        $this->assertDateRange($fromDate, $toDate);

        $query = "SELECT
                      DATE(check_in_at) AS visit_date,
                      COUNT(*) AS check_in_count
                  FROM attendance
                  WHERE user_id = :member_id
                    AND check_in_at >= :from_date
                    AND check_in_at < DATE_ADD(:to_date, INTERVAL 1 DAY)
                  GROUP BY DATE(check_in_at)
                  ORDER BY visit_date";

        return $this->fetchAll($query, [
            ':member_id' => $memberId,
            ':from_date' => $fromDate,
            ':to_date'   => $toDate,
        ]);
    }

    /**
     * Daily workout log counts. Completion percentages are calculated by
     * ReportingService using the member's planned exercises.
     */
    public function getMemberWorkoutLogsByDay(
        int $memberId,
        string $fromDate,
        string $toDate
    ): array {
        $this->assertDateRange($fromDate, $toDate);

        $query = "SELECT log_date, COUNT(*) AS completed_exercises
                  FROM workout_logs
                  WHERE member_id = :member_id
                    AND log_date BETWEEN :from_date AND :to_date
                  GROUP BY log_date
                  ORDER BY log_date";

        return $this->fetchAll($query, [
            ':member_id' => $memberId,
            ':from_date' => $fromDate,
            ':to_date'   => $toDate,
        ]);
    }

    /**
     * Daily meal log counts. Adherence percentages are calculated by
     * ReportingService against the member's planned meal slots.
     */
    public function getMemberMealLogsByDay(
        int $memberId,
        string $fromDate,
        string $toDate
    ): array {
        $this->assertDateRange($fromDate, $toDate);

        $query = "SELECT log_date, COUNT(DISTINCT meal_item_id) AS logged_meals
                  FROM meal_logs
                  WHERE member_id = :member_id
                    AND log_date BETWEEN :from_date AND :to_date
                  GROUP BY log_date
                  ORDER BY log_date";

        return $this->fetchAll($query, [
            ':member_id' => $memberId,
            ':from_date' => $fromDate,
            ':to_date'   => $toDate,
        ]);
    }

    public function getMemberOptions(): array
    {
        $query = "SELECT
                    u.id AS member_id,
                    u.first_name,
                    u.last_name,
                    u.email,
                    mp.member_code
                FROM users u
                LEFT JOIN member_profiles mp ON mp.user_id = u.id
                WHERE u.role_id IS NULL
                    AND u.status = 'active'
                ORDER BY u.last_name, u.first_name, u.id";

        return $this->fetchAll($query, []);
    }

    private function fetchOne(string $query, array $params): array
    {
        $stmt = $this->db->prepare($query);
        $stmt->execute($params);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
    }

    private function fetchAll(string $query, array $params): array
    {
        $stmt = $this->db->prepare($query);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function assertDateRange(string $fromDate, string $toDate): void
    {
        $this->assertDate($fromDate);
        $this->assertDate($toDate);

        if ($fromDate > $toDate) {
            throw new InvalidArgumentException('The report start date must be on or before its end date.');
        }
    }

    private function assertDate(string $date): void
    {
        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        $errors = DateTimeImmutable::getLastErrors();

        if (
            $parsed === false
            || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))
            || $parsed->format('Y-m-d') !== $date
        ) {
            throw new InvalidArgumentException('Date is invalid!');
        }
    }
}