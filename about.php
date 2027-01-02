<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PAILA | About Us</title>

    <link rel="stylesheet" href="styleee.css">
</head>

<body>

    <!-- ================= NAVBAR ================= -->

    <header class="navbar navbar-red">

        <div class="logo">
            <img src="Images/Logo.png" alt="PAILA Logo">
        </div>

        <nav class="nav-links">
            <a href="index.php">HOME</a>
            <a href="shop.php">SHOP</a>
            <a href="about.php" class="active">ABOUT US</a>
        </nav>

        <div class="nav-icons">

            <a href="wishlist.php"
               class="nav-icon"
               data-tooltip="Wishlist">
                <span>♡</span>
            </a>

            <a href="bag.php"
               class="nav-icon"
               data-tooltip="Add to Cart">
                <span>🛒</span>
            </a>

            <div class="account-container">

                <button class="account-icon"
                        id="accountIcon"
                        data-tooltip="Account">
                    👤
                </button>

                <div class="account-menu" id="accountMenu">

                    <?php if (isset($_SESSION['user_id'])): ?>

                        <a href="logout.php">Logout</a>

                    <?php else: ?>

                        <a href="login.php">Login</a>
                        <a href="register.php">Register</a>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </header>




    <!-- ================= HOW IT BEGAN ================= -->

    <section class="begin-section">

        <div class="begin-label">
            HOW IT BEGAN
        </div>

        <div class="begin-content">

            <div class="begin-title">

                <h2>
                    A SIMPLE IDEA,<br>
                    <i>A STEP FORWARD.</i>
                </h2>

            </div>

            <div class="begin-text">

                <p>
                    PAILA began with a simple idea — finding the
                    right pair of shoes should be easy, enjoyable,
                    and personal.
                </p>

                <p>
                    We wanted to create a place where people could
                    explore different footwear styles without making
                    the shopping experience complicated.
                </p>

                <p>
                    From that idea, PAILA was created as a footwear
                    brand focused on bringing style and comfort
                    together.
                </p>

            </div>

        </div>

    </section>


    <!-- ================= ABOUT DETAILS ================= -->

<section class="about-details">

    <div class="details-heading">
        <p>INSIDE PAILA</p>
        <h2>WHAT MATTERS<br><i>TO US.</i></h2>
    </div>


    <!-- ================= WHAT WE OFFER ================= -->

    <div class="detail-item">

        <button class="detail-button">

            <span class="detail-number">01</span>

            <span class="detail-title">
                WHAT WE OFFER
            </span>

            <span class="detail-arrow">+</span>

        </button>


        <div class="detail-content">

            <p class="detail-intro">
                Footwear for different styles, occasions
                and everyday moments.
            </p>

            <div class="detail-grid">

                <div>
                    <span>01</span>
                    <h3>MEN</h3>
                    <p>
                        Boots, formal shoes and casual
                        footwear for different occasions.
                    </p>
                </div>

                <div>
                    <span>02</span>
                    <h3>WOMEN</h3>
                    <p>
                        Stylish heels, casual footwear
                        and elegant designs.
                    </p>
                </div>

                <div>
                    <span>03</span>
                    <h3>EVERYDAY</h3>
                    <p>
                        Comfortable slippers and clogs
                        for everyday activities.
                    </p>
                </div>

            </div>

        </div>

    </div>


    <!-- ================= WHAT WE BELIEVE ================= -->

    <div class="detail-item">

        <button class="detail-button">

            <span class="detail-number">02</span>

            <span class="detail-title">
                WHAT WE BELIEVE
            </span>

            <span class="detail-arrow">+</span>

        </button>


        <div class="detail-content">

            <p class="detail-intro">
                The ideas that shape the way we think
                about footwear and everyday style.
            </p>

            <div class="detail-grid">

                <div>
                    <span>01</span>
                    <h3>STYLE</h3>
                    <p>
                        Shoes are a simple way to express
                        your personality.
                    </p>
                </div>

                <div>
                    <span>02</span>
                    <h3>COMFORT</h3>
                    <p>
                        Good footwear should feel comfortable
                        every day.
                    </p>
                </div>

                <div>
                    <span>03</span>
                    <h3>QUALITY</h3>
                    <p>
                        Practical and reliable footwear
                        made to be enjoyed.
                    </p>
                </div>

            </div>

        </div>

    </div>


    <!-- ================= OUR PURPOSE ================= -->

    <div class="detail-item">

        <button class="detail-button">

            <span class="detail-number">03</span>

            <span class="detail-title">
                OUR PURPOSE
            </span>

            <span class="detail-arrow">+</span>

        </button>


        <div class="detail-content">

            <div class="purpose-grid">

                <div>

                    <span>OUR MISSION</span>

                    <h3>
                        SIMPLE SHOPPING.
                    </h3>

                    <p>
                        To bring stylish, comfortable and
                        practical footwear together in one
                        convenient place.
                    </p>

                </div>


                <div>

                    <span>OUR VISION</span>

                    <h3>
                        THE RIGHT PAIR.
                    </h3>

                    <p>
                        To become a trusted footwear destination
                        where people can easily find shoes that
                        match their style and everyday life.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


    <!-- ================= CONTACT ================= -->

    <section class="contact-section">

        <div class="contact-content">

            <p>GET IN TOUCH</p>

            <h2>
                LET'S TALK<br>
                <i>FOOTWEAR.</i>
            </h2>

            <div class="contact-details">

                <div>
                    <span>EMAIL</span>
                    <p>pailastore0@gmail.com</p>
                </div>

                <div>
                    <span>PHONE</span>
                    <p>+977 9812345678</p>
                </div>

                <div>
                    <span>LOCATION</span>
                    <p>Kathmandu, Nepal</p>
                </div>

            </div>

        </div>

    </section>


    <script src="script.js"></script>

</body>

</html>