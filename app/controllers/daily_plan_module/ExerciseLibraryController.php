<?php

/**
 * The shared exercise library that workout plans are built from.
 *   /portal/exercises                  list, search, filter, remove
 *   /portal/exercises?view=removed     removed exercises, restore
 *   /portal/exercises/create           add an exercise
 *   /portal/exercises/edit?id=1        edit an exercise
 */
class ExerciseLibraryController extends Controller
{
    private const LIST_URL = '/portal/exercises';

    public function index(): void
    {
        $filters = [
            'search'       => trim((string) ($_GET['search'] ?? '')),
            'muscle_group' => in_array($_GET['muscle'] ?? '', WorkoutPlanService::MUSCLE_GROUPS, true) ? $_GET['muscle'] : '',
            'equipment'    => in_array($_GET['equipment'] ?? '', WorkoutPlanService::EQUIPMENT, true) ? $_GET['equipment'] : '',
            'view'         => ($_GET['view'] ?? '') === 'removed' ? 'removed' : 'active',
        ];
        $data = (new ExerciseLibraryService())->list($filters);

        $this->render('daily_plan_module/exercise_library/index', 'staff-layout', [
            'pageTitle'        => 'Exercise Library',
            'exercises'        => $data['exercises'],
            'summary'          => $data['summary'],
            'filters'          => $filters,
            'muscleOptions'    => WorkoutPlanService::MUSCLE_GROUPS,
            'equipmentOptions' => WorkoutPlanService::EQUIPMENT,
            'flash'            => $this->pullFlash(),
        ]);
    }

    public function create(): void
    {
        $this->renderForm('create', [], []);
    }

    public function store(): void
    {
        $result = (new ExerciseLibraryService())->create($_POST);

        if ($result['success']) {
            $_SESSION['flash_success'] = $result['restored']
                ? $result['name'] . ' was removed earlier, so it has been brought back with these details.'
                : $result['name'] . ' added to the library.';
            $this->redirect(self::LIST_URL);
        }

        $this->renderForm('create', $_POST, $result['errors']);
    }

    public function edit(): void
    {
        $exercise = (new ExerciseLibraryService())->find((int) ($_GET['id'] ?? 0));

        if (!$exercise || (int) $exercise['is_active'] !== 1) {
            $_SESSION['flash_error'] = $exercise
                ? $exercise['name'] . ' has been removed. Restore it before editing.'
                : 'That exercise no longer exists.';
            $this->redirect(self::LIST_URL);
        }

        $this->renderForm('edit', $exercise, []);
    }

    public function update(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $result = (new ExerciseLibraryService())->update($id, $_POST);

        if ($result['success']) {
            $_SESSION['flash_success'] = $result['name'] . ' updated.';
            $this->redirect(self::LIST_URL);
        }

        if (isset($result['errors']['general'])) {
            $_SESSION['flash_error'] = $result['errors']['general'];
            $this->redirect(self::LIST_URL);
        }

        $exercise = (new ExerciseLibraryService())->find($id) ?? [];
        $this->renderForm('edit', ['id' => $id, 'plan_count' => $exercise['plan_count'] ?? 0] + $_POST, $result['errors']);
    }

    public function remove(): void
    {
        try {
            $name = (new ExerciseLibraryService())->remove((int) ($_POST['id'] ?? 0));
            $_SESSION['flash_success'] = $name . ' removed from the library. Find it under Removed to bring it back.';
        } catch (InvalidArgumentException $e) {
            $_SESSION['flash_error'] = $e->getMessage();
        }

        $this->redirect(self::LIST_URL);
    }

    public function restore(): void
    {
        try {
            $name = (new ExerciseLibraryService())->restore((int) ($_POST['id'] ?? 0));
            $_SESSION['flash_success'] = $name . ' is back in the library.';
        } catch (InvalidArgumentException $e) {
            $_SESSION['flash_error'] = $e->getMessage();
        }

        $this->redirect(self::LIST_URL . '?view=removed');
    }

    private function renderForm(string $mode, array $old, array $errors): void
    {
        $this->render('daily_plan_module/exercise_library/' . $mode, 'staff-layout', [
            'pageTitle'        => $mode === 'edit' ? 'Edit Exercise' : 'Add Exercise',
            'old'              => $old,
            'errors'           => $errors,
            'muscleOptions'    => WorkoutPlanService::MUSCLE_GROUPS,
            'equipmentOptions' => WorkoutPlanService::EQUIPMENT,
        ]);
    }

    private function pullFlash(): ?array
    {
        foreach (['success', 'error'] as $type) {
            if (isset($_SESSION['flash_' . $type])) {
                $message = $_SESSION['flash_' . $type];
                unset($_SESSION['flash_' . $type]);
                return ['type' => $type, 'message' => $message];
            }
        }
        return null;
    }
}
