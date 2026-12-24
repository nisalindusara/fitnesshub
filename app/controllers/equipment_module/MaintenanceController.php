<?php

/**
 * Equipment maintenance records (service history).
 *   /portal/maintenance                     list, search, filter, delete
 *   /portal/maintenance?equipment=4         one item's history
 *   /portal/maintenance/create?equipment=4  log a service (item preselected)
 *   /portal/maintenance/edit?id=1           edit a record
 */
class MaintenanceController extends Controller
{
    private const LIST_URL = '/portal/maintenance';

    public function index(): void
    {
        $filters = [
            'search'       => trim((string) ($_GET['search'] ?? '')),
            'equipment_id' => (int) ($_GET['equipment'] ?? 0),
            'type'         => (string) ($_GET['type'] ?? ''),
        ];
        $data = (new MaintenanceService())->list($filters);

        $this->render('equipment_module/maintenance/index', 'staff-layout', [
            'pageTitle' => 'Maintenance',
            'records'   => $data['records'],
            'summary'   => $data['summary'],
            'equipment' => $data['equipment'],
            'filters'   => $filters,
            'types'     => MaintenanceRecord::TYPES,
            'flash'     => $this->pullFlash(),
        ]);
    }

    public function create(): void
    {
        $this->renderForm('create', [
            'equipment_id' => (int) ($_GET['equipment'] ?? 0),
            'service_date' => date('Y-m-d'),
        ], []);
    }

    public function store(): void
    {
        $result = (new MaintenanceService())->create($_POST);

        if ($result['success']) {
            $_SESSION['flash_success'] = 'Service logged for "' . $result['name'] . '".';
            $this->redirect(self::LIST_URL);
        }

        $this->renderForm('create', $_POST, $result['errors']);
    }

    public function edit(): void
    {
        $record = (new MaintenanceService())->find((int) ($_GET['id'] ?? 0));

        if (!$record) {
            $_SESSION['flash_error'] = 'That record no longer exists.';
            $this->redirect(self::LIST_URL);
        }

        $this->renderForm('edit', $record, []);
    }

    public function update(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $result = (new MaintenanceService())->update($id, $_POST);

        if ($result['success']) {
            $_SESSION['flash_success'] = 'Service record for "' . $result['name'] . '" updated.';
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
            $name = (new MaintenanceService())->delete((int) ($_POST['id'] ?? 0));
            $_SESSION['flash_success'] = 'Service record for "' . $name . '" deleted.';
        } catch (InvalidArgumentException $e) {
            $_SESSION['flash_error'] = $e->getMessage();
        }

        $this->redirect(self::LIST_URL);
    }

    private function renderForm(string $mode, array $old, array $errors): void
    {
        $this->render('equipment_module/maintenance/' . $mode, 'staff-layout', [
            'pageTitle' => $mode === 'edit' ? 'Edit Service Record' : 'Log Service',
            'old'       => $old,
            'errors'    => $errors,
            'equipment' => (new MaintenanceService())->equipmentOptions(),
            'types'     => MaintenanceRecord::TYPES,
            'statuses'  => Equipment::STATUSES,
            'today'     => date('Y-m-d'),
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
