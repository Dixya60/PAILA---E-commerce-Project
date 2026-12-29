
<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

require_once '../config/database.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: manage_products.php");
    exit();
}

$id = $_POST['id'] ?? '';
$name = trim($_POST['name'] ?? '');
$category = trim($_POST['category'] ?? '');
$price = $_POST['price'] ?? '';
$sale_price = $_POST['sale_price'] ?? '';
$description = trim($_POST['description'] ?? '');

if ($id === '' || $name === '' || $category === '' ||
    !is_numeric($price) || (float)$price <= 0) {
    die("Please enter valid product details.");
}

if ($sale_price !== '' &&
    (!is_numeric($sale_price) || (float)$sale_price < 0)) {
    die("Please enter a valid sale price.");
}

// Get existing images
$stmt = $conn->prepare("SELECT image, back_image FROM products WHERE id = ?");
$stmt->bind_param("s", $id);
$stmt->execute();
$existing = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$existing) {
    die("Product not found.");
}

$uploadDir = '../Images/products/';

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// Upload optional replacement image
function uploadNewImage($file, $uploadDir) {
    if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }

    $fileInfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $fileInfo->file($file['tmp_name']);

    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    if (!isset($allowedTypes[$mimeType])) {
        return false;
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mimeType];

    if (!move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
        return false;
    }

    return 'Images/products/' . $filename;
}

$newImage = uploadNewImage($_FILES['image'] ?? null, $uploadDir);
$newBackImage = uploadNewImage($_FILES['back_image'] ?? null, $uploadDir);

if ($newImage === false || $newBackImage === false) {
    if ($newImage) {
        @unlink('../' . $newImage);
    }

    if ($newBackImage) {
        @unlink('../' . $newBackImage);
    }

    die("Image upload failed. Please use JPG, PNG or WEBP.");
}

$image = $newImage ?? $existing['image'];
$back_image = $newBackImage ?? $existing['back_image'];

$sale_price = ($sale_price === '') ? null : (float)$sale_price;

$sql = "UPDATE products
        SET name = ?, category = ?, price = ?, sale_price = ?,
            image = ?, back_image = ?, description = ?
        WHERE id = ?";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Database error: " . htmlspecialchars($conn->error));
}

$stmt->bind_param(
    "ssdsssss",
    $name,
    $category,
    $price,
    $sale_price,
    $image,
    $back_image,
    $description,
    $id
);

if ($stmt->execute()) {
    $stmt->close();

    // Remove old images only after successful database update
    if ($newImage && $existing['image'] !== $newImage) {
        @unlink('../' . $existing['image']);
    }

    if ($newBackImage && $existing['back_image'] !== $newBackImage) {
        @unlink('../' . $existing['back_image']);
    }

    header("Location: manage_products.php?updated=success");
    exit();
}

$error = $stmt->error;
$stmt->close();

if ($newImage) {
    @unlink('../' . $newImage);
}

if ($newBackImage) {
    @unlink('../' . $newBackImage);
}

die("Could not update product: " . htmlspecialchars($error));
?>
