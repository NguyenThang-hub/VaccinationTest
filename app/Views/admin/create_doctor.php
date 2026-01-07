<?php
if (!isset($_SESSION)) session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { header('Location: index.php?page=login'); exit(); }
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\'); $publicPath = $base; if (strtolower(basename($publicPath)) !== 'public') { $publicPath .= '/public'; }
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Quản lý người dùng - Tạo bác sĩ</title>
  <link rel="stylesheet" href="<?php echo $publicPath; ?>/css/style.css">
</head>
<body>
  <div class="container">
    <section class="form-card">
      <h2>Tạo tài khoản Bác sĩ</h2>
      <?php if (!empty($_SESSION['admin_flash'])) { echo '<p class="success">'.htmlspecialchars($_SESSION['admin_flash']).'</p>'; unset($_SESSION['admin_flash']); } ?>
      <form method="post" action="index.php?page=create_doctor">
        <div class="form-row">
          <label>Username</label>
          <input type="text" name="username" required>
        </div>
        <div class="form-row">
          <label>Email</label>
          <input type="email" name="email" required>
        </div>
        <div class="form-row">
          <label>Password</label>
          <input type="text" name="password" required placeholder="doctor123">
        </div>
        <div class="form-row">
          <button class="btn btn-primary" type="submit">Tạo Bác sĩ</button>
          <a class="btn btn-ghost" href="index.php?page=dashboard">Hủy</a>
        </div>
      </form>
    </section>
  </div>
</body>
</html>
