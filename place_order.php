
<?php
session_start();

require_once __DIR__ . '/config/database.php';

// LOCAL ESEWA DEMO MODE
$ESEWA_DEMO_MODE = true;

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: checkout.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$customer_name = trim($_POST['customer_name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$email = trim($_POST['email'] ?? '');
$delivery_address = trim($_POST['delivery_address'] ?? '');
$payment_method = $_POST['payment_method'] ?? 'Cash on Delivery';

if (
    $customer_name === '' ||
    $phone === '' ||
    $delivery_address === ''
) {
    die("Please fill in all required fields.");
}

if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Please enter a valid email address.");
}

if (!in_array($payment_method, ['Cash on Delivery', 'eSewa'], true)) {
    die("Invalid payment method.");
}

// Fetch cart items and current prices
$sql = "
    SELECT
        cart.product_id,
        cart.size,
        cart.quantity,
        products.name,
        products.price,
        products.sale_price
    FROM cart
    INNER JOIN products
        ON cart.product_id = products.id
    WHERE cart.user_id = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

$items = [];
$subtotal = 0;

while ($row = $result->fetch_assoc()) {

    $price = (
        $row['sale_price'] !== null &&
        $row['sale_price'] > 0
    ) ? $row['sale_price'] : $row['price'];

    $row['unit_price'] = (float) $price;
    $subtotal += (float) $price * (int) $row['quantity'];

    $items[] = $row;
}

$stmt->close();

if (empty($items)) {
    die("Your Bag is empty. Please add products first.");
}

// Calculate total
$delivery_charge = 0;
$total = $subtotal + $delivery_charge;

$order_code = 'PAILA-' . strtoupper(bin2hex(random_bytes(8)));

$conn->begin_transaction();

try {

    // Save order
    $sql = "
        INSERT INTO orders (
            order_code,
            user_id,
            customer_name,
            phone,
            email,
            delivery_address,
            subtotal,
            delivery_charge,
            total,
            payment_method,
            payment_status,
            order_status
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ";

    $payment_status = 'pending';
    $order_status = 'pending';

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sissssdddsss",
        $order_code,
        $user_id,
        $customer_name,
        $phone,
        $email,
        $delivery_address,
        $subtotal,
        $delivery_charge,
        $total,
        $payment_method,
        $payment_status,
        $order_status
    );

    $stmt->execute();

    $order_id = $conn->insert_id;
    $stmt->close();

    // Save ordered products
    $sql = "
        INSERT INTO order_items (
            order_id,
            product_id,
            product_name,
            size,
            unit_price,
            quantity
        )
        VALUES (?, ?, ?, ?, ?, ?)
    ";

    $stmt = $conn->prepare($sql);

        foreach ($items as $item) {

        $product_id = $item['product_id'];
        $product_name = $item['name'];
        $size = $item['size'];
        $unit_price = $item['unit_price'];
        $quantity = (int) $item['quantity'];

        // reduce stock only if enough is left
        $stockStmt = $conn->prepare(
            "UPDATE products SET stock = stock - ?
             WHERE id = ? AND stock >= ?"
        );
        $stockStmt->bind_param("isi", $quantity, $product_id, $quantity);
        $stockStmt->execute();

        if ($stockStmt->affected_rows === 0) {
            throw new Exception("Not enough stock for " . $product_name, 1);
        }
        $stockStmt->close();

        $stmt->bind_param(
            "isssdi",
            $order_id,
            $product_id,
            $product_name,
            $size,
            $unit_price,
            $quantity
        );

        $stmt->execute();
    }

    $stmt->close();

    // COD: clear Bag after saving order
    if ($payment_method === 'Cash on Delivery') {

        $stmt = $conn->prepare(
            "DELETE FROM cart WHERE user_id = ?"
        );

        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->close();

    } else {

        // eSewa: save pending payment
        require_once __DIR__ . '/config/esewa.php';

        $gateway = 'eSewa';
        $transaction_reference = $order_code;

        $stmt = $conn->prepare("
            INSERT INTO payments (
                order_id,
                gateway,
                transaction_reference,
                amount,
                payment_status
            )
            VALUES (?, ?, ?, ?, 'pending')
        ");

        $stmt->bind_param(
            "issd",
            $order_id,
            $gateway,
            $transaction_reference,
            $total
        );

        $stmt->execute();
        $stmt->close();
    }

    $conn->commit();

    // COD: go to success page
    if ($payment_method === 'Cash on Delivery') {

        header(
            "Location: order_success.php?code=" .
            urlencode($order_code)
        );

        exit();
    }


    // LOCAL DEMO PAYMENT
    if ($ESEWA_DEMO_MODE === true) {
        header(
            "Location: esewa_demo.php?code=" . urlencode($order_code)
        );
        exit();
    }
    
    // eSewa: prepare signed payment request
    $amount = number_format($subtotal, 2, '.', '');
    $tax_amount = '0';
    $service_charge = '0';
    $delivery_amount = number_format($delivery_charge, 2, '.', '');
    $total_amount = number_format($total, 2, '.', '');

    $transaction_uuid = $order_code;

    $signed_field_names =
        'total_amount,transaction_uuid,product_code';

    $message =
        'total_amount=' . $total_amount .
        ',transaction_uuid=' . $transaction_uuid .
        ',product_code=' . ESEWA_PRODUCT_CODE;

    $signature = base64_encode(
        hash_hmac(
            'sha256',
            $message,
            ESEWA_SECRET_KEY,
            true
        )
    );

    $success_url =
        'http://localhost/E-commerce/esewa_success.php';

    $failure_url =
        'http://localhost/E-commerce/esewa_failure.php';

} catch (Throwable $e) {

    $conn->rollback();

    error_log($e->getMessage());

    die($e->getCode() === 1 ? $e->getMessage()
    : "Order could not be placed. Please try again.");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Redirecting to eSewa | PAILA</title>
</head>
<body>

    <h2>Redirecting to eSewa...</h2>
    <p>Please wait while we connect you to the payment page.</p>

    <form id="esewaForm"
          action="<?php echo htmlspecialchars(ESEWA_PAYMENT_URL); ?>"
          method="POST">

        <input type="hidden" name="amount"
               value="<?php echo htmlspecialchars($amount); ?>">

        <input type="hidden" name="tax_amount"
               value="<?php echo htmlspecialchars($tax_amount); ?>">

        <input type="hidden" name="product_service_charge"
               value="<?php echo htmlspecialchars($service_charge); ?>">

        <input type="hidden" name="product_delivery_charge"
               value="<?php echo htmlspecialchars($delivery_amount); ?>">

        <input type="hidden" name="total_amount"
               value="<?php echo htmlspecialchars($total_amount); ?>">

        <input type="hidden" name="transaction_uuid"
               value="<?php echo htmlspecialchars($transaction_uuid); ?>">

        <input type="hidden" name="product_code"
               value="<?php echo htmlspecialchars(ESEWA_PRODUCT_CODE); ?>">

        <input type="hidden" name="success_url"
               value="<?php echo htmlspecialchars($success_url); ?>">

        <input type="hidden" name="failure_url"
               value="<?php echo htmlspecialchars($failure_url); ?>">

        <input type="hidden" name="signed_field_names"
               value="<?php echo htmlspecialchars($signed_field_names); ?>">

        <input type="hidden" name="signature"
               value="<?php echo htmlspecialchars($signature); ?>">

        <button type="submit">Continue to eSewa</button>

    </form>

    <script>
        document.getElementById("esewaForm").submit();
    </script>

</body>
</html>
