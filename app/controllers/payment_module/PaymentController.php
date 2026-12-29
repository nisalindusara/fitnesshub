<?php

class PaymentController extends Controller
{
    public function showPaymentListScreen(): void
    {
        $model = new Payment();

        $filters = [];
        foreach (['method', 'status', 'recorded_by', 'from', 'to', 'search'] as $key) {
            $value = $_GET[$key] ?? '';
            $filters[$key] = is_string($value) ? trim($value) : '';
        }

        $rows = (int) ($_GET['rows'] ?? 10);
        if (!in_array($rows, [10, 16, 25], true)) {
            $rows = 10;
        }

        $total = $model->countAllPayments($filters);
        $totalPages = max(1, (int) ceil($total / $rows));
        $page = max(1, min((int) ($_GET['page'] ?? 1), $totalPages));

        $data = [
            'payments' => $model->getAllPayments($filters, $rows, ($page - 1) * $rows),
            'filters'  => $filters,
            'options'  => $model->getFilterOptions(),
            'rows'       => $rows,
            'total'      => $total,
            'page'       => $page,
            'totalPages' => $totalPages,
        ];

        $this->render('payment_module/payment-list', 'staff-layout', $data);
    }

    public function showAddCashPaymentScreen(): void
    {
        $this->render('payment_module/add-cash-payment', 'staff-layout');
    }

    public function showPyamentSettingScreen(): void
    {
        $this->render('payment_module/payment-setting', 'staff-layout');
    }

    public function showReviewBankTransferScreen(): void
    {
        $this->render('payment_module/review-bank-transfers', 'staff-layout');
    }
}
