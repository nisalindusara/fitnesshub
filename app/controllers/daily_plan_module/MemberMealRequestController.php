<?php

/**
 * Member: ask an instructor for a meal plan, and change or cancel the request while it's pending.
 *   /member/membership/meal-plan/requests             my requests
 *   /member/membership/meal-plan/requests/new         send a request
 *   /member/membership/meal-plan/requests/edit?id=1   change a pending request
 */
class MemberMealRequestController extends Controller
{
    private const LIST_URL = '/member/membership/meal-plan/requests';

    public function index(): void
    {
        $requests = (new MemberMealRequestService())->listFor($this->memberId());

        $this->render('member/meal_plan_requests/index', 'member-layout', [
            'pending'  => $requests['pending'],
            'answered' => $requests['answered'],
            'flash'    => $this->pullFlash(),
        ]);
    }

    public function create(): void
    {
        $this->renderForm('create', [], []);
    }

    public function store(): void
    {
        $result = (new MemberMealRequestService())->create($this->memberId(), $_POST);

        if ($result['success']) {
            $_SESSION['flash_success'] = 'Request sent to ' . $result['instructor'] . '.';
            $this->redirect(self::LIST_URL);
        }

        $this->renderForm('create', $_POST, $result['errors']);
    }

    public function edit(): void
    {
        $request = (new MemberMealRequestService())->find($this->memberId(), (int) ($_GET['id'] ?? 0));

        if (!$request || $request['status'] !== 'pending') {
            $_SESSION['flash_error'] = $request
                ? 'This request has already been answered, so it can no longer be changed.'
                : 'That request was not found.';
            $this->redirect(self::LIST_URL);
        }

        $this->renderForm('edit', $request, []);
    }

    public function update(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $result = (new MemberMealRequestService())->update($this->memberId(), $id, $_POST);

        if ($result['success']) {
            $_SESSION['flash_success'] = 'Request to ' . $result['instructor'] . ' updated.';
            $this->redirect(self::LIST_URL);
        }

        if (isset($result['errors']['general'])) {
            $_SESSION['flash_error'] = $result['errors']['general'];
            $this->redirect(self::LIST_URL);
        }

        $this->renderForm('edit', ['id' => $id] + $_POST, $result['errors']);
    }

    public function cancel(): void
    {
        try {
            $name = (new MemberMealRequestService())->cancel($this->memberId(), (int) ($_POST['id'] ?? 0));
            $_SESSION['flash_success'] = 'Request to ' . $name . ' cancelled.';
        } catch (InvalidArgumentException $e) {
            $_SESSION['flash_error'] = $e->getMessage();
        }

        $this->redirect(self::LIST_URL);
    }

    private function renderForm(string $mode, array $old, array $errors): void
    {
        $this->render('member/meal_plan_requests/' . $mode, 'member-layout', [
            'old'         => $old,
            'errors'      => $errors,
            'instructors' => (new MemberMealRequestService())->instructors(),
            'goals'       => MemberMealRequestService::GOALS,
            'maxNotes'    => MemberMealRequestService::MAX_NOTES,
        ]);
    }

    private function memberId(): int
    {
        return (int) $_SESSION['user_id'];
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
