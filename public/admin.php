<?php
session_start();
include('../config/database.php'); // Kết nối cơ sở dữ liệu

// Xử lý đăng xuất
if (isset($_GET['logout'])) {
    session_destroy();
    unset($_SESSION['user']);
    header("location: login.php");
    exit();
}

// Lấy thông tin người dùng
$user = $_SESSION['user'];

// Thống kê tổng số khách hàng và theo phân loại
$totalStmt = $conn->prepare("SELECT COUNT(*) as total FROM users");
$totalStmt->execute();
$totalUsers = $totalStmt->fetch()['total'];

$vipCountStmt = $conn->prepare("SELECT COUNT(*) as count FROM users WHERE phanloai = 'vip'");
$vipCountStmt->execute();
$totalVip = $vipCountStmt->fetch()['count'];

$thuongCountStmt = $conn->prepare("SELECT COUNT(*) as count FROM users WHERE phanloai = 'thuong'");
$thuongCountStmt->execute();
$totalThuong = $thuongCountStmt->fetch()['count'];

$moiCountStmt = $conn->prepare("SELECT COUNT(*) as count FROM users WHERE phanloai = 'moi'");
$moiCountStmt->execute();
$totalMoi = $moiCountStmt->fetch()['count'];

// Thống kê phân loại khách hàng cho biểu đồ tròn
$sqlStats = "SELECT phanloai, COUNT(*) as count FROM users GROUP BY phanloai";
$stmtStats = $conn->prepare($sqlStats);
$stmtStats->execute();
$stats = $stmtStats->fetchAll(PDO::FETCH_ASSOC);
$customerStats = ['moi' => 0, 'thuong' => 0, 'vip' => 0];
foreach ($stats as $stat) {
    $customerStats[$stat['phanloai']] = $stat['count'];
}

// Thống kê số khách hàng đăng ký theo tháng
$sqlRegistrations = "SELECT DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as count 
                     FROM users 
                     GROUP BY DATE_FORMAT(created_at, '%Y-%m') 
                     ORDER BY month DESC 
                     LIMIT 6";
$stmtRegistrations = $conn->prepare($sqlRegistrations);
$stmtRegistrations->execute();
$registrations = $stmtRegistrations->fetchAll(PDO::FETCH_ASSOC);
$regLabels = [];
$regData = [];
foreach ($registrations as $reg) {
    $regLabels[] = $reg['month'];
    $regData[] = $reg['count'];
}

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang Quản Trị</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="sidebar">
    <h4 class="text-center">Menu Quản Trị</h4>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link active" data-bs-toggle="tab" href="#dashboard" role="tab">Bảng Điều Khiển</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="tab" href="#customer-management" role="tab">Quản Lý Khách Hàng</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="tab" href="#post-management" role="tab">Quản Lý Bài Đăng</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="tab" href="#revenue-management" role="tab">Quản Lý Doanh Thu</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="index.php">Quay Lại Trang Chủ</a>
        </li>
    </ul>
</div>

