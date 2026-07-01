<?php
session_start();

try {
    // Kết nối tới cơ sở dữ liệu bằng PDO với cổng 3307
    $dsn = "mysql:host=localhost;port=3307;dbname=user_db;charset=utf8mb4";
    $pdo = new PDO($dsn, "root", "", [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);

    // Lấy 3 khách hàng VIP (tổng tiền cao nhất)
    $vipStmt = $pdo->prepare("
        SELECT u.fullname, u.avatar, SUM(b.tongtien) as total_spent, u.created_at
        FROM users u
        LEFT JOIN bill b ON u.id = b.khachhang_id
        GROUP BY u.id, u.fullname, u.avatar, u.created_at
        ORDER BY total_spent DESC
        LIMIT 3
    ");
    $vipStmt->execute();
    $vipUsers = $vipStmt->fetchAll();

    // Lấy khách hàng tiêu biểu (phanloai = 'thuong'), tối đa 10 người
    $thuongStmt = $pdo->prepare("
        SELECT fullname, avatar
        FROM users
        WHERE phanloai = 'thuong'
        LIMIT 10
    ");
    $thuongStmt->execute();
    $thuongUsers = $thuongStmt->fetchAll();

    // Lấy khách hàng mới (phanloai = 'moi'), tối đa 10 người
    $moiStmt = $pdo->prepare("
        SELECT fullname, avatar
        FROM users
        WHERE phanloai = 'moi'
        LIMIT 10
    ");
    $moiStmt->execute();
    $moiUsers = $moiStmt->fetchAll();

    // Lấy 3 khách hàng lâu năm (tính năm hiện tại - năm created_at, giảm dần)
    $currentYear = date('Y'); // Lấy năm hiện tại (2025)
    $luuNamStmt = $pdo->prepare("
        SELECT u.fullname, u.avatar, u.created_at,
               YEAR(CURRENT_DATE) - YEAR(u.created_at) as years_of_membership
        FROM users u
        ORDER BY years_of_membership DESC
        LIMIT 3
    ");
    $luuNamStmt->execute();
    $luuNamUsers = $luuNamStmt->fetchAll();

    // Thống kê tổng số khách hàng và theo phân loại
    $totalStmt = $pdo->prepare("SELECT COUNT(*) as total FROM users");
    $totalStmt->execute();
    $totalUsers = $totalStmt->fetch()['total'];

    $vipCountStmt = $pdo->prepare("SELECT COUNT(*) as count FROM users WHERE phanloai = 'vip'");
    $vipCountStmt->execute();
    $totalVip = $vipCountStmt->fetch()['count'];

    $thuongCountStmt = $pdo->prepare("SELECT COUNT(*) as count FROM users WHERE phanloai = 'thuong'");
    $thuongCountStmt->execute();
    $totalThuong = $thuongCountStmt->fetch()['count'];

    $moiCountStmt = $pdo->prepare("SELECT COUNT(*) as count FROM users WHERE phanloai = 'moi'");
    $moiCountStmt->execute();
    $totalMoi = $moiCountStmt->fetch()['count'];
} catch (PDOException $e) {
    die("Lỗi kết nối: " . $e->getMessage());
}
// Include the HTML template

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang Chủ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/home.css">
    <style>
        .stats-card {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
            text-align: center;
            transition: transform 0.3s;
        }
        .stats-card:hover {
            transform: translateY(-5px);
        }
        .stats-card i {
            font-size: 2rem;
            margin-bottom: 10px;
        }
        .stats-card h5 {
            font-size: 1.2rem;
            margin-bottom: 10px;
        }
        .stats-card .count {
            font-size: 1.8rem;
            font-weight: bold;
        }
        .bg-total { background-color: #007bff; color: white; }
        .bg-vip { background-color: #ff6b6b; color: white; }
        .bg-thuong { background-color: #4bc0c0; color: white; }
        .bg-moi { background-color: #ffcd38; color: white; }
        .overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }
        .login-container, .register-container {
            background: white;
            padding: 20px;
            border-radius: 8px;
            width: 400px;
            max-width: 90%;
            position: relative;
        }
        .login-container h2, .register-container h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        .login-container input, .register-container input, .register-container select, .register-container textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .login-container button, .register-container button {
            width: 100%;
            padding: 10px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .login-container button:hover, .register-container button:hover {
            background: #0056b3;
        }
        .close-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            font-size: 20px;
            cursor: pointer;
        }
        .blur-effect {
            filter: blur(5px);
        }
    </style>
</head>
<body>
<!-- Header -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand" href="#">
            <i class="fas fa-users me-2"></i>Quản lý khách hàng
        </a>
        <div class="d-flex ms-lg-auto">
            <?php
            if (isset($_SESSION['user'])) {
                $avatar = $_SESSION['user']['avatar'] ?? 'assets/images/img.png';
                $fullname = $_SESSION['user']['fullname'] ?? $_SESSION['user']['username'];
                ?>
                <div class="dropdown">
                    <a class="nav-link dropdown-toggle text-white" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="<?php echo htmlspecialchars($avatar); ?>" alt="Avatar" class="rounded-circle me-2" width="30" height="30">
                        <?php echo htmlspecialchars($fullname); ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                        <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                            <li><a class="dropdown-item" href="admin.php">Trang admin</a></li>
                            <li><hr class="dropdown-divider"></li>
                        <?php endif; ?>
                        <li><a class="dropdown-item" href="logout.php">Đăng xuất</a></li>
                    </ul>
                </div>
                <?php
            } else {
                ?>
                <button class="btn btn-outline-light me-2" id="loginBtn">
                    <i class="fas fa-sign-in-alt me-1"></i> Đăng nhập
                </button>
                <button class="btn btn-outline-light" id="registerBtn">
                    <i class="fas fa-user-plus me-1"></i> Đăng ký
                </button>
                <?php
            }
            ?>
        </div>
    </div>
</nav>

<!-- Banner -->
<div class="banner" style="width: 100%; height: 650px;
    background-image: url('../assets/images/vip-background.jpg');
    background-size: 100% auto;
    background-position: center;
    background-repeat: no-repeat;
    margin-bottom: 50px;
    margin-top: 100px;">
</div>

<!-- Thống kê tổng quan (4 ô) -->
<div class="container">
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="stats-card bg-total">
                <i class="fas fa-users"></i>
                <h5>Tổng Khách Hàng</h5>
                <div class="count"><?php echo htmlspecialchars($totalUsers); ?></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card bg-vip">
                <i class="fas fa-star"></i>
                <h5>Tổng Khách VIP</h5>
                <div class="count"><?php echo htmlspecialchars($totalVip); ?></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card bg-thuong">
                <i class="fas fa-user-check"></i>
                <h5>Tổng Khách Thường</h5>
                <div class="count"><?php echo htmlspecialchars($totalThuong); ?></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card bg-moi">
                <i class="fas fa-user-plus"></i>
                <h5>Tổng Khách Mới</h5>
                <div class="count"><?php echo htmlspecialchars($totalMoi); ?></div>
            </div>
        </div>
    </div>
</div>

<!-- Nội dung chính -->
<div class="container content">
    <!-- Thống kê khách hàng VIP (3 cột) -->
    <div class="vip-stats mt-4 text-center">
        <h3>Khách hàng VIP</h3>
        <div class="row justify-content-center">
            <?php foreach ($vipUsers as $index => $vip): ?>
                <div class="col-md-4 mb-4">
                    <div class="vip-card p-3 rounded">
                        <img src="<?php echo htmlspecialchars($vip['avatar'] ?? 'assets/images/img.png'); ?>" alt="Avatar" class="rounded-circle mx-auto d-block" style="width: 100px; height: 100px;">
                        <p class="mt-2"><strong><?php echo htmlspecialchars($vip['fullname'] ?? 'N/A'); ?></strong></p>
                        <p>Tổng chi tiêu: <?php echo number_format($vip['total_spent'] ?? 0, 0, ',', '.') . ' VND'; ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <!-- Thống kê khách hàng lâu năm (3 cột) -->
    <div class="vip-stats mt-4 text-center">
        <h3>Khách hàng lâu năm</h3>
        <div class="row justify-content-center">
            <?php foreach ($luuNamUsers as $index => $luuNam): ?>
                <div class="col-md-4 mb-4">
                    <div class="vip-card p-3 rounded">
                        <img src="<?php echo htmlspecialchars($luuNam['avatar'] ?? 'assets/images/img.png'); ?>" alt="Avatar" class="rounded-circle mx-auto d-block" style="width: 100px; height: 100px;">
                        <p class="mt-2"><strong><?php echo htmlspecialchars($luuNam['fullname'] ?? 'N/A'); ?></strong></p>
                        <p>Đã gia nhập: <?php echo htmlspecialchars($luuNam['years_of_membership'] ?? 0) . ' năm'; ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <!-- Khách hàng tiêu biểu và Khách hàng mới (2 cột nhỏ, căn giữa) -->
    <div class="row mt-4 justify-content-center">
        <div class="col-md-4">
            <div class="vip-stats p-3 rounded">
                <h3>Khách hàng tiêu biểu</h3>
                <?php foreach ($thuongUsers as $index => $thuong): ?>
                    <div class="d-flex align-items-center mb-3 border-bottom pb-2">
                        <img src="<?php echo htmlspecialchars($thuong['avatar'] ?? 'assets/images/img.png'); ?>" alt="Avatar" class="rounded-circle me-2" style="width: 30px; height: 30px;">
                        <p class="mb-0"><strong><?php echo htmlspecialchars($thuong['fullname'] ?? 'N/A'); ?></strong></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="col-md-4">
            <div class="vip-stats p-3 rounded">
                <h3>Khách hàng mới</h3>
                <?php foreach ($moiUsers as $index => $moi): ?>
                    <div class="d-flex align-items-center mb-3 border-bottom pb-2">
                        <img src="<?php echo htmlspecialchars($moi['avatar'] ?? 'assets/images/img.png'); ?>" alt="Avatar" class="rounded-circle me-2" style="width: 30px; height: 30px;">
                        <p class="mb-0"><strong><?php echo htmlspecialchars($moi['fullname'] ?? 'N/A'); ?></strong></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="footer mt-4 bg-dark text-white text-center py-3">
    <div class="container">
        <div class="row">
            <div class="col-md-3">
                <h5>Quản lý khách hàng</h5>
                <p>Hệ thống quản lý khách hàng chuyên nghiệp.</p>
            </div>
            <div class="col-md-3">
                <h5>Địa chỉ</h5>
                <p>47 Đường Nguyễn Tuân</p>
                <p>Thanh Xuân, Hà Nội</p>
                <p>SĐT: 0936964790</p>
            </div>
            <div class="col-md-3">
                <h5>Fanpage</h5>
                <div class="fb-page" data-href="https://www.facebook.com/profile.php?id=61574720141115"
                     data-tabs="timeline" data-width="300" data-height="200" data-small-header="true"
                     data-adapt-container-width="true" data-hide-cover="false" data-show-facepile="true">
                    <blockquote cite="https://www.facebook.com/profile.php?id=61574720141115" class="fb-xfbml-parse-ignore">
                        <a href="https://www.facebook.com/profile.php?id=61574720141115">CoolShop</a>
                    </blockquote>
                </div>
            </div>
            <div class="col-md-3">
                <h5>Bản đồ</h5>
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3724.9420365504743!2d105.80238797488829!3d20.994960480645844!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3135acbdf63f7427%3A0x57eb2db6016acc2!2zNDcgxJAuIE5ndXnhu4VuIFR1w6JuLCBUaGFuaCBYdcOibiBUcnVuZywgVGhhbmggWHXDom4sIEjDoCBO4buZaSAxMDAwMDAsIFZp4buHdCBOYW0!5e0!3m2!1svi!2s!4v1750754215779!5m2!1svi!2s" width="100%" height="200" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
        <p class="mt-3">© 2025 by DungTT</p>
    </div>
</footer>

<?php if (!isset($_SESSION['user'])): ?>
    <!-- Form đăng nhập -->
    <div class="overlay" id="loginOverlay">
        <div class="login-container">
            <span class="close-btn">&times;</span>
            <form action="login.php" method="post">
                <h2>Đăng nhập</h2>
                <input type="text" name="username" placeholder="Tên đăng nhập" required>
                <input type="password" name="password" placeholder="Mật khẩu" required>
                <button type="submit">Đăng nhập</button>
            </form>
        </div>
    </div>

    <!-- Form đăng ký -->
    <div class="overlay" id="registerOverlay">
        <div class="register-container">
            <span class="close-btn">×</span>
            <form id="registerForm" action="register.php" method="post" enctype="multipart/form-data">
                <h2>Đăng ký</h2>
                <input type="text" name="username" id="username" placeholder="Tên đăng nhập" required>
                <input type="password" name="password" id="password" placeholder="Mật khẩu" required>
                <input type="password" name="confirm_password" id="confirm_password" placeholder="Nhập lại mật khẩu" required>
                <input type="text" name="fullname" id="fullname" placeholder="Họ và tên" required>
                <input type="date" name="ngaysinh" id="ngaysinh" placeholder="Ngày sinh" required>
                <input type="email" name="email" id="email" placeholder="Email" required>
                <input type="tel" name="tel" id="tel" placeholder="Số điện thoại" required>
                <textarea name="address" id="address" placeholder="Địa chỉ" required></textarea>
                <input type="hidden" name="role" value="customer">
                <input type="hidden" name="phanloai" value="moi">
                <input type="file" name="avatar" id="avatar" accept="image/*">
                <button type="submit">Đăng ký</button>
            </form>
        </div>
    </div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script async defer src="https://connect.facebook.net/vi_VN/sdk.js#xfbml=1&version=v19.0" nonce="your_nonce"></script>
<script>
    function initMap() {
        const map = new google.maps.Map(document.getElementById("map"), {
            center: { lat: 10.7769, lng: 106.7009 },
            zoom: 12,
        });
    }
</script>
<script async defer src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&callback=initMap"></script>
<script>
    const loginBtn = document.getElementById('loginBtn');
    const registerBtn = document.getElementById('registerBtn');
    const loginOverlay = document.getElementById('loginOverlay');
    const registerOverlay = document.getElementById('registerOverlay');
    const content = document.querySelector('.content');

    loginBtn?.addEventListener('click', function() {
        loginOverlay.style.display = 'block';
        content.classList.add('blur-effect');
    });

    registerBtn?.addEventListener('click', function() {
        registerOverlay.style.display = 'block';
        content.classList.add('blur-effect');
    });

    document.querySelectorAll('.overlay, .close-btn, .login-container button, .register-container button').forEach(item => {
        item.addEventListener('click', function(event) {
            if (event.target.classList.contains('overlay') || event.target.classList.contains('close-btn')) {
                loginOverlay.style.display = 'none';
                registerOverlay.style.display = 'none';
                content.classList.remove('blur-effect');
            }
        });
    });
    // Xử lý form Đăng ký
    document.getElementById('registerForm').addEventListener('submit', function(event) {
        event.preventDefault(); // Ngăn gửi form mặc định để kiểm tra trước

        // Lấy giá trị từ các trường
        const username = document.getElementById('username').value.trim();
        const password = document.getElementById('password').value.trim();
        const confirmPassword = document.getElementById('confirm_password').value.trim();
        const fullname = document.getElementById('fullname').value.trim();
        const ngaysinh = document.getElementById('ngaysinh').value;
        const email = document.getElementById('email').value.trim();
        const tel = document.getElementById('tel').value.trim();
        const address = document.getElementById('address').value.trim();

        // Biến lưu trữ lỗi
        let errors = [];

        // Kiểm tra các trường bắt buộc
        if (!username) errors.push("Tên đăng nhập là bắt buộc.");
        if (!password) errors.push("Mật khẩu là bắt buộc.");
        if (!confirmPassword) errors.push("Nhập lại mật khẩu là bắt buộc.");
        if (!fullname) errors.push("Họ và tên là bắt buộc.");
        if (!ngaysinh) errors.push("Ngày sinh là bắt buộc.");
        if (!email) errors.push("Email là bắt buộc.");
        if (!tel) errors.push("Số điện thoại là bắt buộc.");
        if (!address) errors.push("Địa chỉ là bắt buộc.");

        // Kiểm tra mật khẩu khớp
        if (password && confirmPassword && password !== confirmPassword) {
            errors.push("Mật khẩu và nhập lại mật khẩu không khớp.");
        }

        // Nếu có lỗi trường bắt buộc, hiển thị ngay
        if (errors.length > 0) {
            displayErrors(errors, '#registerOverlay');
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
                    displayErrors(errors, '#registerOverlay');
                } else {
                    // Nếu không có lỗi, gửi form
                    this.submit();
                }
            })
            .catch(() => {
                displayErrors(["Lỗi khi kiểm tra dữ liệu. Vui lòng thử lại."], '#registerOverlay');
            });

        // Hàm hiển thị lỗi
        function displayErrors(errors, overlayId) {
            const modalBody = document.querySelector(`${overlayId} .register-container`);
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

