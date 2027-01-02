<?php

/**
 * Gym equipment and the facility map.
 *   /portal/equipment               list, search, filter, delete
 *   /portal/equipment/create        add an item
 *   /portal/equipment/edit?id=1     edit an item
 *   /portal/facility-map            every zone, open or closed, with its equipment status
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
        $map = (new FacilityZoneService())->map();

        $this->render('equipment_module/facility_map/index', 'staff-layout', [
            'pageTitle' => 'Facility Map',
            'zones'     => $map['zones'],
            'summary'   => $map['summary'],
            // Cards link to the zone's equipment only for staff who can open that page
            'canManage' => Gate::allows('manage_equipment'),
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
