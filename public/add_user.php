<?php
session_start();
include('../config/database.php'); // Kết nối cơ sở dữ liệu

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Lấy dữ liệu từ form
    $fullname = $_POST['fullname'] ?? '';
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $ngaysinh = $_POST['ngaysinh'] ?? '';
    $address = $_POST['address'] ?? '';
    $email = $_POST['email'] ?? '';
    $tel = $_POST['tel'] ?? '';
    $role = $_POST['role'] ?? 'user';
    $phanloai = $_POST['phanloai'] ?? 'moi';

    // Mã hóa mật khẩu
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Xử lý upload ảnh đại diện
    $avatar = '';
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../uploads/';
        $avatarName = uniqid() . '_' . basename($_FILES['avatar']['name']);
        $avatarPath = $uploadDir . $avatarName;
        if (move_uploaded_file($_FILES['avatar']['tmp_name'], $avatarPath)) {
            $avatar = $avatarPath;
        }
    }

    // Kiểm tra xem username hoặc email đã tồn tại chưa
    $checkStmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $checkStmt->execute([$username, $email]);
    if ($checkStmt->fetch()) {
        $_SESSION['msg'] = "Tên đăng nhập hoặc email đã tồn tại!";
        header("Location: admin.php");
        exit();
    }

    // Thêm người dùng vào cơ sở dữ liệu
    $stmt = $conn->prepare("INSERT INTO users (fullname, username, password, ngaysinh, address, email, tel, role, phanloai, avatar, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
    $success = $stmt->execute([$fullname, $username, $hashed_password, $ngaysinh, $address, $email, $tel, $role, $phanloai, $avatar]);

    if ($success) {
        $_SESSION['msg'] = "Thêm khách hàng thành công!";
    } else {
        $_SESSION['msg'] = "Lỗi khi thêm khách hàng!";
    }

    header("Location: admin.php");
    exit();
}
?>