
<?php
session_start();

header("Content-Type: application/json");

require_once __DIR__ . "/config/database.php";

if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        "success" => false,
        "message" => "Please log in."
    ]);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode([
        "success" => false,
        "message" => "Invalid request."
    ]);
    exit();
}

$user_id = (int) $_SESSION['user_id'];
$product_id = $_POST['product_id'] ?? '';
$size = $_POST['size'] ?? '';

if (
    $product_id === '' ||
    !in_array($size, ['36', '37', '38', '39', '40', '41', '42'], true)
) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid product details."
    ]);
    exit();
}

$stmt = $conn->prepare("
    DELETE FROM cart
    WHERE user_id = ? AND product_id = ? AND size = ?
");

$stmt->bind_param("iss", $user_id, $product_id, $size);
$stmt->execute();

echo json_encode([
    "success" => true,
    "message" => "Product removed from your Bag."
]);

$stmt->close();
$conn->close();
?>
