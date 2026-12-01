<?php

/**
 * Data access for `equipment` (machines and gear, each placed in a facility zone).
 */
class Equipment extends Model
{
    public const CATEGORIES = [
        'cardio'           => 'Cardio',
        'strength_machine' => 'Strength machine',
        'free_weights'     => 'Free weights',
        'functional'       => 'Functional',
        'other'            => 'Other',
    ];

    public const STATUSES = [
        'working'       => 'Working',
        'needs_service' => 'Needs service',
        'out_of_order'  => 'Out of order',
    ];

    // last_serviced: the date typed on the equipment form (for services before they were logged).
    // last_service_date: the newer of that date and the item's latest maintenance record.
    private const COLUMNS = "e.id, e.name, e.category, e.zone_id, e.brand, e.purchase_date,
                             e.last_serviced, e.status, e.notes, e.created_at, e.updated_at,
                             z.name AS zone_name,
                             NULLIF(GREATEST(
                                 COALESCE(e.last_serviced, '1000-01-01'),
                                 COALESCE((SELECT MAX(m.service_date) FROM equipment_maintenance m WHERE m.equipment_id = e.id), '1000-01-01')
                             ), '1000-01-01') AS last_service_date";

    /** $filters: search, zone_id, category, status (empty = no filter). */
    public function getAll(array $filters = []): array
    {
        $sql = "SELECT " . self::COLUMNS . "
                FROM equipment e
                JOIN facility_zones z ON z.id = e.zone_id
                WHERE 1 = 1";
        $params = [];

        if (($filters['search'] ?? '') !== '') {
            $sql .= " AND (e.name LIKE :search_name OR e.brand LIKE :search_brand)";
            $params[':search_name'] = '%' . $filters['search'] . '%';
            $params[':search_brand'] = '%' . $filters['search'] . '%';
        }

        if ((int) ($filters['zone_id'] ?? 0) > 0) {
            $sql .= " AND e.zone_id = :zone_id";
            $params[':zone_id'] = (int) $filters['zone_id'];
        }

        if (isset(self::CATEGORIES[$filters['category'] ?? ''])) {
            $sql .= " AND e.category = :category";
            $params[':category'] = $filters['category'];
        }

        if (isset(self::STATUSES[$filters['status'] ?? ''])) {
            $sql .= " AND e.status = :status";
            $params[':status'] = $filters['status'];
        }

        // Broken items first, so they're seen and fixed
        $sql .= " ORDER BY FIELD(e.status, 'out_of_order', 'needs_service', 'working'), e.name ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT " . self::COLUMNS . "
             FROM equipment e
             JOIN facility_zones z ON z.id = e.zone_id
             WHERE e.id = :id
             LIMIT 1"
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO equipment (name, category, zone_id, brand, purchase_date, last_serviced, status, notes)
             VALUES (:name, :category, :zone_id, :brand, :purchase_date, :last_serviced, :status, :notes)"
        );
        $stmt->execute($this->params($data));
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $stmt = $this->db->prepare(
            "UPDATE equipment
             SET name = :name,
                 category = :category,
                 zone_id = :zone_id,
                 brand = :brand,
                 purchase_date = :purchase_date,
                 last_serviced = :last_serviced,
                 status = :status,
                 notes = :notes
             WHERE id = :id"
        );
        $stmt->execute([':id' => $id] + $this->params($data));
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare("DELETE FROM equipment WHERE id = :id");
        $stmt->execute([':id' => $id]);
    }

    public function summary(): array
    {
        $row = $this->db->query(
            "SELECT COUNT(*) AS total,
                    COUNT(DISTINCT zone_id) AS zones,
                    COALESCE(SUM(status = 'working'), 0) AS working,
                    COALESCE(SUM(status = 'needs_service'), 0) AS needs_service,
                    COALESCE(SUM(status = 'out_of_order'), 0) AS out_of_order
             FROM equipment"
        )->fetch(PDO::FETCH_ASSOC) ?: [];

        return array_map('intval', $row + [
            'total' => 0, 'zones' => 0, 'working' => 0, 'needs_service' => 0, 'out_of_order' => 0,
        ]);
    }

    private function params(array $data): array
    {
        return [
            ':name'          => $data['name'],
            ':category'      => $data['category'],
            ':zone_id'       => $data['zone_id'],
            ':brand'         => $data['brand'],
            ':purchase_date' => $data['purchase_date'],
            ':last_serviced' => $data['last_serviced'],
            ':status'        => $data['status'],
            ':notes'         => $data['notes'],
        ];
    }
}
