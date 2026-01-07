<?php
require_once __DIR__ . '../../Models/ChildModel.php';

class ChildController {
    private $childModel;

    public function __construct() {
        $this->childModel = new ChildModel();
    }

    // 1. Hiển thị danh sách trẻ (Index)
    public function index() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?page=login");
            exit();
        }
        $myChildren = $this->childModel->getChildrenByParent($_SESSION['user_id']);
        
        $path1 = __DIR__ . '/../Views/home/infor.php';
        if (file_exists($path1)) require_once $path1;
        else die("Lỗi: Không tìm thấy file view infor.php");
    }

    // 2. Xử lý upload ảnh (Helper)
    private function handleAvatarUpload() {
        if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0) {
            $uploadDir = __DIR__ . '/../../public/uploads/avatars/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            $fileName = time() . '_' . basename($_FILES['avatar']['name']);
            if (move_uploaded_file($_FILES['avatar']['tmp_name'], $uploadDir . $fileName)) {
                return $fileName;
            }
        }
        return null;
    }

    // 3. Lưu hồ sơ mới
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
            $avatar = $this->handleAvatarUpload() ?? 'default_kid.png';
            $gender = $_POST['gender']; 
            $this->childModel->addChild(
                $_SESSION['user_id'], $_POST['fullname'], $_POST['dob'], $gender,
                $_POST['blood_type'], $_POST['weight'], $_POST['height'], $_POST['history'], $avatar
            );
            header("Location: index.php?page=infor");
        }
    }

    // 4. Cập nhật hồ sơ
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
            $childId = $_POST['child_id'];
            $avatar = $this->handleAvatarUpload(); 
            $gender = $_POST['gender'];
            $this->childModel->updateChild(
                $childId, $_SESSION['user_id'], $_POST['fullname'], $_POST['dob'], $gender,
                $_POST['blood_type'], $_POST['weight'], $_POST['height'], $_POST['history'], $avatar
            );
            echo "<script>alert('Cập nhật thành công!'); window.location.href='index.php?page=infor';</script>";
        }
    }

    // 5. Xóa hồ sơ
    public function delete() {
        if (isset($_GET['id']) && isset($_SESSION['user_id'])) {
            $this->childModel->deleteChild($_GET['id'], $_SESSION['user_id']);
            header("Location: index.php?page=infor");
        }
    }
}
?>