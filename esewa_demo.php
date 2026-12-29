
<?php
session_start();

require_once __DIR__ . '/config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = (int) $_SESSION['user_id'];
$order_code = $_GET['code'] ?? $_POST['code'] ?? '';

$stmt = $conn->prepare("
    SELECT id, order_code, total
    FROM orders
    WHERE order_code = ?
      AND user_id = ?
      AND payment_method = 'eSewa'
    LIMIT 1
");

$stmt->bind_param("si", $order_code, $user_id);
$stmt->execute();

$order = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$order) {
    exit("Order not found.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {
        $conn->begin_transaction();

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

        if ($payment['payment_status'] !== 'complete') {

            $status = 'complete';

            $stmt = $conn->prepare("
                UPDATE orders
                SET payment_status = ?
                WHERE id = ?
            ");

            $stmt->bind_param("si", $status, $order['id']);
            $stmt->execute();
            $stmt->close();

            $reference = 'DEMO-' . $order_code;

            $stmt = $conn->prepare("
                UPDATE payments
                SET transaction_reference = ?,
                    payment_status = ?
                WHERE order_id = ?
                  AND gateway = 'eSewa'
            ");

            $stmt->bind_param(
                "ssi",
                $reference,
                $status,
                $order['id']
            );

            $stmt->execute();
            $stmt->close();

            $stmt = $conn->prepare("
                DELETE FROM cart WHERE user_id = ?
            ");

            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $stmt->close();
        }

        $conn->commit();

        header(
            "Location: order_success.php?code=" .
            urlencode($order_code)
        );
        exit();

    } catch (Throwable $e) {

        $conn->rollback();
        error_log($e->getMessage());

        exit("Demo payment could not be completed.");
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment | PAILA</title>

    <link rel="stylesheet" href="styleee.css">

    <style>
        body {
            margin: 0;
            background: #f5f3ee;
            font-family: Arial, sans-serif;
            color: #171717;
        }

        .payment-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 20px;
            box-sizing: border-box;
        }

        .payment-card {
            background: white;
            width: 100%;
            max-width: 460px;
            padding: 45px 35px;
            box-sizing: border-box;
            text-align: center;
            border: 1px solid #e8e5df;
        }

        .brand {
            font-size: 28px;
            font-weight: bold;
            letter-spacing: 5px;
            margin-bottom: 35px;
        }

        .demo-label {
            display: inline-block;
            background: #fff2d9;
            color: #8a5b13;
            padding: 8px 14px;
            font-size: 11px;
            letter-spacing: 1.5px;
            font-weight: bold;
        }

        .payment-card h1 {
            font-size: 23px;
            letter-spacing: 1px;
            margin: 22px 0 10px;
        }

        .subtitle {
            color: #777;
            font-size: 14px;
            line-height: 1.6;
        }

        .amount-box {
            background: #f8f7f3;
            padding: 25px;
            margin: 30px 0 22px;
        }

        .amount-label {
            color: #777;
            font-size: 12px;
            letter-spacing: 1px;
        }

        .amount {
            font-size: 32px;
            font-weight: bold;
            margin-top: 10px;
        }

        .order-info {
            text-align: left;
            border-top: 1px solid #eee;
            border-bottom: 1px solid #eee;
            padding: 18px 0;
            margin-bottom: 25px;
        }

        .order-info p {
            font-size: 12px;
            color: #777;
            margin: 7px 0;
        }

        .order-info strong {
            display: block;
            color: #171717;
            font-size: 13px;
            margin-top: 5px;
            overflow-wrap: anywhere;
        }

        .pay-button {
            width: 100%;
            background: #171717;
            color: white;
            border: none;
            padding: 17px;
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 1.5px;
            cursor: pointer;
            transition: 0.3s;
        }

        .pay-button:hover {
            background: #444;
        }

        .cancel-link {
            display: inline-block;
            margin-top: 22px;
            color: #777;
            font-size: 13px;
            text-decoration: none;
        }

        .cancel-link:hover {
            color: #171717;
        }

        .secure-note {
            margin-top: 30px;
            color: #999;
            font-size: 11px;
        }

        @media (max-width: 480px) {
            .payment-card {
                padding: 35px 22px;
            }

            .amount {
                font-size: 27px;
            }
        }
    </style>
</head>

<body>

<div class="payment-wrapper">

    <div class="payment-card">

        <div class="brand">PAILA</div>

        <span class="demo-label">DEMO PAYMENT MODE</span>

        <h1>COMPLETE YOUR PAYMENT</h1>

        <p class="subtitle">
            Review your order details before continuing.
        </p>

        <div class="amount-box">
            <div class="amount-label">TOTAL AMOUNT</div>

            <div class="amount">
                Rs. <?php echo number_format($order['total'], 2); ?>
            </div>
        </div>

        <div class="order-info">

            <p>ORDER NUMBER</p>

            <strong>
                <?php echo htmlspecialchars($order_code); ?>
            </strong>

            <p style="margin-top: 18px;">PAYMENT METHOD</p>

            <strong>eSewa (Local Demo)</strong>

        </div>

        <form method="POST">

            <input type="hidden" name="code"
                   value="<?php echo htmlspecialchars($order_code); ?>">

            <button type="submit" class="pay-button">
                SIMULATE SUCCESSFUL PAYMENT
            </button>

        </form>

        <a href="payment_failed.php" class="cancel-link">
            Cancel and return to Bag
        </a>

        <div class="secure-note">
            PAILA | FIND YOUR SOLE
        </div>

    </div>

</div>

</body>
</html>

