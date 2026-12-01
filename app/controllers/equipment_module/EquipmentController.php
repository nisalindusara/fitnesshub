<?php

/**
 * Gym equipment (real data) and the facility map (still sample data).
 *   /portal/equipment               list, search, filter, delete
 *   /portal/equipment/create        add an item
 *   /portal/equipment/edit?id=1     edit an item
 *   /portal/facility-map            how busy each zone is (sample data)
 */
class EquipmentController extends Controller
{
    private const LIST_URL = '/portal/equipment';

    public function index(): void
    {
        $filters = [
            'search'   => trim((string) ($_GET['search'] ?? '')),
            'zone_id'  => (int) ($_GET['zone'] ?? 0),
            'category' => (string) ($_GET['category'] ?? ''),
            'status'   => (string) ($_GET['status'] ?? ''),
        ];
        $data = (new EquipmentService())->list($filters);

        $this->render('equipment_module/equipment/index', 'staff-layout', [
            'pageTitle'  => 'Equipment',
            'items'      => $data['items'],
            'summary'    => $data['summary'],
            'zones'      => $data['zones'],
            'filters'    => $filters,
            'categories' => Equipment::CATEGORIES,
            'statuses'   => Equipment::STATUSES,
            'flash'      => $this->pullFlash(),
        ]);
    }

    public function create(): void
    {
        // ?zone=3 preselects a zone
        $this->renderForm('create', ['status' => 'working', 'zone_id' => (int) ($_GET['zone'] ?? 0)], []);
    }

    public function store(): void
    {
        $result = (new EquipmentService())->create($_POST);

        if ($result['success']) {
            $_SESSION['flash_success'] = '"' . $result['name'] . '" added.';
            $this->redirect(self::LIST_URL);
        }

        $this->renderForm('create', $_POST, $result['errors']);
    }

    public function edit(): void
    {
        $item = (new EquipmentService())->find((int) ($_GET['id'] ?? 0));

        if (!$item) {
            $_SESSION['flash_error'] = 'That item no longer exists.';
            $this->redirect(self::LIST_URL);
        }

        $this->renderForm('edit', $item, []);
    }

    public function update(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $result = (new EquipmentService())->update($id, $_POST);

        if ($result['success']) {
            $_SESSION['flash_success'] = '"' . $result['name'] . '" updated.';
            $this->redirect(self::LIST_URL);
        }

        if (isset($result['errors']['general'])) {
            $_SESSION['flash_error'] = $result['errors']['general'];
            $this->redirect(self::LIST_URL);
        }

        $this->renderForm('edit', ['id' => $id] + $_POST, $result['errors']);
    }

    public function delete(): void
    {
        try {
            $name = (new EquipmentService())->delete((int) ($_POST['id'] ?? 0));
            $_SESSION['flash_success'] = '"' . $name . '" deleted.';
        } catch (InvalidArgumentException $e) {
            $_SESSION['flash_error'] = $e->getMessage();
        }

        $this->redirect(self::LIST_URL);
    }

    public function showFacilityMapScreen(): void
    {
        $zones = [
            ['Cardio zone', 'Ground floor, east', '22 / 30', 'busy'],
            ['Free weights', 'Ground floor, west', '14 / 25', 'normal'],
            ['Machines', 'First floor', '6 / 20', 'quiet'],
            ['Studio A', 'First floor', 'Strength Foundations, 12 / 20', 'class running'],
            ['Studio C', 'First floor', 'Empty until 5:00 PM', 'quiet'],
        ];

        $tones = ['busy' => 'warning', 'normal' => 'neutral', 'quiet' => 'success', 'class running' => 'neutral'];

        $this->render('staff/preview-screen', 'staff-layout', [
            'pageTitle' => 'Facility Map',
            'subtitle'  => 'How busy each zone of the gym is right now.',
            'actions'   => [
                ['label' => 'Equipment', 'href' => '/portal/equipment', 'permission' => 'manage_equipment'],
            ],
            'stats' => [
                ['label' => 'People in the gym', 'value' => 54, 'meta' => 'Checked in right now'],
                ['label' => 'Busiest zone', 'value' => 'Cardio', 'meta' => '73% full'],
                ['label' => 'Classes running', 'value' => 1, 'meta' => 'Studio A'],
            ],
            'table' => [
                'columns' => ['Zone', 'Location', 'In use', 'Right now'],
                'rows'    => array_map(fn($z) => [
                    ['text' => $z[0]],
                    $z[1],
                    $z[2],
                    ['tag' => ucfirst($z[3]), 'tone' => $tones[$z[3]]],
                ], $zones),
            ],
        ]);
    }

    private function renderForm(string $mode, array $old, array $errors): void
    {
        $this->render('equipment_module/equipment/' . $mode, 'staff-layout', [
            'pageTitle'  => $mode === 'edit' ? 'Edit Equipment' : 'Add Equipment',
            'old'        => $old,
            'errors'     => $errors,
            'zones'      => (new EquipmentService())->zones(),
            'categories' => Equipment::CATEGORIES,
            'statuses'   => Equipment::STATUSES,
            'today'      => date('Y-m-d'),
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
