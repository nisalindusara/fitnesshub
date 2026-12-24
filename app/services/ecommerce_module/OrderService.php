<?php

class OrderService
{
    // BR: Customer details are required, either member or guest
    public static function extractCustomerDetails(array $post): array
    {
        $customerType = $post['customer_type'] ?? '';

        if (!in_array($customerType, ['member', 'guest'], true)) {
            throw new InvalidArgumentException('Invalid customer type.');
        }

        if ($customerType === 'member') {
            $memberId = (int) ($post['member_id'] ?? 0);

            if ($memberId <= 0) {
                throw new InvalidArgumentException('A member must be selected.');
            }

            return ['member_id' => $memberId, 'guest_name' => null, 'guest_phone' => null];
        }

        $guestName = trim($post['guest_name'] ?? '');
        $guestPhone = trim($post['guest_phone'] ?? '');

        if ($guestName === '' || $guestPhone === '') {
            throw new InvalidArgumentException('Guest name and phone are required.');
        }

        return ['member_id' => null, 'guest_name' => $guestName, 'guest_phone' => $guestPhone];
    }

    // BR: At least one item, each with a valid product and quantity
    public static function extractProductVariantDetails(array $post): array
    {
        $items = json_decode($post['items_json'] ?? '[]', true);
        if (!is_array($items) || empty($items)) {
            throw new InvalidArgumentException('At least one item is required.');
        }

        $productVariantModel = new ProductVariant();
        $subtotal = 0.00;
        foreach ($items as $item) {
            $quantity = (int) ($item['quantity'] ?? 0);
            $productVariant = $productVariantModel->findProductVariantById((int) ($item['variant_id'] ?? 0));
            if ($productVariant === false) {
                throw new InvalidArgumentException('Invalid product');
            }
            if ($quantity <= 0) {
                throw new InvalidArgumentException('Invalid quantity.');
            }
            $subtotal += $productVariant['price'] * $quantity;
        }

        return ['items' => $items, 'subtotal' => $subtotal];
    }

    // BR: Shipping method is required
    // Delivery address is required if the shipping method requires it
    public static function extractShippingMethodAndDeliveryDetails(array $post): array
    {
        $shippingMethodId = (int) ($post['shipping_method_id'] ?? 0);
        $shippingMethod = (new ShippingMethod())->findActiveShippingMethodById($shippingMethodId);
        if ($shippingMethod === false) {
            throw new InvalidArgumentException('Invalid shipping method.');
        }

        $address = $shippingMethod['requires_address'] ? trim($post['delivery_address'] ?? '') : '';
        $address = str_replace("\r\n", "\n", $address);
        if ($shippingMethod['requires_address'] && $address === '') {
            throw new InvalidArgumentException('Delivery address is required.');
        }
        if (mb_strlen($address) > 150) {
            throw new InvalidArgumentException('Delivery address is too long.');
        }

        return ['shipping_method' => $shippingMethod, 'delivery_address' => $address];
    }

    // BR: Valid payment method, and the payment must be confirmed
    // Cash and card are always verified; the others need the checkbox
    public static function extractPaymentDetails(array $post): array
    {
        $paymentMethod = $post['payment_method'] ?? '';
        if (!in_array($paymentMethod, ['cash', 'card', 'bank_transfer', 'other'], true)) {
            throw new InvalidArgumentException('Invalid payment method.');
        }

        $verificationStatus = PaymentVerificationService::determineStatus($paymentMethod, !empty($post['payment_confirmed']));
        if ($verificationStatus !== 'verified') {
            throw new InvalidArgumentException('Payment not confirmed.');
        }

        return ['payment_method' => $paymentMethod, 'verification_status' => $verificationStatus];
    }

    // BR: Status is required
    // BR: A delivery order can't be completed straight away
    public static function extractOrderStatusDetails(array $post, int $requiresAddress): string
    {
        $requestedStatus = $post['status'] ?? '';
        if (!in_array($requestedStatus, ['pending', 'completed'], true)) {
            throw new InvalidArgumentException('Invalid order status.');
        }

        // checking if it is a delivery order and if the status is 'completed'
        if ($requestedStatus === 'completed' && $requiresAddress) {
            throw new InvalidArgumentException('Cannot complete order.');
        }

        return $requestedStatus;
    }

    public static function validateAndCreateOrder(): int
    {
        $customer = self::extractCustomerDetails($_POST);

        $productVariants = self::extractProductVariantDetails($_POST);

        $payment = self::extractPaymentDetails($_POST);
        $paymentMethod = $payment['payment_method'];
        $verificationStatus = $payment['verification_status'];

        $delivery = self::extractShippingMethodAndDeliveryDetails($_POST);
        $shippingMethod = $delivery['shipping_method'];
        $address = $delivery['delivery_address'];

        $requestedStatus = self::extractOrderStatusDetails($_POST, $shippingMethod['requires_address']);

        $shippingCost = (float) $shippingMethod['base_cost'];
        $totalAmount = $productVariants['subtotal'] + $shippingCost;

        $orderData = [
            'member_id'              => $customer['member_id'],
            'guest_name'             => $customer['guest_name'],
            'guest_phone'            => $customer['guest_phone'],
            'placed_by'              => $_SESSION['user_id'],
            'shipping_method_id'     => $shippingMethod['id'],
            'shipping_cost'          => $shippingCost,
            'delivery_address_line1' => $address ?: null,
            'subtotal'               => $productVariants['subtotal'],
            'discount_amount'        => 0.00,
            'tax_amount'             => 0.00,
            'total_amount'           => $totalAmount,
            'notes'                  => trim($_POST['notes'] ?? '') ?: null,
            'status'                 => $requestedStatus,
        ];

        return (new Order())->createOrder($orderData, $productVariants['items'], [
            'amount'              => $totalAmount,
            'method'              => $paymentMethod,
            'verification_status' => $verificationStatus,
            'recorded_by'         => $_SESSION['user_id'],
        ]);
    }
}
