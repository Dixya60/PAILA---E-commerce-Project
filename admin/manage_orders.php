
<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

require_once '../config/database.php';

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['update_status'])) {

    $order_id = (int)$_POST['order_id'];
    $new_status = $_POST['order_status'];

    $allowed_statuses = [
        'pending',
        'processing',
        'shipped',
        'delivered',
        'cancelled'
    ];

    if (in_array($new_status, $allowed_statuses, true)) {

        $stmt = $conn->prepare(
            "UPDATE orders SET order_status = ? WHERE id = ?"
        );

        $stmt->bind_param("si", $new_status, $order_id);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: manage_orders.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['update_payment'])) {

    $order_id = (int)$_POST['order_id'];
    $new_payment_status = $_POST['payment_status'];

    if (in_array($new_payment_status, ['pending', 'paid'], true)) {

        $stmt = $conn->prepare(
            "UPDATE orders
             SET payment_status = ?
             WHERE id = ? AND payment_method = 'Cash on Delivery'"
        );

        $stmt->bind_param("si", $new_payment_status, $order_id);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: manage_orders.php");
    exit();
}

$sql = "SELECT * FROM orders ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Orders | PAILA Admin</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f3ee;
            color: #171717;
            padding: 30px;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .back {
            background: #171717;
            color: white;
            padding: 10px 18px;
            text-decoration: none;
            border-radius: 5px;
        }

        .order {
            background: white;
            padding: 25px;
            margin-bottom: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.05);
        }

        .order h2 {
            margin-bottom: 15px;
        }

        .details {
            line-height: 1.8;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #171717;
            color: white;
        }

        .status {
            font-weight: bold;
            text-transform: capitalize;
        }

        @media(max-width: 700px) {
            body {
                padding: 15px;
            }

            .order {
                overflow-x: auto;
            }

            table {
                min-width: 500px;
            }
        }
    </style>
</head>

<body>

<div class="top">
    <div>
        <h1>Manage Orders</h1>
        <p>View customer orders and purchased products.</p>
    </div>

    <a href="dashboard.php" class="back">BACK TO DASHBOARD</a>
</div>

<?php if ($result && $result->num_rows > 0): ?>

    <?php while ($order = $result->fetch_assoc()): ?>

        <div class="order">

            <h2>Order #<?php echo htmlspecialchars($order['order_code']); ?></h2>

            <div class="details">
                <strong>Customer:</strong>
                <?php echo htmlspecialchars($order['customer_name']); ?><br>

                <strong>Phone:</strong>
                <?php echo htmlspecialchars($order['phone']); ?><br>

                <strong>Email:</strong>
                <?php echo htmlspecialchars($order['email'] ?? 'Not provided'); ?><br>

                <strong>Delivery Address:</strong>
                <?php echo nl2br(htmlspecialchars($order['delivery_address'])); ?><br>

                <strong>Payment Method:</strong>
                <?php echo htmlspecialchars($order['payment_method'] ?? 'Not specified'); ?><br>

                <strong>Payment Status:</strong>
                <span class="status">
                    <?php echo htmlspecialchars($order['payment_status'] ?? 'Pending'); ?>
                </span><br>

                <?php if ($order['payment_method'] === 'Cash on Delivery'): ?>

                    <form method="POST" action="manage_orders.php">

                        <input type="hidden" name="order_id"
                            value="<?php echo (int)$order['id']; ?>">

                        <select name="payment_status">
                            <option value="pending"
                                <?php echo ($order['payment_status'] === 'pending') ? 'selected' : ''; ?>>
                                Pending
                            </option>

                            <option value="paid"
                                <?php echo ($order['payment_status'] === 'paid') ? 'selected' : ''; ?>>
                                Paid
                            </option>
                        </select>

                        <button type="submit" name="update_payment">
                            Update Payment
                        </button>

                    </form>

                <?php endif; ?>

                <strong>Order Status:</strong>
                <span class="status">
                    <?php echo htmlspecialchars($order['order_status'] ?? 'Pending'); ?>
                </span><br>

                <strong>Order Date:</strong>
                <?php echo htmlspecialchars($order['created_at']); ?><br>

               <strong>Subtotal:</strong>
                Rs. <?php echo number_format($order['subtotal'], 2); ?><br>

                <strong>Delivery Charge:</strong>
                Rs. <?php echo number_format($order['delivery_charge'] ?? 0, 2); ?><br>

                <strong>Total:</strong>
                Rs. <?php echo number_format($order['total'], 2); ?><br>
            </div>

            <h3>Update Order Status</h3>

            <form method="POST" action="manage_orders.php">

                <input type="hidden" name="order_id"
                    value="<?php echo (int)$order['id']; ?>">

                <select name="order_status" required>
                    <option value="pending">Pending</option>
                    <option value="processing">Processing</option>
                    <option value="shipped">Shipped</option>
                    <option value="delivered">Delivered</option>
                    <option value="cancelled">Cancelled</option>
                </select>

                <button type="submit" name="update_status">
                    Update Status
                </button>

            </form>

            <h3>Purchased Products</h3>

            <table>
                <tr>
                    <th>Product</th>
                    <th>Size</th>
                    <th>Unit Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                </tr>

                <?php
                $itemStmt = $conn->prepare(
                    "SELECT * FROM order_items WHERE order_id = ?"
                );

                $itemStmt->bind_param("i", $order['id']);
                $itemStmt->execute();

                $items = $itemStmt->get_result();

                while ($item = $items->fetch_assoc()):
                ?>

                    <tr>
                        <td><?php echo htmlspecialchars($item['product_name']); ?></td>

                        <td><?php echo htmlspecialchars($item['size']); ?></td>

                        <td>Rs. <?php echo number_format($item['unit_price'], 2); ?></td>

                        <td><?php echo (int)$item['quantity']; ?></td>

                        <td>
                            Rs. <?php
                            echo number_format(
                                $item['unit_price'] * $item['quantity'], 2
                            );
                            ?>
                        </td>
                    </tr>

                <?php endwhile; ?>

            </table>

            <?php $itemStmt->close(); ?>

        </div>

    <?php endwhile; ?>

<?php else: ?>

    <p>No orders found.</p>

<?php endif; ?>

</body>
</html>
