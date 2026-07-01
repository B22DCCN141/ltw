<?php
session_start();

try {
    // Kết nối tới cơ sở dữ liệu bằng PDO với cổng 3307
    $dsn = "mysql:host=localhost;port=3307;dbname=user_db;charset=utf8mb4";
    $pdo = new PDO($dsn, "root", "", [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $username = $_POST['username'];
        $password = $_POST['password'];

        // Truy vấn lấy thông tin người dùng
        $sql = "SELECT * FROM users WHERE username = :username AND password = :password";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['username' => $username, 'password' => $password]);
        $user = $stmt->fetch();

        if ($user) {
            $_SESSION['user'] = [
                'username' => $user['username'],
                'fullname' => $user['fullname'],
                'tel' => $user['tel'],
                'address' => $user['address'],
                'email' => $user['email'],
                'role' => $user['role'],
                'avatar' => $user['avatar']
            ];
            header("Location: index.php");
            exit();
        } else {
            echo "Tài khoản hoặc mật khẩu không đúng!";
        }
    }
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>