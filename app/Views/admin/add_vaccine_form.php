<?php
// Không cần session_start hay kiểm tra role ở đây nữa vì Controller đã làm rồi.

// Xử lý đường dẫn CSS cho đồng bộ với các file khác
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\'); 
$publicPath = $base; 
if (strtolower(basename($publicPath)) !== 'public') { $publicPath .= '/public'; }
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Thêm Vắc xin mới</title>
  <link rel="stylesheet" href="<?php echo $publicPath; ?>/css/manage_vaccines.css">
</head>
<body>
  <div class="container">
    <h2>Thêm Vắc xin mới</h2>
    
    <?php if (!empty($_SESSION['admin_flash'])): ?>
        <div style="background: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 15px; border: 1px solid #f5c6cb; border-radius: 4px;">
            <?php 
                echo htmlspecialchars($_SESSION['admin_flash']); 
                unset($_SESSION['admin_flash']); // Xóa thông báo sau khi hiện
            ?>
        </div>
    <?php endif; ?>

    <p><a class="btn btn-outline" href="index.php?page=manage_vaccines"> < Quay lại danh sách</a></p>

    <form method="post" action="index.php?page=create_vaccine">
        <div class="form-row">
            <label>Tên vắc xin <span style="color:red">*</span></label>
            <input type="text" name="name" required>
        </div>
        
        <div class="form-row">
            <label>Phân loại (Cho bộ lọc trang chủ)</label>
            <select name="category" required>
                <option value="all">Tất cả (Mọi lứa tuổi)</option>
                <option value="baby">0 - 24 Tháng (Baby)</option>
                <option value="toddler">2 - 5 Tuổi (Toddler)</option>
                <option value="kid">5 - 12 Tuổi (Kid)</option>
                <option value="teen">12 - 18 Tuổi (Teen)</option>
            </select>
        </div>

        <div class="form-row">
            <label>Độ tuổi gợi ý (Hiển thị chi tiết)</label>
            <input type="text" name="age_group" placeholder="Ví dụ: 9 Tháng - Người lớn" required>
        </div>

        <div class="form-row">
            <label>Biểu tượng (FontAwesome class)</label>
            <input type="text" name="icon" value="fa-syringe">
        </div>

        <div class="form-row">
            <label>Giá hiển thị (VNĐ)</label>
            <input type="text" name="price" value="Liên hệ">
        </div>

        <div class="form-row">
            <label>Mô tả chi tiết</label>
            <textarea name="description" rows="4"></textarea>
        </div>

        <div class="form-row">
            <label>Số lượng tồn kho ban đầu</label>
            <input type="number" name="stock" value="100" min="0">
        </div>
        
        <div class="form-row">
            <button class="btn btn-primary" type="submit" style="width: 100%;">Lưu Vắc xin</button>
        </div>
    </form>
  </div>
</body>
</html>