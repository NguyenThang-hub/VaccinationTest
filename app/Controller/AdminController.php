<?php
// Đảm bảo session luôn được bắt đầu
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// SỬA LỖI ĐƯỜNG DẪN: Thêm dấu '/' trước '..'
require_once __DIR__ . '/../Models/UserModel.php';
require_once __DIR__ . '/../Models/VaccineModel.php'; 

class AdminController {
    private $userModel;

    public function __construct() {
        $this->userModel = new UserModel();
    }

    // 1. Dashboard Admin
    public function dashboard() {
        if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { 
            header('Location: index.php?page=login'); 
            exit(); 
        }
        require_once __DIR__ . '/../Views/admin/dashboard.php';
    }

    // 2. Quản lý danh sách Vắc xin
    public function manageVaccines() {
        if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { 
            header('Location: index.php?page=login'); 
            exit(); 
        }

        // Khởi tạo Model và lấy dữ liệu
        $vm = new VaccineModel();
        $vtypes = $vm->getVaccineTypes();
        $totalStock = $vm->getTotalStock();
        
        // Gọi View và truyền dữ liệu
        require_once __DIR__ . '/../Views/admin/manage_vaccines.php';
    }

    // 3. Tạo Vắc xin mới (Xử lý POST)
    public function createVaccine() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php?page=manage_vaccines'); exit(); }
        if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { header('Location: index.php?page=login'); exit(); }
        
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $stock = (int)($_POST['stock'] ?? 0);
        $category = trim($_POST['category'] ?? 'all');
        $age_group = trim($_POST['age_group'] ?? '');
        $icon = trim($_POST['icon'] ?? 'fa-syringe');
        $price = trim($_POST['price'] ?? 'Liên hệ');

        if ($name === '') { 
            $_SESSION['admin_flash'] = 'Tên vắc xin không được trống.'; 
            header('Location: index.php?page=add_vaccine'); // Nếu lỗi thì quay lại form thêm
            exit(); 
        }

