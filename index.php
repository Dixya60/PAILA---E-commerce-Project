<?php
session_start();

$isLoggedIn = isset($_SESSION['user_id']);

require_once __DIR__ . '/config/database.php';

// Get logged-in user's name, or show Guest
$displayName = $_SESSION['username'] ?? 'Guest';

$isLoggedIn = isset($_SESSION['user_id']);

$sql = "SELECT * FROM products
        WHERE id IN ('ridge', 'comfy', 'elegance', 'ease', 'red', 'classic')
        ORDER BY FIELD(id, 'ridge', 'comfy', 'elegance', 'ease', 'red', 'classic')";

$result = $conn->query($sql);

if (!$result) {
    die("Trending products loading failed: " . $conn->error);
}

$trendingProducts = [];

while ($row = $result->fetch_assoc()) {
    $trendingProducts[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PAILA | Find Your Sole</title>
    <link rel="stylesheet" href="styleee.css">
</head>

<body>

    <!-- ================= NAVBAR ================= -->
    <header class="navbar">

        <div class="logo">
            <img src="Images/Logo.png" alt="Logo">
        </div>

        <nav class="nav-links">
            <a href="home.php" class="active">HOME</a>
            <a href="shop.php">SHOP</a>
            <a href="about.php">ABOUT US</a>
        </nav>

        <div class="nav-icons">

            <!-- WISHLIST -->
            <a href="wishlist.php"
               class="nav-icon"
               data-tooltip="Wishlist"
               onclick="return checkHomeLogin('wishlist');">
                <span class="icon">♡</span>
            </a>

            <!-- BAG -->
            <a href="bag.php"
               class="nav-icon"
               data-tooltip="Bag"
               onclick="return checkHomeLogin('bag');">
                <span class="icon">🛒</span>
            </a>

            <!-- MY ORDERS -->
            <a href="my_orders.php"
            class="nav-icon"
            data-tooltip="My Orders"
            onclick="return checkHomeLogin('orders');">
                <span class="icon">📦</span>
            </a>

            <!-- ACCOUNT -->
            <div class="account-container">

                <button class="account-icon" id="accountIcon" data-tooltip="Account">
                    👤
                </button>

                <div class="account-menu" id="accountMenu">

                    <?php if ($isLoggedIn): ?>

                        <a href="logout.php">Logout</a>

                    <?php else: ?>

                        <a href="login.php">Login</a>
                        <a href="register.php">Register</a>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </header>


    <!-- ================= WELCOME MESSAGE ================= -->
    <section class="welcome-section">
        <p class="welcome-message">
            Welcome, <?php echo htmlspecialchars($displayName); ?> !
        </p>
    </section>


    <!-- ================= HERO ================= -->
    <section class="hero">

        <div class="hero-content">

            <p class="hero-top-text">
                STEP INTO YOUR STYLE
            </p>

            <h1>
                FIND YOUR<br> <i>SOLE.</i>
            </h1>

            <p class="hero-subtitle">
                Shoes that match your style
            </p>

            <a href="shop.php" class="shop-btn">
                SHOP NOW →
            </a>

        </div>

    </section>


    <!-- ================= TRENDING ================= -->
    <section class="trending">

        <div class="trending-heading">
            <p>WHAT'S NEW</p>
            <h2>TRENDING NOW</h2>
        </div>

        <div class="products" id="trendingProducts">

            <?php foreach ($trendingProducts as $product): ?>

                <div class="product">

                    <div class="product-image">

                        <img
                            src="<?php echo htmlspecialchars($product['image']); ?>"
                            alt="<?php echo htmlspecialchars($product['name']); ?>"
                        >

                        <!-- WISHLIST HEART -->
                        <button
                            type="button"
                            class="wishlist-heart"
                            data-product-id="<?php echo htmlspecialchars($product['id']); ?>"
                            aria-label="Add to Wishlist">
                            ♡
                        </button>

                    </div>

                    <div class="product-info">

                        <div>
                            <h3>PAILA <?php echo htmlspecialchars($product['name']); ?></h3>
                            <p><?php echo htmlspecialchars($product['category']); ?></p>
                        </div>

                        <strong>
                            Rs. <?php
                                $price = (
                                    isset($product['sale_price']) &&
                                    $product['sale_price'] > 0
                                )
                                    ? $product['sale_price']
                                    : $product['price'];

                                echo number_format($price);
                            ?>
                        </strong>

                    </div>

                </div>

            <?php endforeach; ?>

            <button class="next-btn">→</button>

        </div>

    </section>
    <section style="text-align:center; padding:40px 20px; background:#f4f1ec;">
        <h2>Join our newsletter</h2>
        <p>Get new arrivals and offers from PAILA.</p>
        <form action="subscribe.php" method="POST">
            <input type="email" name="email" placeholder="Your email" required
                style="padding:10px; width:260px; max-width:100%;">
            <button type="submit" style="padding:10px 20px;">Subscribe</button>
        </form>
    </section>

    <!-- ================= FOOTER ================= -->
    <footer>

        <div class="footer-logo">
            PAILA
        </div>

        <p>Find Your Sole.</p>

        <div class="footer-links">
            <p>CONTACT</p>
            <a href="#">INSTAGRAM</a>
            <a href="#">FACEBOOK</a>
            <a href="#">TIKTOK</a>
            <a href="#">EMAIL</a>
        </div>

        <div class="copyright">
            © 2026 PAILA. All rights reserved.
        </div>

    </footer>


    <!-- LOGIN STATUS FOR JAVASCRIPT -->
    <script>
        window.PAILA_LOGGED_IN = <?php echo $isLoggedIn ? 'true' : 'false'; ?>;
    </script>

    <script src="script.js"></script>

</body>
</html>