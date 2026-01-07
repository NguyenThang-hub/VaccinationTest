<?php
require_once __DIR__ . '/../../config/database.php';

class VaccineModel {
    private $db;

    public function __construct() {
        $this->db = Database::connect();
        if (!isset($_SESSION)) session_start();
    }

    // 1. Lấy danh sách bác sĩ (Dropdown)
    public function getDoctors() {
        $stmt = $this->db->prepare("SELECT id, username AS name FROM users WHERE role = 'doctor'");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 2. Tạo yêu cầu tiêm (User): Lưu form đăng ký tiêm vào bảng requests
    public function createRequest($user_id, $username, $doctor_id, $vaccine_type_id, $vaccine_name, $date = null, $time = null) {
        $note = null;
        if ($time) {
            $note = "preferred_time=" . $time;
        }
        $sql = "INSERT INTO vaccination_requests (user_id, username_snapshot, doctor_id, vaccine_type_id, vaccine_name, preferred_date, request_note, status, requested_at)
                     VALUES (:uid, :uname, :did, :vtid, :vname, :pdate, :note, 'pending', NOW())";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':uid' => $user_id,
            ':uname' => $username,
            ':did' => $doctor_id > 0 ? $doctor_id : null,
            ':vtid' => $vaccine_type_id ?: null,
            ':vname' => $vaccine_name,
            ':pdate' => $date ?: null,
            ':note' => $note
        ]);
        return $this->db->lastInsertId();
    }

    // 3. Lịch sử yêu cầu (User): Lấy danh sách yêu cầu tiêm của user
    public function getRequestsByUser($user_id) {
        $stmt = $this->db->prepare("SELECT r.*, u.email as user_email FROM vaccination_requests r LEFT JOIN users u ON u.id = r.user_id WHERE r.user_id = :uid ORDER BY r.requested_at DESC");
        $stmt->execute([':uid' => $user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 4. Lấy yêu cầu chờ duyệt (Doctor): Bộ lọc danh sách request dành cho bác sĩ
    public function getPendingByDoctor($doctor_id, $filters = []) {
        $sql = "SELECT r.*, u.username as requester_name, u.email as requester_email FROM vaccination_requests r LEFT JOIN users u ON u.id = r.user_id WHERE r.doctor_id = :did";
        $params = [':did' => $doctor_id];
        // Logic lọc theo status, tên, loại vắc xin, ngày tháng...
        if (empty($filters['status'])) {
            $sql .= " AND r.status IN ('pending','accepted')";
        } else {
            if (is_array($filters['status'])) {
                $placeholders = [];
                foreach ($filters['status'] as $i => $st) { $k = ':s' . $i; $placeholders[] = $k; $params[$k] = $st; }
                $sql .= " AND r.status IN (" . implode(',', $placeholders) . ")";
            } else {
                $sql .= " AND r.status = :status";
                $params[':status'] = $filters['status'];
            }
        }
        if (!empty($filters['q'])) {
            $sql .= " AND (u.username LIKE :q OR r.username_snapshot LIKE :q OR r.vaccine_name LIKE :q)";
            $params[':q'] = '%' . $filters['q'] . '%';
        }
        if (!empty($filters['vaccine_type_id'])) {
            $sql .= " AND r.vaccine_type_id = :vtid";
            $params[':vtid'] = (int)$filters['vaccine_type_id'];
        }
        if (!empty($filters['from_date'])) {
            $sql .= " AND r.preferred_date >= :fromd";
            $params[':fromd'] = $filters['from_date'];
        }
        if (!empty($filters['to_date'])) {
            $sql .= " AND r.preferred_date <= :tod";
            $params[':tod'] = $filters['to_date'];
        }

        $sql .= " ORDER BY r.requested_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 5. Lấy toàn bộ yêu cầu pending (Admin/System): Xem tất cả đơn chưa xử lý
    public function getAllPending() {
        $stmt = $this->db->prepare("SELECT r.*, u.username as requester_name, u.email as requester_email FROM vaccination_requests r LEFT JOIN users u ON u.id = r.user_id WHERE r.status = 'pending' ORDER BY r.requested_at DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 6. Tìm ID bác sĩ: Mapping từ username/email sang ID bác sĩ
    public function findDoctorIdByUser($username, $email = '') {
        $stmt = $this->db->prepare("SELECT id FROM users WHERE role='doctor' AND username = :u LIMIT 1");
        $stmt->execute([':u' => $username]);
        $r = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($r) return (int)$r['id'];

        if ($email) {
            $local = strstr($email, '@', true);
            if ($local) {
                $stmt = $this->db->prepare("SELECT id FROM users WHERE role='doctor' AND (username LIKE :tok OR email LIKE :e) LIMIT 1");
                $tok = '%' . $local . '%';
                $stmt->execute([':tok' => $tok, ':e' => $email]);
                $r = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($r) return (int)$r['id'];
            }
        }
        return null;
    }

    // 7. Cập nhật trạng thái Request: Duyệt hoặc Từ chối đơn
    public function setRequestStatus($id, $status) {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare("UPDATE vaccination_requests SET status = :s, responded_at = NOW() WHERE id = :id");
            $ok = $stmt->execute([':s' => $status, ':id' => $id]);
            $this->db->commit();
            return $ok;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    // 8. Cập nhật ghi chú phản hồi: Lưu note bác sĩ và ngày hẹn tiếp theo vào request
    public function updateResponseFields($id, $response_note = null, $next_appointment_date = null) {
        $fields = [];
        $params = [':id' => $id];
        $sql = "UPDATE vaccination_requests SET ";
        if ($response_note !== null) {
            $fields[] = "response_note = :note";
            $params[':note'] = $response_note;
        }
        if ($next_appointment_date !== null) {
            $fields[] = "next_appointment_date = :nad";
            $params[':nad'] = $next_appointment_date;
        }
        if (empty($fields)) return false;
        $sql .= implode(', ', $fields) . " WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    // 9. Lưu gợi ý ngày giờ: Lưu datetime gợi ý vào trong response_note (prefix)
    public function setSuggestedDatetimeInResponse($id, $suggested_datetime) {
        $stmt = $this->db->prepare("SELECT response_note FROM vaccination_requests WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $r = $stmt->fetch(PDO::FETCH_ASSOC);
        $existing = $r['response_note'] ?? null;

        if ($existing) {
            $existing = preg_replace('/^suggested_datetime=.*\r?\n?/m', '', $existing);
        }

        $prefix = '';
        if (!empty($suggested_datetime)) {
            $prefix = 'suggested_datetime=' . $suggested_datetime . "\n";
        }

        $newNote = $prefix . ($existing ?: '');
        $upd = $this->db->prepare("UPDATE vaccination_requests SET response_note = :note WHERE id = :id");
        return $upd->execute([':note' => $newNote, ':id' => $id]);
    }

    // 10. Xác nhận đã tiêm: Chuyển request sang 'completed', tạo bản ghi tiêm chủng
    public function markRequestAdministered($id, $vaccinated_at = null, $response_note = null, $next_appointment_date = null) {
        $this->db->beginTransaction();
        try {
            $v_at = $vaccinated_at ?: date('Y-m-d H:i:s');
            $stmt = $this->db->prepare("UPDATE vaccination_requests SET status = 'completed', responded_at = :rdt, administered_at = :adt, response_note = :note, next_appointment_date = :nad WHERE id = :id");
            $ok = $stmt->execute([
                ':rdt' => $v_at,
                ':adt' => $v_at,
                ':note' => $response_note,
                ':nad' => $next_appointment_date ?: null,
                ':id' => $id
            ]);

            if ($ok) {
                $this->createVaccinationRecordFromRequest($id);
            }

            $this->db->commit();
            return $ok;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    // 11. Lên lịch hẹn: Chuyển status sang 'accepted' và lưu ngày hẹn
    public function scheduleAppointment($id, $next_date = null) {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare("UPDATE vaccination_requests SET status = 'accepted', responded_at = NOW(), next_appointment_date = :nad WHERE id = :id");
            $ok = $stmt->execute([':nad' => $next_date ?: null, ':id' => $id]);
            $this->db->commit();
            return $ok;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    // 12. Lấy danh mục Vắc xin: Cho trang Services
    // SỬA: Lấy từ bảng 'vaccines' và đổi tên cột age_recommendation thành age_group
    public function getVaccineTypes() {
        $stmt = $this->db->prepare("SELECT id, name, description, stock, category, age_recommendation AS age_group, icon, price FROM vaccines ORDER BY id ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 13. Tạo Vắc xin mới (Admin)
    // SỬA: SỬ DỤNG BẢNG 'vaccines'
    public function createVaccines($name, $description, $stock = 0, $category = 'all', $age_group = null, $icon = 'fa-syringe', $price = 'Liên hệ') {
        $stmt = $this->db->prepare("INSERT INTO vaccines (name, description, price, category, age_recommendation, icon, stock, created_at) 
                                     VALUES (:n, :d, :p, :c, :a, :i, :s, NOW())");
        
        return $stmt->execute([
            ':n' => $name,
            ':d' => $description,
            ':p' => $price,
            ':c' => $category,
            ':a' => $age_group,
            ':i' => $icon,
            ':s' => (int)$stock
        ]);
    }

    // 14. Cập nhật Vắc xin (Admin)
    // SỬA: Đổi tên hàm thành updateVaccine VÀ SỬ DỤNG BẢNG 'vaccines'
    public function updateVaccine($id, $name, $description, $stock = 0, $category = 'all', $age_group = null, $icon = 'fa-syringe', $price = 'Liên hệ') {
        try {
            // SỬA: Tên bảng (vaccines) và tên cột (age_recommendation)
            $stmt = $this->db->prepare("UPDATE vaccines SET name = :n, description = :d, stock = :s, category = :c, age_recommendation = :a, icon = :i, price = :p WHERE id = :id");
            $ok = $stmt->execute([
                ':n' => $name, ':d' => $description, ':s' => (int)$stock,
                ':c' => $category, ':a' => $age_group, ':i' => $icon, ':p' => $price, ':id' => $id
            ]);
            if ($ok) return $stmt->rowCount();
            return false;
        } catch (Exception $e) { return false; }
    }

    // 15. Xóa Vắc xin (Admin)
    // SỬA: Đổi tên hàm thành deleteVaccine VÀ SỬ DỤNG BẢNG 'vaccines'
    public function deleteVaccine($id) {
        $sql = "DELETE FROM vaccines WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        
        try {
            return $stmt->execute([':id' => $id]);
        } catch (PDOException $e) {
            // Lỗi khóa ngoại (Foreign Key) nếu vắc xin đã có người đăng ký
            return false;
        }
    }

    // 16. Lấy chi tiết Vắc xin theo ID (Dùng cho User)
    public function getVaccineById($id) {
        // SỬA: Tên bảng (vaccines) và tên cột (age_recommendation)
        $stmt = $this->db->prepare("SELECT id, name, description, category, age_recommendation AS age_group, icon, price, stock FROM vaccines WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // 17. Tạo bản ghi tiêm chủng chính thức: Logic tính mũi tiêm thứ mấy (dose)
    public function createVaccinationRecordFromRequest($requestId) {
        $stmt = $this->db->prepare("SELECT * FROM vaccination_requests WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $requestId]);
        $r = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$r) return false;

        $user_id = $r['user_id'];
        $doctor_id = $r['doctor_id'] ?? null;
        $vaccine_name = $r['vaccine_name'] ?? null;
        $vaccine_type_id = $r['vaccine_type_id'] ?? null;
        $vaccinated_at = $r['responded_at'] ?? $r['preferred_date'] ?? date('Y-m-d H:i:s');

        // Logic tính mũi tiêm thứ mấy
        if ($vaccine_type_id) {
            $q = $this->db->prepare("SELECT MAX(dose_number) AS maxd FROM vaccination_records WHERE user_id = :uid AND vaccine_type_id = :vtid");
            $q->execute([':uid' => $user_id, ':vtid' => $vaccine_type_id]);
        } else {
            $q = $this->db->prepare("SELECT MAX(dose_number) AS maxd FROM vaccination_records WHERE user_id = :uid AND vaccine_name = :vname");
            $q->execute([':uid' => $user_id, ':vname' => $vaccine_name]);
        }
        $rr = $q->fetch(PDO::FETCH_ASSOC);
        $nextDose = 1 + (int)($rr['maxd'] ?? 0);

        $ins = $this->db->prepare("INSERT INTO vaccination_records (user_id, doctor_id, vaccine_type_id, vaccine_name, dose_number, vaccinated_at, note) VALUES (:uid, :did, :vtid, :vname, :dose, :vat, :note)");
        return $ins->execute([
            ':uid' => $user_id, ':did' => $doctor_id ?: null, ':vtid' => $vaccine_type_id ?: null,
            ':vname' => $vaccine_name, ':dose' => $nextDose, ':vat' => $vaccinated_at, ':note' => $r['response_note'] ?? null
        ]);
    }

    // 18. Lấy hồ sơ tiêm chủng của User
    public function getRecordsByUser($user_id) {
        $stmt = $this->db->prepare("SELECT r.*, u.username as doctor_name FROM vaccination_records r LEFT JOIN users u ON u.id = r.doctor_id WHERE r.user_id = :uid ORDER BY r.vaccinated_at DESC");
        $stmt->execute([':uid' => $user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 19. Hàm lấy tên bác sĩ theo ID (Dùng cho Views hiển thị)
    public function getDoctorName($doctor_id) {
        if (!$doctor_id) return null;
        $stmt = $this->db->prepare("SELECT username FROM users WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $doctor_id]);
        $r = $stmt->fetch(PDO::FETCH_ASSOC);
        return $r ? $r['username'] : null;
    }

    // 20. tính tổng số lượng vắc xin tồn kho hiện có trong toàn bộ hệ thống.
    // SỬA: SỬ DỤNG BẢNG 'vaccines'
    public function getTotalStock() {
        $stmt = $this->db->prepare("SELECT SUM(stock) AS total FROM vaccines");
        $stmt->execute();
        $r = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)($r['total'] ?? 0);
    }

    // 21. Lấy chi tiết loại vắc xin theo ID (Admin - Edit Vaccine)
    // SỬA: Đổi tên hàm thành getVaccineDetailsById VÀ SỬ DỤNG BẢNG 'vaccines'
    public function getVaccineDetailsById($id) {
        $stmt = $this->db->prepare("SELECT id, name, description, stock, category, age_recommendation AS age_group, icon, price FROM vaccines WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

}
?>