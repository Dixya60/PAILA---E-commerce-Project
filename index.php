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
    <a href="wishlist.php" class="nav-icon" data-tooltip="Wishlist">
        <span class="icon">♡</span>
    </a>


    <!-- CART -->
    <a href="bag.php" class="nav-icon" data-tooltip="Add to Cart">
        <span class="icon">🛒</span>
    </a>


    <!-- ACCOUNT -->
    <div class="account-container">

        <button class="account-icon" id="accountIcon" data-tooltip="Account">
            👤
        </button>

        <div class="account-menu" id="accountMenu">

            <a href="login.php">Login</a>

            <a href="register.php">Register</a>

        </div>

    </div>

</div>

    </header>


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
            <!-- PRODUCT 1 -->
            <div class="product">
                <div class="product-image">
                    <img
                        src="Images/boot_men.png" alt="PAILA Ridge Men's Boots"
                    >
                </div>

                <div class="product-info">
                    <div>
                        <h3>PAILA RIDGE</h3>
                        <p>Men's Boots</p>
                    </div>
                    <strong>Rs. 4,500</strong>
                </div>
            </div>


            <!-- PRODUCT 2 -->
            <div class="product">
                <div class="product-image">
                    <img
                        src="Images/crocks.png" alt="PAILA Comfy Casual Clogs"
                    >
                </div>

                <div class="product-info">
                    <div>
                        <h3>PAILA COMFY</h3>
                        <p>Casual Clogs</p>
                    </div>
                    <strong>Rs. 2,500</strong>
                </div>
            </div>


            <!-- PRODUCT 3 -->
            <div class="product">
                <div class="product-image">
                    <img
                        src="Images/lady_heel.png" alt="PAILA Elegance Women's Heels"
                    >
                </div>

                <div class="product-info">
                    <div>
                        <h3>PAILA ELEGANCE</h3>
                        <p>Women's Heels</p>
                    </div>
                    <strong>Rs. 3,800</strong>
                </div>
            </div>


             <!-- PRODUCT 4 -->
            <div class="product">

                <div class="product-image">
                    <img src="Images/slipper.png" alt="PAILA Ease Everyday Slippers">
                </div>

                <div class="product-info">
                    <div>
                        <h3>PAILA EASE</h3>
                        <p>Everyday Slippers</p>
                    </div>

                    <strong>Rs. 1,800</strong>
                </div>

            </div>

            <!-- PRODUCT 5 -->
                <div class="product">

                    <div class="product-image">
                        <img src="Images/redboot.png" alt="PAILA Red Ankle Boots">
                    </div>

                    <div class="product-info">
                        <div>
                            <h3>PAILA RED</h3>
                            <p>Ankle Boots</p>
                        </div>

                        <strong>Rs. 4,200</strong>
                    </div>

                </div>

            

             <!-- PRODUCT 6 -->
            <div class="product">

                <div class="product-image">
                    <img src="Images/leather_shoe.png" alt="PAILA Classic Leather Shoes">
                </div>

                <div class="product-info">
                    <div>
                        <h3>PAILA CLASSIC</h3>
                        <p>Leather Formal Shoes</p>
                    </div>

                    <strong>Rs. 4,800</strong>
                </div>

            </div>


            <!--NEXT BUTTON -->
            <button class="next-btn">→</button>
        </div>
 
    </section>


    <!-- ================= FOOTER ================= -->
    <footer>

        <div class="footer-logo">
            PAILA
        </div>
        <p>Find Your Sole.</p>
        <div class="footer-links">
            <P>CONTACT</P>
            <a href="#">INSTAGRAM</a>
            <a href="#">FACEBOOK</a>
            <a href="#">TIKTOK</a>
            <a href="#">EMAIL</a>
        </div>

        <div class="copyright">
            © 2026 PAILA. All rights reserved.
        </div>

    </footer>

 <script src="script.js"></script>
</body>
</html>