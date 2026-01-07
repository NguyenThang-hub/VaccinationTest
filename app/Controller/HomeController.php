<?php
require_once __DIR__ . '../../Models/VaccineModel.php'; // Đổi tên import

class HomeController {
    // 1. Trang chủ
    public function home() {
        require_once __DIR__ . '/../Views/home/indexuser.php';
    }

    // 2. Trang thông tin cá nhân/Gia đình
    public function infor() {
        require_once __DIR__ . '/../Views/home/infor.php';
    }

    // 3. Trang lịch sử
    public function history() {
        require_once __DIR__ . '/../Views/home/history.php';
    }
    
    // 4. Trang giới thiệu
    public function introduce() {
        require_once __DIR__ . '/../Views/home/introduce.php';
    }

    // 5. Trang danh sách dịch vụ (Vắc xin) 
    public function services() {
        $vm = new VaccineModel();
        $types = $vm->getVaccineTypes();

        $services = [];
        foreach ($types as $t) {
            $services[] = [
                'id' => $t['id'],
                'category' => $t['category'] ?? 'all',
                'age' => $t['age_group'] ?? ($t['category'] ?? 'Mọi độ tuổi'),
                'icon' => $t['icon'] ?? 'fa-syringe',
                'name' => $t['name'],
                'desc' => $t['description'] ?? '',
                'price' => $t['price'] ?? 'Liên hệ',
            ];
        }

        require_once __DIR__ . '/../Views/home/services.php';
    }
}
?>