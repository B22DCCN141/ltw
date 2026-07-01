<?php
include('../config/database.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $tieude = $_POST['tieude'] ?? '';
    $noidung = $_POST['noidung'] ?? '';
    $ngaydang = $_POST['ngaydang'] ?? '';
    $nguoitao_id = $_POST['nguoitao_id'] ?? null;

    if ($id && $tieude && $noidung && $ngaydang && $nguoitao_id) {
        $sql = "UPDATE baidang SET tieude = :tieude, noidung = :noidung, ngaydang = :ngaydang, nguoitao_id = :nguoitao_id WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':tieude', $tieude);
        $stmt->bindParam(':noidung', $noidung);
        $stmt->bindParam(':ngaydang', $ngaydang);
        $stmt->bindParam(':nguoitao_id', $nguoitao_id, PDO::PARAM_INT);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            header("Location: admin.php#post-management");
            exit();
        } else {
            echo "Lỗi cập nhật bài đăng.";
        }
    } else {
        echo "Dữ liệu không hợp lệ.";
    }
} else {
    header("Location: admin.php#post-management");
    exit();
}
?>