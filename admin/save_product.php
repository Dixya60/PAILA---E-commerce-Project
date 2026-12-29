
<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

require_once '../config/database.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: add_product.php");
    exit();
}

// Get form values
$id = trim($_POST['id'] ?? '');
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

// Upload folder
$uploadDir = '../Images/products/';

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// Function to upload images
function uploadProductImage($file, $uploadDir) {

    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }

    $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

    $fileInfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $fileInfo->file($file['tmp_name']);

    if (!in_array($mimeType, $allowedTypes, true)) {
        return false;
    }

    $extension = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ][$mimeType];

    $filename = bin2hex(random_bytes(16)) . '.' . $extension;
    $destination = $uploadDir . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        return false;
    }

    return 'Images/products/' . $filename;
}

// Upload both images
$image = uploadProductImage($_FILES['image'] ?? null, $uploadDir);
$back_image = uploadProductImage($_FILES['back_image'] ?? null, $uploadDir);

if (!$image || !$back_image) {
    if ($image) {
        @unlink('../' . $image);
    }

    if ($back_image) {
        @unlink('../' . $back_image);
    }

    die("Image upload failed. Please use JPG, PNG or WEBP images and try again.");
}

// Convert empty sale price to NULL
$sale_price = ($sale_price === '') ? null : (float)$sale_price;

$sql = "INSERT INTO products
        (id, name, category, price, sale_price, image, back_image, description)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Database error: " . htmlspecialchars($conn->error));
}

$stmt->bind_param(
    "sssdssss",
    $id,
    $name,
    $category,
    $price,
    $sale_price,
    $image,
    $back_image,
    $description
);

if ($stmt->execute()) {
    $stmt->close();
    header("Location: manage_products.php?added=success");
    exit();
}

$error = $stmt->error;
$stmt->close();

@unlink('../' . $image);
@unlink('../' . $back_image);

if (strpos($error, 'Duplicate entry') !== false) {
    die("This Product ID already exists. Please use a different ID.");
}

die("Could not save product: " . htmlspecialchars($error));
?>
