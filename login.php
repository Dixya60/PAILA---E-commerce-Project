<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PAILA | Login</title>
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


    <!-- ================= LOGIN PART ================= -->

    <section class="login-section">

    <div class="login-content">
        <p class="login-name" id="loginName">
            Guest
        </p>

        <p class="login-subtitle">
            Welcome to PAILA !
        </p>

        <div class="login-box">

            <h1>LOGIN</h1>

            <form class="login-form">

                <label for="username">USERNAME</label>

                <input type="text"
                       id="username"
                       name="username"
                       placeholder="Enter your username"
                       required>


                <label for="password">PASSWORD</label>

                <input type="password"
                       id="password"
                       name="password"
                       placeholder="Enter your password"
                       required>


                <button type="submit" class="login-btn">
                    LOGIN
                </button>

            </form>

            <p class="register-text">
                Don't have an account?
                <a href="register.php">Register</a>
            </p>

        </div>
    </section>

    <script src="script.js"></script>

</body>

</html>