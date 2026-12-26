<?php

/**
 * The shared exercise library that instructors build workout plans from.
 *
 * Rules:
 *  - Names are unique across the whole library, removed exercises included.
 *  - Muscle group and equipment come from WorkoutPlanService's fixed lists.
 *  - Removing an exercise only hides it from the library. Plans that already
 *    use it keep showing it; the plan editor asks for it to be swapped out the
 *    next time that plan is saved.
 */
class ExerciseLibraryService
{
    private Exercise $exercises;

    public function __construct(?Exercise $exercises = null)
    {
        $this->exercises = $exercises ?? new Exercise();
    }

    /** $filters: search, muscle_group, equipment, view ('active' | 'removed'). */
    public function list(array $filters): array
    {
        return [
            'exercises' => $this->exercises->getForLibrary($filters, ($filters['view'] ?? 'active') !== 'removed'),
            'summary'   => $this->exercises->librarySummary(),
        ];
    }

    public function find(int $id): ?array
    {
        return $id > 0 ? $this->exercises->findById($id) : null;
    }

    /** Returns ['success' => bool, 'name' => saved name, 'errors' => [field => message]]. */
    public function create(array $input): array
    {
        [$data, $errors, $removedMatch] = $this->validate($input, 0);
        if ($errors) {
            return ['success' => false, 'errors' => $errors];
        }

        // Typing the name of a removed exercise brings it back with the details just entered
        if ($removedMatch) {
            $this->exercises->reactivate((int) $removedMatch['id'], $data['muscle_group'], $data['equipment']);
            return ['success' => true, 'name' => $removedMatch['name'], 'restored' => true, 'errors' => []];
        }

        $this->exercises->create($data['name'], $data['muscle_group'], $data['equipment']);
        return ['success' => true, 'name' => $data['name'], 'restored' => false, 'errors' => []];
    }

    public function update(int $id, array $input): array
    {
        $existing = $this->find($id);
        if (!$existing) {
            return ['success' => false, 'errors' => ['general' => 'That exercise no longer exists.']];
        }
        if ((int) $existing['is_active'] !== 1) {
            return ['success' => false, 'errors' => ['general' => "{$existing['name']} has been removed. Restore it before editing."]];
        }

        [$data, $errors] = $this->validate($input, $id);
        if ($errors) {
            return ['success' => false, 'errors' => $errors];
        }

        $this->exercises->update($id, $data['name'], $data['muscle_group'], $data['equipment']);
        return ['success' => true, 'name' => $data['name'], 'errors' => []];
    }

    /** Removes from the library and returns the name. Throws InvalidArgumentException otherwise. */
    public function remove(int $id): string
    {
        $exercise = $this->find($id);
        if (!$exercise || (int) $exercise['is_active'] !== 1) {
            throw new InvalidArgumentException('That exercise is not in the library.');
        }

        $this->exercises->setActive($id, false);
        return $exercise['name'];
    }

    public function restore(int $id): string
    {
        $exercise = $this->find($id);
        if (!$exercise || (int) $exercise['is_active'] === 1) {
            throw new InvalidArgumentException('That exercise is not in the removed list.');
        }

        $this->exercises->setActive($id, true);
        return $exercise['name'];
    }

    /**
     * For "New exercise" inside the plan editor (JSON): adds or brings back an exercise
     * and returns it, or throws InvalidArgumentException with the first problem.
     */
    public function addFromEditor(string $name, string $muscleGroup, string $equipment): array
    {
        $result = $this->create(['name' => $name, 'muscle_group' => $muscleGroup, 'equipment' => $equipment]);
        if (!$result['success']) {
            throw new InvalidArgumentException(reset($result['errors']));
        }

        $saved = $this->exercises->findByName($result['name']);
        return [
            'id'           => (int) $saved['id'],
            'name'         => $saved['name'],
            'muscle_group' => $saved['muscle_group'],
            'equipment'    => $saved['equipment'],
        ];
    }

    /** Returns [clean data, errors, removed exercise with the same name (create only)]. */
    private function validate(array $input, int $id): array
    {
        $errors = [];
        $name = trim(preg_replace('/\s+/u', ' ', (string) ($input['name'] ?? '')) ?? '');
        $muscleGroup = (string) ($input['muscle_group'] ?? '');
        $equipment = (string) ($input['equipment'] ?? '');
        $removedMatch = null;

        if ($name === '') {
            $errors['name'] = 'Give the exercise a name.';
        } elseif (mb_strlen($name) > 100) {
            $errors['name'] = 'Exercise name must be 100 characters or fewer.';
        } else {
            $same = $this->exercises->findByName($name);
            if ($same && (int) $same['id'] !== $id) {
                if ((int) $same['is_active'] === 1) {
                    $errors['name'] = "{$same['name']} is already in the library.";
                } elseif ($id > 0) {
                    $errors['name'] = "A removed exercise is called {$same['name']}. Restore it from Removed instead.";
                } else {
                    $removedMatch = $same;
                }
            }
        }

        if (!in_array($muscleGroup, WorkoutPlanService::MUSCLE_GROUPS, true)) {
            $errors['muscle_group'] = 'Pick a muscle group.';
        }
        if (!in_array($equipment, WorkoutPlanService::EQUIPMENT, true)) {
            $errors['equipment'] = 'Pick the equipment.';
        }

        return [['name' => $name, 'muscle_group' => $muscleGroup, 'equipment' => $equipment], $errors, $removedMatch];
    }
}
