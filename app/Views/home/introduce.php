<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hệ thống Tiêm chủng Quốc tế - Premium</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700;800&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">

    <style>
        /* --- CSS NẰM NGAY ĐÂY ĐỂ ĐẢM BẢO CHẠY 100% --- */
        :root {
            --primary: #0061ff;       /* Xanh Electric */
            --primary-dark: #0038a8;
            --accent: #00d4ff;        /* Xanh Cyan sáng */
            --dark: #0f172a;          /* Đen xanh */
            --light: #f8fafc;
            --white: #ffffff;
            --gold: #d4af37;          /* Vàng kim loại */
            --gradient: linear-gradient(135deg, #0061ff 0%, #60efff 100%);
            --shadow-card: 0 20px 40px rgba(0, 0, 0, 0.08);
            --shadow-hover: 0 30px 60px rgba(0, 97, 255, 0.25);
            --font-head: 'Montserrat', sans-serif;
            --font-body: 'Open Sans', sans-serif;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: var(--font-body);
            background-color: var(--light);
            color: #334155;
            line-height: 1.7;
            overflow-x: hidden;
        }

        h1, h2, h3, h4 { font-family: var(--font-head); font-weight: 800; color: var(--dark); line-height: 1.2; }
        a { text-decoration: none; transition: 0.3s; }
        img { width: 100%; display: block; }

        /* --- UTILS --- */
        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
        .text-center { text-align: center; }
        .text-primary { color: var(--primary); }
        .text-gold { color: var(--gold); }
        .mb-1 { margin-bottom: 10px; }
        .mb-2 { margin-bottom: 20px; }
        .mb-4 { margin-bottom: 40px; }

        /* --- BUTTONS --- */
        .btn {
            display: inline-block; padding: 16px 45px; border-radius: 50px;
            font-weight: 700; text-transform: uppercase; font-size: 0.9rem; letter-spacing: 1px;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: none; cursor: pointer; position: relative; overflow: hidden; z-index: 1;
        }

        .btn-primary {
            background: var(--gradient); color: var(--white);
            box-shadow: 0 10px 20px rgba(0, 97, 255, 0.3);
        }
        .btn-primary:hover { transform: translateY(-5px); box-shadow: var(--shadow-hover); }

        .btn-outline {
            background: transparent; border: 2px solid rgba(255,255,255,0.3); color: var(--white);
        }
        .btn-outline:hover { background: var(--white); color: var(--primary); border-color: var(--white); }

        /* --- HERO SECTION (Parallax) --- */
        .hero {
            height: 95vh;
            background: linear-gradient(to right, rgba(15, 23, 42, 0.9), rgba(15, 23, 42, 0.6)),
                        url('https://images.unsplash.com/photo-1579684385127-1ef15d508118?q=80&w=2000') center/cover fixed;
            display: flex; align-items: center; position: relative;
            clip-path: polygon(0 0, 100% 0, 100% 90%, 0 100%);
        }

        .hero-content { max-width: 800px; padding-left: 5%; color: var(--white); animation: slideIn 1s ease; }
        
        .hero-badge {
            display: inline-block; padding: 8px 16px; background: rgba(255,255,255,0.1);
            backdrop-filter: blur(5px); border: 1px solid rgba(255,255,255,0.2);
            border-radius: 30px; font-size: 0.8rem; letter-spacing: 2px; text-transform: uppercase;
            margin-bottom: 20px; color: var(--accent);
        }

        .hero h1 {
            font-size: clamp(3rem, 5vw, 4.5rem); margin-bottom: 20px; color: var(--white);
            text-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }
        
        .hero p { font-size: 1.2rem; color: #cbd5e1; margin-bottom: 40px; max-width: 600px; }

        /* --- STATS FLOATING --- */
        .stats-wrapper { margin-top: -80px; position: relative; z-index: 10; padding: 0 20px; }
        .stats-grid {
            background: var(--white); border-radius: 20px; padding: 40px;
            display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px; text-align: center; box-shadow: var(--shadow-card);
        }
        .stat-item i { font-size: 2.5rem; color: var(--primary); margin-bottom: 15px; }
        .stat-num { font-size: 2.5rem; font-weight: 800; color: var(--dark); display: block; }
        .stat-label { font-size: 0.9rem; color: #64748b; text-transform: uppercase; letter-spacing: 1px; font-weight: 600; }

        /* --- SECTIONS --- */
        section { padding: 100px 0; }
        
        .section-header { text-align: center; max-width: 700px; margin: 0 auto 70px; }
        .section-header h2 { font-size: 2.5rem; margin-bottom: 15px; position: relative; display: inline-block; }
        .section-header h2::after {
            content: ''; display: block; width: 60px; height: 4px; background: var(--primary);
            margin: 15px auto 0; border-radius: 2px;
        }

        /* --- FEATURES --- */
        .features-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 40px; }
        .feature-card {
            background: var(--white); padding: 40px; border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03); transition: 0.4s; position: relative; overflow: hidden;
        }
        .feature-card::before {
            content: ''; position: absolute; top: 0; left: 0; width: 4px; height: 0%;
            background: var(--gradient); transition: 0.4s;
        }
        .feature-card:hover { transform: translateY(-10px); box-shadow: var(--shadow-hover); }
        .feature-card:hover::before { height: 100%; }
        
        .f-icon {
            width: 70px; height: 70px; background: #eff6ff; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.8rem; color: var(--primary); margin-bottom: 25px; transition: 0.4s;
        }
        .feature-card:hover .f-icon { background: var(--primary); color: var(--white); transform: rotateY(180deg); }

        /* --- DOCTORS --- */
        .doctors-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px; }
        .doc-card {
            background: var(--white); border-radius: 20px; overflow: hidden;
            box-shadow: 0 10px 20px rgba(0,0,0,0.05); transition: 0.4s; cursor: pointer;
        }
        .doc-card:hover { transform: translateY(-10px); box-shadow: var(--shadow-hover); }
        
        .doc-img { height: 380px; overflow: hidden; position: relative; }
        .doc-img img { 
            width: 100%; height: 100%; object-fit: cover; object-position: top center; 
            transition: 0.6s; filter: grayscale(20%);
        }
        .doc-card:hover .doc-img img { transform: scale(1.1); filter: grayscale(0%); }
        
        .doc-overlay {
            position: absolute; bottom: 0; left: 0; width: 100%; padding: 30px 20px;
            background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
            color: var(--white); transform: translateY(20px); opacity: 0; transition: 0.4s;
        }
        .doc-card:hover .doc-overlay { transform: translateY(0); opacity: 1; }

        .doc-info { padding: 25px; text-align: center; }
        .doc-role { color: var(--primary); font-weight: 700; font-size: 0.8rem; text-transform: uppercase; display: block; margin-bottom: 5px; }

        /* --- FOOTER --- */
        footer { background: var(--dark); color: #94a3b8; padding: 80px 0 30px; margin-top: 50px; }
        .footer-logo { font-size: 2rem; color: var(--white); font-weight: 800; font-family: var(--font-head); margin-bottom: 20px; display: inline-block; }
        .footer-logo span { color: var(--primary); }
        .footer-social a { 
            color: var(--white); font-size: 1.2rem; margin: 0 10px; width: 40px; height: 40px;
            background: rgba(255,255,255,0.1); display: inline-flex; align-items: center; justify-content: center;
            border-radius: 50%; transition: 0.3s;
        }
        .footer-social a:hover { background: var(--primary); transform: translateY(-3px); }

        /* --- ANIMATION --- */
        @keyframes slideIn { from { opacity: 0; transform: translateX(-50px); } to { opacity: 1; transform: translateX(0); } }

        @media (max-width: 768px) {
            .hero { height: auto; padding: 100px 0; clip-path: none; }
            .hero-content { text-align: center; padding: 0 20px; }
            .hero h1 { font-size: 2.8rem; }
            .stats-wrapper { margin-top: 30px; }
        }
    </style>
</head>
<body>

    <header class="hero">
        <div class="hero-content">
            <span class="hero-badge"><i class="fa-solid fa-star"></i> Dịch vụ Y tế 5 Sao</span>
            <h1>BẢO VỆ GIA ĐÌNH<br>TỪ SỰ AN TÂM</h1>
            <p>Trải nghiệm dịch vụ tiêm chủng tại nhà đẳng cấp quốc tế. Chúng tôi kết hợp chuyên môn y khoa hàng đầu với sự tiện lợi của công nghệ.</p>
            <div>
                <a href="index.php?page=register_vac" class="btn btn-primary">Đặt Lịch Ngay</a>
                <a href="index.php?page=home" class="btn btn-outline" style="margin-left: 15px;">Về Trang Chủ</a>
            </div>
        </div>
    </header>

    <div class="container stats-wrapper">
        <div class="stats-grid">
            <div class="stat-item">
                <i class="fa-solid fa-user-doctor"></i>
                <span class="stat-num">50+</span>
                <span class="stat-label">Bác sĩ chuyên khoa</span>
            </div>
            <div class="stat-item">
                <i class="fa-solid fa-syringe"></i>
                <span class="stat-num">100k</span>
                <span class="stat-label">Mũi tiêm an toàn</span>
            </div>
            <div class="stat-item">
                <i class="fa-solid fa-shield-virus"></i>
                <span class="stat-num">100%</span>
                <span class="stat-label">Chuẩn GSP</span>
            </div>
            <div class="stat-item">
                <i class="fa-solid fa-clock"></i>
                <span class="stat-num">30p</span>
                <span class="stat-label">Có mặt tại nhà</span>
            </div>
        </div>
    </div>

    <section>
        <div class="container">
            <div class="section-header">
                <span class="text-primary" style="font-weight: 700; letter-spacing: 2px;">GIÁ TRỊ CỐT LÕI</span>
                <h2>Tại sao chọn chúng tôi?</h2>
                <p>Không chỉ là tiêm chủng, chúng tôi mang đến giải pháp chăm sóc sức khỏe toàn diện với tiêu chuẩn an toàn cao nhất.</p>
            </div>
            
            <div class="features-grid">
                <div class="feature-card">
                    <div class="f-icon"><i class="fa-solid fa-temperature-low"></i></div>
                    <h3>Cold Chain IoT</h3>
                    <p>Hệ thống dây chuyền lạnh thông minh giám sát nhiệt độ vaccine 24/7. Đảm bảo chất lượng vaccine hoàn hảo như tại nhà máy.</p>
                </div>
                <div class="feature-card">
                    <div class="f-icon"><i class="fa-solid fa-laptop-medical"></i></div>
                    <h3>Hồ sơ Y tế Số</h3>
                    <p>Lịch sử tiêm chủng được lưu trữ vĩnh viễn trên hệ thống Cloud bảo mật. Dễ dàng tra cứu và nhắc lịch tự động.</p>
                </div>
                <div class="feature-card">
                    <div class="f-icon"><i class="fa-solid fa-user-nurse"></i></div>
                    <h3>Đội ngũ Tinh hoa</h3>
                    <p>100% Bác sĩ và Điều dưỡng có chứng chỉ hành nghề, được đào tạo chuyên sâu về an toàn tiêm chủng và xử lý phản ứng.</p>
                </div>
            </div>
        </div>
    </section>

    <section style="background-color: #f1f5f9;">
        <div class="container">
            <div class="section-header">
                <span class="text-primary" style="font-weight: 700; letter-spacing: 2px;">CHUYÊN GIA</span>
                <h2>Đội ngũ Bác sĩ</h2>
                <p>Những gương mặt uy tín hàng đầu trong lĩnh vực Y tế dự phòng.</p>
            </div>

            <div class="doctors-grid">
                <div class="doc-card">
                    <div class="doc-img">
                        <img src="https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?q=80&w=800" alt="Doctor 1">
                        <div class="doc-overlay">
                            <h4>Dr. Kevin Nguyen</h4>
                            <p>15 năm kinh nghiệm tại BV Nhi TW</p>
                        </div>
                    </div>
                    <div class="doc-info">
                        <span class="doc-role">Giám đốc Y Khoa</span>
                        <h3>Dr. Kevin Nguyen</h3>
                    </div>
                </div>
                <div class="doc-card">
                    <div class="doc-img">
                        <img src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?q=80&w=800" alt="Doctor 2">
                         <div class="doc-overlay">
                            <h4>Dr. Sarah Le</h4>
                            <p>Chuyên gia tư vấn phác đồ Quốc tế</p>
                        </div>
                    </div>
                    <div class="doc-info">
                        <span class="doc-role">Chuyên gia Dịch tễ</span>
                        <h3>Dr. Sarah Le</h3>
                    </div>
                </div>
                <div class="doc-card">
                    <div class="doc-img">
                        <img src="https://images.unsplash.com/photo-1622253692010-333f2da6031d?q=80&w=800" alt="Doctor 3">
                         <div class="doc-overlay">
                            <h4>Dr. David Tran</h4>
                            <p>Bác sĩ yêu thích của mọi trẻ em</p>
                        </div>
                    </div>
                    <div class="doc-info">
                        <span class="doc-role">Bác sĩ Nhi khoa</span>
                        <h3>Dr. David Tran</h3>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="footer-logo">VACCINE<span>PRO</span></div>
            <h2 style="color:white; margin-bottom: 30px;">Sẵn sàng bảo vệ tương lai?</h2>
            <div class="footer-social">
                <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#"><i class="fa-brands fa-youtube"></i></a>
                <a href="#"><i class="fa-brands fa-tiktok"></i></a>
            </div>
            <div style="border-top: 1px solid rgba(255,255,255,0.1); margin-top: 50px; padding-top: 20px; font-size: 0.9rem; color: #64748b;">
                © 2025 Vaccination System. Designed for Health.
            </div>
        </div>
    </footer>

</body>
</html>