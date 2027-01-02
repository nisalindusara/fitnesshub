<?php

class Attendance extends Model
{
    /** The member's open session (checked in, not yet out), if any. */
    public function findOpenSessionByUserId(int $userId): array|false
    {
        $query = "SELECT id, check_in_at FROM attendance
                    WHERE user_id = :user_id AND check_out_at IS NULL LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /** Members checked in today and not checked out yet. Older open sessions (forgot to check out) don't count. */
    public function countCheckedInNow(): int
    {
        $query = "SELECT COUNT(DISTINCT user_id) FROM attendance
                    WHERE check_out_at IS NULL AND check_in_at >= CURDATE()";
        return (int) $this->db->query($query)->fetchColumn();
    }

    public function checkIn(int $userId, ?int $classSessionId, ?int $recordedBy, string $method = 'manual'): int|false
    {
        $query = "INSERT INTO attendance (user_id, class_session_id, method, recorded_by)
                    VALUES (:user_id, :class_session_id, :method, :recorded_by)";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([
            ':user_id'          => $userId,
            ':class_session_id' => $classSessionId,
            ':method'           => $method,
            ':recorded_by'      => $recordedBy,
        ])
            ? (int) $this->db->lastInsertId()
            : false;
    }

    public function checkOut(int $attendanceId): bool
    {
        $query = "UPDATE attendance SET check_out_at = CURRENT_TIMESTAMP
                    WHERE id = :id AND check_out_at IS NULL";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([':id' => $attendanceId]);
    }
}
