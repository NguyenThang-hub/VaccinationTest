<?php
// --- GIỮ NGUYÊN PHẦN LOGIC PHP ---
if (!isset($_SESSION)) { session_start(); }
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'doctor') {
  header('Location: index.php?page=login');
  exit();
}
require_once __DIR__ . '/../../Models/VaccineModel.php';
$vm = new VaccineModel();
$doctor_id = isset($_SESSION['doctor_vac_id']) ? (int)$_SESSION['doctor_vac_id'] : (int)($_GET['doc_id'] ?? 1);
$filters = [];
// Thu thập bộ lọc
if (!empty($_GET['q'])) $filters['q'] = trim($_GET['q']);
if (!empty($_GET['status'])) $filters['status'] = trim($_GET['status']);
if (!empty($_GET['vaccine_type_id'])) $filters['vaccine_type_id'] = (int)$_GET['vaccine_type_id'];
if (!empty($_GET['from_date'])) $filters['from_date'] = $_GET['from_date'];
if (!empty($_GET['to_date'])) $filters['to_date'] = $_GET['to_date'];

// Lấy danh sách yêu cầu (Đảm bảo hàm này lấy cả status 'completed' nếu bạn chọn filter status là All hoặc Completed)
$requests = $vm->getPendingByDoctor($doctor_id, $filters);
$pending_count_only = $vm->getPendingByDoctor($doctor_id, ['status' => 'pending']);
$vaccineTypes = $vm->getVaccineTypes();
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
$publicPath = $base;
if (strtolower(basename($publicPath)) !== 'public') { $publicPath .= '/public'; }

