<?php
// Tệp history.php
if (!isset($_SESSION)) session_start();

$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    header('Location: index.php?page=login');
    exit();
}

require_once __DIR__ . '/../../Models/VaccineModel.php';
$vm = new VaccineModel();
$history = $vm->getRecordsByUser($user_id);
$username = $_SESSION['username'] ?? 'Khách';
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lịch Sử Tiêm Chủng - HealthCare Plus</title>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;600;700&display=swap" rel="stylesheet">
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
                <i class="fas fa-shield-virus"></i> Vaccine<span>Pro</span>
            </div>
            <nav>
                <ul>
                    <li><a href="index.php?page=home" class="active">Trang chủ</a></li>
                    <li><a href="index.php?page=introduce">Giới thiệu</a></li>
                    <li><a href="index.php?page=services">Dịch vụ vắc-xin</a></li>
                    <li><a href="index.php?page=history">Hồ sơ tiêm</a></li>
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

    <main class="container" style="padding-top: 100px; padding-bottom: 50px;">
        
        <div class="glass-card animate-up">
            <div class="section-title" style="text-align: left; margin-bottom: 30px; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 20px;">
                <h2 style="margin: 0; color: var(--accent);">💉 Hồ Sơ Tiêm Chủng Cá Nhân</h2>
                <p style="margin-top: 5px; color: #ccc;">Theo dõi chi tiết các mũi tiêm và trạng thái vắc-xin của bạn.</p>
            </div>

            <div class="table-responsive">
                <table class="glass-table">
                    <thead>
                        <tr>
                            <th>Ngày tiêm</th>
                            <th>Tên Vắc xin</th>
                            <th>Mũi số</th>
                            <th>Cơ sở / Bác sĩ</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($history)): ?>
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 30px; color: #999;">
                                    <i class="fas fa-file-medical" style="font-size: 40px; margin-bottom: 10px; display: block;"></i>
                                    Chưa có dữ liệu tiêm chủng nào. <br>
                                    <a href="index.php?page=register_vac" style="color: var(--primary); font-weight: bold; margin-top: 10px; display: inline-block;">Đăng ký mũi tiêm đầu tiên ngay</a>
                                </td>
                            </tr>
                        <?php else: foreach ($history as $h): ?>
                            <tr>
                                <td class="highlight-date">
                                    <i class="far fa-calendar-alt"></i> 
                                    <?=htmlspecialchars(substr($h['vaccinated_at'],0,10))?>
                                </td>
                                <td style="font-weight: 600; color: #fff;">
                                    <?=htmlspecialchars($h['vaccine_name'] ?? 'N/A')?>
                                </td>
                                <td>
                                    <span class="badge-dose">Mũi <?=htmlspecialchars($h['dose_number'] ?? '1')?></span>
                                </td>
                                <td>
                                    <?=htmlspecialchars($h['facility'] ?? ($h['doctor_name'] ?? 'N/A'))?>
                                </td>
                                <td>
                                    <span class="status-tag success"><i class="fas fa-check-circle"></i> Hoàn thành</span>
                                </td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 30px;">
                <a href="index.php?page=home" class="btn-secondary"><i class="fas fa-arrow-left"></i> Quay lại trang chủ</a>
            </div>
        </div>

    </main>

    <footer class="glass-footer">
        <div class="copyright">
            &copy; 2025 Vaccine Pro. Dữ liệu được bảo mật tuyệt đối.
        </div>
    </footer>

</body>
</html>