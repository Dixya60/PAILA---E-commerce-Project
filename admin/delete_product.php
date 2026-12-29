
<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

require_once '../config/database.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Invalid request.");
}

$id = $_POST['id'] ?? '';

if ($id === '') {
    die("Product ID is missing.");
}

// Find product images
$stmt = $conn->prepare(
    "SELECT image, back_image FROM products WHERE id = ?"
);
$stmt->bind_param("s", $id);
$stmt->execute();

$product = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$product) {
    die("Product not found.");
}

// Delete product from database
$stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
$stmt->bind_param("s", $id);

if ($stmt->execute()) {
    $stmt->close();

    // Remove uploaded images only if they are inside the products folder
    foreach (['image', 'back_image'] as $field) {
        $path = $product[$field];

        if (strpos($path, 'Images/products/') === 0) {
            $fullPath = '../' . $path;

            if (is_file($fullPath)) {
                unlink($fullPath);
            }
        }
    }

    header("Location: manage_products.php?deleted=success");
    exit();
}

$error = $stmt->error;
$stmt->close();

die("Could not delete product: " . htmlspecialchars($error));
?>
