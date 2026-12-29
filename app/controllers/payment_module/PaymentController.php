<?php

class PaymentController extends Controller
{
    public function showPaymentListScreen(): void
    {
        $model = new Payment();

        $rows = (int) ($_GET['rows'] ?? 10);
        if (!in_array($rows, [10, 16, 25], true)) {
            $rows = 10;
        }

        $total = $model->countAllPayments();
        $totalPages = max(1, (int) ceil($total / $rows));
        $page = max(1, min((int) ($_GET['page'] ?? 1), $totalPages));

        $data = [
            'payments'   => $model->getAllPayments($rows, ($page - 1) * $rows),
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
