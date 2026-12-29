
<?php
session_start();

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/esewa.php';

function paymentError($message) {
    http_response_code(400);
    exit(htmlspecialchars($message));
}

// Receive eSewa response
$rawData = str_replace(' ', '+', $_GET['data'] ?? '');

if ($rawData === '') {
    paymentError("Payment response was not received.");
}

$decodedData = base64_decode($rawData, true);

if ($decodedData === false) {
    paymentError("Invalid payment response.");
}

$payload = json_decode($decodedData, true);

if (!is_array($payload)) {
    paymentError("Invalid payment response data.");
}

// Check required response fields
$requiredFields = [
    'status',
    'total_amount',
    'transaction_uuid',
    'product_code',
    'signed_field_names',
    'signature'
];

foreach ($requiredFields as $field) {
    if (!isset($payload[$field])) {
        paymentError("Payment response is incomplete.");
    }
}

// Verify response signature
$signedFields = explode(',', $payload['signed_field_names']);

$mustBeSigned = [
    'status',
    'total_amount',
    'transaction_uuid',
    'product_code'
];

foreach ($mustBeSigned as $field) {
    if (!in_array($field, $signedFields, true)) {
        paymentError("Payment signature is incomplete.");
    }
}

$messageParts = [];

foreach ($signedFields as $field) {

    if (!preg_match('/^[a-zA-Z0-9_]+$/', $field) ||
        !array_key_exists($field, $payload)) {
        paymentError("Invalid signed payment fields.");
    }

    $messageParts[] = $field . '=' . $payload[$field];
}

$message = implode(',', $messageParts);

$expectedSignature = base64_encode(
    hash_hmac(
        'sha256',
        $message,
        ESEWA_SECRET_KEY,
        true
    )
);

if (!hash_equals(
    $expectedSignature,
    (string) $payload['signature']
)) {
    paymentError("Payment signature verification failed.");
}

// Check payment details
if ($payload['status'] !== 'COMPLETE') {
    paymentError("Payment has not been completed.");
}

if ($payload['product_code'] !== ESEWA_PRODUCT_CODE) {
    paymentError("Invalid payment product code.");
}

$order_code = $payload['transaction_uuid'];

// Find the original order
$stmt = $conn->prepare("
    SELECT id, user_id, order_code, total
    FROM orders
    WHERE order_code = ?
      AND payment_method = 'eSewa'
    LIMIT 1
");

$stmt->bind_param("s", $order_code);
$stmt->execute();

$order = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$order) {
    paymentError("Order could not be found.");
}

// Compare response amount with database amount
$responseAmount = (int) round(
    (float) str_replace(',', '', $payload['total_amount']) * 100
);

$orderAmount = (int) round((float) $order['total'] * 100);

if ($responseAmount !== $orderAmount) {
    paymentError("Payment amount does not match the order.");
}

// Ask eSewa's server to confirm the transaction
$statusUrl = ESEWA_STATUS_URL . '?' . http_build_query([
    'product_code' => ESEWA_PRODUCT_CODE,
    'total_amount' => number_format((float) $order['total'], 2, '.', ''),
    'transaction_uuid' => $order_code
]);

$ch = curl_init($statusUrl);

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 20,
    CURLOPT_CONNECTTIMEOUT => 10,
    CURLOPT_SSL_VERIFYPEER => true
]);

$statusResponse = curl_exec($ch);
$curlError = curl_error($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

curl_close($ch);

if ($statusResponse === false || $httpCode !== 200) {
    error_log("eSewa status check failed: " . $curlError);
    paymentError("Payment verification is temporarily unavailable. Please try again later.");
}

$statusData = json_decode($statusResponse, true);

if (!is_array($statusData)) {
    paymentError("Invalid verification response from eSewa.");
}

// Verify the final status and transaction details
if (
    ($statusData['status'] ?? '') !== 'COMPLETE' ||
    ($statusData['transaction_uuid'] ?? '') !== $order_code ||
    ($statusData['product_code'] ?? '') !== ESEWA_PRODUCT_CODE
) {
    paymentError("eSewa has not confirmed this payment.");
}

$statusAmount = (int) round(
    (float) str_replace(',', '', (string) ($statusData['total_amount'] ?? 0)) * 100
);

if ($statusAmount !== $orderAmount) {
    paymentError("Verified payment amount does not match the order.");
}

// Update payment and order only after verification
// Update payment and order only after verification
try {

    $conn->begin_transaction();

    // Lock the payment record to prevent duplicate processing
    $stmt = $conn->prepare("
        SELECT payment_status
        FROM payments
        WHERE order_id = ?
          AND gateway = 'eSewa'
        LIMIT 1
        FOR UPDATE
    ");

    $stmt->bind_param("i", $order['id']);
    $stmt->execute();

    $payment = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$payment) {
        throw new Exception("Payment record not found.");
    }

    // If already completed, do not process it again
    if ($payment['payment_status'] === 'complete') {

        $conn->commit();

        header(
            "Location: order_success.php?code=" .
            urlencode($order_code)
        );

        exit();
    }

    $paymentStatus = 'complete';
    $gateway = 'eSewa';

    $reference = $statusData['ref_id']
        ?? $payload['transaction_code']
        ?? $order_code;

    // Update order
    $stmt = $conn->prepare("
        UPDATE orders
        SET payment_status = ?
        WHERE id = ?
    ");

    $stmt->bind_param(
        "si",
        $paymentStatus,
        $order['id']
    );

    $stmt->execute();
    $stmt->close();

    // Update payment
    $stmt = $conn->prepare("
        UPDATE payments
        SET transaction_reference = ?,
            payment_status = ?
        WHERE order_id = ?
          AND gateway = ?
    ");

    $stmt->bind_param(
        "ssis",
        $reference,
        $paymentStatus,
        $order['id'],
        $gateway
    );

    $stmt->execute();
    $stmt->close();

    // Clear Bag only after verified payment
    $stmt = $conn->prepare("
        DELETE FROM cart
        WHERE user_id = ?
    ");

    $stmt->bind_param("i", $order['user_id']);
    $stmt->execute();
    $stmt->close();

    $conn->commit();

    header(
        "Location: order_success.php?code=" .
        urlencode($order_code)
    );

    exit();

} catch (Throwable $e) {

    $conn->rollback();

    error_log($e->getMessage());

    paymentError(
        "Payment was verified, but order updating failed. Please contact support with your order code."
    );
}
?>