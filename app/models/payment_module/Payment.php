<?php

class Payment extends Model
{
    /**
     * Records a payment in payments and links it in order_payments.
     * Opens no transaction: call it inside one (Order::createOrder does), so
     * that neither row is left without the other. Errors are thrown.
     *
     * $paymentData must include: amount, method, recorded_by, verification_status, notes (optional)
     */
    public function recordPaymentForOrder(array $paymentData, int $orderId): int
    {
        $insertPayment = "INSERT INTO payments (amount, method, verification_status, recorded_by, notes)
                           VALUES (:amount, :method, :verification_status, :recorded_by, :notes)";
        $stmt = $this->db->prepare($insertPayment);
        $stmt->execute([
            ':amount'              => $paymentData['amount'],
            ':method'              => $paymentData['method'],
            ':verification_status' => $paymentData['verification_status'],
            ':recorded_by'         => $paymentData['recorded_by'],
            ':notes'               => $paymentData['notes'] ?? null,
        ]);

        $paymentId = (int) $this->db->lastInsertId();

        $insertLink = "INSERT INTO order_payments (payment_id, order_id) VALUES (:payment_id, :order_id)";
        $this->db->prepare($insertLink)->execute([
            ':payment_id' => $paymentId,
            ':order_id'   => $orderId,
        ]);

        return $paymentId;
    }

    public function recordForMembership(array $paymentData, int $orderId) {}

    public function recordForClass(array $paymentData, int $orderId) {}

    public function recordForPtSession(array $paymentData, int $orderId) {}

