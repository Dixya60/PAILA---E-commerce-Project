
<?php
session_start();

header("Content-Type: application/json");

require_once __DIR__ . "/config/database.php";

if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        "success" => false,
        "message" => "Please log in first."
    ]);
    exit();
}

$user_id = (int) $_SESSION['user_id'];
$product_id = $_POST['product_id'] ?? '';

if (empty($product_id)) {
    echo json_encode([
        "success" => false,
        "message" => "Product ID is required."
    ]);
    exit();
}

// Check whether product exists
$check = $conn->prepare(
    "SELECT id FROM products WHERE id = ?"
);
$check->bind_param("s", $product_id);
$check->execute();

$product = $check->get_result();

if ($product->num_rows === 0) {
    echo json_encode([
        "success" => false,
        "message" => "Product not found."
    ]);
    exit();
}

$check->close();

// Add product to wishlist
$sql = "
    INSERT INTO wishlist (user_id, product_id)
    VALUES (?, ?)
    ON DUPLICATE KEY UPDATE product_id = VALUES(product_id)
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("is", $user_id, $product_id);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Product added to Wishlist."
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Unable to add product."
    ]);
}

$stmt->close();
$conn->close();
?>
