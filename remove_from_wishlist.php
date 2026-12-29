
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

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode([
        "success" => false,
        "message" => "Invalid request."
    ]);
    exit();
}

$user_id = (int) $_SESSION['user_id'];
$product_id = $_POST['product_id'] ?? '';

if ($product_id === '') {
    echo json_encode([
        "success" => false,
        "message" => "Invalid product."
    ]);
    exit();
}

$stmt = $conn->prepare("
    DELETE FROM wishlist
    WHERE user_id = ? AND product_id = ?
");

$stmt->bind_param("is", $user_id, $product_id);

if ($stmt->execute()) {

    echo json_encode([
        "success" => true,
        "message" => "Product removed from your Wishlist."
    ]);

} else {

    echo json_encode([
        "success" => false,
        "message" => "Unable to remove product."
    ]);

}

$stmt->close();
$conn->close();
?>
