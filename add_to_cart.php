
<?php
session_start();

header("Content-Type: application/json");

require_once __DIR__ . "/config/database.php";

// Check login
if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        "success" => false,
        "message" => "Please log in first."
    ]);
    exit();
}

// Accept only POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode([
        "success" => false,
        "message" => "Invalid request."
    ]);
    exit();
}

// Get submitted values
$product_id = $_POST['product_id'] ?? '';
$size = $_POST['size'] ?? '';
$quantity = filter_var(
    $_POST['quantity'] ?? null,
    FILTER_VALIDATE_INT
);

// Validate values
if (
    $product_id === '' ||
    !in_array($size, ['36', '37', '38', '39', '40', '41', '42'], true) ||
    $quantity === false ||
    $quantity < 1 ||
    $quantity > 99
) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid product details."
    ]);
    exit();
}

// Save item to cart
$stmt = $conn->prepare("
    INSERT INTO cart (user_id, product_id, size, quantity)
    VALUES (?, ?, ?, ?)
    ON DUPLICATE KEY UPDATE quantity = quantity + VALUES(quantity)
");

$user_id = (int) $_SESSION['user_id'];

$stmt->bind_param(
    "issi",
    $user_id,
    $product_id,
    $size,
    $quantity
);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Product added to your Bag."
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Unable to add product to your Bag."
    ]);
}

$stmt->close();
$conn->close();
?>
