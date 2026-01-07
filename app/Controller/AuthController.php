<?php
require_once __DIR__ . '../../Models/UserModel.php';
require_once __DIR__ . '../../Models/VaccineModel.php'; // Đã đổi tên

// Import PHPMailer
require_once __DIR__ . '/../../PHPMailer/PHPMailer-master/src/Exception.php';
require_once __DIR__ . '/../../PHPMailer/PHPMailer-master/src/PHPMailer.php';
require_once __DIR__ . '/../../PHPMailer/PHPMailer-master/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new UserModel();
    }

    // 1. Xử lý Đăng nhập
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'];
            $password = $_POST['password'];

            $user = $this->userModel->checkLogin($username, $password);

            if ($user) {
                if ($user['is_verified'] == 0) {
                    $error = "Tài khoản chưa kích hoạt! Vui lòng kiểm tra email.";
                    require_once __DIR__ . '/../Views/auth/login.php';
                    return;
                }

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'] ?? ($user['email'] ?? 'Username Lỗi');
                $_SESSION['role'] = $user['role'];

                // Mapping ID bác sĩ nếu là bác sĩ đăng nhập
                if ($user['role'] == 'doctor') {
                    $vm = new VaccineModel(); // Sử dụng tên class mới
                    $mapId = $vm->findDoctorIdByUser($user['username'], $user['email'] ?? '');
                    if ($mapId) {
                        $_SESSION['doctor_vac_id'] = $mapId;
                    }
                }

                // Điều hướng
                if ($user['role'] == 'admin') {
                    header("Location: index.php?page=dashboard");
                } elseif ($user['role'] == 'doctor') {
                    header("Location: index.php?page=dashboard_doctor");
                } else {
                    header("Location: index.php?page=home");
                }
                exit();
            } else {
                $error = "Sai tài khoản hoặc mật khẩu!";
                require_once __DIR__ . '/../Views/auth/login.php';
            }
        } else {
            require_once __DIR__ . '/../Views/auth/login.php';
        }
    }

    // 2. Xử lý Đăng ký
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'];
            $username = $_POST['username'];
            $password = $_POST['password'];

            if ($this->userModel->userExists($username, $email)) {
                $error = "Tài khoản hoặc Email đã tồn tại!";
                require_once __DIR__ . '/../Views/auth/register.php';
                return;
            }

            $otp = rand(100000, 999999);
            
            if ($this->userModel->register($username, $password, $email, $otp)) {
                $this->sendEmail($email, $otp);
                header("Location: index.php?page=verify&email=" . urlencode($email));
                exit();
            } else {
                $error = "Lỗi hệ thống, vui lòng thử lại!";
                require_once __DIR__ . '/../Views/auth/register.php';
            }
        } else {
            require_once __DIR__ . '/../Views/auth/register.php';
        }
    }

    // 3. Xác thực OTP
    public function verify() {
        $email = $_GET['email'] ?? '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $otp = $_POST['otp'];
            $emailPost = $_POST['email'];
            if ($this->userModel->verifyUser($emailPost, $otp)) {
                echo "<script>alert('Kích hoạt thành công!'); window.location.href='index.php?page=login';</script>";
            } else {
                $error = "Mã OTP không đúng!";
                $email = $emailPost; 
                require_once __DIR__ . '/../Views/auth/verify.php';
            }
        } else {
            require_once __DIR__ . '/../Views/auth/verify.php';
        }
    }

    // 4. Gửi lại OTP
    public function resendOTP() {
        $email = $_GET['email'] ?? '';
        if ($email && $this->userModel->userExists('', $email)) { 
            $otp = rand(100000, 999999);
            $this->userModel->updateOTP($email, $otp);
            $this->sendEmail($email, $otp);
            echo "<script>alert('Đã gửi lại mã mới!'); window.location.href='index.php?page=verify&email=".urlencode($email)."';</script>";
        } else {
            echo "<script>alert('Email không hợp lệ!'); window.history.back();</script>";
        }
    }

    // 5. Quên mật khẩu - Bước 1: Nhập email
    public function forgotPassword() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'];
            if ($this->userModel->userExists('', $email)) {
                $otp = rand(100000, 999999);
                $this->userModel->updateOTP($email, $otp);
                $this->sendEmail($email, $otp);
                header("Location: index.php?page=verify_reset&email=" . urlencode($email));
                exit();
            } else {
                echo "<script>alert('Email không tồn tại!');</script>";
                require_once __DIR__ . '/../Views/auth/forgot_password.php';
            }
        } else {
            require_once __DIR__ . '/../Views/auth/forgot_password.php';
        }
    }

    // 6. Quên mật khẩu - Bước 2: Xác thực OTP reset
    public function verifyReset() {
        $email = $_GET['email'] ?? '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $otp = $_POST['otp'];
            $emailPost = $_POST['email'];
            if ($this->userModel->verifyUser($emailPost, $otp)) {
                $_SESSION['reset_email'] = $emailPost; 
                header("Location: index.php?page=reset_password");
                exit();
            } else {
                $error = "Mã OTP sai!";
                $email = $emailPost;
                require_once __DIR__ . '/../Views/auth/verify_reset_view.php'; 
            }
        } else {
            require_once __DIR__ . '/../Views/auth/verify_reset_view.php';
        }
    }

    // 7. Quên mật khẩu - Bước 3: Đổi pass mới
    public function resetPassword() {
        if (!isset($_SESSION['reset_email'])) {
            header("Location: index.php?page=login");
            exit();
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $newPass = $_POST['new_pass'];
            $email = $_SESSION['reset_email'];
            $this->userModel->updatePassword($email, $newPass);
            unset($_SESSION['reset_email']);
            echo "<script>alert('Đổi mật khẩu thành công!'); window.location.href='index.php?page=login';</script>";
        } else {
            require_once __DIR__ . '/../Views/auth/reset_password.php';
        }
    }

    // 8. Hàm gửi email (Helper)
    private function sendEmail($to, $otp) {
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'camhai460@gmail.com'; 
            $mail->Password   = 'ipym cnye sbbe vjbg'; 
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;
            $mail->CharSet    = 'UTF-8';
            $mail->setFrom('camhai460@gmail.com', 'Hệ thống Tiêm Chủng');
            $mail->addAddress($to); 
            $mail->isHTML(true);
            $mail->Subject = 'Mã xác thực tài khoản';
            $mail->Body    = "Mã OTP của bạn là: <b style='font-size: 20px; color: blue;'>$otp</b>";
            $mail->send();
        } catch (Exception $e) { /* Log error */ }
    }

    // 9. Đăng xuất
    public function logout() {
        session_destroy();
        header("Location: index.php?page=login");
        exit();
    }
}
?>