<div class="container-fluid content">
    <?php
    if (isset($_SESSION['msg'])) {
        echo "<div class='alert alert-info'>" . htmlspecialchars($_SESSION['msg']) . "</div>";
        unset($_SESSION['msg']);
    }
    ?>
    <div class="header">
        <div class="d-flex align-items-center">
            <h2>Trang Quản Trị - <?php echo htmlspecialchars($user['fullname']); ?></h2>
        </div>
    </div>

    <!-- Tab nội dung -->
    <div class="tab-content">
        <!-- Bảng điều khiển -->
        <div class="tab-pane fade show active" id="dashboard" role="tabpanel">
            <h3>Bảng Điều Khiển</h3>
            <!-- 4 ô thống kê -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="stats-card bg-total">
                        <i class="fas fa-users"></i>
                        <h5>Tổng Khách Hàng</h5>
                        <div class="count"><?php echo htmlspecialchars($totalUsers); ?></div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stats-card bg-vip">
                        <i class="fas fa-star"></i>
                        <h5>Tổng Khách VIP</h5>
                        <div class="count"><?php echo htmlspecialchars($totalVip); ?></div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stats-card bg-thuong">
                        <i class="fas fa-user-check"></i>
                        <h5>Tổng Khách Thường</h5>
                        <div class="count"><?php echo htmlspecialchars($totalThuong); ?></div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stats-card bg-moi">
                        <i class="fas fa-user-plus"></i>
                        <h5>Tổng Khách Mới</h5>
                        <div class="count"><?php echo htmlspecialchars($totalMoi); ?></div>
                    </div>
                </div>
            </div>
            <!-- Biểu đồ -->
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="chart-container">
                        <h5>Phân Bố Khách Hàng</h5>
                        <canvas id="customerChart"></canvas>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="chart-container">
                        <h5>Số Khách Hàng Đăng Ký Theo Tháng</h5>
                        <canvas id="registrationChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quản lý khách hàng -->
        <div class="tab-pane fade" id="customer-management" role="tabpanel">
            <h3>Quản Lý Khách Hàng</h3>
            <div class="card">
                <div class="card-header">
                    <a href="#" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addUserModal">Thêm Khách Hàng</a>
                </div>
                <div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                <tr>
                                    <th class="id-column">STT</th>
                                    <th class="id-column">ID</th>
                                    <th class="name-column">Họ Tên</th>
                                    <th class="date-column">Ngày Sinh</th>
                                    <th class="address-column">Địa Chỉ</th>
                                    <th class="email-column">Email</th>
                                    <th class="tel-column">SĐT</th>
                                    <th class="role-column">Vai Trò</th>
                                    <th class="avatar-column">Ảnh</th>
                                    <th class="action-column">Hành Động</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php
                                $sql = "SELECT * FROM users ORDER BY id DESC";
                                $stmt = $conn->prepare($sql);
                                $stmt->execute();
                                $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
                                $stt = 1;
                                foreach ($users as $user) {
                                    echo "<tr data-phanloai='" . htmlspecialchars($user['phanloai']) . "'>";
                                    echo "<td class='id-column'>" . $stt++ . "</td>";
                                    echo "<td class='id-column'>" . htmlspecialchars($user['id']) . "</td>";
                                    echo "<td class='name-column'>" . htmlspecialchars($user['fullname']) . "</td>";
                                    echo "<td class='date-column'>" . date('d/m/Y', strtotime($user['ngaysinh'])) . "</td>";
                                    echo "<td class='address-column'>" . htmlspecialchars($user['address']) . "</td>";
                                    echo "<td class='email-column'>" . htmlspecialchars($user['email']) . "</td>";
                                    echo "<td class='tel-column'>" . htmlspecialchars($user['tel']) . "</td>";
                                    echo "<td class='role-column'><span class='badge bg-secondary'>" . ucfirst($user['role']) . "</span></td>";
                                    echo "<td class='avatar-column'><img src='" . htmlspecialchars($user['avatar']) . "' width='50'></td>";
                                    echo "<td class='action-column'>";
                                    echo "<a href='#' class='btn btn-sm btn-primary me-1'>Sửa</a>";
                                    echo "<button class='btn btn-sm btn-danger btn-delete' data-id='" . $user['id'] . "' data-name='" . htmlspecialchars($user['fullname']) . "' data-bs-toggle='modal' data-bs-target='#deleteModal'>Xóa</button>";
                                    echo "</td>";
                                    echo "</tr>";
                                }
                                ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Quản lý bài đăng -->
        <div class="tab-pane fade" id="post-management" role="tabpanel">
            <h3>Quản Lý Bài Đăng</h3>
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                            <tr>
                                <th class="id-column">STT</th>
                                <th class="id-column">ID</th>
                                <th class="name-column">Tiêu Đề</th>
                                <th class="content-column">Nội Dung</th>
                                <th class="date-column">Ngày Đăng</th>
                                <th class="name-column">Người Đăng</th>
                                <th class="action-column">Hành Động</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                            $sql = "SELECT b.*, u.fullname as nguoidang 
                                    FROM baidang b 
                                    LEFT JOIN users u ON b.nguoitao_id = u.id 
                                    ORDER BY b.ngaydang DESC";
                            $stmt = $conn->prepare($sql);
                            $stmt->execute();
                            $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
                            $stt = 1;
                            foreach ($posts as $post) {
                                echo "<tr data-nguoidang_id='" . htmlspecialchars($post['nguoitao_id']) . "'>";
                                echo "<td class='id-column'>" . $stt++ . "</td>";
                                echo "<td class='id-column'>" . htmlspecialchars($post['id']) . "</td>";
                                echo "<td class='name-column'>" . htmlspecialchars($post['tieude']) . "</td>";
                                echo "<td class='content-column'>" . htmlspecialchars($post['noidung']) . "</td>";
                                echo "<td class='date-column'>" . date('d/m/Y', strtotime($post['ngaydang'])) . "</td>";
                                echo "<td class='name-column'>" . htmlspecialchars($post['nguoidang'] ?? 'N/A') . "</td>";
                                echo "<td class='action-column'>";
                                echo "<a href='#' class='btn btn-sm btn-primary me-1' data-bs-toggle='modal' data-bs-target='#editPostModal' data-id='" . $post['id'] . "'>Sửa</a>";
                                echo "<button class='btn btn-sm btn-danger btn-delete-post' data-id='" . $post['id'] . "' data-title='" . htmlspecialchars($post['tieude']) . "' data-bs-toggle='modal' data-bs-target='#deletePostModal'>Xóa</button>";
                                echo "</td>";
                                echo "</tr>";
                            }
                            ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quản lý doanh thu -->
        <div class="tab-pane fade" id="revenue-management" role="tabpanel">
            <h3>Quản Lý Doanh Thu</h3>
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                            <tr>
                                <th class="id-column">STT</th>
                                <th class="id-column">ID</th>
                                <th class="khachhang-id-column">Khách Hàng ID</th>
                                <th class="tongtien-column">Tổng Tiền</th>
                                <th class="date-column">Ngày Lập</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                            $sql = "SELECT * FROM bill ORDER BY ngaylap DESC";
                            $stmt = $conn->prepare($sql);
                            $stmt->execute();
                            $bills = $stmt->fetchAll(PDO::FETCH_ASSOC);
                            $stt = 1;
                            foreach ($bills as $bill) {
                                echo "<tr>";
                                echo "<td class='id-column'>" . $stt++ . "</td>";
                                echo "<td class='id-column'>" . htmlspecialchars($bill['id']) . "</td>";
                                echo "<td class='khachhang-id-column'>" . htmlspecialchars($bill['khachhang_id']) . "</td>";
                                echo "<td class='tongtien-column'>" . number_format($bill['tongtien'], 0, ',', '.') . ' VNĐ' . "</td>";
                                echo "<td class='date-column'>" . date('d/m/Y', strtotime($bill['ngaylap'])) . "</td>";
                                echo "</tr>";
                            }
                            ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Modal chỉnh sửa khách hàng -->
