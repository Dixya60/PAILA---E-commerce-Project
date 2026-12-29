
<?php
session_start();

header("Content-Type: application/json");

require_once __DIR__ . "/config/database.php";

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["success" => false, "message" => "Please log in."]);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["success" => false, "message" => "Invalid request."]);
    exit();
}

$user_id = (int) $_SESSION['user_id'];
$product_id = $_POST['product_id'] ?? '';
$size = $_POST['size'] ?? '';
$quantity = filter_var($_POST['quantity'] ?? null, FILTER_VALIDATE_INT);

if (
    $product_id === '' ||
    !in_array($size, ['36', '37', '38', '39', '40', '41', '42'], true) ||
    $quantity === false ||
    $quantity < 1 ||
    $quantity > 99
) {
    echo json_encode(["success" => false, "message" => "Invalid details."]);
    exit();
}

$stmt = $conn->prepare("
    UPDATE cart
    SET quantity = ?
    WHERE user_id = ? AND product_id = ? AND size = ?
");

$stmt->bind_param("iiss", $quantity, $user_id, $product_id, $size);
$stmt->execute();

echo json_encode([
    "success" => $stmt->affected_rows >= 0,
    "message" => "Bag updated."
]);

$stmt->close();
$conn->close();
?>
