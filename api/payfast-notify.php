<?php
// For Little People - Live PayFast ITN & Book Sale Order Email Notification Handler
header('Content-Type: text/plain; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit('OK');
}

$rawBody = file_get_contents('php://input');
$parsed = json_decode($rawBody, true);
if (!is_array($parsed)) {
    parse_str($rawBody, $parsed);
}
if (!is_array($parsed) || empty($parsed)) {
    $parsed = $_POST;
}

$ordersFile = dirname(__DIR__) . '/orders.json';
$existing = [];
if (file_exists($ordersFile)) {
    $decoded = json_decode(file_get_contents($ordersFile), true);
    if (is_array($decoded)) {
        // Filter out any legacy test/sandbox/demo entries if present
        foreach ($decoded as $entry) {
            $entryStatus = strtoupper((string)($entry['payment_status'] ?? ''));
            $entryOrder = (string)($entry['orderNumber'] ?? $entry['m_payment_id'] ?? '');
            if (
                !empty($entry['testMode']) ||
                strpos($entryStatus, 'SANDBOX') !== false ||
                strpos($entryStatus, 'NIL') !== false ||
                strpos($entryOrder, 'TEST') !== false ||
                ($entry['merchant_id'] ?? '') === '10000100'
            ) {
                continue;
            }
            $existing[] = $entry;
        }
    }
}

$record = array_merge(['receivedAt' => gmdate('c')], is_array($parsed) ? $parsed : []);

// Ignore any non-live / legacy test requests
$status = strtoupper(trim((string)($record['payment_status'] ?? '')));
$orderId = trim((string)($record['m_payment_id'] ?? $record['orderNumber'] ?? ('FLP-' . date('Ymd-His'))));
if (
    !empty($record['testMode']) ||
    strpos($status, 'SANDBOX') !== false ||
    strpos($status, 'NIL') !== false ||
    strpos($orderId, 'TEST') !== false ||
    ($record['merchant_id'] ?? '') === '10000100'
) {
    http_response_code(200);
    exit('OK');
}

// Look up matching initiated order from orders.json to enrich PayFast ITN data with full item breakdown & customer phone
$savedOrder = null;
foreach ($existing as $prev) {
    $prevId = trim((string)($prev['orderNumber'] ?? $prev['m_payment_id'] ?? ''));
    if ($prevId !== '' && $prevId === $orderId && !empty($prev['customer'])) {
        $savedOrder = $prev;
        break;
    }
}