<div class="modal fade" id="editCustomerModal" tabindex="-1" aria-labelledby="editCustomerModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="update_customer.php" method="post" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title" id="editCustomerModalLabel">Chỉnh Sửa Khách Hàng</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="edit-id" name="id">
                    <div class="mb-3">
                        <label for="edit-fullname" class="form-label">Họ Tên</label>
                        <input type="text" class="form-control" id="edit-fullname" name="fullname" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit-ngaysinh" class="form-label">Ngày Sinh</label>
                        <input type="date" class="form-control" id="edit-ngaysinh" name="ngaysinh">
                    </div>
                    <div class="mb-3">
                        <label for="edit-email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="edit-email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit-tel" class="form-label">Số Điện Thoại</label>
                        <input type="text" class="form-control" id="edit-tel" name="tel" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit-role" class="form-label">Vai Trò</label>
                        <select class="form-control" id="edit-role" name="role" required>
                            <option value="admin">Admin</option>
                            <option value="customer">Customer</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="edit-phanloai" class="form-label">Phân Loại</label>
                        <select class="form-control" id="edit-phanloai" name="phanloai" required>
                            <option value="moi">Mới</option>
                            <option value="thuong">Thường</option>
                            <option value="vip">VIP</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="edit-address" class="form-label">Địa Chỉ</label>
                        <textarea class="form-control" id="edit-address" name="address" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="edit-password" class="form-label">Mật Khẩu Mới (để trống nếu không đổi)</label>
                        <input type="password" class="form-control" id="edit-password" name="password">
                    </div>
                    <div class="mb-3">
                        <label for="edit-avatar" class="form-label">Ảnh Đại Diện</label>
                        <input type="file" class="form-control" id="edit-avatar" name="avatar" accept="image/*">
                        <img id="current-avatar" src="" width="100" class="mt-2">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-primary">Lưu</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal for Adding User -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addUserModalLabel">Thêm Khách Hàng</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addUserForm" action="add_user.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="fullname" class="form-label">Họ Tên</label>
                        <input type="text" class="form-control" id="fullname" name="fullname" required>
                    </div>
                    <div class="mb-3">
                        <label for="username" class="form-label">Tên Đăng Nhập</label>
                        <input type="text" class="form-control" id="username" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Mật Khẩu</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <div class="mb-3">
                        <label for="ngaysinh" class="form-label">Ngày Sinh</label>
                        <input type="date" class="form-control" id="ngaysinh" name="ngaysinh" required>
                    </div>
                    <div class="mb-3">
                        <label for="address" class="form-label">Địa Chỉ</label>
                        <input type="text" class="form-control" id="address" name="address" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="tel" class="form-label">SĐT</label>
                        <input type="tel" class="form-control" id="tel" name="tel" required>
                    </div>
                    <div class="mb-3">
                        <label for="role" class="form-label">Vai Trò</label>
                        <select class="form-select" id="role" name="role" required>
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="phanloai" class="form-label">Phân Loại</label>
                        <select class="form-select" id="phanloai" name="phanloai" required>
                            <option value="moi">Mới</option>
                            <option value="thuong">Thường</option>
                            <option value="vip">VIP</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="avatar" class="form-label">Ảnh Đại Diện</label>
                        <input type="file" class="form-control" id="avatar" name="avatar" accept="image/*">
                    </div>
                    <button type="submit" class="btn btn-primary">Thêm</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal chỉnh sửa bài đăng -->
