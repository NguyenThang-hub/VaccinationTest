<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xác thực OTP</title>
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-header">
            <h2>Nhập mã OTP</h2>
            <p>Mã xác thực đã gửi đến:<br>
                <b><?php echo isset($email) ? htmlspecialchars($email) : 'Email không xác định'; ?></b>
            </p>
        </div>

        <?php if(isset($error)) echo "<div class='error-msg'>$error</div>"; ?>

        <form action="index.php?page=verify" method="POST">
            <input type="hidden" name="email" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">
            <div class="form-group">
                <input type="text" name="otp" placeholder="Nhập mã 6 số" pattern="[0-9]{6}" title="Vui lòng nhập 6 chữ số" required style="text-align:center; letter-spacing: 5px; font-weight:bold;">
            </div>
            <button type="submit">Xác nhận</button>
        </form>

        <div class="auth-links">
            Chưa nhận được mã? 
            <a href="index.php?page=resend_otp&email=<?php echo isset($email) ? urlencode($email) : ''; ?>">Gửi lại</a>
        </div>
    </div>
</body>
</html>