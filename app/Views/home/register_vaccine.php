<?php
if (!isset($_SESSION)) session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php?page=login');
    exit(); 
}
require_once __DIR__ . '/../../Models/VaccineModel.php';
$vm = new VaccineModel();
$doctors = $vm->getDoctors();
$vaccine_types = $vm->getVaccineTypes();
$selected_vac_id = (int)($_GET['vac_id'] ?? 0);

// Tính toán đường dẫn gốc (để dự phòng)
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\'); 
$publicPath = $base; 
if (strtolower(basename($publicPath)) !== 'public') { $publicPath .= '/public'; }
?>

<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Đăng ký tiêm</title>
    <link rel="stylesheet" href="/VaccinationTest/public/css/register_vaccine.css">
    
    </head>
<body class="register-vaccine">

    <video autoplay muted loop id="bg-video" style="position: fixed; right: 0; bottom: 0; min-width: 100%; min-height: 100%; width: auto; height: auto; z-index: -2; object-fit: cover;">
        <source src="https://cdn.pixabay.com/video/2021/04/26/72274-542168923_large.mp4" type="video/mp4">
    </video>
    <div class="video-overlay" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: -1;"></div>

    <div class="reg-container">
        <section class="reg-card">
            <h2>Đặt Lịch Tiêm</h2>
            <form method="post" action="index.php?page=register_vac">
                
                <div class="form-row">
                    <label>Chọn bác sĩ phụ trách</label>
                    <select name="doctor_id" required>
                        <?php foreach ($doctors as $d): ?>
                            <option value="<?= $d['id'] ?>">Dr. <?= htmlspecialchars($d['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-row">
                    <label>Loại vắc xin mong muốn</label>
                    <select name="vaccine_type_id">
                        <option value="">-- Chọn vắc xin có sẵn (Khuyên dùng) --</option>
                            <?php foreach ($vaccine_types as $vt): ?>
                                <option value="<?= $vt['id'] ?>" <?= $selected_vac_id === (int)$vt['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($vt['name']) ?>
                                </option>
                            <?php endforeach; ?>
                    </select>
                    
                    <p class="help" style="margin-top: 15px; color: #ccc;">Hoặc nhập tên vắc xin khác:</p>
                    <input type="text" name="vaccine" placeholder="Nhập tên vắc xin mong muốn...">
                </div>

                <div class="form-row date-time-row">
                    <div style="flex: 1;">
                        <label>Ngày tiêm</label>
                        <input type="date" name="date" required>
                    </div>
                    <div style="flex: 1;">
                        <label>Giờ tiêm</label>
                        <input type="time" name="time" required>
                    </div>
                </div>

                <div class="form-row" style="flex-direction: row; margin-top: 20px; gap: 15px;">
                    <button class="btn btn-primary" type="submit">Xác nhận Đặt lịch</button>
                    <a class="btn btn-ghost" href="index.php?page=home">Quay lại</a>
                </div>
            </form>
        </section>
    </div>

</body>
</html>