<div class="modal fade" id="editPostModal" tabindex="-1" aria-labelledby="editPostModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="update_post.php" method="post">
                <div class="modal-header">
                    <h5 class="modal-title" id="editPostModalLabel">Chỉnh Sửa Bài Đăng</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="edit-post-id" name="id">
                    <div class="mb-3">
                        <label for="edit-tieude" class="form-label">Tiêu Đề</label>
                        <input type="text" class="form-control" id="edit-tieude" name="tieude" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit-noidung" class="form-label">Nội Dung</label>
                        <textarea class="form-control" id="edit-noidung" name="noidung" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="edit-ngaydang" class="form-label">Ngày Đăng</label>
                        <input type="date" class="form-control" id="edit-ngaydang" name="ngaydang" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit-nguoidang" class="form-label">Người Đăng</label>
                        <select class="form-control" id="edit-nguoidang" name="nguoidang_id" required>
                            <?php
                            $userStmt = $conn->prepare("SELECT id, fullname FROM users ORDER BY fullname");
                            $userStmt->execute();
                            $usersList = $userStmt->fetchAll(PDO::FETCH_ASSOC);
                            foreach ($usersList as $u) {
                                echo "<option value='" . $u['id'] . "'>" . htmlspecialchars($u['fullname']) . "</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-primary">Lưu</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal xóa bài đăng -->
<div class="modal fade" id="deletePostModal" tabindex="-1" aria-labelledby="deletePostModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deletePostModalLabel">Xóa Bài Đăng</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Bạn có chắc chắn muốn xóa bài đăng <strong id="delete-post-title"></strong>?</p>
                <input type="hidden" id="delete-post-id" name="id">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <button type="button" class="btn btn-danger" id="confirm-delete-post">Xóa</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal xóa khách hàng -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Xóa Khách Hàng</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Bạn có chắc chắn muốn xóa khách hàng <strong id="delete-customer-name"></strong>?</p>
                <input type="hidden" id="delete-customer-id" name="id">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <button type="button" class="btn btn-danger" id="confirm-delete-customer">Xóa</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Biểu đồ phân bố khách hàng
    const customerChart = new Chart(document.getElementById('customerChart'), {
        type: 'pie',
        data: {
            labels: ['Khách Mới', 'Khách Thường', 'Khách VIP'],
            datasets: [{
                label: 'Số lượng khách hàng',
                data: [<?php echo $customerStats['moi']; ?>, <?php echo $customerStats['thuong']; ?>, <?php echo $customerStats['vip']; ?>],
                backgroundColor: ['#ffcd38', '#4bc0c0', '#ff6b6b']
            }]
        },
        options: {
            responsive: true
        }
    });

    // Biểu đồ số khách hàng đăng ký theo tháng
    const registrationChart = new Chart(document.getElementById('registrationChart'), {
        type: 'bar',
        data: {
            labels: <?php echo json_encode(array_reverse($regLabels)); ?>,
            datasets: [{
                label: 'Số Khách Hàng Đăng Ký',
                data: <?php echo json_encode(array_reverse($regData)); ?>,
                backgroundColor: '#007bff'
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true }
            }
        }
    });

    // JavaScript cho nút Sửa khách hàng
    document.querySelectorAll('a.btn-primary:not([data-bs-target="#editPostModal"])').forEach(btn => {
        btn.addEventListener('click', function(event) {
            event.preventDefault();
            const tr = btn.closest('tr');
            const id = tr.querySelector('td:nth-child(2)').textContent.trim();
            const fullname = tr.querySelector('td:nth-child(3)').textContent.trim();
            const ngaysinh = tr.querySelector('td:nth-child(4)').textContent.trim();
            const address = tr.querySelector('td:nth-child(5)').textContent.trim();
            const email = tr.querySelector('td:nth-child(6)').textContent.trim();
            const tel = tr.querySelector('td:nth-child(7)').textContent.trim();
            const role = tr.querySelector('td:nth-child(8) span').textContent.trim().toLowerCase();
            const avatar = tr.querySelector('td:nth-child(9) img').src;

            const ngaysinhParts = ngaysinh.split('/');
            const ngaysinhFormatted = `${ngaysinhParts[2]}-${ngaysinhParts[1]}-${ngaysinhParts[0]}`;

            document.getElementById('edit-id').value = id;
            document.getElementById('edit-fullname').value = fullname;
            document.getElementById('edit-ngaysinh').value = ngaysinhFormatted;
            document.getElementById('edit-email').value = email;
            document.getElementById('edit-tel').value = tel;
            document.getElementById('edit-role').value = role;
            document.getElementById('edit-phanloai').value = tr.dataset.phanloai || 'moi'; // Cần thêm data-phanloai vào <tr>
            document.getElementById('edit-address').value = address;
            document.getElementById('current-avatar').src = avatar;
            document.getElementById('edit-password').value = '';
            document.getElementById('edit-avatar').value = '';

            const editModal = new bootstrap.Modal(document.getElementById('editCustomerModal'));
            editModal.show();
        });
    });

    // JavaScript cho nút Sửa bài đăng
    document.querySelectorAll('a.btn-primary[data-bs-target="#editPostModal"]').forEach(btn => {
        btn.addEventListener('click', function(event) {
            event.preventDefault();
            const tr = btn.closest('tr');
            const id = tr.querySelector('td:nth-child(2)').textContent.trim();
            const tieude = tr.querySelector('td:nth-child(3)').textContent.trim();
            const noidung = tr.querySelector('td:nth-child(4)').textContent.trim();
            const ngaydang = tr.querySelector('td:nth-child(5)').textContent.trim();
            const nguoidang = tr.querySelector('td:nth-child(6)').textContent.trim();

            const ngaydangParts = ngaydang.split('/');
            const ngaydangFormatted = `${ngaydangParts[2]}-${ngaydangParts[1]}-${ngaydangParts[0]}`;

            document.getElementById('edit-post-id').value = id;
            document.getElementById('edit-tieude').value = tieude;
            document.getElementById('edit-noidung').value = noidung;
            document.getElementById('edit-ngaydang').value = ngaydangFormatted;
            document.getElementById('edit-nguoidang').value = tr.dataset.nguoidang_id || ''; // Cần thêm data-nguoidang_id vào <tr>

            const editModal = new bootstrap.Modal(document.getElementById('editPostModal'));
            editModal.show();
        });
    });

    // JavaScript cho nút Xóa khách hàng
    document.querySelectorAll('.btn-delete').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const name = this.getAttribute('data-name');
            document.getElementById('delete-customer-id').value = id;
            document.getElementById('delete-customer-name').textContent = name;
        });
    });

    // JavaScript cho nút Xóa bài đăng
    document.querySelectorAll('.btn-delete-post').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const title = this.getAttribute('data-title');
            document.getElementById('delete-post-id').value = id;
            document.getElementById('delete-post-title').textContent = title;
        });
    });

    // Xử lý xóa khách hàng
    document.getElementById('confirm-delete-customer').addEventListener('click', function() {
        const id = document.getElementById('delete-customer-id').value;
        fetch('delete_customer.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'id=' + encodeURIComponent(id)
        }).then(response => response.json()).then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Lỗi khi xóa khách hàng');
            }
        });
    });

    // Xử lý xóa bài đăng
    document.getElementById('confirm-delete-post').addEventListener('click', function() {
        const id = document.getElementById('delete-post-id').value;
        fetch('delete_post.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'id=' + encodeURIComponent(id)
        }).then(response => response.json()).then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Lỗi khi xóa bài đăng');
            }
        });
    });
    // Xử lý form Thêm Khách Hàng
    document.getElementById('addUserForm').addEventListener('submit', function(event) {
        event.preventDefault(); // Ngăn gửi form mặc định để kiểm tra trước

        // Lấy giá trị từ các trường
        const username = document.getElementById('username').value.trim();
        const email = document.getElementById('email').value.trim();

        // Biến lưu trữ lỗi
        let errors = [];

        // Kiểm tra các trường bắt buộc
        if (!username) errors.push("Tên đăng nhập là bắt buộc.");
        if (!email) errors.push("Email là bắt buộc.");

        // Nếu thiếu trường bắt buộc, hiển thị lỗi
        if (errors.length > 0) {
            displayErrors(errors);
            return;
        }

        // Kiểm tra trùng username và email qua AJAX
        fetch('check_duplicate.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'username=' + encodeURIComponent(username) + '&email=' + encodeURIComponent(email)
        })
            .then(response => response.json())
            .then(data => {
                errors = [];
                if (data.usernameExists) errors.push("Tên đăng nhập đã tồn tại.");
                if (data.emailExists) errors.push("Email đã tồn tại.");

                if (errors.length > 0) {
                    displayErrors(errors);
                } else {
                    // Nếu không có lỗi, gửi form
                    this.submit();
                }
            })
            .catch(() => {
                displayErrors(["Lỗi khi kiểm tra dữ liệu. Vui lòng thử lại."]);
            });

        // Hàm hiển thị lỗi
        function displayErrors(errors) {
            const modalBody = document.querySelector('#addUserModal .modal-body');
            let errorContainer = modalBody.querySelector('.error-messages');
            if (errorContainer) errorContainer.remove(); // Xóa thông báo lỗi cũ nếu có

            errorContainer = document.createElement('div');
            errorContainer.className = 'error-messages alert alert-danger';
            errorContainer.innerHTML = '<ul>' + errors.map(err => `<li>${err}</li>`).join('') + '</ul>';
            modalBody.prepend(errorContainer);
        }
    });
</script>
</body>
</html>

