<?php

/**
 * Member side of meal plan requests: a member asks an instructor for a meal plan,
 * can change or cancel the request while it is pending, and sees when it's answered.
 * (The instructor side, building the plan, is MealPlanRequestService.)
 *
 * Rules enforced here:
 *  - A member only sees and changes their own requests.
 *  - The request must go to a staff member with the instructor role.
 *  - Only one pending request per instructor at a time.
 *  - A completed request can't be changed or cancelled; it's the record of the plan.
 */
class MemberMealRequestService
{
    public const GOALS = ['Muscle gain', 'Fat loss', 'Endurance', 'Maintain weight', 'General health'];
    public const MAX_NOTES = 500;

    private MealPlanRequest $requests;

    public function __construct(?MealPlanRequest $requests = null)
    {
        $this->requests = $requests ?? new MealPlanRequest();
    }

    /** ['pending' => [...], 'answered' => [...]] */
    public function listFor(int $memberId): array
    {
        $grouped = ['pending' => [], 'answered' => []];
        foreach ($this->requests->listForMember($memberId) as $request) {
            $grouped[$request['status'] === 'pending' ? 'pending' : 'answered'][] = $request;
        }
        return $grouped;
    }

    public function find(int $memberId, int $requestId): ?array
    {
        return $requestId > 0 ? $this->requests->findForMember($memberId, $requestId) : null;
    }

    public function instructors(): array
    {
        return $this->requests->instructors();
    }

    /** Returns ['success' => bool, 'instructor' => name, 'errors' => [field => message]]. */
    public function create(int $memberId, array $input): array
    {
        [$data, $errors, $instructor] = $this->validate($memberId, $input, 0);
        if ($errors) {
            return ['success' => false, 'errors' => $errors];
        }

        $this->requests->create($memberId, $data['instructor_id'], $data['goal'], $data['notes']);
        return ['success' => true, 'instructor' => $instructor, 'errors' => []];
    }

    public function update(int $memberId, int $requestId, array $input): array
    {
        $existing = $this->find($memberId, $requestId);
        if (!$existing) {
            return ['success' => false, 'errors' => ['general' => 'That request was not found.']];
        }
        if ($existing['status'] !== 'pending') {
            return ['success' => false, 'errors' => ['general' => 'This request has already been answered, so it can no longer be changed.']];
        }

        [$data, $errors, $instructor] = $this->validate($memberId, $input, $requestId);
        if ($errors) {
            return ['success' => false, 'errors' => $errors];
        }

        // The instructor may have answered it while the member was editing
        if (!$this->requests->updatePending($memberId, $requestId, $data['instructor_id'], $data['goal'], $data['notes'])) {
            return ['success' => false, 'errors' => ['general' => 'This request has just been answered, so your changes were not saved.']];
        }

        return ['success' => true, 'instructor' => $instructor, 'errors' => []];
    }

    /** Cancels a pending request and returns the instructor's name. Throws InvalidArgumentException otherwise. */
    public function cancel(int $memberId, int $requestId): string
    {
        $request = $this->find($memberId, $requestId);
        if (!$request) {
            throw new InvalidArgumentException('That request was not found.');
        }
        if ($request['status'] !== 'pending' || !$this->requests->deletePending($memberId, $requestId)) {
            throw new InvalidArgumentException('This request has already been answered, so it can no longer be cancelled.');
        }

        return trim($request['first_name'] . ' ' . $request['last_name']);
    }

    /** Returns [clean data, errors, instructor name]. */
    private function validate(int $memberId, array $input, int $requestId): array
    {
        $errors = [];
        $instructorId = (int) ($input['instructor_id'] ?? 0);
        $goal = (string) ($input['goal'] ?? '');
        $notes = trim(str_replace("\r\n", "\n", (string) ($input['notes'] ?? '')));

        $instructor = null;
        foreach ($this->requests->instructors() as $row) {
            if ((int) $row['id'] === $instructorId) {
                $instructor = trim($row['first_name'] . ' ' . $row['last_name']);
            }
        }

        if ($instructorId <= 0) {
            $errors['instructor_id'] = 'Choose who should make your plan.';
        } elseif ($instructor === null) {
            $errors['instructor_id'] = "That instructor isn't available any more. Choose another one.";
        } elseif ($this->requests->hasPendingWith($memberId, $instructorId, $requestId)) {
            $errors['instructor_id'] = "You've already asked $instructor and are waiting for a reply. Edit that request instead.";
        }

        if (!in_array($goal, self::GOALS, true)) {
            $errors['goal'] = 'Choose your main goal.';
        }

        if (mb_strlen($notes) > self::MAX_NOTES) {
            $errors['notes'] = 'Keep notes to ' . self::MAX_NOTES . ' characters or fewer.';
        }

        return [[
            'instructor_id' => $instructorId,
            'goal'          => $goal,
            'notes'         => $notes === '' ? null : $notes,
        ], $errors, $instructor];
    }
}
