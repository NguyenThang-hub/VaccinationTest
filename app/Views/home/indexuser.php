<?php
// Tệp indexuser.php
// Đảm bảo session đã bắt đầu từ file gốc
$user_id = $_SESSION['user_id'] ?? null;
$username = $_SESSION['username'] ?? 'Khách';

require_once __DIR__ . '/../../Models/VaccineModel.php';
$vm = new VaccineModel();
$vtypes = $vm->getVaccineTypes(); // Lấy danh sách vắc xin từ DB
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HealthCare Plus - Bảo Vệ Sức Khỏe Gia Đình Bạn</title> 
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <div class="video-background">
        <video autoplay muted loop playsinline>
            <source src="assets/background.mp4" type="video/mp4">
        </video>
        <div class="overlay"></div>
    </div>

    <header class="glass-header">
        <div class="container header-content">
            <div class="logo">
                <i class="fas fa-shield-virus"></i>Vaccine<span>Pro</span>
            </div>
            <nav>
                <ul>
                    <li><a href="index.php?page=home" class="active">Trang chủ</a></li>
                    <li><a href="index.php?page=introduce">Giới thiệu</a></li>
                    <li><a href="index.php?page=services">Dịch vụ vắc-xin</a></li>
                    <li><a href="index.php?page=history">Hồ sơ tiêm</a></li>
                    <li><a href="index.php?page=my_regs">Yêu cầu đăng kí</a></li>
                    <li><a href="index.php?page=infor">Thông tin</a></li>
                    <li><a href="index.php?page=login">Đăng xuất</a></li>
                </ul>
            </nav>
            <div class="header-actions">
                <span class="user-welcome">Hi, <?php echo htmlspecialchars($username); ?></span>
                <a href="index.php?page=register_vac" class="btn-cta">Đặt Lịch Ngay</a>
            </div>
        </div>
    </header>

    <section class="hero-section container">
        <div class="hero-content animate-up">
            <span class="badge">🛡️ Hệ thống tiêm chủng hàng đầu</span>
            <h1>Bảo vệ sức khỏe gia đình bạn bằng <br> <span class="text-highlight">Vắc-xin Chất Lượng Cao</span></h1>
            <p>Đội ngũ y bác sĩ tận tâm, quy trình an toàn chuẩn Bộ Y Tế. Hơn 10,000 khách hàng đã tin tưởng lựa chọn.</p>
            <div class="hero-buttons">
                <a href="index.php?page=register_vac" class="btn-primary">Đăng Ký Tiêm Chủng <i class="fas fa-arrow-right"></i></a>
                <a href="index.php?page=services" class="btn-secondary">Xem Danh Mục <i class="fas fa-search"></i></a>
            </div>
        </div>
    </section>

    <section class="services-section container animate-up" style="animation-delay: 0.2s;">
        <div class="section-title">
            <h2>Dịch Vụ & Vắc-xin Nổi Bật</h2>
            <p>Chúng tôi cung cấp đầy đủ các loại vắc-xin cho mọi lứa tuổi.</p>
        </div>
        
        <div class="service-grid">
            <?php 
            if(!empty($vtypes)) {
                // Lấy 3 loại đầu tiên để hiển thị trang chủ cho đẹp
                $count = 0;
                foreach($vtypes as $vt) {
                    if($count >= 3) break;
                    $count++;
                    ?>
                    <div class="glass-card service-card">
                        <div class="icon-box"><i class="fas fa-syringe"></i></div>
                        <h3><?php echo htmlspecialchars($vt['name']); ?></h3>
                        <p><?php echo htmlspecialchars($vt['description'] ?? 'Vắc xin nhập khẩu chính hãng, bảo quản chuẩn GSP.'); ?></p>
                        <div class="status-tag success">Còn hàng</div>
                        <a href="index.php?page=register_vac&vac_id=<?php echo $vt['id']; ?>" class="link-arrow">Đăng ký ngay &rarr;</a>
                    </div>
                    <?php
                }
            } else {
                echo "<p>Đang cập nhật danh mục...</p>";
            }
            ?>
        </div>
    </section>

    <section class="stats-section container animate-up" style="animation-delay: 0.4s;">
        <div class="glass-card stats-grid">
            <div class="stat-item">
                <h2>10,000+</h2>
                <p>Khách hàng an toàn</p>
            </div>
            <div class="stat-item">
                <h2>99%</h2>
                <p>Hài lòng dịch vụ</p>
            </div>
            <div class="stat-item">
                <h2>24/7</h2>
                <p>Hỗ trợ tư vấn</p>
            </div>
            <div class="stat-item">
                <h2>100%</h2>
                <p>Vắc-xin chính hãng</p>
            </div>
        </div>
    </section>

    <footer class="glass-footer">
        <div class="container footer-content">
            <div class="footer-col">
                <h3>Vaccine Pro</h3>
                <p>Địa chỉ: 470 Trần Đại Nghĩa, Hòa Hải, Ngũ Hành Sơn, Đà Nẵng</p>
                <p>Hotline: 1900 1234</p>
            </div>
            <div class="footer-col">
                <h3>Liên kết nhanh</h3>
                <ul>
                    <li><a href="#">Về chúng tôi</a></li>
                    <li><a href="#">Chính sách bảo mật</a></li>
                    <li><a href="#">Câu hỏi thường gặp</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h3>Giờ làm việc</h3>
                <p>Thứ 2 - Thứ 7: 7:00 - 17:00</p>
                <p>Chủ nhật: 7:00 - 11:30</p>
            </div>
        </div>
        <div class="copyright">
            &copy; 2025 Vaccine Pro. dữ liệu được bảo mật tuyệt đối.
        </div>
    </footer>

</body>
</html>