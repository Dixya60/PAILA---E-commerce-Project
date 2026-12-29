<?php
require_once '../config/database.php';

$username = 'admin';
$newPassword = '#admin@123';

$hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

$sql = "UPDATE admins SET password = ? WHERE username = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $hashedPassword, $username);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    echo "Admin password updated successfully!";
} else {
    echo "Password update failed. Check the admin account.";
}

$stmt->close();
$conn->close();
?>