<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh Mục Dịch Vụ - Hệ Thống Tiêm Chủng Premium</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700;800&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="/VaccinationTest/public/css/services.css">
</head>
<body>

    <header class="hero">
        <div class="container">
            <span style="color: var(--accent); font-weight: 700; letter-spacing: 2px; text-transform: uppercase;">
                <i class="fa-solid fa-shield-virus"></i> Vaccine Pro System
            </span>
            <h1>KHO VẮC XIN <br>CHUẨN QUỐC TẾ</h1>
            <p>Danh mục đầy đủ các loại vắc xin thiết yếu. Bảo quản lạnh thông minh (Cold Chain IoT), nguồn gốc chính hãng, an toàn tuyệt đối.</p>
            
            <div style="margin-top: 30px;">
                <a href="index.php?page=home" class="btn btn-outline">
                    <i class="fa-solid fa-arrow-left"></i> Về Trang Chủ
                </a>
            </div>
        </div>
    </header>

    <div class="container stats-bar">
        <div class="stats-grid">
            <div class="stat-item"><i class="fa-solid fa-vial-virus"></i><span class="stat-num">50+</span><span class="stat-label">Loại Vắc Xin</span></div>
            <div class="stat-item"><i class="fa-solid fa-temperature-low"></i><span class="stat-num">2-8°C</span><span class="stat-label">Chuẩn GSP</span></div>
            <div class="stat-item"><i class="fa-solid fa-user-shield"></i><span class="stat-num">100%</span><span class="stat-label">An Toàn</span></div>
            <div class="stat-item"><i class="fa-solid fa-truck-medical"></i><span class="stat-num">24/7</span><span class="stat-label">Sẵn Sàng</span></div>
        </div>
    </div>

    <main class="container">
        
        <section class="package-section">
            <div class="package-header">
                <i class="fa-solid fa-star text-primary" style="font-size: 2rem; margin-bottom: 10px;"></i>
                <h2>GÓI VẮC XIN - TIÊM CHỦNG ƯU TIÊN</h2>
                <p>Giải pháp tiết kiệm và tiện lợi. Giữ trọn vẹn các mũi tiêm quan trọng ngay cả khi khan hiếm.</p>
            </div>

            <div class="package-grid">
                <div class="package-card">
                    <h3>Gói Vắc xin cho trẻ em<br>(0 - 24 Tháng)</h3>
                    <span class="price">14.000.000 VNĐ</span>
                    <ul>
                        <li><i class="fa-solid fa-check"></i> Bao gồm 30 mũi tiêm quan trọng</li>
                        <li><i class="fa-solid fa-check"></i> Miễn phí khám và tư vấn</li>
                        <li><i class="fa-solid fa-check"></i> Giữ vắc xin trong suốt 2 năm</li>
                        <li><i class="fa-solid fa-check"></i> Hỗ trợ trả góp 0% lãi suất</li>
                    </ul>
                    <a href="#" class="btn btn-primary" style="width: 100%;">Đăng Ký Ngay</a>
                </div>

                <div class="package-card">
                    <h3>Gói Vắc xin Tiền học đường<br>(4 - 6 Tuổi)</h3>
                    <span class="price">20.000.000 VNĐ</span>
                    <ul>
                        <li><i class="fa-solid fa-check"></i> Nhắc lại các mũi Bạch hầu, Ho gà...</li>
                        <li><i class="fa-solid fa-check"></i> Phòng bệnh học đường: Cúm, Thủy đậu</li>
                        <li><i class="fa-solid fa-check"></i> Tặng gói khám dinh dưỡng</li>
                        <li><i class="fa-solid fa-check"></i> Ưu tiên đặt lịch hẹn</li>
                    </ul>
                    <a href="#" class="btn btn-primary" style="width: 100%;">Đăng Ký Ngay</a>
                </div>

                <div class="package-card">
                    <h3>Gói Vắc xin Tuổi vị thành niên<br>(7 - 17 Tuổi)</h3>
                    <span class="price">33.000.000 VNĐ</span>
                    <ul>
                        <li><i class="fa-solid fa-check"></i> Phòng Ung thư cổ tử cung (HPV)</li>
                        <li><i class="fa-solid fa-check"></i> Viêm màng não mô cầu</li>
                        <li><i class="fa-solid fa-check"></i> Cúm mùa hàng năm</li>
                        <li><i class="fa-solid fa-check"></i> Bảo vệ trọn đời cho tương lai</li>
                    </ul>
                    <a href="#" class="btn btn-primary" style="width: 100%;">Đăng Ký Ngay</a>
                </div>
            </div>
        </section>
        
        <hr style="border: 0; border-top: 1px solid #e2e8f0; margin: 40px 0;">
        <div class="text-center" style="margin-bottom: 40px;">
            <span class="text-primary" style="font-weight: 700; letter-spacing: 1px;">LỰA CHỌN THÔNG MINH</span>
            <h2 style="font-size: 2.5rem; margin-top: 10px;">Danh Mục Vắc Xin Lẻ</h2>
        </div>

        <div class="filter-container">
            <button class="filter-btn active" onclick="filterServices('all')">Tất cả</button>
            <button class="filter-btn" onclick="filterServices('baby')">0 - 24 Tháng</button>
            <button class="filter-btn" onclick="filterServices('toddler')">2 - 5 Tuổi</button>
            <button class="filter-btn" onclick="filterServices('kid')">5 - 12 Tuổi</button>
            <button class="filter-btn" onclick="filterServices('teen')">12 - 18 Tuổi</button>
        </div>

        <div class="services-grid" id="serviceList">
            <?php if (!empty($services)): ?>
                <?php foreach ($services as $sv): ?>    
                    <div class="service-card filter-item" data-category="<?php echo isset($sv['category']) ? $sv['category'] : 'all'; ?>">
                        <div class="card-header">
                            <span class="age-badge"><?php echo isset($sv['age']) ? $sv['age'] : 'Mọi độ tuổi'; ?></span>
                            <div class="card-icon">
                                <i class="fa-solid <?php echo isset($sv['icon']) ? $sv['icon'] : 'fa-syringe'; ?>"></i>
                            </div>
                        </div>
                        <div class="card-body">
                            <h3><?php echo $sv['name']; ?></h3>
                            <p><?php echo $sv['desc']; ?></p>
                            
                            <div class="price-box">
                                <span class="price-current"><?php echo $sv['price']; ?></span>
                                <?php 
                                    $rawPrice = str_replace(['.', 'đ', ','], '', $sv['price']); 
                                    if(is_numeric($rawPrice)) {
                                        $fakePrice = number_format($rawPrice * 1.2, 0, ',', '.');
                                        echo '<span class="price-old">'.$fakePrice.'đ</span>';
                                    }
                                ?>
                            </div>

                            <a href="index.php?page=register_vac&vac_id=<?php echo $sv['id']; ?>" class="btn btn-outline" style="width: 100%; text-align: center; color: var(--primary); border-color: var(--primary);">
                                Đặt Mũi Này <i class="fa-solid fa-angle-right"></i>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center" style="grid-column: 1/-1; padding: 50px;">
                    <i class="fa-solid fa-box-open" style="font-size: 3rem; color: #cbd5e1; margin-bottom: 20px;"></i>
                    <p>Hiện chưa có dữ liệu vắc xin.</p>
                </div>
            <?php endif; ?>
        </div>

    </main>

    <footer>
        <div class="container text-center">
            <div class="footer-logo">VACCINE<span>PRO</span></div>
            <p style="max-width: 500px; margin: 0 auto 30px;">Hệ thống quản lý tiêm chủng thế hệ mới. Bảo vệ sức khỏe cộng đồng bằng công nghệ tiên tiến.</p>
            <div style="border-top: 1px solid rgba(255,255,255,0.1); padding-top: 20px; font-size: 0.9rem;">
                © 2025 NEXTGEN VACCINATION SYSTEM. Designed for You.
            </div>
        </div>
    </footer>

    <script>
        function filterServices(category) {
            const buttons = document.querySelectorAll('.filter-btn');
            buttons.forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');

            const items = document.querySelectorAll('.filter-item');
            items.forEach(item => {
                const itemCat = item.getAttribute('data-category');
                if (category === 'all' || itemCat === category) {
                    item.style.display = 'flex';
                    item.style.opacity = '0';
                    setTimeout(() => item.style.opacity = '1', 50);
                } else {
                    item.style.display = 'none';
                }
            });
        }
    </script>

</body>
</html>