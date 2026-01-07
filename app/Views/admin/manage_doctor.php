<?php
if (!isset($_SESSION)) session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { header('Location: index.php?page=login'); exit(); }

require_once __DIR__ . '/../../Models/UserModel.php';
$um = new UserModel();
$doctors = $um->getDoctors();

$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\'); 
$publicPath = $base; 
if (strtolower(basename($publicPath)) !== 'public') { $publicPath .= '/public'; }
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Quản lý bác sĩ</title>
  <link rel="stylesheet" href="<?php echo $publicPath; ?>/css/manage_doctor.css">
  <style>
      .header-actions { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
      .btn-add { background-color: #007bff; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; font-weight: bold; }
      .btn-add:hover { background-color: #0056b3; }
  </style>
</head>
<body class="manage-doctor">
  <div class="container-doctor">
    <div class="header-actions">
        <h2>Danh sách Bác sĩ</h2>
        <a class="btn-add" href="index.php?page=add_doctor">+ Thêm Bác sĩ mới</a>
    </div>

    <?php if (!empty($_SESSION['admin_flash'])) { echo '<p class="success" style="color:green; background:#e8f5e9; padding:10px;">'.htmlspecialchars($_SESSION['admin_flash']).'</p>'; unset($_SESSION['admin_flash']); } ?>
    
    <p><a class="btn" href="index.php?page=manage_doctor">Làm mới</a> <a class="btn" href="index.php?page=dashboard">Quay lại Dashboard</a></p>
    
    <table>
      <thead>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>Hành động</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($doctors as $d): ?>
          <tr>
            <td><?= $d['id'] ?></td>
            <td><?= htmlspecialchars($d['username']) ?></td>
            <td><?= htmlspecialchars($d['email']) ?></td>
            <td>
              <a class="btn" href="index.php?page=edit_doctor&id=<?= $d['id'] ?>">Sửa</a>
              <form method="post" action="index.php?page=delete_doctor" style="display:inline" onsubmit="return confirm('Xác nhận xóa bác sĩ này?');">
                <input type="hidden" name="id" value="<?= $d['id'] ?>">
                <button class="btn btn-ghost" type="submit" style="color:red; cursor:pointer;">Xóa</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    </div>
</body>
</html>