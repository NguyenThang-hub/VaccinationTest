<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quên mật khẩu</title>
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-header">
            <h2>Khôi phục mật khẩu</h2>
            <p>Nhập email để nhận mã xác thực</p>
        </div>
        
        <?php if(isset($error)) echo "<div class='error-msg'>$error</div>"; ?>
        <?php if(isset($success)) echo "<div class='error-msg' style='background:#e8f5e9; color:#2e7d32; border-color:#2e7d32'>$success</div>"; ?>

        <form action="index.php?page=forgot_password" method="POST">
            <div class="form-group">
                <input type="email" name="email" placeholder="Email đã đăng ký" required>
            </div>
            <button type="submit">Gửi mã xác nhận</button>
        </form>
        
        <div class="auth-links">
            <a href="index.php?page=login">Quay lại đăng nhập</a>
        </div>
    </div>
</body>
</html>