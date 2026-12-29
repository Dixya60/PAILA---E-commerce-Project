
<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

require_once '../config/database.php';

$sql = "SELECT * FROM products ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products | PAILA Admin</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #f5f3ee;
            color: #171717;
        }

        h1 {
            margin-bottom: 10px;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
        }

        a {
            text-decoration: none;
            color: #171717;
        }

        .back {
            padding: 10px 18px;
            background: #171717;
            color: white;
            border-radius: 5px;
        }

        .table-container {
            overflow-x: auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #171717;
            color: white;
        }

        img {
            width: 65px;
            height: 65px;
            object-fit: cover;
        }
        .add-btn {
            display: inline-block;
            margin-top: 15px;
            padding: 12px 20px;
            background: #171717;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
        }

.add-btn:hover {
    background: #444;
}
    </style>
</head>

<body>

    <div class="top">
        <div>
            <h1>Manage Products</h1>
            <a href="add_product.php" class="add-btn">+ Add New Product</a>
            <p>View all products available in PAILA.</p>
        </div>

        <a href="dashboard.php" class="back">BACK TO DASHBOARD</a>
    </div>

    <div class="table-container">

        <table>
            <tr>
                <th>Image</th>
                <th>Product ID</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Sale Price</th>
                <th>Actions</th>
            </tr>

            <?php if ($result && $result->num_rows > 0): ?>

                <?php while ($product = $result->fetch_assoc()): ?>

                    <tr>
                        <td>
                            <img src="../<?php echo htmlspecialchars($product['image']); ?>"
                                 alt="Product image">
                        </td>

                        <td><?php echo htmlspecialchars($product['id']); ?></td>

                        <td><?php echo htmlspecialchars($product['name']); ?></td>

                        <td><?php echo htmlspecialchars($product['category']); ?></td>

                        <td>Rs. <?php echo htmlspecialchars($product['price']); ?></td>

                        <td>
        <?php
        echo $product['sale_price'] !== null
            ? 'Rs. ' . htmlspecialchars($product['sale_price'])
            : '—';
        ?>
    </td>

    <td>
        <a href="edit_product.php?id=<?php echo urlencode($product['id']); ?>">
            Edit
        </a>

        |<form action="delete_product.php" method="POST"
            style="display:inline;"
            onsubmit="return confirm('Are you sure you want to delete this product?');">

            <input type="hidden" name="id"
                value="<?php echo htmlspecialchars($product['id']); ?>">

            <button type="submit"
                    style="background:#b22222; color:white; border:none;
                        padding:7px 12px; border-radius:4px; cursor:pointer;">
                Delete
            </button>
        </form>

        
    </td>
                    </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>
                    <td colspan="6">No products found.</td>
                </tr>

            <?php endif; ?>

        </table>

    </div>

</body>
</html>
