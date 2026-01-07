<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Kiểm tra quyền Admin (Dự phòng trường hợp truy cập trực tiếp)
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
  header('Location: index.php?page=login');
  exit();
}

/**
 * LƯU Ý QUAN TRỌNG:
 * File này KHÔNG được gọi Model trực tiếp.
 * Dữ liệu $vtypes và $totalStock sẽ được AdminController truyền vào.
 */

// Xử lý đường dẫn CSS/JS
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\'); 
$publicPath = $base; 
if (strtolower(basename($publicPath)) !== 'public') { $publicPath .= '/public'; }
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Quản lý Vắc xin</title>
  <link rel="stylesheet" href="<?php echo $publicPath; ?>/css/manage_vaccines.css">
</head>
<body>
  <div class="container">
    <h2>Quản lý Vắc xin (Database: vaccines)</h2>
    
    <?php if (!empty($_SESSION['admin_flash'])) { 
        echo '<p class="success" style="background: #d4edda; color: #155724; padding: 10px; border-radius: 4px;">'.htmlspecialchars($_SESSION['admin_flash']).'</p>'; 
        unset($_SESSION['admin_flash']); 
    } ?>
    
    <div class="header-actions">
        <p><strong>Tổng tồn kho:</strong> <?php echo isset($totalStock) ? $totalStock : 0; ?></p>
        
        <div class="btn-group">
            <a class="btn" href="index.php?page=dashboard">Quay lại Dashboard</a>
            <a class="btn btn-primary" href="index.php?page=add_vaccine" style="background-color: #007bff; color: white; padding: 8px 15px; text-decoration: none; border-radius: 4px;"> + Thêm Vắc xin mới</a>
        </div>
    </div>

    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Tên</th>
          <th>Danh mục</th>
          <th>Độ tuổi gợi ý</th>
          <th>Giá</th>
          <th>Tồn kho</th>
          <th>Hành động</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($vtypes) && is_array($vtypes)): ?>
            <?php foreach ($vtypes as $vt): ?>
            <tr>
              <td><?= $vt['id'] ?></td>
              <td><?= htmlspecialchars($vt['name']) ?></td>
              <td>
                <?php 
                    // Hiển thị tên danh mục đẹp hơn
                    $cats = ['baby' => '0-24 Tháng', 'toddler' => '2-5 Tuổi', 'kid' => '5-12 Tuổi', 'teen' => '12-18 Tuổi', 'all' => 'Tất cả'];
                    echo isset($cats[$vt['category']]) ? $cats[$vt['category']] : htmlspecialchars($vt['category']);
                ?>
              </td>
              <td><?= htmlspecialchars($vt['age_group']) ?></td>
              <td><?= htmlspecialchars($vt['price']) ?></td>
              <td><?= htmlspecialchars($vt['stock']) ?></td>
              <td>
                <div class="table-actions">
                  <a class="btn" href="index.php?page=edit_vaccine&id=<?= $vt['id'] ?>" style="margin-right: 5px;">Sửa</a>
                  
                  <form method="post" action="index.php?page=delete_vaccine" onsubmit="return confirm('Xác nhận xóa vắc xin này?');" style="display:inline;">
                    <input type="hidden" name="id" value="<?= $vt['id'] ?>">
                    <button class="btn btn-ghost" type="submit" style="color: red; border: none; background: none; cursor: pointer;">Xóa</button>
                  </form>
                </div>
              </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="7" style="text-align: center;">Chưa có dữ liệu vắc xin.</td>
            </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</body>
</html>