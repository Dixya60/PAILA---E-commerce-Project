
<?php
session_start();

require_once __DIR__ . '/config/database.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        "success" => false,
        "message" => "Please log in first."
    ]);
    exit;
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT 
            products.id,
            products.name,
            products.price,
            products.sale_price,
            products.image
        FROM wishlist
        INNER JOIN products
        ON wishlist.product_id = products.id
        WHERE wishlist.user_id = ?";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode([
        "success" => false,
        "message" => "Database query failed."
    ]);
    exit;
}

$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

$items = [];

while ($row = $result->fetch_assoc()) {

    $items[] = [
        "id" => $row['id'],
        "name" => $row['name'],
        "price" => (
            $row['sale_price'] !== null &&
            $row['sale_price'] > 0
        ) ? $row['sale_price'] : $row['price'],
        "image" => $row['image']
    ];

}

echo json_encode([
    "success" => true,
    "items" => $items
]);

$stmt->close();
$conn->close();
?>
