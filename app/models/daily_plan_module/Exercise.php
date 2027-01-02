<?php

class Exercise extends Model
{
    /**
     * The instructor's exercise library, grouped for display by muscle.
     */
    public function allActive(): array
    {
        $query = "SELECT id, name, muscle_group, equipment
                  FROM exercises
                  WHERE is_active = 1
                  ORDER BY muscle_group, name";

        $stmt = $this->db->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Active library rows for the given IDs, keyed by ID — used to validate
     * a submitted plan in one query instead of one lookup per exercise.
     */
    public function findActiveByIds(array $ids): array
    {
        $ids = array_values(array_unique(array_map('intval', $ids)));
        if (empty($ids)) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $query = "SELECT id, name, muscle_group
                  FROM exercises
                  WHERE is_active = 1 AND id IN ($placeholders)";

        $stmt = $this->db->prepare($query);
        $stmt->execute($ids);

        $byId = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $byId[(int) $row['id']] = $row;
        }
        return $byId;
    }

    /** Any library row with this name (active or not) — names are unique. */
    public function findByName(string $name): ?array
    {
        $stmt = $this->db->prepare("SELECT id, name, muscle_group, equipment, is_active FROM exercises WHERE name = ?");
        $stmt->execute([$name]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function create(string $name, string $muscleGroup, string $equipment): int
    {
        $stmt = $this->db->prepare("INSERT INTO exercises (name, muscle_group, equipment) VALUES (?, ?, ?)");
        $stmt->execute([$name, $muscleGroup, $equipment]);

        return (int) $this->db->lastInsertId();
    }

    /** Brings a removed exercise back into the library with the details just entered. */
    public function reactivate(int $id, string $muscleGroup, string $equipment): void
    {
        $stmt = $this->db->prepare("UPDATE exercises SET is_active = 1, muscle_group = ?, equipment = ? WHERE id = ?");
        $stmt->execute([$muscleGroup, $equipment, $id]);
    }

    /* ---------- Exercise library page ---------- */

    // How many current (draft or published) workout plans use the exercise
    private const PLAN_COUNT = "(SELECT COUNT(DISTINCT p.id)
                                 FROM workout_plan_exercises pe
                                 JOIN workout_plan_days d ON d.id = pe.plan_day_id
                                 JOIN workout_plans p ON p.id = d.plan_id
                                 WHERE pe.exercise_id = x.id AND p.status IN ('draft', 'published'))";

    /**
     * Library rows for the management page, with how many current plans use each.
     * $filters: search, muscle_group, equipment; $active: true = in the library, false = removed.
     */
    public function getForLibrary(array $filters, bool $active): array
    {
        $sql = "SELECT x.id, x.name, x.muscle_group, x.equipment, x.is_active, x.created_at,
                       " . self::PLAN_COUNT . " AS plan_count
                FROM exercises x
                WHERE x.is_active = :active";
        $params = [':active' => $active ? 1 : 0];

        if (($filters['search'] ?? '') !== '') {
            $sql .= " AND x.name LIKE :search";
            $params[':search'] = '%' . $filters['search'] . '%';
        }
        if (($filters['muscle_group'] ?? '') !== '') {
            $sql .= " AND x.muscle_group = :muscle_group";
            $params[':muscle_group'] = $filters['muscle_group'];
        }
        if (($filters['equipment'] ?? '') !== '') {
            $sql .= " AND x.equipment = :equipment";
            $params[':equipment'] = $filters['equipment'];
        }

        $sql .= " ORDER BY x.muscle_group, x.name";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** One library row (active or removed), with its plan count. */
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT x.id, x.name, x.muscle_group, x.equipment, x.is_active, x.created_at,
                    " . self::PLAN_COUNT . " AS plan_count
             FROM exercises x
             WHERE x.id = :id"
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function update(int $id, string $name, string $muscleGroup, string $equipment): void
    {
        $stmt = $this->db->prepare("UPDATE exercises SET name = ?, muscle_group = ?, equipment = ? WHERE id = ?");
        $stmt->execute([$name, $muscleGroup, $equipment, $id]);
    }

    /** Removing keeps the row, so plans that already use the exercise still show it. */
    public function setActive(int $id, bool $active): void
    {
        $stmt = $this->db->prepare("UPDATE exercises SET is_active = ? WHERE id = ?");
        $stmt->execute([$active ? 1 : 0, $id]);
    }

    /** Counts for the summary cards. */
    public function librarySummary(): array
    {
        $row = $this->db->query(
            "SELECT COALESCE(SUM(x.is_active = 1), 0) AS active,
                    COALESCE(SUM(x.is_active = 0), 0) AS removed,
                    COUNT(DISTINCT CASE WHEN x.is_active = 1 THEN x.muscle_group END) AS muscle_groups,
                    COALESCE(SUM(x.is_active = 1 AND " . self::PLAN_COUNT . " > 0), 0) AS in_use
             FROM exercises x"
        )->fetch(PDO::FETCH_ASSOC) ?: [];

        return array_map('intval', $row + ['active' => 0, 'removed' => 0, 'muscle_groups' => 0, 'in_use' => 0]);
    }
}
