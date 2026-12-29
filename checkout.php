
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . '/config/database.php';
$user_id = $_SESSION['user_id'];

$sql = "
    SELECT
        cart.product_id,
        cart.size,
        cart.quantity,
        products.name,
        products.price,
        products.sale_price,
        products.image
    FROM cart
    INNER JOIN products
        ON cart.product_id = products.id
    WHERE cart.user_id = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

$checkoutItems = [];
$grandTotal = 0;

while ($row = $result->fetch_assoc()) {

    $price = (
        $row['sale_price'] !== null &&
        $row['sale_price'] > 0
    ) ? $row['sale_price'] : $row['price'];

    $row['final_price'] = (float) $price;
    $row['subtotal'] = (float) $price * (int) $row['quantity'];

    $grandTotal += $row['subtotal'];

    $checkoutItems[] = $row;
}

$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Checkout | PAILA</title>

    <link rel="stylesheet" href="styleee.css">
    <link rel="stylesheet" href="shop.css">
    <link rel="stylesheet" href="bag.css">
</head>

<body class="shop-page bag-page checkout-page">

    <header class="shop-header">

        <a href="index.php" class="shop-logo">
            <img src="Images/Logo.png" alt="PAILA">
        </a>

        <nav class="shop-nav">
            <a href="index.php">HOME</a>
            <a href="shop.php">SHOP</a>
            <a href="about.php">ABOUT US</a>
        </nav>

        <div class="nav-actions">
            <a href="wishlist.php" class="cart-button">♡</a>

            <a href="bag.php" class="cart-button">
                BAG
            </a>
        </div>

    </header>

    <main class="bag-main">

        <div class="bag-heading">
            <p class="eyebrow">PAILA COLLECTION</p>
            <h1>CHECKOUT</h1>
            <p>Enter your delivery details to complete your order.</p>
        </div>

        <div class="bag-layout">

            <section class="bag-products">

                <h2>Delivery Information</h2>

                <form id="checkoutForm" action="place_order.php" method="POST">

                    <div>
                        <label for="customerName">Full Name</label>
                        <input type="text" id="customerName" name="customer_name" required>
                    </div>

                    <div>
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" required>
                    </div>

                    <div>
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email">
                    </div>

                    <div>
                        <label for="address">Delivery Address</label>
                        <textarea id="address" name="delivery_address" required></textarea>
                    </div>

                    <div class="payment-section">
                      <label>Payment Method</label>

                        <div class="payment-option">
                            <input
                                type="radio"
                                id="cod"
                                name="payment_method"
                                value="Cash on Delivery"
                                checked
                            >
                            <label for="cod">Cash on Delivery</label>
                        </div>

                        <div class="payment-option">
                            <input
                                type="radio"
                                id="esewa"
                                name="payment_method"
                                value="eSewa"
                            >
                            <label for="esewa">Pay with eSewa</label>
                        </div>
                     </div>

                    <button type="submit" class="checkout-button">
                        CONTINUE
                    </button>

                </form>

            </section>

            <aside class="bag-summary">

                <h2>Order Summary</h2>

                <div id="checkoutItems">

    <?php if (empty($checkoutItems)): ?>

        <p>Your Bag is empty.</p>

    <?php else: ?>

        <?php foreach ($checkoutItems as $item): ?>

            <div class="checkout-item">

                <img
                    src="<?php echo htmlspecialchars($item['image']); ?>"
                    alt="<?php echo htmlspecialchars($item['name']); ?>"
                    width="80"
                >

                <div>
                    <h3><?php echo htmlspecialchars($item['name']); ?></h3>

                    <p>Size: <?php echo htmlspecialchars($item['size']); ?></p>

                    <p>Quantity: <?php echo (int) $item['quantity']; ?></p>

                    <p>
                        Rs. <?php echo number_format($item['subtotal'], 2); ?>
                    </p>
                </div>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

</div>

                <hr>

                <div class="summary-row">
                    <strong>Total</strong>
                    <strong id="checkoutTotal">
                        Rs. <?php echo number_format($grandTotal, 2); ?>
                    </strong>
                </div>

            </aside>

        </div>

    </main>

    <footer class="bag-footer">
        <p>PAILA — Style in Every Step</p>
        <p>© 2026 PAILA. All rights reserved.</p>
    </footer>

</body>
</html>