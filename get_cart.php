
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

$sql = "
    SELECT
        cart.product_id AS id,
        products.name,
        products.price,
        products.sale_price,
        products.image,
        cart.size,
        cart.quantity
    FROM cart
    INNER JOIN products
        ON cart.product_id = products.id
    WHERE cart.user_id = ?
    ORDER BY cart.created_at DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

$items = [];

while ($row = $result->fetch_assoc()) {

    $price = ($row['sale_price'] !== null && $row['sale_price'] > 0)
        ? (float) $row['sale_price']
        : (float) $row['price'];

    $items[] = [
        "id" => $row['id'],
        "name" => $row['name'],
        "price" => $price,
        "image" => $row['image'],
        "size" => $row['size'],
        "quantity" => (int) $row['quantity']
    ];
}

echo json_encode([
    "success" => true,
    "items" => $items
]);

$stmt->close();
$conn->close();
?>
