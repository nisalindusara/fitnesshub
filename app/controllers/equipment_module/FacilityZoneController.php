<?php

/**
 * Facility zones: the areas of the gym (cardio zone, free weights, studios).
 *   /portal/facility-zones               list, search, delete
 *   /portal/facility-zones/create        add a zone
 *   /portal/facility-zones/edit?id=1     edit a zone
 */
class FacilityZoneController extends Controller
{
    private const LIST_URL = '/portal/facility-zones';

    private FacilityZoneService $service;

    public function __construct()
    {
        $this->service = new FacilityZoneService();
    }

    public function index(): void
    {
        $search = trim((string) ($_GET['search'] ?? ''));
        $status = (string) ($_GET['status'] ?? '');
        $data = $this->service->list($search, $status);

        $this->render('equipment_module/facility_zones/index', 'staff-layout', [
            'pageTitle'    => 'Facility Zones',
            'zones'        => $data['zones'],
            'summary'      => $data['summary'],
            'search'       => $search,
            'statusFilter' => in_array($status, FacilityZone::STATUSES, true) ? $status : '',
            'flash'        => $this->pullFlash(),
        ]);
    }

    public function create(): void
    {
        $this->renderForm('create', ['status' => 'open'], []);
    }

    public function store(): void
    {
        $result = $this->service->create($_POST);

        if ($result['success']) {
            $_SESSION['flash_success'] = 'Zone "' . $result['name'] . '" added.';
            $this->redirect(self::LIST_URL);
        }

        $this->renderForm('create', $_POST, $result['errors']);
    }

    public function edit(): void
    {
        $zone = $this->service->find((int) ($_GET['id'] ?? 0));

        if (!$zone) {
            $_SESSION['flash_error'] = 'That zone no longer exists.';
            $this->redirect(self::LIST_URL);
        }

        $this->renderForm('edit', $zone, []);
    }

    public function update(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $result = $this->service->update($id, $_POST);

        if ($result['success']) {
            $_SESSION['flash_success'] = 'Zone "' . $result['name'] . '" updated.';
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
            $name = $this->service->delete((int) ($_POST['id'] ?? 0));
            $_SESSION['flash_success'] = 'Zone "' . $name . '" deleted.';
        } catch (InvalidArgumentException $e) {
            $_SESSION['flash_error'] = $e->getMessage();
        }

        $this->redirect(self::LIST_URL);
    }

    private function renderForm(string $mode, array $old, array $errors): void
    {
        $this->render('equipment_module/facility_zones/' . $mode, 'staff-layout', [
            'pageTitle'   => $mode === 'edit' ? 'Edit Zone' : 'Add Zone',
            'old'         => $old,
            'errors'      => $errors,
            'maxCapacity' => FacilityZoneService::MAX_CAPACITY,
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
