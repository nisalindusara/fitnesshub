<?php

/**
 * Data access for `facility_zones` (areas of the gym such as the cardio zone or a studio).
 */
class FacilityZone extends Model
{
    public const STATUSES = ['open', 'closed'];

    public function getAll(string $search = '', string $status = ''): array
    {
        $sql = "SELECT id, name, location, capacity, description, status, created_at, updated_at
                FROM facility_zones
                WHERE 1 = 1";
        $params = [];

        if ($search !== '') {
            $sql .= " AND (name LIKE :search_name OR location LIKE :search_location)";
            $params[':search_name'] = '%' . $search . '%';
            $params[':search_location'] = '%' . $search . '%';
        }

        if (in_array($status, self::STATUSES, true)) {
            $sql .= " AND status = :status";
            $params[':status'] = $status;
        }

        $sql .= " ORDER BY name ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT id, name, location, capacity, description, status, created_at, updated_at
             FROM facility_zones
             WHERE id = :id
             LIMIT 1"
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    /** True if another zone already uses this name. Pass $exceptId when editing a zone. */
    public function nameExists(string $name, int $exceptId = 0): bool
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM facility_zones WHERE name = :name AND id <> :id"
        );
        $stmt->execute([':name' => $name, ':id' => $exceptId]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO facility_zones (name, location, capacity, description, status)
             VALUES (:name, :location, :capacity, :description, :status)"
        );
        $stmt->execute([
            ':name'        => $data['name'],
            ':location'    => $data['location'],
            ':capacity'    => $data['capacity'],
            ':description' => $data['description'],
            ':status'      => $data['status'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $stmt = $this->db->prepare(
            "UPDATE facility_zones
             SET name = :name,
                 location = :location,
                 capacity = :capacity,
                 description = :description,
                 status = :status
             WHERE id = :id"
        );
        $stmt->execute([
            ':id'          => $id,
            ':name'        => $data['name'],
            ':location'    => $data['location'],
            ':capacity'    => $data['capacity'],
            ':description' => $data['description'],
            ':status'      => $data['status'],
        ]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare("DELETE FROM facility_zones WHERE id = :id");
        $stmt->execute([':id' => $id]);
    }

    /** Every zone with how many of its items are working, need service or are out of order. Open zones first. */
    public function withEquipmentCounts(): array
    {
        return $this->db->query(
            "SELECT z.id, z.name, z.location, z.capacity, z.description, z.status,
                    COUNT(e.id) AS total,
                    COALESCE(SUM(e.status = 'working'), 0) AS working,
                    COALESCE(SUM(e.status = 'needs_service'), 0) AS needs_service,
                    COALESCE(SUM(e.status = 'out_of_order'), 0) AS out_of_order
             FROM facility_zones z
             LEFT JOIN equipment e ON e.zone_id = z.id
             GROUP BY z.id, z.name, z.location, z.capacity, z.description, z.status
             ORDER BY z.status = 'closed', z.name ASC"
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function summary(): array
    {
        $row = $this->db->query(
            "SELECT COUNT(*) AS total,
                    COALESCE(SUM(status = 'open'), 0) AS open_count,
                    COALESCE(SUM(status = 'closed'), 0) AS closed_count,
                    COALESCE(SUM(CASE WHEN status = 'open' THEN capacity ELSE 0 END), 0) AS open_capacity
             FROM facility_zones"
        )->fetch(PDO::FETCH_ASSOC) ?: [];

        return [
            'total'         => (int) ($row['total'] ?? 0),
            'open'          => (int) ($row['open_count'] ?? 0),
            'closed'        => (int) ($row['closed_count'] ?? 0),
            'open_capacity' => (int) ($row['open_capacity'] ?? 0),
        ];
    }
}