// Helper function: Class cho CSS
function getStatusClass($status) {
    if ($status === 'accepted') return 'status-accepted';
    if ($status === 'completed') return 'status-completed'; // Thêm class cho hoàn thành
    if ($status === 'rejected') return 'status-rejected';
    return 'status-pending';
}
// Helper function: Label hiển thị
function getStatusLabel($status) {
    if ($status === 'accepted') return 'ĐÃ DUYỆT (CHỜ TIÊM)';
    if ($status === 'completed') return 'ĐÃ TIÊM CHỦNG';
    if ($status === 'rejected') return 'ĐÃ TỪ CHỐI';
    return 'ĐANG CHỜ DUYỆT';
}
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Quản lý Tiêm chủng - Bác sĩ</title>
  <link rel="stylesheet" href="<?php echo $publicPath; ?>/css/style.css">
  <link rel="stylesheet" href="<?php echo $publicPath; ?>/css/dashboard_doctor.css">
  <style>
      /* Thêm CSS inline nhỏ để xử lý màu sắc trạng thái Completed ngay tại đây cho chắc chắn */
      .status-completed { background: #d1fae5 !important; color: #065f46 !important; border-color: #10b981 !important; }
      .success-box {
          background: #ecfdf5; border: 1px dashed #10b981; padding: 15px; border-radius: 8px; margin-top: 10px;
          color: #064e3b; font-size: 0.95rem;
      }
      .confirm-box {
          background: #f0f9ff; border: 1px dashed #0ea5e9; padding: 15px; border-radius: 8px; margin-top: 10px;
      }
      .confirm-box label { display: block; font-weight: 600; color: #0369a1; margin-bottom: 5px; font-size: 0.9rem; }
      .confirm-box input { width: 100%; padding: 8px; border: 1px solid #bae6fd; border-radius: 6px; margin-bottom: 10px; }
      .btn-confirm-vaccine {
          background: #0ea5e9; color: white; border: none; padding: 8px 16px; border-radius: 6px; font-weight: 600; cursor: pointer; width: 100%;
      }
      .btn-confirm-vaccine:hover { background: #0284c7; }
  </style>
</head>
<body class="doctor-dashboard">

  <div class="dashboard-container">
    
    <aside class="sidebar-panel">
      <h3>Hồ sơ bác sĩ</h3>
      <div class="doc-info">
        <div class="doc-name"><?= htmlspecialchars($_SESSION['username'] ?? 'Bác sĩ') ?></div>
        <div class="doc-role">Chuyên khoa: Tiêm chủng</div>
      </div>

      <nav class="sidebar-actions">
        <a href="index.php?page=vac_requests&status=pending" class="sidebar-btn active">
          Yêu cầu chờ duyệt (<?= count($pending_count_only) ?>)
        </a>
        <a href="index.php?page=logout" class="sidebar-btn logout">
          Đăng xuất
        </a>
      </nav>
    </aside>

    <main class="main-content">
      
      <h1 class="page-title">Quản lý Yêu cầu Tiêm chủng</h1>

      <section class="filter-card">
        <form method="get" action="">
          <input type="hidden" name="page" value="vac_requests">
          
          <div class="filter-grid">
            <div class="form-group" style="grid-column: span 2;">
              <label>Tìm kiếm</label>
              <input type="text" name="q" class="form-input" placeholder="Tên bệnh nhân, vắc xin..." value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
            </div>

            <div class="form-group">
              <label>Trạng thái</label>
              <select name="status" class="form-input">
                <option value="">-- Tất cả --</option>
                <option value="pending" <?= (isset($_GET['status']) && $_GET['status']=='pending')? 'selected':'' ?>>Đang chờ</option>
                <option value="accepted" <?= (isset($_GET['status']) && $_GET['status']=='accepted')? 'selected':'' ?>>Đã duyệt (Chờ tiêm)</option>
                <option value="completed" <?= (isset($_GET['status']) && $_GET['status']=='completed')? 'selected':'' ?>>Đã tiêm chủng</option>
                <option value="rejected" <?= (isset($_GET['status']) && $_GET['status']=='rejected')? 'selected':'' ?>>Đã từ chối</option>
              </select>
            </div>

            <div class="form-group">
               <button class="btn-filter" type="submit">Lọc dữ liệu</button>
            </div>
            <div class="form-group">
               <a href="index.php?page=vac_requests" class="btn-reset">Đặt lại</a>
            </div>
          </div>
        </form>
      </section>

      <section class="request-list">
        <?php if (empty($requests)): ?>
            <div style="text-align:center; padding: 40px; color: #666; background: #fff; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                Không tìm thấy yêu cầu nào phù hợp.
            </div>
        <?php else: ?>
            <?php foreach ($requests as $p): 
                $status = $p['status'] ?? 'pending';
                // Lấy giờ ưu tiên
                $pref_time = '';
                if (!empty($p['request_note']) && preg_match('/preferred_time=([0-9:]+)/', $p['request_note'], $m)) {
                    $pref_time = ' - ' . $m[1];
                }
            ?>
            <div class="request-card <?php echo getStatusClass($status); ?>" style="border-left-color: <?php echo ($status=='pending' ? '#ffc107' : ($status=='accepted'?'#0ea5e9' : ($status=='completed'?'#10b981':'#dc3545'))); ?>">
                <div class="req-header">
                    <span class="req-id">#<?= $p['id'] ?></span>
                    <span class="req-status <?php echo getStatusClass($status); ?>">
                        <?= getStatusLabel($status) ?>
                    </span>
                </div>
                
                <div class="req-body">
                    <div class="info-row">
                        <strong>Người đăng ký:</strong> <br>
                        <?= htmlspecialchars($p['requester_name'] ?? $p['username'] ?? 'Khách') ?>
                    </div>
                    <div class="info-row">
                        <strong>Vắc xin:</strong> <br>
                        <?= htmlspecialchars($p['vaccine_name'] ?? $p['vaccine'] ?? 'Không rõ') ?>
                    </div>
                    <div class="info-row">
                        <strong>Mong muốn:</strong> <br>
                        <?= htmlspecialchars($p['preferred_date'] ?? $p['date'] ?? '') ?><?= $pref_time ?>
                    </div>
                </div>

                <?php if ($status === 'pending'): ?>
                <div class="req-actions">
                    <form method="post" action="index.php?page=vac_action" class="action-form">
                        <input type="hidden" name="id" value="<?= $p['id'] ?>">
                        <button type="submit" name="action" value="accept" class="btn-accept">Chấp nhận</button>
                    </form>

                    <div style="width: 1px; height: 30px; background: #ddd; margin: 0 10px;"></div>

                    <form method="post" action="index.php?page=vac_action" class="action-form">
                        <input type="hidden" name="id" value="<?= $p['id'] ?>">
                        <input type="hidden" name="action" value="reject">
                        <input type="text" name="note" class="input-sm" placeholder="Lý do từ chối..." required>
                        <button type="submit" class="btn-reject">Từ chối</button>
                    </form>
                </div>

                <?php elseif ($status === 'accepted'): 
                    // Logic lấy ngày tiêm gợi ý
                    $scheduled_display = $p['next_appointment_date'] ?? 'Chưa lên lịch';
                    $suggested_dt = null;
                    if (!empty($p['response_note']) && preg_match('/suggested_datetime=([0-9:\- ]{16,19})/m', $p['response_note'], $mdt)) {
                        $suggested_dt = substr($mdt[1],0,16);
                        $scheduled_display = $suggested_dt;
                    }
                    $pref_vacc = $suggested_dt ? str_replace(' ', 'T', $suggested_dt) : date('Y-m-d\TH:i');
                ?>
                <div class="confirm-box">
                    <div style="color: #0369a1; margin-bottom: 10px;">
                        📅 Lịch hẹn: <strong><?= htmlspecialchars($scheduled_display) ?></strong>
                    </div>
                    
                    <form method="post" action="index.php?page=confirm_administered">
                        <input type="hidden" name="id" value="<?= $p['id'] ?>">
                        
                        <label>Thời gian thực tiêm:</label>
                        <input type="datetime-local" name="vaccinated_at" value="<?= htmlspecialchars($pref_vacc) ?>" required>
                        
                        <label>Ghi chú sau tiêm (Phản ứng, lô thuốc...):</label>
                        <input type="text" name="note" placeholder="Nhập ghi chú...">
                        
                        <label>Hẹn mũi tiếp theo (Nếu có):</label>
                        <input type="date" name="next_date">
                        
                        <button type="submit" class="btn-confirm-vaccine">✅ Xác nhận ĐÃ TIÊM CHỦNG</button>
                    </form>
                </div>

                <?php elseif ($status === 'completed'): ?>
                <div class="success-box">
                    <div style="font-weight: 700; font-size: 1rem; margin-bottom: 5px;">
                        ✅ Đã tiêm chủng hoàn tất
                    </div>
                    <div>
                        Ngày tiêm: <strong><?= htmlspecialchars($p['vaccinated_at'] ?? 'Vừa xong') ?></strong>
                    </div>
                    <?php if (!empty($p['next_appointment_date'])): ?>
                    <div style="margin-top: 5px; color: #d97706;">
                        📅 Lịch hẹn mũi kế tiếp: <strong><?= htmlspecialchars($p['next_appointment_date']) ?></strong>
                    </div>
                    <?php endif; ?>
                </div>

                <?php elseif ($status === 'rejected'): ?>
                <div style="margin-top:10px; color: #dc3545; font-size: 0.9rem;">
                    Lý do: <em><?= htmlspecialchars($p['response_note'] ?? 'Không có') ?></em>
                </div>
                <?php endif; ?>

            </div>
            <?php endforeach; ?>
        <?php endif; ?>
      </section>

    </main>
  </div>
</body>
</html>