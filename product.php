<?php
require_once __DIR__ . '/config/database.php';

$id = $_GET['id'] ?? '';
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("s", $id);
$stmt->execute();
$p = $stmt->get_result()->fetch_assoc();

if (!$p) {
    http_response_code(404);
    die("Product not found.");
}

function e($text) { return htmlspecialchars($text ?? ''); }
$price = $p['sale_price'] > 0 ? $p['sale_price'] : $p['price'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($p['name']) ?> - <?= e($p['category']) ?> | PAILA</title>
    <meta name="description" content="Buy <?= e($p['name']) ?> at PAILA for Rs. <?= e($price) ?>. <?= e($p['description']) ?>">
    <style>
        body { margin:0; font-family:Arial,sans-serif; background:#f4f1ec; color:#222; }
        header { background:#6b2e2e; padding:18px 30px; }
        header a { color:#fff; text-decoration:none; margin-right:25px; }
        .box { max-width:850px; margin:40px auto; background:#fff; padding:30px;
               display:flex; flex-wrap:wrap; gap:30px; border-radius:10px; }
        .box img { flex:1; min-width:250px; width:100%; max-width:380px; object-fit:contain; }
        .info { flex:1; min-width:250px; }
        .price { color:#6b2e2e; font-size:22px; font-weight:bold; }
        .btn { display:inline-block; background:#6b2e2e; color:#fff; padding:12px 28px;
               text-decoration:none; border-radius:5px; }
    </style>
</head>
<body>
    <header><a href="index.php">Home</a><a href="shop.php">Shop</a></header>
    <main class="box">
        <img src="<?= e($p['image']) ?>" alt="<?= e($p['name']) ?> <?= e($p['category']) ?>">
        <div class="info">
            <h1><?= e($p['name']) ?></h1>
            <p><?= e($p['category']) ?></p>
            <p class="price">Rs. <?= e($price) ?></p>
            <p><?= e($p['description']) ?></p>
            <a class="btn" href="shop.php">Back to Shop</a>
        </div>
    </main>
</body>
</html>