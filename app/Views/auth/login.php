<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-header">
            <h2>WELCOME</h2>
            <p>Cổng tiêm chủng quốc gia</p>
        </div>

        <?php if(isset($error)) echo "<div class='error-msg'><i class='fa-solid fa-triangle-exclamation'></i> $error</div>"; ?>

        <form action="index.php?page=login" method="POST">
            <div class="form-group">
                <input type="text" name="username" placeholder="Tên đăng nhập" required autocomplete="off">
            </div>
            
            <div class="form-group">
                <input type="password" name="password" id="passwordInput" placeholder="Mật khẩu" required>
                <i class="fa-solid fa-eye toggle-password" id="togglePassword"></i>
            </div>

            <button type="submit">ĐĂNG NHẬP</button>
        </form>

        <div class="auth-links">
            <a href="index.php?page=forgot_password">Quên mật khẩu?</a>
            <br><br>
            <span>Chưa có tài khoản?</span> 
            <a href="index.php?page=register" style="text-decoration: underline;">Đăng ký ngay</a>
        </div>
    </div>

    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const passwordInput = document.querySelector('#passwordInput');

        togglePassword.addEventListener('click', function () {
            // Kiểm tra trạng thái hiện tại
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Đổi icon từ mắt mở sang mắt gạch chéo
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    </script>
</body>
</html>