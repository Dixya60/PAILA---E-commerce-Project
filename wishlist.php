

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wishlist | PAILA</title>

    <link rel="stylesheet" href="styleee.css">
    <link rel="stylesheet" href="shop.css">
    <link rel="stylesheet" href="wishlist.css">
</head>

<body class="shop-page wishlist-page">

    <!-- NAVBAR -->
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
        <a href="wishlist.php" class="cart-button active">
            ♡
        </a>

        <a href="bag.php" class="cart-button">
            BAG (<span id="cartCount">0</span>)
        </a>

    </header>

    <!-- WISHLIST -->
    <main class="wishlist-container">

        <h1>MY WISHLIST</h1>

        <p class="wishlist-subtitle">
            Your favourite styles, all in one place.
        </p>

        <div id="wishlistItems" class="wishlist-items"></div>

    </main>

    <script src="wishlist.js"></script>

</body>
</html>
