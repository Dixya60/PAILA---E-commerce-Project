<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PAILA | Register</title>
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
            <a href="about.php">ABOUT US</a>
        </nav>

        <div class="nav-icons">

            <a href="wishlist.php" class="nav-icon" data-tooltip="Wishlist">
                <span class="icon">♡</span>
            </a>

            <a href="cart.php" class="nav-icon" data-tooltip="Add to Cart">
                <span class="icon">🛒</span>
            </a>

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


    <!-- ================= REGISTER PAGE ================= -->

    <section class="register-section">

        <div class="register-content">

            <p class="register-name">
                Guest
            </p>

            <p class="register-subtitle">
                Create your PAILA account
            </p>

            <div class="register-box">

                <h1>REGISTER</h1>

                <form class="register-form">

                    <label for="fullname">FULL NAME</label>

                    <input type="text"
                           id="fullname"
                           name="fullname"
                           placeholder="Enter your full name"
                           required>


                    <label for="username">USERNAME</label>

                    <input type="text"
                           id="username"
                           name="username"
                           placeholder="Choose a username"
                           required>


                    <label for="email">EMAIL</label>

                    <input type="email"
                           id="email"
                           name="email"
                           placeholder="Enter your email"
                           required>


                    <label for="password">PASSWORD</label>

                    <input type="password"
                           id="password"
                           name="password"
                           placeholder="Create a password"
                           required>


                    <label for="confirm-password">CONFIRM PASSWORD</label>

                    <input type="password"
                           id="confirm-password"
                           name="confirm-password"
                           placeholder="Confirm your password"
                           required>


                    <button type="submit" class="register-btn">
                        CREATE ACCOUNT
                    </button>

                </form>

                <p class="login-text">
                    Already have an account?
                    <a href="login.php">Login</a>
                </p>

            </div>

        </div>

    </section>


    <script src="script.js"></script>

</body>

</html>