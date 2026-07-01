<?php
include('../config/database.php'); // Kết nối cơ sở dữ liệu
header('Content-Type: application/json');

$username = $_POST['username'] ?? '';
$email = $_POST['email'] ?? '';

$response = [
    'usernameExists' => false,
    'emailExists' => false
];

// Kiểm tra username
if ($username) {
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $response['usernameExists'] = $stmt->fetch() ? true : false;
}

// Kiểm tra email
if ($email) {
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $response['emailExists'] = $stmt->fetch() ? true : false;
}

echo json_encode($response);
?>