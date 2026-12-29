<?php $pageStyles = ['staff/payment_module/payment-list']; ?>

<div id="staff-payments-container">

    <div class="page-header">
        <span class="page-title">Payments</span>
    </div>

    <div class="content-body">

        <div class="toolbar">
            <div class="toolbar-actions">
                <button id="payments-record-btn" onclick="window.location.href='/portal/payments/record'">+ Record Payment</button>
                <button id="payments-filter-btn">&#9707; Filter</button>
                <button id="payments-sort-btn">&#8645; Sort</button>
            </div>
            <div class="search-box">
                <span>&#128269;</span>
                <input type="text" placeholder="Search payments...">
            </div>
        </div>

        <div class="card">
            <!-- translates the status stored in the database into the CSS class that colours the badge -->
            <?php
            $statusClasses = [
                'pending'  => 'status-payment-pending',
                'verified' => 'status-completed',
            ];
            ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Payment ID</th>
                        <th>Date Time</th>
                        <th>Customer Name</th>
                        <th>Reason</th>
                        <th>Amount</th>
                        <th>Method</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($payments)): ?>
                        <tr>
                            <td colspan="7">No payments found.</td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($payments as $payment): ?>
                        <?php $status = $payment['verification_status'] ?? ''; ?>
                        <tr>
                            <td>#<?= htmlspecialchars($payment['id']) ?></td>
                            <td>&#128337; <?= date('M j, Y g:i A', strtotime($payment['created_at'])) ?></td>
                            <td>
                                <div class="payments-customer">
                                    <span><?= htmlspecialchars($payment['customer_name'] ?? 'Unknown') ?></span>
                                </div>
                            </td>
                            <td>&mdash;</td>
                            <td>Rs. <?= number_format((float) $payment['amount'], 2) ?></td>
                            <td><?= htmlspecialchars(ucwords(str_replace('_', ' ', $payment['method'] ?? ''))) ?></td>
                            <td>
                                <span class="status-badge <?= $statusClasses[$status] ?? 'status-payment-progress' ?>">
                                    <span class="status-dot"></span><?= htmlspecialchars(ucwords(str_replace('_', ' ', $status))) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <form method="get" id="payments-footer">
            <span id="payments-footer-showing">
                Showing <?= $total ? ($page - 1) * $rows + 1 : 0 ?> to <?= min($page * $rows, $total) ?> of <?= $total ?> payments
            </span>
            <div id="payments-footer-rows">
                <span>Rows</span>
                <select id="payments-rows-select" name="rows" onchange="this.form.submit()">
                    <?php foreach ([10, 16, 25] as $option): ?>
                        <option <?= $option === $rows ? 'selected' : '' ?>><?= $option ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div id="payments-pagination">
                <button id="payments-prev-btn" name="page" value="<?= $page - 1 ?>" <?= $page <= 1 ? 'disabled' : '' ?>>Previous</button>

                <?php $last = 0; ?>
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <?php if ($i === 1 || $i === $totalPages || abs($i - $page) <= 1): ?>
                        <?php if ($i - $last > 1): ?><span id="payments-page-dots">...</span><?php endif; ?>
                        <button id="page-<?= $i ?>" class="page-btn <?= $i === $page ? 'page-btn-active' : '' ?>" name="page" value="<?= $i ?>"><?= $i ?></button>
                        <?php $last = $i; ?>
                    <?php endif; ?>
                <?php endfor; ?>

                <button id="payments-next-btn" name="page" value="<?= $page + 1 ?>" <?= $page >= $totalPages ? 'disabled' : '' ?>>Next</button>
            </div>
        </form>

    </div>
</div>