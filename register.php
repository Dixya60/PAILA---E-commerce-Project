
<?php
require_once __DIR__ . '/config/database.php';

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $full_name = trim($_POST["full_name"]);
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    // Check whether passwords match
    if ($password !== $confirm_password) {

        $error = "Passwords do not match.";

    } else {

        // Check whether email or username already exists
        $check = $conn->prepare(
            "SELECT email, username FROM users WHERE email = ? OR username = ?"
        );

        $check->bind_param("ss", $email, $username);
        $check->execute();

        $result = $check->get_result();

        if ($result->num_rows > 0) {

            $existingUser = $result->fetch_assoc();

            if ($existingUser["email"] === $email) {
                $error = "This email is already registered.";
            } else {
                $error = "This username is already taken.";
            }

        } else {

            // Securely hash the password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert new user into database
            $insert = $conn->prepare(
                "INSERT INTO users (full_name, email, username, password)
                 VALUES (?, ?, ?, ?)"
            );

            $insert->bind_param(
                "ssss",
                $full_name,
                $email,
                $username,
                $hashed_password
            );

            if ($insert->execute()) {

                $success = "Account created successfully! You can now log in.";

            } else {

                $error = "Registration failed. Please try again.";

            }

            $insert->close();
        }

        $check->close();
    }
}
?>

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

                <?php if ($error !== ""): ?>
                    <p style="color: red; font-size: 13px; margin-bottom: 15px;">
                        <?php echo htmlspecialchars($error); ?>
                    </p>
                <?php endif; ?>

                <?php if ($success !== ""): ?>
                    <p style="color: green; font-size: 13px; margin-bottom: 15px;">
                        <?php echo htmlspecialchars($success); ?>
                        <a href="login.php">Login here</a>
                    </p>
                <?php endif; ?>

                <form class="register-form" method="POST" action="">

                    <label for="fullname">FULL NAME</label>

                    <input type="text"
                           id="fullname"
                           name="full_name"
                           placeholder="Enter your full name"
                           value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>"
                           required>


                    <label for="username">USERNAME</label>

                    <input type="text"
                           id="username"
                           name="username"
                           placeholder="Choose a username"
                           value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>"
                           required>


                    <label for="email">EMAIL</label>

                    <input type="email"
                           id="email"
                           name="email"
                           placeholder="Enter your email"
                           value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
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
                           name="confirm_password"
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