        $vm = new VaccineModel();
        $ok = $vm->createVaccines($name, $description, $stock, $category, $age_group ?: null, $icon, $price);
        $_SESSION['admin_flash'] = $ok ? 'Tạo vắc xin thành công.' : 'Lỗi khi tạo vắc xin.';
        header('Location: index.php?page=manage_vaccines'); exit();
    }
    
    // --- BỔ SUNG: Hàm hiển thị Form thêm mới (bị thiếu trong code bạn gửi) ---
    public function addVaccine() {
        if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { header('Location: index.php?page=login'); exit(); }
        require_once __DIR__ . '/../Views/admin/add_vaccine_form.php';
    }

    // 4. Form sửa Vắc xin
    public function editVaccine() {
        if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { header('Location: index.php?page=login'); exit(); }
        require_once __DIR__ . '/../Views/admin/edit_vaccine.php';
    }

    // 5. Cập nhật Vắc xin (Xử lý POST)
    public function updateVaccine() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php?page=manage_vaccines'); exit(); }
        if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { header('Location: index.php?page=login'); exit(); }
        
        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $stock = (int)($_POST['stock'] ?? 0);
        $category = trim($_POST['category'] ?? 'all');
        $age_group = trim($_POST['age_group'] ?? '');
        $icon = trim($_POST['icon'] ?? 'fa-syringe');
        $price = trim($_POST['price'] ?? 'Liên hệ');

        if ($id <= 0 || $name === '') { 
            $_SESSION['admin_flash'] = 'Dữ liệu không hợp lệ.';
            header('Location: index.php?page=manage_vaccines'); exit();
        }

        $vm = new VaccineModel();
        // SỬA: Đổi tên hàm từ updateVaccineType thành updateVaccine
        $res = $vm->updateVaccine($id, $name, $description, $stock, $category, $age_group ?: null, $icon, $price);
        
        if ($res === false) $_SESSION['admin_flash'] = 'Lỗi khi cập nhật.';
        elseif ($res === 0) $_SESSION['admin_flash'] = 'Không có thay đổi.';
        else $_SESSION['admin_flash'] = 'Cập nhật vắc xin thành công.';
        
        header('Location: index.php?page=manage_vaccines'); exit();
    }

    // 6. Xóa Vắc xin
    public function deleteVaccine() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php?page=manage_vaccines'); exit(); }
        if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { header('Location: index.php?page=login'); exit(); }
        
        $id = (int)($_POST['id'] ?? 0);
        $vm = new VaccineModel();
        // SỬA: Đổi tên hàm từ deleteVaccineType thành deleteVaccine
        $ok = $vm->deleteVaccine($id); 
        $_SESSION['admin_flash'] = $ok ? 'Xóa vắc xin thành công.' : 'Lỗi khi xóa.';
        header('Location: index.php?page=manage_vaccines'); exit();
    }

    // 7. Quản lý Bác sĩ (View)
    public function manageUsers() { 
        if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { header('Location: index.php?page=login'); exit(); }
        require_once __DIR__ . '/../Views/admin/manage_doctor.php';
    }

    // 8. Tạo tài khoản Bác sĩ
    public function createDoctor() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php?page=manage_doctor'); exit(); }
        if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { header('Location: index.php?page=login'); exit(); }
        
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');
        
        if ($this->userModel->userExists($username, $email)) {
            $_SESSION['admin_flash'] = 'Username hoặc email đã tồn tại.';
            header('Location: index.php?page=manage_doctor'); exit();
        }
        
        $ok = $this->userModel->createDoctor($username, $password, $email);
        $_SESSION['admin_flash'] = $ok ? 'Tạo bác sĩ thành công.' : 'Lỗi.';
        header('Location: index.php?page=manage_doctor'); exit();
    }

    public function addDoctor() {
        if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { 
            header('Location: index.php?page=login'); 
            exit(); 
        }
        // Gọi file view form thêm mới bạn vừa tách ra
        require_once __DIR__ . '/../Views/admin/add_doctor_form.php';
    }

    // 9. Form sửa Bác sĩ
    public function editDoctor() {
        if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { header('Location: index.php?page=login'); exit(); }
        require_once __DIR__ . '/../Views/admin/edit_doctor.php';
    }

    // 10. Cập nhật Bác sĩ
    public function updateDoctor() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php?page=manage_doctor'); exit(); }
        if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { header('Location: index.php?page=login'); exit(); }
        
        $id = (int)($_POST['id'] ?? 0);
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');
        
        $ok = $this->userModel->updateDoctor($id, $username, $email, $password !== '' ? $password : null);
        $_SESSION['admin_flash'] = $ok ? 'Cập nhật thành công.' : 'Lỗi.';
        header('Location: index.php?page=manage_doctor'); exit();
    }

    // 11. Xóa Bác sĩ
    public function deleteDoctor() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php?page=manage_doctor'); exit(); }
        if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { header('Location: index.php?page=login'); exit(); }
        $id = (int)($_POST['id'] ?? 0);
        $ok = $this->userModel->deleteDoctor($id);
        $_SESSION['admin_flash'] = $ok ? 'Xóa thành công.' : 'Lỗi.';
        header('Location: index.php?page=manage_doctor'); exit();
    }

    // 12. Quản lý User thường (View)
    public function manageUsersAdmin() {
        if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { header('Location: index.php?page=login'); exit(); }
        require_once __DIR__ . '/../Views/admin/manage_users.php';
    }

    // 13. Form sửa User
    public function editUser() {
        if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { header('Location: index.php?page=login'); exit(); }
        require_once __DIR__ . '/../Views/admin/edit_user.php';
    }

    // 14. Cập nhật User
    public function updateUser() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php?page=manage_users'); exit(); }
        if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { header('Location: index.php?page=login'); exit(); }
        
        $id = (int)($_POST['id'] ?? 0);
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');
        
        $ok = $this->userModel->updateUser($id, $username, $email, $password !== '' ? $password : null);
        $_SESSION['admin_flash'] = $ok ? 'Cập nhật thành công.' : 'Lỗi.';
        header('Location: index.php?page=manage_users'); exit();
    }

    // 15. Xóa User
    public function deleteUser() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php?page=manage_users'); exit(); }
        if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { header('Location: index.php?page=login'); exit(); }
        $id = (int)($_POST['id'] ?? 0);
        $ok = $this->userModel->deleteUser($id);
        $_SESSION['admin_flash'] = $ok ? 'Xóa thành công.' : 'Lỗi.';
        header('Location: index.php?page=manage_users'); exit();
    }
}
?>