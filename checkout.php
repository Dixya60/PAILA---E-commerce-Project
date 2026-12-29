
<?php
session_start();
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

<body class="shop-page bag-page">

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

                <form id="checkoutForm">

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

                    <button type="submit" class="checkout-button">
                        CONTINUE
                    </button>

                </form>

            </section>

            <aside class="bag-summary">

                <h2>Order Summary</h2>

                <div id="checkoutItems"></div>

                <hr>

                <div class="summary-row">
                    <strong>Total</strong>
                    <strong id="checkoutTotal">Rs. 0</strong>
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