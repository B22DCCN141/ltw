<?php
session_start();
include('../config/database.php');

// Kiểm tra phương thức POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: admin.php#customer-management");
    exit();
}

// Lấy dữ liệu từ form
$id = $_POST['id'] ?? null;
$fullname = trim($_POST['fullname'] ?? '');
$ngaysinh = $_POST['ngaysinh'] ?? null;
$email = trim($_POST['email'] ?? '');
$tel = trim($_POST['tel'] ?? '');
$role = $_POST['role'] ?? '';
$phanloai = $_POST['phanloai'] ?? '';
$address = trim($_POST['address'] ?? '');
$password = $_POST['password'] ?? '';
$avatar = $_FILES['avatar']['name'] ?? '';

// Kiểm tra dữ liệu bắt buộc
if (!$id || !$fullname || !$email || !$tel || !$role || !$phanloai || !$address) {
    $_SESSION['msg'] = "Vui lòng điền đầy đủ các trường bắt buộc.";
    header("Location: admin.php#customer-management");
    exit();
}

// Kiểm tra email hợp lệ
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['msg'] = "Email không hợp lệ.";
    header("Location: admin.php#customer-management");
    exit();
}

// Kiểm tra email có bị trùng (trừ email của chính user đang chỉnh sửa)
$checkEmailStmt = $conn->prepare("SELECT id FROM users WHERE email = :email AND id != :id");
$checkEmailStmt->bindParam(':email', $email);
$checkEmailStmt->bindParam(':id', $id, PDO::PARAM_INT);
$checkEmailStmt->execute();
if ($checkEmailStmt->rowCount() > 0) {
    $_SESSION['msg'] = "Email đã được sử dụng.";
    header("Location: admin.php#customer-management");
    exit();
}

// Xử lý ảnh đại diện
$avatarPath = null;
if (!empty($avatar)) {
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
    $ext = strtolower(pathinfo($avatar, PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExtensions)) {
        $_SESSION['msg'] = "Định dạng ảnh không hợp lệ. Chỉ chấp nhận JPG, JPEG, PNG, GIF.";
        header("Location: admin.php#customer-management");
        exit();
    }

    $uploadDir = '../uploads/';
    $avatarName = uniqid() . '.' . $ext;
    $avatarPath = $uploadDir . $avatarName;

    if (!move_uploaded_file($_FILES['avatar']['tmp_name'], $avatarPath)) {
        $_SESSION['msg'] = "Lỗi khi tải lên ảnh đại diện.";
        header("Location: admin.php#customer-management");
        exit();
    }

    // Xóa ảnh cũ nếu có
    $oldAvatarStmt = $conn->prepare("SELECT avatar FROM users WHERE id = :id");
    $oldAvatarStmt->bindParam(':id', $id, PDO::PARAM_INT);
    $oldAvatarStmt->execute();
    $oldAvatar = $oldAvatarStmt->fetchColumn();
    if ($oldAvatar && file_exists($oldAvatar)) {
        unlink($oldAvatar);
    }
}

// Chuẩn bị câu truy vấn cập nhật
$sql = "UPDATE users SET 
    fullname = :fullname,
    ngaysinh = :ngaysinh,
    email = :email,
    tel = :tel,
    role = :role,
    phanloai = :phanloai,
    address = :address";
$params = [
    ':fullname' => $fullname,
    ':ngaysinh' => $ngaysinh ?: null,
    ':email' => $email,
    ':tel' => $tel,
    ':role' => $role,
    ':phanloai' => $phanloai,
    ':address' => $address,
    ':id' => $id
];

// Cập nhật mật khẩu nếu có (KHÔNG mã hóa)
if (!empty($password)) {
    $sql .= ", password = :password";
    $params[':password'] = $password;
}


// Cập nhật ảnh đại diện nếu có
if ($avatarPath) {
    $sql .= ", avatar = :avatar";
    $params[':avatar'] = $avatarPath;
}

$sql .= " WHERE id = :id";

try {
    $stmt = $conn->prepare($sql);
    if ($stmt->execute($params)) {
        $_SESSION['msg'] = "Cập nhật khách hàng thành công.";
        header("Location: admin.php#customer-management");
        exit();
    } else {
        $_SESSION['msg'] = "Lỗi khi cập nhật khách hàng.";
        header("Location: admin.php#customer-management");
        exit();
    }
} catch (PDOException $e) {
    $_SESSION['msg'] = "Lỗi cơ sở dữ liệu: " . $e->getMessage();
    header("Location: admin.php#customer-management");
    exit();
}
?>