    /**
     * For revenue reports / dashboards — deliberately the ONLY method report
     * code should call. Unverified payments must never contribute to
     * revenue totals, since a pending_verification transfer might turn out
     * to have never actually arrived.
     */
    public function getVerifiedPayments(): array
    {
        $query = "SELECT p.*, CONCAT(u.first_name, ' ', u.last_name) AS recorded_by_name
                  FROM payments p
                  JOIN users u ON p.recorded_by = u.id
                  WHERE p.verification_status = 'verified'
                  ORDER BY p.created_at DESC";

        $stmt = $this->db->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Operational view — everything still awaiting confirmation, so staff
     * can see what needs chasing up. NOT for revenue reporting.
     */
    public function getPendingVerification(): array
    {
        $query = "SELECT p.*, CONCAT(u.first_name, ' ', u.last_name) AS recorded_by_name
                  FROM payments p
                  JOIN users u ON p.recorded_by = u.id
                  WHERE p.verification_status = 'pending_verification'
                  ORDER BY p.created_at ASC";

        $stmt = $this->db->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getFilterOptions(): array
    {
        return [
            'methods'   => $this->db->query("SELECT DISTINCT method FROM payments")->fetchAll(PDO::FETCH_COLUMN),
            'statuses'  => $this->db->query("SELECT DISTINCT verification_status FROM payments")->fetchAll(PDO::FETCH_COLUMN),
            'recorders' => $this->db->query("
                SELECT DISTINCT u.id, CONCAT(u.first_name, ' ', u.last_name) AS name
                FROM payments p
                JOIN users u ON p.recorded_by = u.id
                ORDER BY name
            ")->fetchAll(PDO::FETCH_ASSOC),
        ];
    }
    private function buildPaymentListFilters(array $filters): array
    {
        $rules = [
            'method'      => "p.method = :method",
            'status'      => "p.verification_status = :status",
            'recorded_by' => "p.recorded_by = :recorded_by",
            'from'        => "p.created_at >= :from",
            'to'          => "p.created_at < DATE_ADD(:to, INTERVAL 1 DAY)",
            'search'      => "CONCAT(c.first_name, ' ', c.last_name) LIKE :search",
        ];

        $where = [];
        $params = [];
        foreach ($rules as $key => $condition) {
            if (($filters[$key] ?? '') !== '') {
                $where[] = $condition;
                $params[":$key"] = $key === 'search' ? "%{$filters[$key]}%" : $filters[$key];
            }
        }

        return [$where ? 'WHERE ' . implode(' AND ', $where) : '', $params];
    }

    public function countAllPayments(array $filters): int
    {
        [$where, $params] = $this->buildPaymentListFilters($filters);

        $stmt = $this->db->prepare("
        SELECT COUNT(*) FROM payments p
        LEFT JOIN users c ON p.payer_id = c.id
        $where
    ");
        $stmt->execute($params);

        return (int) $stmt->fetchColumn();
    }

    public function getAllPayments(array $filters, int $limit, int $offset): array
    {
        [$where, $params] = $this->buildPaymentListFilters($filters);

        $query = "
                SELECT 
                    p.id,
                    p.amount,
                    p.method,
                    p.verification_status,
                    p.payer_id,
                    p.recorded_by,
                    p.gateway,
                    p.gateway_reference,
                    p.verified_by,
                    p.verified_at,
                    p.notes,
                    p.created_at, 
                    CONCAT(u.first_name, ' ', u.last_name) AS recorded_by_name,
                    CONCAT(c.first_name, ' ', c.last_name) AS customer_name
                FROM payments p
                LEFT JOIN users u ON p.recorded_by = u.id
                LEFT JOIN users c ON p.payer_id = c.id
                $where
                ORDER BY p.created_at DESC, p.id DESC
                LIMIT :limit OFFSET :offset
        ";

        $stmt = $this->db->prepare($query);
        foreach ($params as $name => $value) {
            $stmt->bindValue($name, $value);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findByIdWithContext(int $id): array|false
    {
        $query = "SELECT p.*,
                    op.order_id,
                    mp.membership_fee_id,
                    cp.class_fee_id,
                    ptp.pt_booking_id
                  FROM payments p
                  LEFT JOIN order_payments op ON op.payment_id = p.id
                  LEFT JOIN membership_payments mp ON mp.payment_id = p.id
                  LEFT JOIN class_payments cp ON cp.payment_id = p.id
                  LEFT JOIN pt_session_payments ptp ON ptp.payment_id = p.id
                  WHERE p.id = :id
                  LIMIT 1";

        $stmt = $this->db->prepare($query);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Verification status of the payment linked to a given order — used
     * to enforce the order-status/payment-verification link. Returns null
     * if the order has no payment recorded yet.
     */
    public function getVerificationStatusForOrder(int $orderId): ?string
    {
        $query = "SELECT p.verification_status
                  FROM payments p
                  JOIN order_payments op ON op.payment_id = p.id
                  WHERE op.order_id = :order_id
                  LIMIT 1";

        $stmt = $this->db->prepare($query);
        $stmt->execute([':order_id' => $orderId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result['verification_status'] ?? null;
    }

    /**
     * Approves a bank transfer. Only matches a payment that is still
     * pending_verification, so approving twice is harmless (returns false).
     * The caller must already have checked the payments.verify permission.
     */
    public function markVerified(int $paymentId): bool
    {
        $query = "UPDATE payments
                  SET verification_status = 'verified'
                  WHERE id = :id AND verification_status = 'pending_verification'";

        $stmt = $this->db->prepare($query);
        $stmt->execute([':id' => $paymentId]);

        return $stmt->rowCount() > 0;
    }

    /**
     * The single payment linked to an order (one payment per order), with the
     * name of the person who recorded it. Returns false if none is recorded.
     */
    public function findByOrderId(int $orderId): array|false
    {
        $query = "SELECT p.*, CONCAT(u.first_name, ' ', u.last_name) AS recorded_by_name
                  FROM payments p
                  JOIN order_payments op ON op.payment_id = p.id
                  JOIN users u ON p.recorded_by = u.id
                  WHERE op.order_id = :order_id
                  LIMIT 1";

        $stmt = $this->db->prepare($query);
        $stmt->execute([':order_id' => $orderId]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
