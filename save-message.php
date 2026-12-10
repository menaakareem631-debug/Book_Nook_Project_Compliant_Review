<?php
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../contact.php'); exit;
}


$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');


if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL) || !$message || !$conn) {
    header('Location: ../contact.php?error=1'); exit;
}


$stmt = $conn->prepare("INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $name, $email, $message);


if ($stmt->execute()) {
    $stmt->close(); header('Location: ../contact.php?sent=1'); exit;
}


$stmt->close(); header('Location: ../contact.php?error=1'); exit;
?>