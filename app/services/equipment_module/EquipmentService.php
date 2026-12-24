<?php

/**
 * Rules for gym equipment: what a valid item looks like and which zone it can go in.
 */
class EquipmentService
{
    private Equipment $equipment;
    private FacilityZone $zones;

    public function __construct(?Equipment $equipment = null, ?FacilityZone $zones = null)
    {
        $this->equipment = $equipment ?? new Equipment();
        $this->zones = $zones ?? new FacilityZone();
    }

    public function list(array $filters): array
    {
        return [
            'items'   => $this->equipment->getAll($filters),
            'summary' => $this->equipment->summary(),
            'zones'   => $this->zones->getAll(),
        ];
    }

    public function find(int $id): ?array
    {
        return $id > 0 ? $this->equipment->findById($id) : null;
    }

    /** Every zone, for the zone dropdown on the form. */
    public function zones(): array
    {
        return $this->zones->getAll();
    }

    /** Returns ['success' => bool, 'name' => saved name, 'errors' => [field => message]]. */
    public function create(array $input): array
    {
        [$data, $errors] = $this->validate($input);
        if ($errors) {
            return ['success' => false, 'errors' => $errors];
        }

        $this->equipment->create($data);
        return ['success' => true, 'name' => $data['name'], 'errors' => []];
    }

    public function update(int $id, array $input): array
    {
        if (!$this->find($id)) {
            return ['success' => false, 'errors' => ['general' => 'That item no longer exists.']];
        }

        [$data, $errors] = $this->validate($input);
        if ($errors) {
            return ['success' => false, 'errors' => $errors];
        }

        $this->equipment->update($id, $data);
        return ['success' => true, 'name' => $data['name'], 'errors' => []];
    }

    /** Deletes an item and returns its name. Throws InvalidArgumentException if it's gone already. */
    public function delete(int $id): string
    {
        $item = $this->find($id);
        if (!$item) {
            throw new InvalidArgumentException('That item no longer exists.');
        }

        $this->equipment->delete($id);
        return $item['name'];
    }

    /** Returns [clean data, errors]. */
    private function validate(array $input): array
    {
        $errors = [];
        $today = date('Y-m-d');

        $name     = $this->clean($input['name'] ?? '');
        $brand    = $this->clean($input['brand'] ?? '');
        $notes    = trim((string) ($input['notes'] ?? ''));
        $category = (string) ($input['category'] ?? '');
        $status   = (string) ($input['status'] ?? 'working');
        $zoneId   = (int) ($input['zone_id'] ?? 0);

        if ($name === '') {
            $errors['name'] = 'Enter the item name, e.g. Treadmill #3.';
        } elseif (mb_strlen($name) > 100) {
            $errors['name'] = 'Name must be 100 characters or fewer.';
        }

        if (!isset(Equipment::CATEGORIES[$category])) {
            $errors['category'] = 'Choose a category.';
        }

        if ($zoneId <= 0) {
            $errors['zone_id'] = 'Choose the zone this item is in.';
        } elseif (!$this->zones->findById($zoneId)) {
            $errors['zone_id'] = 'That zone no longer exists. Choose another one.';
        }

        if (mb_strlen($brand) > 60) {
            $errors['brand'] = 'Brand must be 60 characters or fewer.';
        }

        $purchaseDate = $this->date($input['purchase_date'] ?? '');
        if ($purchaseDate === false) {
            $errors['purchase_date'] = 'Enter a valid date.';
        } elseif ($purchaseDate !== null && $purchaseDate > $today) {
            $errors['purchase_date'] = "Purchase date can't be in the future.";
        }

        $lastServiced = $this->date($input['last_serviced'] ?? '');
        if ($lastServiced === false) {
            $errors['last_serviced'] = 'Enter a valid date.';
        } elseif ($lastServiced !== null && $lastServiced > $today) {
            $errors['last_serviced'] = "Last serviced date can't be in the future.";
        } elseif ($lastServiced !== null && is_string($purchaseDate) && $lastServiced < $purchaseDate) {
            $errors['last_serviced'] = "It can't be serviced before it was bought.";
        }

        if (!isset(Equipment::STATUSES[$status])) {
            $errors['status'] = 'Choose a status.';
        }

        if (mb_strlen($notes) > 255) {
            $errors['notes'] = 'Notes must be 255 characters or fewer.';
        }

        return [[
            'name'          => $name,
            'category'      => $category,
            'zone_id'       => $zoneId,
            'brand'         => $brand === '' ? null : $brand,
            'purchase_date' => is_string($purchaseDate) ? $purchaseDate : null,
            'last_serviced' => is_string($lastServiced) ? $lastServiced : null,
            'status'        => $status,
            'notes'         => $notes === '' ? null : $notes,
        ], $errors];
    }

    /** '' → null (not given), a real Y-m-d date → that date, anything else → false. */
    private function date(mixed $value): string|false|null
    {
        $value = trim((string) $value);
        if ($value === '') {
            return null;
        }
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        return $date && $date->format('Y-m-d') === $value ? $value : false;
    }

    /** Trims and collapses repeated spaces. */
    private function clean(mixed $value): string
    {
        return preg_replace('/\s+/u', ' ', trim((string) $value)) ?? '';
    }
}