array_unshift($existing, $record);
@file_put_contents($ordersFile, json_encode($existing, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

// Determine if this is a completed live book sale (PayFast ITN COMPLETE or verified client return)
$isCompletedSale = (
    $status === 'COMPLETE' ||
    strpos($status, 'COMPLETE') !== false ||
    !empty($record['sendSaleEmail'])
);

if ($isCompletedSale) {
    $pfPaymentId = trim((string)($record['pf_payment_id'] ?? ''));
    $rawAmount = $record['amount_gross'] ?? $record['amount'] ?? $record['total'] ?? ($savedOrder['total'] ?? '0.00');
    $numericAmount = (float)preg_replace('/[^0-9.]/', '', (string)$rawAmount);

    // Block unauthentic / R0.00 / fallback FLP-ORDER notifications and mismatched merchant IDs
    if ($orderId === 'FLP-ORDER' || $numericAmount <= 0) {
        http_response_code(200);
        exit('OK');
    }
    if (!empty($record['merchant_id']) && trim((string)$record['merchant_id']) !== '12912789') {
        http_response_code(200);
        exit('OK');
    }

    $amount = number_format($numericAmount, 2, '.', '');

    // Extract customer details from record or savedLIVE_INITIATED order
    $custName = trim(($record['name_first'] ?? '') . ' ' . ($record['name_last'] ?? ''));
    if ($custName === '' && !empty($record['customer']['name'])) {
        $custName = trim((string)$record['customer']['name']);
    }
    if ($custName === '' && !empty($savedOrder['customer']['name'])) {
        $custName = trim((string)$savedOrder['customer']['name']);
    }
    if ($custName === '') {
        $custName = 'Customer';
    }

    $custEmail = (!empty($record['custom_str3']) ? trim((string)$record['custom_str3']) : null)
        ?? (!empty($record['customer']['email']) ? trim((string)$record['customer']['email']) : null)
        ?? (!empty($savedOrder['customer']['email']) ? trim((string)$savedOrder['customer']['email']) : null)
        ?? (!empty($record['email_address']) ? trim((string)$record['email_address']) : 'N/A');

    $custPhone = (!empty($record['custom_str4']) ? trim((string)$record['custom_str4']) : null)
        ?? (!empty($record['cell_number']) ? trim((string)$record['cell_number']) : null)
        ?? (!empty($record['customer']['phone']) ? trim((string)$record['customer']['phone']) : null)
        ?? (!empty($savedOrder['customer']['phone']) ? trim((string)$savedOrder['customer']['phone']) : 'N/A');

    $custAddress = (!empty($record['custom_str1']) ? trim((string)$record['custom_str1']) : null)
        ?? (!empty($record['customer']['address']) ? trim((string)$record['customer']['address']) : null)
        ?? (!empty($savedOrder['customer']['address']) ? trim((string)$savedOrder['customer']['address']) : 'N/A');

    $custNotes = (!empty($record['custom_str2']) ? trim((string)$record['custom_str2']) : null)
        ?? (!empty($record['customer']['notes']) ? trim((string)$record['customer']['notes']) : null)
        ?? (!empty($savedOrder['customer']['notes']) ? trim((string)$savedOrder['customer']['notes']) : '');

    // Extract itemized books list, subtotal, and courier delivery fee
    $itemsSource = !empty($record['items']) && is_array($record['items'])
        ? $record['items']
        : (!empty($savedOrder['items']) && is_array($savedOrder['items']) ? $savedOrder['items'] : []);

    $itemLines = [];
    if (!empty($itemsSource)) {
        foreach ($itemsSource as $item) {
            $title = trim((string)($item['title'] ?? 'Book'));
            $qty = max(1, (int)($item['qty'] ?? 1));
            $unitPrice = (float)($item['price'] ?? 0);
            $lineTotal = number_format($unitPrice * $qty, 2, '.', '');
            $unitFormatted = number_format($unitPrice, 2, '.', '');
            $itemLines[] = "  - {$title} (Qty: {$qty} @ R {$unitFormatted}) = R {$lineTotal}";
        }
    }

    $itemsSummary = trim((string)($record['item_description'] ?? $record['item_name'] ?? ''));
    if (empty($itemLines) && $itemsSummary !== '') {
        $itemLines[] = "  - {$itemsSummary}";
    }

    $subtotal = $record['subtotal'] ?? ($savedOrder['subtotal'] ?? null);
    $shipping = $record['shipping'] ?? ($savedOrder['shipping'] ?? null);
    $orderDate = $record['date'] ?? ($savedOrder['date'] ?? gmdate('d F Y'));

    // Deduplicate email sends per order ID so PayFast ITN + client return do not double-email
    $sentLogFile = dirname(__DIR__) . '/notified_orders.json';
    $notifiedOrders = [];
    if (file_exists($sentLogFile)) {
        $decodedSent = json_decode(file_get_contents($sentLogFile), true);
        if (is_array($decodedSent)) {
            $notifiedOrders = $decodedSent;
        }
    }

    if (!in_array($orderId, $notifiedOrders, true)) {
        $notifiedOrders[] = $orderId;
        @file_put_contents($sentLogFile, json_encode($notifiedOrders, JSON_PRETTY_PRINT));

        $to = 'admin@forlittlepeople.co.za';
        $cc = 'tsoanelomodise@gmail.com, tricia.modise@gmail.com';
        $subject = "New Book Sale Order #{$orderId} - For Little People (R {$amount})";

        $message = "A new live book order has been paid on For Little People (https://forlittlepeople.co.za).\r\n\r\n"
            . "==================================================\r\n"
            . "LIVE ORDER & PAYMENT DETAILS\r\n"
            . "==================================================\r\n"
            . "Order Number   : {$orderId}\r\n"
            . ($pfPaymentId !== '' ? "PayFast Ref ID : {$pfPaymentId}\r\n" : "")
            . "Payment Status : PAID (LIVE PAYFAST)\r\n"
            . "Order Date     : {$orderDate}\r\n"
            . "Timestamp (SA) : " . gmdate('Y-m-d H:i:s', time() + 7200) . " SAST\r\n\r\n"
            . "==================================================\r\n"
            . "BOOKS ORDERED\r\n"
            . "==================================================\r\n"
            . implode("\r\n", $itemLines) . "\r\n\r\n"
            . ($subtotal !== null ? "Books Subtotal : R " . number_format((float)$subtotal, 2, '.', '') . " (VAT Incl.)\r\n" : "")
            . ($shipping !== null ? "Courier Fee    : R " . number_format((float)$shipping, 2, '.', '') . " (VAT Incl.)\r\n" : "")
            . "Total Paid     : R {$amount} (VAT Incl.)\r\n\r\n"
            . "==================================================\r\n"
            . "CUSTOMER & COURIER DELIVERY DETAILS\r\n"
            . "==================================================\r\n"
            . "Customer Name  : {$custName}\r\n"
            . "Email Address  : {$custEmail}\r\n"
            . "Phone Number   : {$custPhone}\r\n"
            . "Delivery Addr  : {$custAddress}\r\n"
            . "Delivery Notes : " . ($custNotes !== '' ? $custNotes : 'None') . "\r\n"
            . "==================================================\r\n";

        $headers = [
            'From: For Little People Orders <no-reply@forlittlepeople.co.za>',
            'Reply-To: ' . ($custEmail !== 'N/A' ? $custEmail : 'admin@forlittlepeople.co.za'),
            'Cc: ' . $cc,
            'Content-Type: text/plain; charset=UTF-8',
            'X-Mailer: PHP/' . phpversion()
        ];

        @mail($to, $subject, $message, implode("\r\n", $headers));
    }
}

http_response_code(200);
echo "OK";
