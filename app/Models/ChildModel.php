<?php
require_once __DIR__ . '/../../config/database.php';

class ChildModel {
    private $conn;

    public function __construct() {
        try {
            $this->conn = Database::connect();
        } catch (Exception $e) {
            $this->conn = null;
        }
    }

    // 1. Lấy danh sách trẻ: Lấy tất cả con của một phụ huynh (parent_id)
    public function getChildrenByParent($parentId) {
        if (!$this->conn) return [];
        $sql = "SELECT * FROM children WHERE parent_id = :pid ORDER BY id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['pid' => $parentId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 2. Thêm mới hồ sơ trẻ: Lưu thông tin chi tiết vào DB
    public function addChild($parentId, $name, $dob, $gender, $blood, $weight, $height, $history, $avatar) {
        $sql = "INSERT INTO children (parent_id, full_name, dob, gender, blood_type, weight, height, medical_history, avatar) 
                VALUES (:pid, :name, :dob, :gender, :blood, :weight, :height, :history, :avatar)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            'pid' => $parentId, 'name' => $name, 'dob' => $dob, 'gender' => $gender,
            'blood' => $blood, 'weight' => $weight, 'height' => $height, 'history' => $history, 'avatar' => $avatar
        ]);
    }

    // 3. Cập nhật hồ sơ trẻ: Cập nhật thông tin, xử lý logic có hoặc không có avatar mới
    public function updateChild($childId, $parentId, $name, $dob, $gender, $blood, $weight, $height, $history, $avatar = null) {
        if ($avatar) {
            $sql = "UPDATE children SET full_name=:name, dob=:dob, gender=:gender, blood_type=:blood, 
                    weight=:weight, height=:height, medical_history=:history, avatar=:avatar 
                    WHERE id=:id AND parent_id=:pid";
            $params = ['avatar' => $avatar];
        } else {
            $sql = "UPDATE children SET full_name=:name, dob=:dob, gender=:gender, blood_type=:blood, 
                    weight=:weight, height=:height, medical_history=:history 
                    WHERE id=:id AND parent_id=:pid";
            $params = [];
        }

        $params = array_merge($params, [
            'id' => $childId, 'pid' => $parentId, 'name' => $name, 'dob' => $dob, 
            'gender' => $gender, 'blood' => $blood, 'weight' => $weight, 'height' => $height, 'history' => $history
        ]);

        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($params);
    }

    // 4. Xóa hồ sơ trẻ: Xóa dựa trên ID trẻ và ID phụ huynh (để bảo mật)
    public function deleteChild($childId, $parentId) {
        $sql = "DELETE FROM children WHERE id = :id AND parent_id = :pid";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['id' => $childId, 'pid' => $parentId]);
    }
}
?>