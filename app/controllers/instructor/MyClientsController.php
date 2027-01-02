<?php

class MyClientsController extends Controller
{
    private const PER_PAGE = 10;

    public function showMyClientsScreen(): void
    {
        $service = new ClientRosterService();
        $roster = $service->buildRoster((int) $_SESSION['user_id']);

        [$search, $filter, $sort] = $this->listParams();
        $list = $service->query($roster, $search, $filter, $sort);

        $pages = max(1, (int) ceil(count($list) / self::PER_PAGE));
        $page = min($pages, max(1, (int) ($_GET['page'] ?? 1)));

        $this->render('instructor/my-clients', 'staff-layout', [
            'pageTitle'    => 'My Clients',
            'stats'        => $service->stats($roster),
            'filterCounts' => $service->filterCounts($roster),
            'clients'      => array_slice($list, ($page - 1) * self::PER_PAGE, self::PER_PAGE),
            'matchCount'   => count($list),
            'totalClients' => count($roster),
            'search'       => $search,
            'filter'       => $filter,
            'sort'         => $sort,
            'page'         => $page,
            'pages'        => $pages,
            'flash'        => $this->flash(),
        ]);
    }

    /** CSV of the list as currently searched / filtered / sorted. */
    public function exportClients(): void
    {
        $service = new ClientRosterService();
        [$search, $filter, $sort] = $this->listParams();
        $list = $service->query($service->buildRoster((int) $_SESSION['user_id']), $search, $filter, $sort);

        $statusLabels = ['active' => 'Active', 'needs_review' => 'Needs review', 'paused' => 'Paused', 'new' => 'New'];

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="my-clients-' . date('Y-m-d') . '.csv"');

        $out = fopen('php://output', 'w');
        fputcsv($out, ['Name', 'Email', 'Type', 'Program', 'Program status', 'Adherence (%)', 'Next session', 'Status']);
        foreach ($list as $client) {
            fputcsv($out, [
                $client['name'],
                $client['email'],
                $client['type_label'],
                $client['program'],
                $client['program_meta'],
                $client['adherence'] ?? '',
                $client['next_session'] . ' (' . $client['next_session_meta'] . ')',
                $statusLabels[$client['status']],
            ]);
        }
        fclose($out);
    }

    /** JSON search for the Add client dialog. */
    public function searchMembers(): void
    {
        $results = (new ClientRosterService())->searchAssignableMembers((int) $_SESSION['user_id'], (string) ($_GET['q'] ?? ''));

        header('Content-Type: application/json');
        echo json_encode(array_map(fn($row) => [
            'id'    => (int) $row['id'],
            'name'  => trim($row['first_name'] . ' ' . $row['last_name']),
            'email' => $row['email'],
        ], $results));
    }

    /** Add client → the new client has no plan yet, so go straight to creating one. */
    public function addClient(): void
    {
        $memberId = (int) ($_POST['member_id'] ?? 0);

        try {
            (new ClientRosterService())->addClient((int) $_SESSION['user_id'], $memberId, (string) ($_POST['client_type'] ?? ''));
        } catch (InvalidArgumentException $e) {
            $this->redirect('/portal/clients?error=' . urlencode($e->getMessage()));
        }

        $this->redirect('/portal/clients/workout-plan?member=' . $memberId . '&added=1');
    }

    // ---------- Manage a client (the Manage dialog on each row) ----------

    public function pauseClient(): void
    {
        $this->changeClient('paused', fn($service, $instructorId, $memberId) => $service->pause($instructorId, $memberId));
    }

    public function resumeClient(): void
    {
        $this->changeClient('resumed', fn($service, $instructorId, $memberId) => $service->resume($instructorId, $memberId));
    }

    public function flagClient(): void
    {
        $this->changeClient('flagged', fn($service, $instructorId, $memberId) => $service->flag(
            $instructorId,
            $memberId,
            (string) ($_POST['flag_title'] ?? ''),
            (string) ($_POST['flag_note'] ?? '')
        ));
    }

    public function unflagClient(): void
    {
        $this->changeClient('unflagged', fn($service, $instructorId, $memberId) => $service->clearFlag($instructorId, $memberId));
    }

    public function removeClient(): void
    {
        $this->changeClient('removed', fn($service, $instructorId, $memberId) => $service->remove($instructorId, $memberId));
    }

    /** Runs one change, then goes back to My Clients with a message. */
    private function changeClient(string $done, callable $change): void
    {
        try {
            $name = $change(new ClientRosterService(), (int) $_SESSION['user_id'], (int) ($_POST['member_id'] ?? 0));
        } catch (InvalidArgumentException $e) {
            $this->redirect('/portal/clients?error=' . urlencode($e->getMessage()));
        }

        $this->redirect('/portal/clients?done=' . $done . '&who=' . urlencode($name));
    }

    // ------------------------------------------------------------------

    private function listParams(): array
    {
        $filter = (string) ($_GET['filter'] ?? 'all');
        $sort = (string) ($_GET['sort'] ?? 'next');

        return [
            trim((string) ($_GET['q'] ?? '')),
            array_key_exists($filter, ClientRosterService::FILTERS) ? $filter : 'all',
            array_key_exists($sort, ClientRosterService::SORTS) ? $sort : 'next',
        ];
    }

    private function flash(): ?array
    {
        if (isset($_GET['error'])) {
            return ['type' => 'error', 'message' => (string) $_GET['error']];
        }
        if (isset($_GET['deleted'])) {
            return ['type' => 'success', 'message' => 'Workout plan deleted. The client can no longer see it.'];
        }

        $who = (string) ($_GET['who'] ?? 'Client');
        $message = match ($_GET['done'] ?? null) {
            'paused'    => "$who is paused. Their plan is kept; resume them any time.",
            'resumed'   => "$who is active again.",
            'flagged'   => "Flag saved for $who.",
            'unflagged' => "Flag cleared for $who.",
            'removed'   => "$who is no longer one of your clients. Their workout plan has been kept.",
            default     => null,
        };
        return $message ? ['type' => 'success', 'message' => $message] : null;
    }
}
