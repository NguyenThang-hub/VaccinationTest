<?php
if (!isset($_SESSION)) session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { header('Location: index.php?page=login'); exit(); }
require_once __DIR__ . '/../../Models/UserModel.php';
$um = new UserModel();
$id = (int)($_GET['id'] ?? 0);
$user = $um->getUserById($id);
if (!$user || $user['role'] !== 'user') { $_SESSION['admin_flash'] = 'Người dùng không tồn tại.'; header('Location: index.php?page=manage_users'); exit(); }
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\'); $publicPath = $base; if (strtolower(basename($publicPath)) !== 'public') { $publicPath .= '/public'; }
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Sửa người dùng</title>
  <link rel="stylesheet" href="<?php echo $publicPath; ?>/css/style.css">
</head>
<body>
  <div class="container">
    <h2>Sửa người dùng #<?= $user['id'] ?></h2>
    <form method="post" action="index.php?page=update_user">
      <input type="hidden" name="id" value="<?= $user['id'] ?>">
      <div class="form-row"><label>Username</label><input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required></div>
      <div class="form-row"><label>Email</label><input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required></div>
      <div class="form-row"><label>New password (leave blank để giữ nguyên)</label><input type="text" name="password"></div>
      <div class="form-row"><button class="btn btn-primary" type="submit">Lưu</button> <a class="btn" href="index.php?page=manage_users">Hủy</a></div>
    </form>
  </div>
</body>
</html>
