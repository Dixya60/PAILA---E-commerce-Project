<?php
session_start();

require_once __DIR__ . '/config/database.php';

$sql = "SELECT * FROM products ORDER BY created_at DESC";
$result = $conn->query($sql);

if (!$result) {
    die("Product loading failed: " . $conn->error);
}

$products = [];

while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}

$productData = array_map(function ($product) {
    return [
        "id" => $product["id"],
        "name" => $product["name"],
        "category" => $product["category"],
        "price" => (float) $product["price"],
        "salePrice" => $product["sale_price"] !== null
            ? (float) $product["sale_price"]
            : null,
        "image" => $product["image"],
        "backImage" => $product["back_image"],
        "description" => $product["description"]
    ];
}, $products);
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Shop | PAILA</title>
  <link rel="stylesheet" href="styleee.css">
  <link rel="stylesheet" href="shop.css">
</head>
<body class="shop-page">

  <header class="shop-header">

    <a href="index.php" class="shop-logo">
        <img src="Images/Logo.png" alt="PAILA">
    </a>

    <nav class="shop-nav">
        <a href="index.php">HOME</a>
        <a href="shop.php" class="active">SHOP</a>
        <a href="about.php">ABOUT US</a>
    </nav>

    <div class="nav-actions">

    <a href="wishlist.php"
       class="cart-button"
       onclick="return checkLogin('wishlist');">
        ♡
    </a>

    <a href="bag.php"
       class="cart-button"
       onclick="return checkLogin('bag');">
        BAG
        <?php if (isset($_SESSION['user_id'])): ?>
            (<span id="cartCount">0</span>)
        <?php endif; ?>
    </a>

</div>

</header>

  <main class="shop-main">
    <section class="shop-heading">
      <p class="eyebrow">PAILA COLLECTION</p>
    </section>

    <div class="shop-toolbar">
      <span id="productTotal">16 products</span>
      <input type="search" id="searchProducts"
       placeholder="Search shoes or category..."
       style="padding:8px 12px; width:260px;">
      <label>
        Sort:
        <select id="sortProducts">
          <option value="featured">Featured</option>
          <option value="low">Price: Low to High</option>
          <option value="high">Price: High to Low</option>
          <option value="discount">Biggest Discount</option>
        </select>
      </label>
    </div>

    <div id="productSections"></div>
  </main>

  <!-- PRODUCT DETAILS -->
  <div class="overlay" id="productOverlay">
    <div class="product-modal" role="dialog" aria-modal="true">
      <button class="close-button" id="closeProduct">&times;</button>

      <div class="detail-layout">
        <div>
          <div class="detail-image-box">
            <span id="detailSale" class="sale-badge"></span>
            <img id="detailImage" src="" alt="Shoe view">
            <p id="imageError" class="image-error" hidden>
              Please add the correct photo for this view.
            </p>
          </div>

          <div class="view-switcher">
            <button class="view-button active" data-view="front">
              Front View
            </button>
            <button class="view-button" data-view="back">
              Back View
            </button>
          </div>
        </div>

        <div class="detail-info">
          <p class="eyebrow" id="detailCategory"></p>
          <h2 id="detailName"></h2>
          <p id="detailDescription" class="description"></p>
          <div id="detailPrice" class="detail-price"></div>

          <div class="option-group">
            <p>Choose size</p>
            <div id="sizeOptions" class="size-options"></div>
            <p id="selectionError" class="selection-error"></p>
          </div>

          <div class="option-group">
            <label for="quantity">Quantity</label>
            <input type="number" id="quantity" min="1" max="10" value="1">
          </div>

          <div class="product-action-buttons">

            <button id="addToCart" class="add-cart-button">
                ADD TO BAG
            </button>

            <button id="addToWishlist" class="wishlist-button" type="button">
                ♡
            </button>

          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- SHOPPING BAG -->
  <div class="overlay" id="cartOverlay">
    <div class="cart-modal" role="dialog" aria-modal="true">
      <button class="close-button" id="closeCart">&times;</button>
      <h2>Your Shopping Bag</h2>
      <div id="cartItems"></div>
      <h3 id="cartTotal">Total: Rs. 0</h3>
      <p class="cart-note">
        Demo shopping bag only. Online payment is not connected yet.
      </p>
    </div>
  </div>

  <footer class="shop-footer">
    <p>PAILA — Style in Every Step</p>
    <p>© 2026 PAILA. All rights reserved.</p>
  </footer>

 <script>
    window.PAILA_PRODUCTS = <?php
        echo json_encode(
            $productData,
            JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
        );
    ?>;

    window.PAILA_LOGGED_IN = <?php
        echo isset($_SESSION['user_id']) ? 'true' : 'false';
    ?>;

    function checkLogin(action) {

        if (window.PAILA_LOGGED_IN) {
            return true;
        }

        let message = "";

        if (action === "wishlist") {
            message = "Please log in first to access your Wishlist.\n\nDo you want to go to the login page?";
        } 
        else if (action === "bag") {
            message = "Please log in first to access your Bag.\n\nDo you want to go to the login page?";
        }

        if (confirm(message)) {
            window.location.href = "login.php";
        }

        return false;
    }
</script>

<script src="shop.js"></script>

</body>
</html>
