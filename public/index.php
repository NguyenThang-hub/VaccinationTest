<?php
session_start();

// SỬA LỖI: Đường dẫn đã đổi thành 'Controller' (không có s) để khớp với thư mục của bạn
require_once __DIR__ . '/../app/Controller/HomeController.php';
require_once __DIR__ . '/../app/Controller/AuthController.php';
require_once __DIR__ . '/../app/Controller/AdminController.php';
require_once __DIR__ . '/../app/Controller/VaccineController.php';
require_once __DIR__ . '/../app/Controller/ChildController.php';

$page = $_GET['page'] ?? 'home';

switch ($page) {
    // --- Auth ---
    case 'login': (new AuthController())->login(); break;
    case 'register': (new AuthController())->register(); break;
    case 'verify': (new AuthController())->verify(); break;
    case 'resend_otp': (new AuthController())->resendOTP(); break;
    case 'forgot_password': (new AuthController())->forgotPassword(); break;
    case 'verify_reset': (new AuthController())->verifyReset(); break;
    case 'reset_password': (new AuthController())->resetPassword(); break;
    case 'logout': (new AuthController())->logout(); break;
    
    // --- Public ---
    case 'home': (new HomeController())->home(); break;
    case 'services': (new HomeController())->services(); break;
    case 'infor': (new ChildController())->index(); break;
    case 'history': (new HomeController())->history(); break;
    case 'introduce': (new HomeController())->introduce(); break;
    
    // --- User Actions ---
    case 'store_child': (new ChildController())->store(); break;
    case 'update_child': (new ChildController())->update(); break;
    case 'delete_child': (new ChildController())->delete(); break;
    case 'register_vac': (new VaccineController())->register(); break;
    case 'my_regs': (new VaccineController())->myRegistrations(); break;

    // --- Admin ---
    case 'dashboard': (new AdminController())->dashboard(); break;
    case 'manage_vaccines': (new AdminController())->manageVaccines(); break;
    case 'add_vaccine': (new AdminController())->addVaccine(); break;
    case 'create_vaccine': (new AdminController())->createVaccine(); break;
    case 'edit_vaccine': (new AdminController())->editVaccine(); break;
    case 'update_vaccine': (new AdminController())->updateVaccine(); break;
    case 'delete_vaccine': (new AdminController())->deleteVaccine(); break;
    case 'manage_doctor': (new AdminController())->manageUsers(); break;
    case 'add_doctor': (new AdminController())->addDoctor(); break;
    case 'create_doctor': (new AdminController())->createDoctor(); break;
    case 'edit_doctor': (new AdminController())->editDoctor(); break;
    case 'update_doctor': (new AdminController())->updateDoctor(); break;
    case 'delete_doctor': (new AdminController())->deleteDoctor(); break;
    case 'manage_users': (new AdminController())->manageUsersAdmin(); break;
    case 'edit_user': (new AdminController())->editUser(); break;
    case 'update_user': (new AdminController())->updateUser(); break;
    case 'delete_user': (new AdminController())->deleteUser(); break;

    // --- Doctor ---
    case 'dashboard_doctor': (new VaccineController())->doctorRequests(); break;
    case 'vac_requests': (new VaccineController())->doctorRequests(); break;
    case 'vac_action': (new VaccineController())->acceptRequest(); break;
    case 'schedule_appointment': (new VaccineController())->scheduleAppointment(); break;
    case 'confirm_administered': (new VaccineController())->confirmAdministered(); break;
    
    default: (new HomeController())->home(); break;
}
?>