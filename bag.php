
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Shopping Bag | PAILA</title>

  <link rel="stylesheet" href="styleee.css">
  <link rel="stylesheet" href="shop.css">
  <link rel="stylesheet" href="bag.css">
</head>

<body class="shop-page bag-page">

  <!-- SAME NAVBAR AS SHOP PAGE -->
  <header class="shop-header">

    <a href="index.html" class="shop-logo">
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

     </div>

  </header>

  <main class="bag-main">

    <div class="bag-heading">
      <p class="eyebrow">PAILA COLLECTION</p>
      <h1>YOUR SHOPPING BAG</h1>
      <p>Review your selected styles before checkout.</p>
    </div>

    <div class="bag-layout">

      <section class="bag-products">
        <h2>Shopping Items</h2>
        <div id="bagItems"></div>
      </section>

      <aside class="bag-summary">

        <h2>Order Summary</h2>

        <div class="summary-row">
          <span>Subtotal</span>
          <span id="bagSubtotal">Rs. 0</span>
        </div>

        <div class="summary-row">
          <span>Delivery</span>
          <span>Calculated later</span>
        </div>

        <hr>

        <div class="summary-row total-row">
          <strong>Total</strong>
          <strong id="bagTotal">Rs. 0</strong>
        </div>

        <button id="checkoutButton" class="checkout-button">
          PROCEED TO CHECKOUT
        </button>

        <a href="shop.php" class="continue-shopping">
          CONTINUE SHOPPING
        </a>

      </aside>

    </div>

  </main>

  <footer class="bag-footer">
    <p>PAILA — Style in Every Step</p>
    <p>© 2026 PAILA. All rights reserved.</p>
  </footer>

  <script src="bag.js"></script>

</body>
</html>
