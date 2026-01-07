<?php
// Compute public path dynamically so asset URLs work regardless of server base path
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
$publicPath = $base;
if (strtolower(basename($publicPath)) !== 'public') { $publicPath .= '/public'; }
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hồ Sơ Y Tế Gia Đình</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* GIỮ NGUYÊN CSS CŨ CỦA BẠN, CHỈ THÊM CSS CHO NÚT ACTION */
        :root { --primary: #2d5acb; --primary-light: #eef4ff; --secondary: #64748b; --white: #ffffff; --bg: #f8fafc; --shadow: 0 4px 20px rgba(0,0,0,0.05); --radius: 16px; }
        body { font-family: 'Segoe UI', sans-serif; background: var(--bg); margin: 0; color: #334155; }
        .container { max-width: 1000px; margin: 0 auto; padding: 20px; }
        .page-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; }
        .btn-back { text-decoration: none; color: var(--secondary); font-weight: 600; display: flex; align-items: center; gap: 8px; transition: 0.3s; }
        .btn-back:hover { color: var(--primary); }
        .family-nav { display: flex; gap: 15px; overflow-x: auto; padding: 10px 5px; margin-bottom: 20px; scrollbar-width: none; }
        .family-nav::-webkit-scrollbar { display: none; }
        .child-tab { display: flex; flex-direction: column; align-items: center; cursor: pointer; min-width: 80px; transition: 0.3s; opacity: 0.6; }
        .child-tab.active { opacity: 1; transform: translateY(-5px); }
        .child-tab.active .tab-avatar { border-color: var(--primary); box-shadow: 0 0 0 4px var(--primary-light); }
        .child-tab.active .tab-name { color: var(--primary); font-weight: 800; }
        .tab-avatar { width: 60px; height: 60px; border-radius: 50%; object-fit: cover; border: 3px solid transparent; background: white; margin-bottom: 5px; transition: 0.3s; }
        .tab-name { font-size: 0.85rem; font-weight: 600; white-space: nowrap; }
        .btn-add-mini { width: 60px; height: 60px; border-radius: 50%; background: white; border: 2px dashed #cbd5e1; display: flex; align-items: center; justify-content: center; color: var(--primary); font-size: 1.5rem; cursor: pointer; transition: 0.3s; flex-shrink: 0; }
        .profile-content { display: none; animation: fadeIn 0.4s ease; }
        .profile-content.active { display: block; }
        .main-card { background: var(--white); border-radius: var(--radius); box-shadow: var(--shadow); overflow: hidden; display: grid; grid-template-columns: 300px 1fr; position: relative; }
        .card-sidebar { background: linear-gradient(135deg, #2d5acb 0%, #1e40af 100%); color: white; padding: 40px 20px; text-align: center; position: relative; }
        .large-avatar { width: 140px; height: 140px; border-radius: 50%; border: 5px solid rgba(255,255,255,0.2); object-fit: cover; margin-bottom: 15px; }
        .display-name { font-size: 1.5rem; font-weight: 800; margin: 0; }
        .display-age { opacity: 0.8; font-size: 0.95rem; margin-top: 5px; }
        .qr-badge { background: white; padding: 10px; border-radius: 10px; display: inline-block; margin-top: 20px; }
        .card-body { padding: 30px; }
        .section-title { font-size: 0.9rem; font-weight: 700; color: var(--secondary); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 15px; border-bottom: 1px solid #e2e8f0; padding-bottom: 10px; }
        .stats-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 30px; }
        .stat-item { display: flex; align-items: center; gap: 15px; background: var(--bg); padding: 15px; border-radius: 12px; }
        .stat-icon { width: 45px; height: 45px; border-radius: 50%; background: white; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; color: var(--primary); box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        .stat-info span { display: block; font-size: 0.8rem; color: var(--secondary); }
        .stat-info strong { font-size: 1.1rem; color: #1e293b; }
        .alert-box { background: #fef2f2; border: 1px solid #fecaca; border-radius: 12px; padding: 15px; display: flex; gap: 15px; color: #991b1b; }
        .modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; display: none; align-items: center; justify-content: center; }
        .modal-box { background: white; width: 90%; max-width: 600px; border-radius: var(--radius); padding: 30px; position: relative; animation: slideUp 0.3s ease; max-height: 90vh; overflow-y: auto; }
        .close-modal { position: absolute; top: 20px; right: 20px; font-size: 1.5rem; cursor: pointer; color: var(--secondary); }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 600; font-size: 0.9rem; }
        .form-control { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; }
        .btn-submit { width: 100%; padding: 12px; background: var(--primary); color: white; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; margin-top: 10px; }

        /* CSS MỚI CHO NÚT ACTION */
        .card-actions { position: absolute; top: 15px; right: 15px; display: flex; gap: 10px; }
        .btn-icon { width: 35px; height: 35px; border-radius: 50%; background: rgba(255,255,255,0.2); color: white; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: 0.2s; border: none; text-decoration: none; }
        .btn-icon:hover { background: white; color: var(--primary); }
        .btn-icon.delete:hover { background: #ef4444; color: white; }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes slideUp { from { transform: translateY(50px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        @media (max-width: 768px) { .main-card { grid-template-columns: 1fr; } .card-sidebar { padding: 30px; } .stats-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

    <div class="container">
        <div class="page-header">
            <a href="index.php?page=home" class="btn-back"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
            <h2 style="margin: 0; color: var(--primary);">GIA ĐÌNH CỦA TÔI</h2>
            <div></div>
        </div>

        <div class="family-nav">
            <?php if (!empty($myChildren)): ?>
                <?php foreach ($myChildren as $index => $child): ?>
                    <div class="child-tab <?php echo $index === 0 ? 'active' : ''; ?>" 
                         onclick="switchChild('child-<?php echo $child['id']; ?>', this)">
                        <img src="<?php echo $publicPath; ?>/uploads/avatars/<?php echo !empty($child['avatar']) ? $child['avatar'] : 'default_kid.png'; ?>" class="tab-avatar">
                        <span class="tab-name"><?php $parts = explode(' ', $child['full_name']); echo end($parts); ?></span>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
            <div class="btn-add-mini" onclick="openModal('add')" title="Thêm bé mới"><i class="fa-solid fa-plus"></i></div>
        </div>

        <?php if (empty($myChildren)): ?>
            <div style="text-align: center; padding: 60px; background: white; border-radius: 20px;">
                <p>Bạn chưa có hồ sơ nào. Hãy bấm nút <b>(+)</b> để thêm.</p>
            </div>
        <?php else: ?>
            <?php foreach ($myChildren as $index => $child): ?>
                <div id="child-<?php echo $child['id']; ?>" class="profile-content <?php echo $index === 0 ? 'active' : ''; ?>">
                    <div class="main-card">
                        <div class="card-sidebar">
                            <div class="card-actions">
                                <button class="btn-icon" onclick='openModal("edit", <?php echo json_encode($child); ?>)' title="Sửa hồ sơ"><i class="fa-solid fa-pen"></i></button>
                                <a href="index.php?page=delete_child&id=<?php echo $child['id']; ?>" class="btn-icon delete" onclick="return confirm('Bạn có chắc chắn muốn xóa hồ sơ này không?');" title="Xóa"><i class="fa-solid fa-trash"></i></a>
                            </div>

                            <img src="<?php echo $publicPath; ?>/uploads/avatars/<?php echo !empty($child['avatar']) ? $child['avatar'] : 'default_kid.png'; ?>" class="large-avatar">
                            <h2 class="display-name"><?php echo htmlspecialchars($child['full_name']); ?></h2>
                            <p class="display-age">
                                <?php 
                                    $dob = new DateTime($child['dob']);
                                    $now = new DateTime();
                                    $diff = $now->diff($dob);
                                    echo $diff->y . " tuổi " . $diff->m . " tháng";
                                ?>
                            </p>
                            <div class="qr-badge">
                                <?php 
                                    // 1. Kiểm tra dữ liệu đầu vào (Tránh lỗi rỗng)
                                    $name = !empty($child['full_name']) ? $child['full_name'] : 'Chưa có tên';
                                    $dob  = !empty($child['dob']) ? date("d/m/Y", strtotime($child['dob'])) : '--/--/----';
                                    $id   = $child['id'];

                                    // 2. Tạo nội dung QR
                                    // CÁCH A: Chỉ hiện chữ (Text) - Dễ kiểm tra
                                    $qrContent = "Hồ sơ: $name\nNgày sinh: $dob\nMã số: $id";

                                    // CÁCH B: (Khuyên dùng) Tạo đường link để bác sĩ quét là mở ra web luôn
                                    // $qrContent = "http://" . $_SERVER['HTTP_HOST'] . "/hochphp/Vaccination/public/index.php?page=history&child_id=" . $id;

                                    // 3. Mã hóa URL và Thêm charset UTF-8 để không lỗi tiếng Việt
                                    $apiUrl = "https://api.qrserver.com/v1/create-qr-code/";
                                    $params = [
                                        'size' => '150x150',
                                        'margin' => 10,
                                        'charset-source' => 'UTF-8', // Quan trọng: Để đọc được tiếng Việt
                                        'data' => $qrContent
                                    ];

                                    // Tạo link ảnh hoàn chỉnh
                                    $qrImage = $apiUrl . '?' . http_build_query($params);
                                ?>

                                <img src="<?php echo $qrImage; ?>" width="100" alt="QR Code" style="display: block;">

                                </div>
                        </div>
                        <div class="card-body">
                            <div class="section-title">Chỉ số sinh học</div>
                            <div class="stats-grid">
                                <div class="stat-item">
                                    <div class="stat-icon"><i class="fa-solid fa-venus-mars"></i></div>
                                    <div class="stat-info">
                                        <span>Giới tính</span>
                                        <strong><?php echo $child['gender']; ?></strong>
                                    </div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-icon"><i class="fa-solid fa-droplet"></i></div>
                                    <div class="stat-info">
                                        <span>Nhóm máu</span>
                                        <strong><?php echo !empty($child['blood_type']) ? $child['blood_type'] : '--'; ?></strong>
                                    </div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-icon"><i class="fa-solid fa-weight-scale"></i></div>
                                    <div class="stat-info">
                                        <span>Cân nặng</span>
                                        <strong><?php echo !empty($child['weight']) ? number_format($child['weight'], 1) . ' kg' : '--'; ?></strong>
                                    </div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-icon"><i class="fa-solid fa-ruler-vertical"></i></div>
                                    <div class="stat-info">
                                        <span>Chiều cao</span>
                                        <strong><?php echo !empty($child['height']) ? number_format($child['height'], 1) . ' cm' : '--'; ?></strong>
                                    </div>
                                </div>
                            </div>

                            <div class="section-title">Lưu ý y tế</div>
                            <div class="alert-box">
                                <i class="fa-solid fa-circle-exclamation" style="margin-top: 3px;"></i>
                                <div>
                                    <strong>Tiền sử bệnh / Dị ứng:</strong><br>
                                    <?php echo !empty($child['medical_history']) ? htmlspecialchars($child['medical_history']) : 'Sức khỏe bình thường.'; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div id="modalForm" class="modal-overlay">
        <div class="modal-box">
            <span class="close-modal" onclick="closeModal()">&times;</span>
            <h2 id="modalTitle" style="text-align: center; color: var(--primary); margin-bottom: 20px;">Thêm Thành Viên</h2>

            <form id="childForm" action="index.php?page=store_child" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="child_id" id="child_id"> <div class="form-grid">
                    <div class="form-group" style="grid-column: 1/-1;">
                        <label>Họ và tên (*)</label>
                        <input type="text" name="fullname" id="fullname" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Ngày sinh (*)</label>
                        <input type="date" name="dob" id="dob" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Giới tính (*)</label>
                        <select name="gender" id="gender" class="form-control">
                            <option value="Nam">Nam</option>
                            <option value="Nữ">Nữ</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Nhóm máu</label>
                        <select name="blood_type" id="blood_type" class="form-control">
                            <option value="">Chưa biết</option>
                            <option value="O">O</option>
                            <option value="A">A</option>
                            <option value="B">B</option>
                            <option value="AB">AB</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Cân nặng (kg)</label>
                        <input type="number" step="0.1" name="weight" id="weight" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Chiều cao (cm)</label>
                        <input type="number" step="0.1" name="height" id="height" class="form-control">
                    </div>
                    <div class="form-group" style="grid-column: 1/-1;">
                        <label>Ảnh đại diện (Để trống nếu không đổi)</label>
                        <input type="file" name="avatar" class="form-control" accept="image/*">
                    </div>
                    <div class="form-group" style="grid-column: 1/-1;">
                        <label>Tiền sử bệnh</label>
                        <textarea name="history" id="history" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <button type="submit" id="btnSubmit" class="btn-submit">Lưu Hồ Sơ</button>
            </form>
        </div>
    </div>

    <script>
        function switchChild(id, tab) {
            document.querySelectorAll('.profile-content').forEach(el => el.classList.remove('active'));
            document.querySelectorAll('.child-tab').forEach(el => el.classList.remove('active'));
            document.getElementById(id).classList.add('active');
            tab.classList.add('active');
        }

        function openModal(mode, data = null) {
            const modal = document.getElementById('modalForm');
            const form = document.getElementById('childForm');
            const title = document.getElementById('modalTitle');
            const btn = document.getElementById('btnSubmit');

            if (mode === 'edit' && data) {
                // Chế độ Sửa
                title.innerText = "Cập Nhật Hồ Sơ";
                btn.innerText = "Cập Nhật";
                form.action = "index.php?page=update_child"; // Action đổi sang update

                // Điền dữ liệu cũ
                document.getElementById('child_id').value = data.id;
                document.getElementById('fullname').value = data.full_name;
                document.getElementById('dob').value = data.dob;
                document.getElementById('gender').value = data.gender; // Giờ nó sẽ tự khớp Nam/Nữ
                document.getElementById('blood_type').value = data.blood_type;
                document.getElementById('weight').value = data.weight;
                document.getElementById('height').value = data.height;
                document.getElementById('history').value = data.medical_history;
            } else {
                // Chế độ Thêm
                title.innerText = "Thêm Thành Viên Mới";
                btn.innerText = "Lưu Hồ Sơ";
                form.action = "index.php?page=store_child";
                form.reset(); // Xóa trắng form
            }
            modal.style.display = 'flex';
        }

        function closeModal() {
            document.getElementById('modalForm').style.display = 'none';
        }

        window.onclick = function(e) {
            if (e.target == document.getElementById('modalForm')) closeModal();
        }
    </script>
</body>
</html>
