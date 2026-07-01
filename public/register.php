<?php
session_start();
include('config/database.php'); // Kết nối cơ sở dữ liệu

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Lấy dữ liệu từ form
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $fullname = $_POST['fullname'] ?? '';
    $ngaysinh = $_POST['ngaysinh'] ?? '';
    $email = $_POST['email'] ?? '';
    $tel = $_POST['tel'] ?? '';
    $address = $_POST['address'] ?? '';
    $role = 'customer'; // Mặc định
    $phanloai = 'moi'; // Mặc định

    // Kiểm tra mật khẩu khớp
    if ($password !== $confirm_password) {
        $_SESSION['msg'] = "Mật khẩu và nhập lại mật khẩu không khớp!";
        header("Location: index.php");
        exit();
    }

    // Mã hóa mật khẩu
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Xử lý upload ảnh đại diện
    $avatar = 'assets/images/img.png'; // Ảnh mặc định nếu không upload
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/avatars/';
        $avatarName = uniqid() . '_' . basename($_FILES['avatar']['name']);
        $avatarPath = $uploadDir . $avatarName;
        if (move_uploaded_file($_FILES['avatar']['tmp_name'], $avatarPath)) {
            $avatar = $avatarPath;
        }
    }

    // Kiểm tra trùng username hoặc email
    $checkStmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $checkStmt->execute([$username, $email]);
    if ($checkStmt->fetch()) {
        $_SESSION['msg'] = "Tên đăng nhập hoặc email đã tồn tại!";
        header("Location: index.php");
        exit();
    }

    // Thêm người dùng vào cơ sở dữ liệu
    $stmt = $pdo->prepare("
        INSERT INTO users (username, password, fullname, ngaysinh, email, tel, address, role, phanloai, avatar, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
    ");
    $success = $stmt->execute([$username, $hashed_password, $fullname, $ngaysinh, $email, $tel, $address, $role, $phanloai, $avatar]);

    if ($success) {
        $_SESSION['msg'] = "Đăng ký thành công! Vui lòng đăng nhập.";
        header("Location: index.php");
        exit();
    } else {
        $_SESSION['msg'] = "Lỗi khi đăng ký!";
        header("Location: index.php");
        exit();
    }
}
?>