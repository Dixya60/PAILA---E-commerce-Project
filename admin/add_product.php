
<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product | PAILA Admin</title>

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
            resize: vertical;
            min-height: 100px;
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

    <h1>Add New Product</h1>

    <form action="save_product.php" method="POST" enctype="multipart/form-data">

        <label>Product ID</label>
        <input type="text" name="id" placeholder="Example: sport1" required>

        <label>Product Name</label>
        <input type="text" name="name" required>

        <label>Category</label>
        <input type="text" name="category" placeholder="Example: Sports" required>

        <label>Original Price (Rs.)</label>
        <input type="number" name="price" step="0.01" min="0.01" required>

        <label>Sale Price (Rs.)</label>
        <input type="number" name="sale_price" step="0.01" min="0">

        <label>Front Image</label>
        <input type="file" name="image" accept="image/*" required>

        <label>Back Image</label>
        <input type="file" name="back_image" accept="image/*" required>

        <label>Description</label>
        <textarea name="description" placeholder="Enter product description"></textarea>

        <button type="submit">Save Product</button>

    </form>

    <a href="manage_products.php" class="back">← Back to Products</a>

</div>

</body>
</html>
