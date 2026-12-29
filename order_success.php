
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . '/config/database.php';

$user_id = $_SESSION['user_id'];
$order_code = $_GET['code'] ?? '';

if ($order_code === '') {
    die("Invalid order.");
}

$sql = "
    SELECT *
    FROM orders
    WHERE order_code = ?
      AND user_id = ?
    LIMIT 1
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $order_code, $user_id);
$stmt->execute();

$order = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$order) {
    die("Order not found.");
}

$payment_method = $order['payment_method'];
$payment_status = $order['payment_status'];
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Order Confirmation | PAILA</title>

    <link rel="stylesheet" href="styleee.css">

    <style>
        body {
            margin: 0;
            background: #f5f3ee;
            font-family: Arial, sans-serif;
            color: #171717;
        }

        .confirmation-wrapper {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 35px 20px;
            box-sizing: border-box;
        }

        .confirmation-card {
            width: 100%;
            max-width: 540px;
            background: #fff;
            padding: 45px 40px;
            text-align: center;
            box-sizing: border-box;
            border: 1px solid #e8e5df;
        }

        .brand {
            font-size: 28px;
            font-weight: bold;
            letter-spacing: 5px;
            margin-bottom: 38px;
        }

        .success-icon {
            width: 68px;
            height: 68px;
            border: 2px solid #557b58;
            color: #557b58;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            margin: 0 auto 25px;
        }

        .eyebrow {
            font-size: 11px;
            letter-spacing: 2px;
            color: #888;
        }

        h1 {
            font-size: 25px;
            letter-spacing: 1px;
            margin: 15px 0;
        }

        .subtitle {
            color: #777;
            font-size: 14px;
            line-height: 1.7;
        }

        .details {
            background: #f8f7f3;
            padding: 25px;
            margin: 30px 0;
            text-align: left;
        }

        .order-code {
            font-size: 13px;
            font-weight: bold;
            overflow-wrap: anywhere;
            margin: 10px 0 25px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 13px 0;
            border-top: 1px solid #e6e3dc;
            font-size: 13px;
        }

        .detail-row span {
            color: #777;
        }

        .detail-row strong {
            text-align: right;
            overflow-wrap: anywhere;
        }

        .total {
            font-size: 17px;
            padding-top: 20px;
        }

        .payment-message {
            color: #777;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .primary-button {
            display: block;
            padding: 17px;
            background: #171717;
            color: white;
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 1.5px;
            transition: 0.3s;
        }

        .primary-button:hover {
            background: #444;
        }

        .secondary-link {
            display: inline-block;
            margin-top: 23px;
            color: #777;
            text-decoration: none;
            font-size: 13px;
        }

        .secondary-link:hover {
            color: #171717;
        }

        .footer-note {
            margin-top: 35px;
            color: #aaa;
            font-size: 11px;
            letter-spacing: 1.5px;
        }

        @media(max-width: 480px) {
            .confirmation-card {
                padding: 35px 22px;
            }

            h1 {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

<div class="confirmation-wrapper">

    <div class="confirmation-card">

        <div class="brand">PAILA</div>

        <div class="success-icon">✓</div>

        <p class="eyebrow">PAILA COLLECTION</p>

        <h1>THANK YOU FOR YOUR ORDER!</h1>

        <p class="subtitle">
            Your order has been successfully placed.
            Thank you for choosing PAILA.
        </p>

        <div class="details">

            <p class="eyebrow">ORDER NUMBER</p>

            <div class="order-code">
                <?php echo htmlspecialchars($order['order_code']); ?>
            </div>

            <div class="detail-row">
                <span>Payment Method</span>
                <strong>
                    <?php echo htmlspecialchars($payment_method); ?>
                </strong>
            </div>

            <div class="detail-row">
                <span>Payment Status</span>
                <strong>
                    <?php echo htmlspecialchars(ucfirst($payment_status)); ?>
                </strong>
            </div>

            <div class="detail-row">
                <span>Order Status</span>
                <strong>
                    <?php echo htmlspecialchars(ucfirst($order['order_status'])); ?>
                </strong>
            </div>

            <div class="detail-row total">
                <span>Order Total</span>
                <strong>
                    Rs. <?php echo number_format($order['total'], 2); ?>
                </strong>
            </div>

        </div>

        <div class="payment-message">

            <?php if ($payment_method === 'Cash on Delivery'): ?>

                Please pay when your order is delivered.

            <?php elseif ($payment_status === 'complete'): ?>

                Your payment has been successfully completed.

            <?php else: ?>

                Your payment is still pending verification.

            <?php endif; ?>

        </div>

        <a href="my_orders.php" class="primary-button">
            VIEW MY ORDERS
        </a>

        <a href="shop.php" class="secondary-link">
            CONTINUE SHOPPING →
        </a>

        <div class="footer-note">
            PAILA | FIND YOUR SOLE
        </div>

    </div>

</div>

</body>
</html>
