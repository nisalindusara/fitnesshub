<?php

/**
 * Rules for equipment maintenance records. Logging a service can also change the
 * item's status (e.g. a repair puts it back to Working). The item's "last serviced"
 * date is worked out from these records when the equipment list is read.
 */
class MaintenanceService
{
    public const MAX_COST = 10000000;

    private MaintenanceRecord $records;
    private Equipment $equipment;

    public function __construct(?MaintenanceRecord $records = null, ?Equipment $equipment = null)
    {
        $this->records = $records ?? new MaintenanceRecord();
        $this->equipment = $equipment ?? new Equipment();
    }

    public function list(array $filters): array
    {
        return [
            'records'   => $this->records->getAll($filters),
            'summary'   => $this->records->summary(),
            'equipment' => $this->equipmentOptions(),
        ];
    }

    public function find(int $id): ?array
    {
        return $id > 0 ? $this->records->findById($id) : null;
    }

    /** All equipment, sorted by zone then name, for the dropdowns. */
    public function equipmentOptions(): array
    {
        $items = $this->equipment->getAll();
        usort($items, fn($a, $b) => [$a['zone_name'], $a['name']] <=> [$b['zone_name'], $b['name']]);
        return $items;
    }

    /** Returns ['success' => bool, 'name' => equipment name, 'errors' => [field => message]]. */
    public function create(array $input): array
    {
        [$data, $errors, $item] = $this->validate($input);
        if ($errors) {
            return ['success' => false, 'errors' => $errors];
        }

        $this->records->create($data);
        $this->applyStatus($data);
        return ['success' => true, 'name' => $item['name'], 'errors' => []];
    }

    public function update(int $id, array $input): array
    {
        $existing = $this->find($id);
        if (!$existing) {
            return ['success' => false, 'errors' => ['general' => 'That record no longer exists.']];
        }

        [$data, $errors, $item] = $this->validate($input);
        if ($errors) {
            return ['success' => false, 'errors' => $errors];
        }

        $this->records->update($id, $data);
        $this->applyStatus($data);
        return ['success' => true, 'name' => $item['name'], 'errors' => []];
    }

    /** Deletes a record and returns the equipment name. Throws InvalidArgumentException if it's gone. */
    public function delete(int $id): string
    {
        $record = $this->find($id);
        if (!$record) {
            throw new InvalidArgumentException('That record no longer exists.');
        }

        $this->records->delete($id);
        return $record['equipment_name'];
    }

    private function applyStatus(array $data): void
    {
        if ($data['set_status'] !== '') {
            $this->records->setEquipmentStatus($data['equipment_id'], $data['set_status']);
        }
    }

    /** Returns [clean data, errors, equipment row]. */
    private function validate(array $input): array
    {
        $errors = [];
        $today = date('Y-m-d');

        $equipmentId = (int) ($input['equipment_id'] ?? 0);
        $type        = (string) ($input['type'] ?? '');
        $description = trim((string) ($input['description'] ?? ''));
        $performedBy = preg_replace('/\s+/u', ' ', trim((string) ($input['performed_by'] ?? ''))) ?? '';
        $costRaw     = str_replace(',', '', trim((string) ($input['cost'] ?? '')));
        $setStatus   = (string) ($input['set_status'] ?? '');

        $item = $equipmentId > 0 ? $this->equipment->findById($equipmentId) : null;
        if ($equipmentId <= 0) {
            $errors['equipment_id'] = 'Choose the item that was serviced.';
        } elseif (!$item) {
            $errors['equipment_id'] = 'That item no longer exists. Choose another one.';
        }

        $serviceDate = trim((string) ($input['service_date'] ?? ''));
        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $serviceDate);
        if ($serviceDate === '') {
            $errors['service_date'] = 'Enter the date of the service.';
        } elseif (!$parsed || $parsed->format('Y-m-d') !== $serviceDate) {
            $errors['service_date'] = 'Enter a valid date.';
        } elseif ($serviceDate > $today) {
            $errors['service_date'] = "Service date can't be in the future. Log it once the work is done.";
        } elseif ($item && !empty($item['purchase_date']) && $serviceDate < $item['purchase_date']) {
            $errors['service_date'] = "That's before the item was bought (" . date('M j, Y', strtotime($item['purchase_date'])) . ').';
        }

        if (!isset(MaintenanceRecord::TYPES[$type])) {
            $errors['type'] = 'Choose the type of work.';
        }

        if ($description === '') {
            $errors['description'] = 'Describe the work done, e.g. Belt replaced.';
        } elseif (mb_strlen($description) > 255) {
            $errors['description'] = 'Keep it to 255 characters or fewer.';
        }

        if (mb_strlen($performedBy) > 100) {
            $errors['performed_by'] = 'Must be 100 characters or fewer.';
        }

        $cost = null;
        if ($costRaw !== '') {
            if (!preg_match('/^\d+(\.\d{1,2})?$/', $costRaw)) {
                $errors['cost'] = 'Enter an amount like 4500 or 4500.50.';
            } elseif ((float) $costRaw > self::MAX_COST) {
                $errors['cost'] = 'That amount looks too high. Check it again.';
            } else {
                $cost = $costRaw;
            }
        }

        if ($setStatus !== '' && !isset(Equipment::STATUSES[$setStatus])) {
            $errors['set_status'] = 'Choose a status from the list.';
        }

        return [[
            'equipment_id' => $equipmentId,
            'service_date' => $serviceDate,
            'type'         => $type,
            'description'  => $description,
            'performed_by' => $performedBy === '' ? null : $performedBy,
            'cost'         => $cost,
            'set_status'   => $setStatus,
        ], $errors, $item];
    }
}
