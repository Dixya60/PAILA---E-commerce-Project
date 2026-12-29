
<?php
session_start();

require_once '../config/database.php';

$customer_count = 0;

$result = $conn->query("SELECT COUNT(*) AS total FROM users");

if ($result) {
    $customer_count = $result->fetch_assoc()['total'];
}

$order_count = 0;

$result = $conn->query("SELECT COUNT(*) AS total FROM orders");

if ($result) {
    $order_count = $result->fetch_assoc()['total'];
}

$product_count = 0;

$result = $conn->query("SELECT COUNT(*) AS total FROM products");

if ($result) {
    $product_count = $result->fetch_assoc()['total'];
}

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PAILA | Admin Dashboard</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f3ee;
            color: #171717;
        }

        header {
            background: #171717;
            color: white;
            padding: 22px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 {
            letter-spacing: 3px;
        }

        header a {
            color: white;
            text-decoration: none;
        }

        .welcome {
            padding: 40px 40px;
             text-align: center;
            
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            padding: 0 40px;
        }

        .card {
            background: white;
            padding: 35px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 3px 15px rgba(0,0,0,0.05);
        }

        .card h2 {
            margin-bottom: 12px;
        }

        @media (max-width: 700px) {
            .cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<header>
    <h1>PAILA ADMIN</h1>
    <a href="admin_logout.php"
        onclick="return confirm('Are you sure you want to logout?');">
        LOGOUT
    </a>
</header>

<section class="welcome">
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!</h2>
    <p>Manage your PAILA store from here.</p>
</section>

<section class="cards">

    <a href="manage_products.php" class="card"
    style="text-decoration: none; color: inherit;">

        <h2>Products</h2>
        <h1><?php echo $product_count; ?></h1>
        <p>Total Products</p>
    </a>

   <a href="manage_orders.php" class="card"
    style="text-decoration: none; color: inherit;">

        <h2>Orders</h2>
        <h1><?php echo $order_count; ?></h1>
        <p>Total Orders</p>
    </a>

   <a href="manage_customers.php" class="card"
    style="text-decoration: none; color: inherit;">

        <h2>Customers</h2>
        <h1><?php echo $customer_count; ?></h1>
        <p>Registered Customers</p>
   </a>
</section>

</body>
</html>
