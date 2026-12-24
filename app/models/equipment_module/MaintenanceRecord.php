<?php

/**
 * Data access for `equipment_maintenance` (the service history of each piece of equipment).
 * The equipment list works out "last serviced" from these rows (see Equipment::COLUMNS).
 */
class MaintenanceRecord extends Model
{
    public const TYPES = [
        'routine'    => 'Routine service',
        'repair'     => 'Repair',
        'inspection' => 'Inspection',
    ];

    private const COLUMNS = "m.id, m.equipment_id, m.service_date, m.type, m.description,
                             m.performed_by, m.cost, m.created_at, m.updated_at,
                             e.name AS equipment_name, e.status AS equipment_status,
                             z.name AS zone_name";

    private const FROM = "FROM equipment_maintenance m
                          JOIN equipment e ON e.id = m.equipment_id
                          JOIN facility_zones z ON z.id = e.zone_id";

    /** $filters: search, equipment_id, type (empty = no filter). Newest first. */
    public function getAll(array $filters = []): array
    {
        $sql = "SELECT " . self::COLUMNS . " " . self::FROM . " WHERE 1 = 1";
        $params = [];

        if (($filters['search'] ?? '') !== '') {
            $sql .= " AND (m.description LIKE :search_desc OR m.performed_by LIKE :search_by OR e.name LIKE :search_item)";
            $params[':search_desc'] = '%' . $filters['search'] . '%';
            $params[':search_by'] = '%' . $filters['search'] . '%';
            $params[':search_item'] = '%' . $filters['search'] . '%';
        }

        if ((int) ($filters['equipment_id'] ?? 0) > 0) {
            $sql .= " AND m.equipment_id = :equipment_id";
            $params[':equipment_id'] = (int) $filters['equipment_id'];
        }

        if (isset(self::TYPES[$filters['type'] ?? ''])) {
            $sql .= " AND m.type = :type";
            $params[':type'] = $filters['type'];
        }

        $sql .= " ORDER BY m.service_date DESC, m.id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT " . self::COLUMNS . " " . self::FROM . " WHERE m.id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO equipment_maintenance (equipment_id, service_date, type, description, performed_by, cost)
             VALUES (:equipment_id, :service_date, :type, :description, :performed_by, :cost)"
        );
        $stmt->execute($this->params($data));
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $stmt = $this->db->prepare(
            "UPDATE equipment_maintenance
             SET equipment_id = :equipment_id,
                 service_date = :service_date,
                 type = :type,
                 description = :description,
                 performed_by = :performed_by,
                 cost = :cost
             WHERE id = :id"
        );
        $stmt->execute([':id' => $id] + $this->params($data));
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare("DELETE FROM equipment_maintenance WHERE id = :id");
        $stmt->execute([':id' => $id]);
    }

    public function setEquipmentStatus(int $equipmentId, string $status): void
    {
        $stmt = $this->db->prepare("UPDATE equipment SET status = :status WHERE id = :id");
        $stmt->execute([':status' => $status, ':id' => $equipmentId]);
    }

    /** Counts and costs for the current month and year. */
    public function summary(): array
    {
        $row = $this->db->query(
            "SELECT COUNT(*) AS total,
                    COALESCE(SUM(service_date >= DATE_FORMAT(CURDATE(), '%Y-%m-01')), 0) AS this_month,
                    COALESCE(SUM(CASE WHEN service_date >= DATE_FORMAT(CURDATE(), '%Y-%m-01') THEN cost END), 0) AS cost_month,
                    COALESCE(SUM(CASE WHEN YEAR(service_date) = YEAR(CURDATE()) THEN cost END), 0) AS cost_year
             FROM equipment_maintenance"
        )->fetch(PDO::FETCH_ASSOC) ?: [];

        return [
            'total'      => (int) ($row['total'] ?? 0),
            'this_month' => (int) ($row['this_month'] ?? 0),
            'cost_month' => (float) ($row['cost_month'] ?? 0),
            'cost_year'  => (float) ($row['cost_year'] ?? 0),
        ];
    }

    private function params(array $data): array
    {
        return [
            ':equipment_id' => $data['equipment_id'],
            ':service_date' => $data['service_date'],
            ':type'         => $data['type'],
            ':description'  => $data['description'],
            ':performed_by' => $data['performed_by'],
            ':cost'         => $data['cost'],
        ];
    }
}
