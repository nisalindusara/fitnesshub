<?php

class MealPlanRequest extends Model
{
    private const COLUMNS = "r.id, r.member_id, r.instructor_id, r.goal, r.notes, r.status, r.requested_at, r.completed_at,
                             u.first_name, u.last_name, u.email, u.profile_image";

    /** Requests members sent to this instructor, pending first, newest first. */
    public function listForInstructor(int $instructorId): array
    {
        // has_plan: this instructor's meals are still in the member's plan (false after deleting it)
        $query = "SELECT " . self::COLUMNS . ",
                         EXISTS (SELECT 1 FROM meal_plan_items mpi
                                 WHERE mpi.member_id = r.member_id AND mpi.instructor_id = r.instructor_id) AS has_plan
                  FROM meal_plan_requests r
                  JOIN users u ON u.id = r.member_id
                  WHERE r.instructor_id = :instructor_id
                  ORDER BY r.status = 'pending' DESC, r.requested_at DESC, r.id DESC";

        $stmt = $this->db->prepare($query);
        $stmt->execute([':instructor_id' => $instructorId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** One request, only if it was sent to this instructor. */
    public function findForInstructor(int $instructorId, int $requestId): ?array
    {
        $query = "SELECT " . self::COLUMNS . "
                  FROM meal_plan_requests r
                  JOIN users u ON u.id = r.member_id
                  WHERE r.id = :id AND r.instructor_id = :instructor_id";

        $stmt = $this->db->prepare($query);
        $stmt->execute([':id' => $requestId, ':instructor_id' => $instructorId]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function markCompleted(int $requestId): void
    {
        $stmt = $this->db->prepare("UPDATE meal_plan_requests
                                    SET status = 'completed', completed_at = COALESCE(completed_at, NOW())
                                    WHERE id = :id");
        $stmt->execute([':id' => $requestId]);
    }

    /* ---------- Member side ---------- */

    // has_plan: the instructor's meals are still in the member's plan (false once the instructor deletes it)
    private const MEMBER_COLUMNS = "r.id, r.member_id, r.instructor_id, r.goal, r.notes, r.status, r.requested_at, r.completed_at,
                                    u.first_name, u.last_name, u.profile_image,
                                    EXISTS (SELECT 1 FROM meal_plan_items mpi
                                            WHERE mpi.member_id = r.member_id AND mpi.instructor_id = r.instructor_id) AS has_plan";

    /** Requests this member sent, pending first, newest first, with the instructor's name. */
    public function listForMember(int $memberId): array
    {
        $stmt = $this->db->prepare(
            "SELECT " . self::MEMBER_COLUMNS . "
             FROM meal_plan_requests r
             JOIN users u ON u.id = r.instructor_id
             WHERE r.member_id = :member_id
             ORDER BY r.status = 'pending' DESC, r.requested_at DESC, r.id DESC"
        );
        $stmt->execute([':member_id' => $memberId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** One request, only if this member sent it. */
    public function findForMember(int $memberId, int $requestId): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT " . self::MEMBER_COLUMNS . "
             FROM meal_plan_requests r
             JOIN users u ON u.id = r.instructor_id
             WHERE r.id = :id AND r.member_id = :member_id"
        );
        $stmt->execute([':id' => $requestId, ':member_id' => $memberId]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    /** Staff with the instructor role, for the member's "who should make it" choice. */
    public function instructors(): array
    {
        $stmt = $this->db->prepare(
            "SELECT u.id, u.first_name, u.last_name, u.profile_image
             FROM users u
             JOIN roles r ON r.id = u.role_id
             WHERE r.name = 'instructor'
             ORDER BY u.first_name, u.last_name"
        );
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** True if the member already has a pending request with this instructor. Pass $exceptId when editing. */
    public function hasPendingWith(int $memberId, int $instructorId, int $exceptId = 0): bool
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM meal_plan_requests
             WHERE member_id = :member_id AND instructor_id = :instructor_id
               AND status = 'pending' AND id <> :except_id"
        );
        $stmt->execute([':member_id' => $memberId, ':instructor_id' => $instructorId, ':except_id' => $exceptId]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function create(int $memberId, int $instructorId, string $goal, ?string $notes): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO meal_plan_requests (member_id, instructor_id, goal, notes)
             VALUES (:member_id, :instructor_id, :goal, :notes)"
        );
        $stmt->execute([':member_id' => $memberId, ':instructor_id' => $instructorId, ':goal' => $goal, ':notes' => $notes]);
        return (int) $this->db->lastInsertId();
    }

    /** Changes a request, only while it is still pending. Returns false if nothing was updated. */
    public function updatePending(int $memberId, int $requestId, int $instructorId, string $goal, ?string $notes): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE meal_plan_requests
             SET instructor_id = :instructor_id, goal = :goal, notes = :notes
             WHERE id = :id AND member_id = :member_id AND status = 'pending'"
        );
        $stmt->execute([
            ':instructor_id' => $instructorId, ':goal' => $goal, ':notes' => $notes,
            ':id' => $requestId, ':member_id' => $memberId,
        ]);
        // MySQL reports 0 rows when nothing changed, so check the row is still a pending request
        return $stmt->rowCount() > 0 || (($this->findForMember($memberId, $requestId)['status'] ?? '') === 'pending');
    }

    /** Deletes a request, only while it is still pending. Returns false if nothing was deleted. */
    public function deletePending(int $memberId, int $requestId): bool
    {
        $stmt = $this->db->prepare(
            "DELETE FROM meal_plan_requests
             WHERE id = :id AND member_id = :member_id AND status = 'pending'"
        );
        $stmt->execute([':id' => $requestId, ':member_id' => $memberId]);
        return $stmt->rowCount() > 0;
    }
}
