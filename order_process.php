
<?php
session_start();

require_once __DIR__ . '/config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$order_code = $_GET['code'] ?? '';
$user_id = (int) $_SESSION['user_id'];

if ($order_code === '') {
    header("Location: index.php");
    exit();
}

$stmt = $conn->prepare("
    SELECT order_code, payment_method, payment_status,
           order_status, total
    FROM orders
    WHERE order_code = ? AND user_id = ?
    LIMIT 1
");

$stmt->bind_param("si", $order_code, $user_id);
$stmt->execute();

$order = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$order) {
    header("Location: index.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Order Successful | PAILA</title>

    <link rel="stylesheet" href="styleee.css">

    <style>
        body {
            margin: 0;
            background: #f5f3ee;
            font-family: Arial, sans-serif;
            color: #171717;
        }

        .success-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 20px;
            box-sizing: border-box;
        }

        .success-card {
            width: 100%;
            max-width: 520px;
            background: white;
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

        .success-icon {
            width: 65px;
            height: 65px;
            border: 2px solid #557b58;
            color: #557b58;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 34px;
            margin: 0 auto 22px;
        }

        .success-card h1 {
            font-size: 24px;
            letter-spacing: 1px;
            margin-bottom: 12px;
        }

        .subtitle {
            color: #777;
            font-size: 14px;
            line-height: 1.7;
        }

        .order-details {
            background: #f8f7f3;
            padding: 25px;
            margin: 30px 0;
            text-align: left;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin: 15px 0;
            font-size: 13px;
        }

        .detail-row span:first-child {
            color: #777;
        }

        .detail-row strong {
            text-align: right;
            overflow-wrap: anywhere;
        }

        .order-number {
            display: block;
            margin-top: 8px;
            font-size: 13px;
            overflow-wrap: anywhere;
        }

        .total {
            border-top: 1px solid #ddd;
            padding-top: 18px;
            margin-top: 20px;
            font-size: 17px;
        }

        .success-button {
            display: block;
            width: 100%;
            box-sizing: border-box;
            padding: 17px;
            background: #171717;
            color: white;
            text-decoration: none;
            font-size: 12px;
            letter-spacing: 1.5px;
            font-weight: bold;
            margin-top: 20px;
            transition: 0.3s;
        }

        .success-button:hover {
            background: #444;
        }

        .continue-link {
            display: inline-block;
            margin-top: 22px;
            color: #777;
            text-decoration: none;
            font-size: 13px;
        }

        .continue-link:hover {
            color: #171717;
        }

        .footer-note {
            margin-top: 30px;
            color: #999;
            font-size: 11px;
            letter-spacing: 1px;
        }

        @media (max-width: 480px) {
            .success-card {
                padding: 35px 22px;
            }

            .success-card h1 {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

<div class="success-wrapper">

    <div class="success-card">

        <div class="brand">PAILA</div>

        <div class="success-icon">✓</div>

        <h1>THANK YOU FOR YOUR ORDER!</h1>

        <p class="subtitle">
            Your order has been successfully placed.
            Thank you for shopping with PAILA.
        </p>

        <div class="order-details">

            <div class="detail-row">
                <span>ORDER NUMBER</span>
            </div>

            <strong class="order-number">
                <?php echo htmlspecialchars($order['order_code']); ?>
            </strong>

            <div class="detail-row">
                <span>Payment Method</span>
                <strong>
                    <?php echo htmlspecialchars($order['payment_method']); ?>
                </strong>
            </div>

            <div class="detail-row">
                <span>Payment Status</span>
                <strong>
                    <?php echo htmlspecialchars(ucfirst($order['payment_status'])); ?>
                </strong>
            </div>

            <div class="detail-row">
                <span>Order Status</span>
                <strong>
                    <?php echo htmlspecialchars(ucfirst($order['order_status'])); ?>
                </strong>
            </div>

            <div class="detail-row total">
                <span>ORDER TOTAL</span>
                <strong>
                    Rs. <?php echo number_format($order['total'], 2); ?>
                </strong>
            </div>

        </div>

        <a href="my_orders.php" class="success-button">
            VIEW MY ORDERS
        </a>

        <a href="shop.php" class="continue-link">
            CONTINUE SHOPPING →
        </a>

        <div class="footer-note">
            PAILA | FIND YOUR SOLE
        </div>

    </div>

</div>

</body>
</html>
