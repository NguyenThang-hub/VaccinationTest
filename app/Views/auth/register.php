<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký - Cổng tiêm chủng</title>
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-header">
            <h2>Đăng ký tài khoản</h2>
            <p>Tạo hồ sơ tiêm chủng cá nhân</p>
        </div>

        <?php if(isset($error)) echo "<div class='error-msg'>$error</div>"; ?>

        <form action="index.php?page=register" method="POST">
            <div class="form-group">
                <input type="email" name="email" placeholder="Địa chỉ Email" required>
            </div>
            <div class="form-group">
                <input type="text" name="username" placeholder="Tên đăng nhập" required>
            </div>
            <div class="form-group">
                <input type="password" name="password" placeholder="Mật khẩu" required>
            </div>
            <div class="form-group">
                <input type="password" name="confirm_password" placeholder="Nhập lại mật khẩu" required>
            </div>
            <button type="submit">Đăng ký ngay</button>
        </form>
        
        <div class="auth-links">
            Bạn đã có tài khoản? <a href="index.php?page=login">Đăng nhập</a>
        </div>
    </div>
</body>
</html>