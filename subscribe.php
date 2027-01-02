<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/mail.php';

$email = trim($_POST['email'] ?? '');

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $icon = "!";
    $title = "Invalid email";
    $message = "Please enter a valid email address.";
} else {
    $stmt = $conn->prepare("INSERT IGNORE INTO subscribers (email) VALUES (?)");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    if ($stmt->affected_rows === 0) {
        $icon = "i";
        $title = "Already subscribed";
        $message = "This email is already on our list.";
    } else {
        $icon = "✓";
        $title = "Thank you!";
        $message = sendWelcomeEmail($email)
    ? "You have subscribed to PAILA. Check your email."
    : "You have subscribed to PAILA, but the email could not be sent.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Newsletter | PAILA</title>
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f4f1ec;
            font-family: Arial, sans-serif;
        }
        .card {
            background: #fff;
            padding: 45px 35px;
            width: 90%;
            max-width: 380px;
            text-align: center;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }
        .icon {
            width: 60px;
            height: 60px;
            line-height: 60px;
            margin: 0 auto 20px;
            border-radius: 50%;
            background: #6b2e2e;
            color: #fff;
            font-size: 28px;
        }
        h1 { margin: 0 0 10px; font-size: 24px; color: #222; }
        p  { color: #666; margin-bottom: 30px; }
        a {
            display: inline-block;
            padding: 12px 30px;
            background: #6b2e2e;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
        }
        a:hover { background: #4d1f1f; }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon"><?= $icon ?></div>
        <h1><?= $title ?></h1>
        <p><?= $message ?></p>
        <a href="index.php">Back to Home</a>
    </div>
</body>
</html>