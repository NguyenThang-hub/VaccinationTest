<?php
if (!isset($_SESSION)) session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { header('Location: index.php?page=login'); exit(); }
require_once __DIR__ . '/../../Models/UserModel.php';
$um = new UserModel();
$users = $um->getUsers();
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\'); $publicPath = $base; if (strtolower(basename($publicPath)) !== 'public') { $publicPath .= '/public'; }
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Quản lý người dùng</title>
  <link rel="stylesheet" href="<?php echo $publicPath; ?>/css/manage_users.css">
</head>
<body class="manage-doctor">
  <div class="container-doctor">
    <h2>Danh sách Người dùng</h2>
    <?php if (!empty($_SESSION['admin_flash'])) { echo '<p class="success">'.htmlspecialchars($_SESSION['admin_flash']).'</p>'; unset($_SESSION['admin_flash']); } ?>
    <p><a class="btn" href="index.php?page=manage_users">Làm mới</a> <a class="btn" href="index.php?page=dashboard">Quay lại Dashboard</a></p>
    <table>
      <thead><tr><th>ID</th><th>Username</th><th>Email</th><th>Hành động</th></tr></thead>
      <tbody>
        <?php foreach ($users as $u): ?>
          <tr>
            <td><?= $u['id'] ?></td>
            <td><?= htmlspecialchars($u['username']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td>
              <a class="btn" href="index.php?page=edit_user&id=<?= $u['id'] ?>">Sửa</a>
              <form method="post" action="index.php?page=delete_user" style="display:inline" onsubmit="return confirm('Xác nhận xóa người dùng này?');">
                <input type="hidden" name="id" value="<?= $u['id'] ?>">
                <button class="btn btn-ghost" type="submit">Xóa</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
