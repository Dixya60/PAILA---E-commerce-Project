
<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

require_once '../config/database.php';

if (!isset($_GET['id']) || $_GET['id'] === '') {
    header("Location: manage_products.php");
    exit();
}

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("s", $id);
$stmt->execute();

$result = $stmt->get_result();
$product = $result->fetch_assoc();
$stmt->close();

if (!$product) {
    die("Product not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product | PAILA Admin</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f3ee;
            color: #171717;
            padding: 30px;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        h1 {
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 15px;
        }

        textarea {
            min-height: 100px;
        }

        .current-image {
            width: 100px;
            height: 100px;
            object-fit: cover;
            display: block;
            margin-top: 10px;
        }

        button {
            margin-top: 25px;
            padding: 13px 22px;
            background: #171717;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .back {
            display: inline-block;
            margin-top: 20px;
            color: #171717;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Edit Product</h1>

    <form action="update_product.php" method="POST"
          enctype="multipart/form-data">

        <input type="hidden" name="id"
               value="<?php echo htmlspecialchars($product['id']); ?>">

        <label>Product ID</label>
        <input type="text"
               value="<?php echo htmlspecialchars($product['id']); ?>"
               disabled>

        <label>Product Name</label>
        <input type="text" name="name"
               value="<?php echo htmlspecialchars($product['name']); ?>"
               required>

        <label>Category</label>
        <input type="text" name="category"
               value="<?php echo htmlspecialchars($product['category']); ?>"
               required>

        <label>Original Price (Rs.)</label>
        <input type="number" name="price" step="0.01" min="0.01"
               value="<?php echo htmlspecialchars($product['price']); ?>"
               required>

        <label>Sale Price (Rs.)</label>
        <input type="number" name="sale_price" step="0.01" min="0"
               value="<?php echo htmlspecialchars($product['sale_price'] ?? ''); ?>">

        <label>Current Front Image</label>
        <img class="current-image"
             src="../<?php echo htmlspecialchars($product['image']); ?>"
             alt="Front image">

        <label>Choose New Front Image (optional)</label>
        <input type="file" name="image" accept="image/jpeg,image/png,image/webp">

        <label>Current Back Image</label>
        <img class="current-image"
             src="../<?php echo htmlspecialchars($product['back_image']); ?>"
             alt="Back image">

        <label>Choose New Back Image (optional)</label>
        <input type="file" name="back_image" accept="image/jpeg,image/png,image/webp">

        <label>Description</label>
        <textarea name="description"><?php echo htmlspecialchars($product['description'] ?? ''); ?></textarea>

        <button type="submit">Update Product</button>

    </form>

    <a href="manage_products.php" class="back">← Back to Products</a>

</div>

</body>
</html>
