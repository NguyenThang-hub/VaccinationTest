<?php
require_once __DIR__ . '/../../config/database.php';

class UserModel {
    private $conn;

    public function __construct() {
        $this->conn = Database::connect();
    }

    // 1. Kiểm tra đăng nhập: Xác thực user/pass từ form login
    public function checkLogin($username, $password) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE username = :u AND password = :p");
        $stmt->execute(['u' => $username, 'p' => $password]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // 2. Kiểm tra tồn tại: Check xem username hoặc email đã có trong DB chưa (tránh trùng lặp)
    public function userExists($username, $email) {
        $stmt = $this->conn->prepare("SELECT id FROM users WHERE username = :u OR email = :e");
        $stmt->execute(['u' => $username, 'e' => $email]);
        return $stmt->rowCount() > 0;
    }

    // 3. Đăng ký User: Tạo tài khoản role 'user' với trạng thái chưa kích hoạt (is_verified = 0)
    public function register($username, $password, $email, $otp) {
        $sql = "INSERT INTO users (username, password, email, role, is_verified, otp_code) 
                VALUES (:u, :p, :e, 'user', 0, :otp)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            'u' => $username, 
            'p' => $password, 
            'e' => $email, 
            'otp' => $otp
        ]);
    }

    // 4. Tạo Doctor: Admin tạo tài khoản role 'doctor', kích hoạt sẵn
    public function createDoctor($username, $password, $email) {
        $sql = "INSERT INTO users (username, password, email, role, is_verified) VALUES (:u, :p, :e, 'doctor', 1)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            'u' => $username,
            'p' => $password,
            'e' => $email
        ]);
    }

    // 5. Lấy danh sách Doctor: Phục vụ cho trang quản lý bác sĩ của Admin
    public function getDoctors() {
        $stmt = $this->conn->prepare("SELECT id, username, email FROM users WHERE role = 'doctor' ORDER BY id DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 6. Cập nhật Doctor: Admin sửa thông tin bác sĩ (có check nếu đổi pass)
    public function updateDoctor($id, $username, $email, $password = null) {
        if ($password !== null && $password !== '') {
            $sql = "UPDATE users SET username = :u, email = :e, password = :p WHERE id = :id AND role = 'doctor'";
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute(['u' => $username, 'e' => $email, 'p' => $password, 'id' => $id]);
        } else {
            $sql = "UPDATE users SET username = :u, email = :e WHERE id = :id AND role = 'doctor'";
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute(['u' => $username, 'e' => $email, 'id' => $id]);
        }
    }

    // 7. Xóa Doctor: Admin xóa tài khoản bác sĩ
    public function deleteDoctor($id) {
        $sql = "DELETE FROM users WHERE id = :id AND role = 'doctor'";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

    // 8. Lấy danh sách User: Phục vụ Admin quản lý người dùng thường
    public function getUsers() {
        $stmt = $this->conn->prepare("SELECT id, username, email FROM users WHERE role = 'user' ORDER BY id DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 9. Cập nhật User: Admin sửa thông tin người dùng
    public function updateUser($id, $username, $email, $password = null) {
        if ($password !== null && $password !== '') {
            $sql = "UPDATE users SET username = :u, email = :e, password = :p WHERE id = :id AND role = 'user'";
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute(['u' => $username, 'e' => $email, 'p' => $password, 'id' => $id]);
        } else {
            $sql = "UPDATE users SET username = :u, email = :e WHERE id = :id AND role = 'user'";
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute(['u' => $username, 'e' => $email, 'id' => $id]);
        }
    }

    // 10. Xóa User: Admin xóa tài khoản người dùng
    public function deleteUser($id) {
        $sql = "DELETE FROM users WHERE id = :id AND role = 'user'";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

    // 11. Xác thực OTP: So khớp email và mã OTP để kích hoạt tài khoản
    public function verifyUser($email, $otp) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE email = :e AND otp_code = :otp");
        $stmt->execute(['e' => $email, 'otp' => $otp]);
        
        if ($stmt->rowCount() > 0) {
            $update = $this->conn->prepare("UPDATE users SET is_verified = 1, otp_code = NULL WHERE email = :e");
            $update->execute(['e' => $email]);
            return true;
        }
        return false;
    }
    
    // 12. Lấy User theo ID: Dùng để lấy thông tin chi tiết (ví dụ: gửi mail)
    public function getUserById($id) {
        $stmt = $this->conn->prepare("SELECT id, username, email, role, is_verified FROM users WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // 13. Cập nhật OTP: Dùng cho chức năng gửi lại mã hoặc quên mật khẩu
    public function updateOTP($email, $otp) {
        $sql = "UPDATE users SET otp_code = :otp WHERE email = :e";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['otp' => $otp, 'e' => $email]);
    }

    // 14. Đổi mật khẩu: Reset mật khẩu mới và xóa OTP cũ
    public function updatePassword($email, $newPassword) {
        $sql = "UPDATE users SET password = :p, otp_code = NULL WHERE email = :e";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['p' => $newPassword, 'e' => $email]);
    }
}
?>