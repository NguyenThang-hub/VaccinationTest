<?php
require_once __DIR__ . '../../Models/VaccineModel.php'; 
require_once __DIR__ . '../../Models/UserModel.php';
// Import PHPMailer
require_once __DIR__ . '/../../PHPMailer/PHPMailer-master/src/Exception.php';
require_once __DIR__ . '/../../PHPMailer/PHPMailer-master/src/PHPMailer.php';
require_once __DIR__ . '/../../PHPMailer/PHPMailer-master/src/SMTP.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class VaccineController {
    private $model;
    private $userModel;

    public function __construct() {
        $this->model = new VaccineModel(); // Class mới
        $this->userModel = new UserModel();
    }

    // 1. Hiển thị form đăng ký tiêm
    public function showRegisterForm() {
        require_once __DIR__ . '/../Views/home/register_vaccine.php';
    }

    // 2. Điều hướng đăng ký (GET/POST)
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            return $this->submitRegistration();
        }
        return $this->showRegisterForm();
    }

    // 3. Xử lý submit form đăng ký
    public function submitRegistration() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return $this->showRegisterForm();
        $user_id = $_SESSION['user_id'] ?? null;
        if (!$user_id) { header('Location: index.php?page=login'); exit(); }
        
        $doctor_id = $_POST['doctor_id'] ?? 0;
        $vaccine_type_id = $_POST['vaccine_type_id'] ?? null;
        $date = $_POST['date'] ?? '';
        $time = $_POST['time'] ?? '';
        $username = $_SESSION['username'] ?? 'Khach';

        $vaccine_name = '';
        if ($vaccine_type_id) {
            $vt = $this->model->getVaccineById((int)$vaccine_type_id);
            $vaccine_name = $vt['name'] ?? '';
        } else {
            $vaccine_name = trim($_POST['vaccine'] ?? '');
        }

        $this->model->createRequest($user_id, $username, $doctor_id, $vaccine_type_id, $vaccine_name, $date, $time);
        $_SESSION['flash'] = 'Đăng ký tiêm đã gửi đến bác sĩ. Trạng thái: pending.';
        header('Location: index.php?page=my_regs');
        exit();
    }

    // 4. Xem lịch sử đăng ký của User
    public function myRegistrations() {
        $user_id = $_SESSION['user_id'] ?? null;
        if (!$user_id) { header('Location: index.php?page=login'); exit(); }
        $requests = $this->model->getRequestsByUser($user_id);
        require_once __DIR__ . '/../Views/home/my_registrations.php';
    }

    // 5. Dashboard của Bác sĩ: Xem request được phân công
    public function doctorRequests() {
        if (!isset($_SESSION['role']) || $_SESSION['role'] != 'doctor') { header('Location: index.php?page=login'); exit(); }
        $myDoctorId = $_SESSION['user_id'] ?? null;
        if (!$myDoctorId) { header('Location: index.php?page=login'); exit(); }

        $pending = $this->model->getPendingByDoctor($myDoctorId);
        require_once __DIR__ . '/../Views/doctor/dashboard_doctor.php';
    }

    // 6. Bác sĩ Chấp nhận/Từ chối yêu cầu
    public function acceptRequest() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php?page=vac_requests'); exit(); }
        if (!isset($_SESSION['role']) || $_SESSION['role'] != 'doctor') { header('Location: index.php?page=login'); exit(); }
        
        $id = (int)($_POST['id'] ?? 0);
        $action = $_POST['action'] ?? 'accept';
        $status = $action === 'accept' ? 'accepted' : 'rejected';
        
        // Thêm note và lịch hẹn gợi ý (nếu có)
        $note = trim($_POST['note'] ?? '');
        $next_date_raw = trim($_POST['scheduled_at'] ?? '');
        $next_date = null;
        $next_dt = '';

        if ($next_date_raw !== '') {
            $next_dt = str_replace('T', ' ', $next_date_raw);
            if (preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}$/', $next_dt)) $next_dt .= ':00';
            $next_date = substr($next_dt,0,10);
        }

        $this->model->setRequestStatus($id, $status);
        
        if ($note !== '' || $next_date !== null) {
            $this->model->updateResponseFields($id, $note !== '' ? $note : null, $next_date);
            if (!empty($next_dt)) {
                $this->model->setSuggestedDatetimeInResponse($id, $next_dt);
            }
        }
        header('Location: index.php?page=vac_requests');
        exit();
    }

    // 7. Bác sĩ xếp lịch tiêm
    public function scheduleAppointment() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php?page=vac_requests'); exit(); }
        if (!isset($_SESSION['role']) || $_SESSION['role'] != 'doctor') { header('Location: index.php?page=login'); exit(); }
        
        $doctorId = $_SESSION['user_id'] ?? null;
        $id = (int)($_POST['id'] ?? 0);
        $scheduled_raw = trim($_POST['scheduled_at'] ?? '');

        // Lấy thông tin request để gửi mail
        $pending = $this->model->getPendingByDoctor($doctorId);
        $requestData = null;
        foreach ($pending as $p) { if ($p['id'] == $id) { $requestData = $p; break; } }
        
        $next_date = null;
        if ($scheduled_raw !== '') {
            $dt = str_replace('T', ' ', $scheduled_raw);
            if (preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}$/', $dt)) $dt .= ':00';
            $next_date = substr($dt,0,10);
            $this->model->setSuggestedDatetimeInResponse($id, $dt);
        }

        $ok = $this->model->scheduleAppointment($id, $next_date);
        if ($ok) $this->model->updateResponseFields($id, null, $next_date);

        // Gửi email
        if ($ok && $requestData) {
            $user_id = $requestData['user_id'] ?? null;
            if ($user_id) {
                $u = $this->userModel->getUserById($user_id);
                if ($u && !empty($u['email'])) {
                    $body = "Chào " . htmlspecialchars($u['username']) . ",<br>Bác sĩ đã lên lịch tiêm: <b>" . htmlspecialchars($requestData['vaccine_name']) . "</b> vào <b>" . htmlspecialchars($next_date) . "</b>.";
                    $this->sendNotification($u['email'], 'Lịch hẹn tiêm chủng', $body);
                }
            }
        }
        header('Location: index.php?page=vac_requests'); exit();
    }

    // 8. Bác sĩ xác nhận đã tiêm
    public function confirmAdministered() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php?page=vac_requests'); exit(); }
        if (!isset($_SESSION['role']) || $_SESSION['role'] != 'doctor') { header('Location: index.php?page=login'); exit(); }
        
        $doctorId = $_SESSION['user_id'] ?? null;
        $id = (int)($_POST['id'] ?? 0);
        $vaccinated_at_raw = trim($_POST['vaccinated_at'] ?? '');
        $note = trim($_POST['note'] ?? '');
        $next_date = trim($_POST['next_date'] ?? '');

        // Lấy request data
        $pending = $this->model->getPendingByDoctor($doctorId);
        $requestData = null;
        foreach ($pending as $p) { if ($p['id'] == $id) { $requestData = $p; break; } }

        $vaccinated_at = $vaccinated_at_raw !== '' ? str_replace('T', ' ', $vaccinated_at_raw) : date('Y-m-d H:i:s');
        if (preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}$/', $vaccinated_at)) $vaccinated_at .= ':00';
        
        $next_date_db = $next_date !== '' ? $next_date : null;
        $ok = $this->model->markRequestAdministered($id, $vaccinated_at, $note, $next_date_db);

        if ($ok && $requestData) {
            $user_id = $requestData['user_id'] ?? null;
            if ($user_id) {
                $u = $this->userModel->getUserById($user_id);
                if ($u && !empty($u['email'])) {
                    $body = "Chào " . htmlspecialchars($u['username']) . ",<br>Đã xác nhận tiêm: <b>" . htmlspecialchars($requestData['vaccine_name']) . "</b>.<br>Trạng thái: <strong>Hoàn thành</strong>.";
                    $this->sendNotification($u['email'], 'Xác nhận tiêm chủng thành công', $body);
                }
            }
        }
        header('Location: index.php?page=vac_requests'); exit();
    }

    // 9. Hàm gửi mail nội bộ
    private function sendNotification($to, $subject, $body) {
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
            $mail->Subject = $subject;
            $mail->Body    = $body;
            $mail->send();
        } catch (Exception $e) {}
    }
}
?>