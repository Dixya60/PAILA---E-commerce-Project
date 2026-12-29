
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . '/config/database.php';

$user_id = $_SESSION['user_id'];

$sql = "
    SELECT *
    FROM orders
    WHERE user_id = ?
    ORDER BY created_at DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();

$result = $stmt->get_result();

$orders = [];

while ($row = $result->fetch_assoc()) {

    $order_id = $row['id'];

    // Fetch products belonging to this order
    $item_sql = "
        SELECT
            order_items.product_name,
            order_items.product_id,
            order_items.size,
            order_items.unit_price,
            order_items.quantity,
            products.image
        FROM order_items
        LEFT JOIN products
            ON order_items.product_id = products.id
        WHERE order_items.order_id = ?
    ";

    $item_stmt = $conn->prepare($item_sql);
    $item_stmt->bind_param("i", $order_id);
    $item_stmt->execute();

    $item_result = $item_stmt->get_result();

    $row['items'] = [];

    while ($item = $item_result->fetch_assoc()) {
        $row['items'][] = $item;
    }

    $item_stmt->close();

    $orders[] = $row;
}

while ($row = $result->fetch_assoc()) {
    $orders[] = $row;
}

$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Orders | PAILA</title>

    <link rel="stylesheet" href="bag.css">
</head>

<body class="shop-page bag-page">

    <main class="bag-main">

        <div class="bag-heading">
            <h1>MY ORDERS</h1>
            <p>View your previous purchases.</p>
        </div>

        <?php if (empty($orders)): ?>

            <div class="empty-bag">
                <h2>No Orders Yet</h2>
                <p>You haven't placed any orders yet.</p>
                <a href="shop.php" class="checkout-button">
                    EXPLORE PRODUCTS
                </a>
            </div>

        <?php else: ?>

            <div class="my-orders-list">

                <?php foreach ($orders as $order): ?>

                    <div class="order-card">

                        <div class="order-card-header">

                            <div>
                                <h2>
                                    <?php echo htmlspecialchars($order['order_code']); ?>
                                </h2>

                                <p>
                                    <?php echo date('d M Y', strtotime($order['created_at'])); ?>
                                </p>
                            </div>

                            <span>
                                <?php echo htmlspecialchars(ucfirst($order['order_status'])); ?>
                            </span>

                        </div>

                        
<div class="order-card-details">

    <p>
        <strong>Total:</strong>
        Rs. <?php echo number_format($order['total'], 2); ?>
    </p>

    <p>
        <strong>Payment:</strong>
        <?php echo htmlspecialchars($order['payment_method']); ?>
    </p>

    <p>
        <strong>Payment Status:</strong>
        <?php echo htmlspecialchars(ucfirst($order['payment_status'])); ?>
    </p>

</div>

<div class="ordered-products">

    <h3>Ordered Items</h3>

    <?php foreach ($order['items'] as $item): ?>

        <div class="ordered-product">

            <img
                src="<?php echo htmlspecialchars($item['image'] ?? ''); ?>"
                alt="<?php echo htmlspecialchars($item['product_name']); ?>"
            >

            <div class="ordered-product-info">

                <h4>
                    <?php echo htmlspecialchars($item['product_name']); ?>
                </h4>

                <p>Size: <?php echo htmlspecialchars($item['size']); ?></p>

                <p>Quantity: <?php echo (int) $item['quantity']; ?></p>

                <p>
                    Rs. <?php echo number_format($item['unit_price'], 2); ?>
                </p>

            </div>

        </div>

    <?php endforeach; ?>

</div>


                    </div>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </main>

</body>
</html>
