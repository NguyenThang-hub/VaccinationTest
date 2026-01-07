<?php
// Kiểm tra quyền ngay đầu file View
// Dùng toán tử ?? để tránh lỗi nếu session chưa được thiết lập
$role = $_SESSION['role'] ?? null; 
if ($role !== 'admin') {
        header("Location: index.php?page=login"); 
    exit();
}

$username = $_SESSION['username'] ?? 'Admin'; 
// Tạo base path động để link tới tài nguyên trong thư mục public
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Quản Lý Tiêm Chủng</title>
    <link rel="stylesheet" href="<?php echo $base; ?>/css/dashboard.css">
</head>
<body class="admin-dashboard">
    <header>
        <h1>Chào mừng <?php echo htmlspecialchars($username); ?>!</h1>
        <p>Đây là khu vực quản trị hệ thống.</p>
    </header>

    <nav>
        <!-- Thanh điều hướng cơ bản cho Admin -->
        <ul>
            <li><a href="index.php?page=dashboard">Trang chủ Admin</a></li>
            <li><a href="index.php?page=manage_doctor">Quản lý Bác sĩ</a></li>
            <li><a href="index.php?page=manage_users">Quản lý Người dùng</a></li>
            <li><a href="index.php?page=manage_vaccines">Quản lý Vắc xin</a></li>
            <li><a href="index.php?page=logout">Đăng xuất</a></li>
        </ul>
    </nav>
    
    <main>
        <h2>Tổng quan Hệ thống</h2>
        <p>Dữ liệu bảo mật và các thống kê quan trọng sẽ được hiển thị tại đây.</p>

        <?php
        // Show vaccine inventory summary
        require_once __DIR__ . '/../../Models/VaccineModel.php';
        $vm = new VaccineModel();
        $totalStock = $vm->getTotalStock();
        $vtypes = $vm->getVaccineTypes();
        ?>
        <div>
            <h3>Tổng tồn kho vắc xin: <?php echo $totalStock; ?></h3>
        </div>

        <section>
            <h3>Danh sách loại vắc xin và tồn kho</h3>
            <?php if (empty($vtypes)): ?>
                <p>Chưa có loại vắc xin nào trong hệ thống.</p>
            <?php else: ?>
                <table>
                    <thead><tr><th>ID</th><th>Tên</th><th>Loại</th><th>Độ tuổi</th><th>Giá</th><th>Tồn kho</th><th>Hành động</th></tr></thead>
                    <tbody>
                    <?php foreach ($vtypes as $vt): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($vt['id']); ?></td>
                            <td><?php echo htmlspecialchars($vt['name']); ?></td>
                            <td><?php echo htmlspecialchars($vt['category'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($vt['age_group'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($vt['price'] ?? 'Liên hệ'); ?></td>
                            <td><?php echo (int)($vt['stock'] ?? 0); ?></td>
                            <td><a class="btn" href="index.php?page=edit_vaccine&id=<?php echo $vt['id']; ?>">Sửa</a></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </section>

    <footer>
        <p>&copy; 2025 Hệ thống Quản lý Tiêm chủng</p>
    </footer>
</body>
</html>