<?php

/**
 * Rules for facility zones: what a valid zone looks like, and when one can be deleted.
 */
class FacilityZoneService
{
    public const MAX_CAPACITY = 500;

    private FacilityZone $zones;

    public function __construct(?FacilityZone $zones = null)
    {
        $this->zones = $zones ?? new FacilityZone();
    }

    public function list(string $search, string $status): array
    {
        return [
            'zones'   => $this->zones->getAll($search, $status),
            'summary' => $this->zones->summary(),
        ];
    }

    public function find(int $id): ?array
    {
        return $id > 0 ? $this->zones->findById($id) : null;
    }

    /** Returns ['success' => bool, 'id' => int, 'name' => saved name, 'errors' => [field => message]]. */
    public function create(array $input): array
    {
        [$data, $errors] = $this->validate($input, 0);
        if ($errors) {
            return ['success' => false, 'id' => 0, 'errors' => $errors];
        }

        return ['success' => true, 'id' => $this->zones->create($data), 'name' => $data['name'], 'errors' => []];
    }

    public function update(int $id, array $input): array
    {
        if (!$this->find($id)) {
            return ['success' => false, 'errors' => ['general' => 'That zone no longer exists.']];
        }

        [$data, $errors] = $this->validate($input, $id);
        if ($errors) {
            return ['success' => false, 'errors' => $errors];
        }

        $this->zones->update($id, $data);
        return ['success' => true, 'name' => $data['name'], 'errors' => []];
    }

    /**
     * Deletes a zone. Throws InvalidArgumentException with a message for staff
     * when the zone is missing or is still in use (e.g. equipment is placed in it).
     */
    public function delete(int $id): string
    {
        $zone = $this->find($id);
        if (!$zone) {
            throw new InvalidArgumentException('That zone no longer exists.');
        }

        try {
            $this->zones->delete($id);
        } catch (PDOException $e) {
            // 23000: another table (such as equipment) still points at this zone
            if ($e->getCode() === '23000') {
                throw new InvalidArgumentException(
                    $zone['name'] . ' is still in use. Move its equipment to another zone first, or mark the zone as closed.'
                );
            }
            throw $e;
        }

        return $zone['name'];
    }

    /** Returns [clean data, errors]. */
    private function validate(array $input, int $id): array
    {
        $errors = [];

        $name        = $this->clean($input['name'] ?? '');
        $location    = $this->clean($input['location'] ?? '');
        $description = trim((string) ($input['description'] ?? ''));
        $capacityRaw = trim((string) ($input['capacity'] ?? ''));
        $status      = (string) ($input['status'] ?? 'open');

        if ($name === '') {
            $errors['name'] = 'Enter a zone name.';
        } elseif (mb_strlen($name) > 60) {
            $errors['name'] = 'Zone name must be 60 characters or fewer.';
        } elseif ($this->zones->nameExists($name, $id)) {
            $errors['name'] = 'A zone called "' . $name . '" already exists.';
        }

        if ($location === '') {
            $errors['location'] = 'Enter where the zone is, e.g. Ground floor, east.';
        } elseif (mb_strlen($location) > 100) {
            $errors['location'] = 'Location must be 100 characters or fewer.';
        }

        $capacity = filter_var($capacityRaw, FILTER_VALIDATE_INT);
        if ($capacityRaw === '') {
            $errors['capacity'] = 'Enter how many people the zone holds.';
        } elseif ($capacity === false || $capacity < 1 || $capacity > self::MAX_CAPACITY) {
            $errors['capacity'] = 'Capacity must be a whole number from 1 to ' . self::MAX_CAPACITY . '.';
        }

        if (mb_strlen($description) > 255) {
            $errors['description'] = 'Description must be 255 characters or fewer.';
        }

        if (!in_array($status, FacilityZone::STATUSES, true)) {
            $errors['status'] = 'Choose Open or Closed.';
        }

        return [[
            'name'        => $name,
            'location'    => $location,
            'capacity'    => (int) $capacity,
            'description' => $description === '' ? null : $description,
            'status'      => $status,
        ], $errors];
    }

    /** Trims and collapses repeated spaces, so "Studio  A" and "Studio A" are the same name. */
    private function clean(mixed $value): string
    {
        return preg_replace('/\s+/u', ' ', trim((string) $value)) ?? '';
    }
}
