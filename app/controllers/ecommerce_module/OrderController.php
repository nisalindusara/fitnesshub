<?php

class OrderController extends Controller
{

    // Permission that allows advancing and cancelling orders.
    private const PERM_UPDATE_STATUS = 'manage_orders';

    public function showOrdersScreen(): void
    {
        $orderModel = new Order();

        $data['orders'] = $orderModel->getOrderListing();

        $this->render('ecommerce_module/index', 'staff-layout', $data);
    }

    public function showOrderDetailsScreen(): void
    {
        $orderId = (int) ($_GET['id'] ?? 0);

        if ($orderId <= 0) {
            http_response_code(404);
            echo '404 - Order not found';
            return;
        }

        $orderModel = new Order();
        $order = $orderModel->findByIdWithDetails($orderId);

        if ($order === false) {
            http_response_code(404);
            echo '404 - Order not found';
            return;
        }

        $statusService = new OrderStatusService();

        $animateProgress = ($_SESSION['order_status_animate'] ?? null) === $orderId;
        unset($_SESSION['order_status_animate']);

        $data['order'] = $order;
        $data['items'] = $orderModel->getItemsByOrderId($orderId);
        $data['statusBlock'] = $statusService->buildStatusBlock(
            $order,
            $orderModel->getStatusHistory($orderId)
        );
        $data['payment'] = (new Payment())->findByOrderId($orderId);
        $data['canUpdateStatus'] = Gate::allows(self::PERM_UPDATE_STATUS);
        $data['animateProgress'] = $animateProgress;

        $this->render('ecommerce_module/show', 'staff-layout', $data);
    }

    public function showCreateOrdeForCustomerScreen(): void
    {
        $shippingModel = new ShippingMethod();
        $data['shippingMethods'] = $shippingModel->getAllActiveShippingMethods();
        $data['csrf'] = $_SESSION['order_csrf'] ??= bin2hex(random_bytes(32));
        $this->render('ecommerce_module/add-order', 'staff-layout', $data);
    }

    public function createOrderForCustomerByStaff(): void
    {
        header('Content-Type: application/json');

        // CSRF check
        $token = $_POST['csrf'] ?? null;
        if (!is_string($token) || !hash_equals($_SESSION['order_csrf'] ?? '', $token) || $token === '') {
            http_response_code(403);
            echo json_encode(['error' => 'This form has expired. Reload the page and try again.']);
            return;
        }

        try {
            $orderId = OrderService::validateAndCreateOrder();
            echo json_encode(['redirect' => '/portal/orders/view?id=' . $orderId . '&success=1']);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            http_response_code(500);
            echo json_encode(['error' => 'The order could not be saved. Please try again.']);
        } catch (InvalidArgumentException | RuntimeException $e) {
            http_response_code(422);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    public function advanceOrderToNextManualStatus(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        $orderId = (int) ($_POST['order_id'] ?? 0);
        $expectedStatus = (string) ($_POST['expected_status'] ?? '');
        $back = '/portal/orders/view?id=' . $orderId;

        try {
            (new OrderStatusService())->advanceToNextManualStatus($orderId, (int) $_SESSION['user_id'], $expectedStatus);
        } catch (InvalidArgumentException | RuntimeException $e) {
            $this->redirect($back . '&error=' . urlencode($e->getMessage()));
            return;
        }

        $_SESSION['order_status_animate'] = $orderId;
        $this->redirect($back . '&success=1');
    }

    public function cancelOrder(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        $orderId = (int) ($_POST['order_id'] ?? 0);
        $reason = (string) ($_POST['reason'] ?? '');
        $back = '/portal/orders/view?id=' . $orderId;

        try {
            (new OrderStatusService())->cancel($orderId, (int) $_SESSION['user_id'], $reason);
        } catch (InvalidArgumentException | RuntimeException $e) {
            $this->redirect($back . '&error=' . urlencode($e->getMessage()));
            return;
        }

        $this->redirect($back . '&success=1');
    }
}
