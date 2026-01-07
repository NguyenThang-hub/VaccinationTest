<?php
if (!isset($_SESSION)) session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { header('Location: index.php?page=login'); exit(); }

$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\'); 
$publicPath = $base; 
if (strtolower(basename($publicPath)) !== 'public') { $publicPath .= '/public'; }
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Thêm Bác sĩ mới</title>
  <link rel="stylesheet" href="<?php echo $publicPath; ?>/css/manage_doctor.css">
  <style>
      /* Style đơn giản cho form tập trung */
      .form-container { max-width: 500px; margin: 0 auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
      .form-row { margin-bottom: 15px; }
      .form-row label { display: block; margin-bottom: 5px; font-weight: bold; }
      .form-row input { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
      .btn-primary { background: #28a745; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; width: 100%; }
      .btn-primary:hover { background: #218838; }
  </style>
</head>
<body class="manage-doctor">
  <div class="container-doctor">
    <h2>Thêm Bác sĩ mới</h2>
    
    <p><a class="btn" href="index.php?page=manage_doctor">« Quay lại danh sách</a></p>

    <div class="form-container">
        <form method="post" action="index.php?page=create_doctor">
          <div class="form-row">
              <label>Username</label>
              <input type="text" name="username" required placeholder="Nhập tên đăng nhập...">
          </div>
          
          <div class="form-row">
              <label>Email</label>
              <input type="email" name="email" required placeholder="Nhập email...">
          </div>
          
          <div class="form-row">
              <label>Password</label>
              <input type="text" name="password" value="doctor123" required>
              <small style="color: #666;">Mặc định: doctor123</small>
          </div>
          
          <div class="form-row">
              <button class="btn btn-primary" type="submit">Xác nhận Tạo</button>
          </div>
        </form>
    </div>

  </div>
</body>
</html>