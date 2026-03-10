<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản Lý Hệ Thống | Cao Su Điện Biên</title>
    <link rel="icon" type="image/x-icon" href="/assets/images/favicon-32x32.png" />

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --secondary: #10b981;
            --bg-gradient: linear-gradient(135deg, #b0e1a4 0%, #2bbc4e 100%);
            --glass: rgba(255, 255, 255, 0.8);
            --text-main: #0f172a;
            --text-muted: #64748b;
            --shadow-sm: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
            --shadow-lg: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: var(--bg-gradient);
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: var(--text-main);
            overflow-x: hidden;
        }

        /* Animation khi load trang */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .container {
            width: 100%;
            max-width: 1200px;
            animation: fadeInUp 0.8s ease-out;
        }

        .header {
            text-align: center;
            margin-bottom: 60px;
        }

        .header h1 {
            font-size: 2.5rem;
            font-weight: 800;
            background: linear-gradient(to right, #0d00e6, #02d68b);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 12px;
            letter-spacing: -0.02em;
        }

        .header p {
            font-size: 1.1rem;
            color: #fff;
            font-weight: 500;
        }

        .modules-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
            padding: 10px;
        }

        .module-card {
            background: var(--glass);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 24px;
            padding: 40px;
            text-decoration: none;
            color: inherit;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
            position: relative;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
        }

        /* Hiệu ứng hover cho card */
        .module-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-lg);
            border-color: var(--primary);
            background: #ffffff;
        }

        /* Vòng tròn trang trí ẩn bên trong card */
        .module-card::after {
            content: '';
            position: absolute;
            top: -50px;
            right: -50px;
            width: 150px;
            height: 150px;
            background: var(--primary);
            opacity: 0.03;
            border-radius: 50%;
            transition: transform 0.4s ease;
        }

        .module-card:hover::after {
            transform: scale(1.5);
        }

        .module-icon-wrapper {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 24px;
            transition: all 0.3s ease;
        }

        .factory-icon {
            background: #eef2ff;
            color: #4f46e5;
        }

        .garden-icon {
            background: #ecfdf5;
            color: #10b981;
        }

        .module-card:hover .module-icon-wrapper {
            transform: rotate(-10deg) scale(1.1);
        }

        .module-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 12px;
            color: var(--text-main);
        }

        .module-description {
            font-size: 0.95rem;
            color: var(--text-muted);
            line-height: 1.6;
            margin-bottom: 32px;
            flex-grow: 1;
        }

        .module-footer {
            display: flex;
            align-items: center;
            font-weight: 700;
            font-size: 0.9rem;
            color: var(--primary);
            gap: 8px;
        }

        .garden-theme .module-footer {
            color: #10b981;
        }

        .arrow-icon {
            transition: transform 0.3s ease;
        }

        .module-card:hover .arrow-icon {
            transform: translateX(8px);
        }

        .footer {
            margin-top: 60px;
            text-align: center;
            font-size: 0.9rem;
            color: #fff;
            letter-spacing: 0.05em;
        }

        @media (max-width: 640px) {
            .modules-grid {
                grid-template-columns: 1fr;
            }

            .header h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>Xin chào, {{ Auth::user()->name }}</h1>
            <p>Chọn phân hệ làm việc để tiếp tục quản lý hệ thống</p>
        </div>

        <div class="modules-grid">
            <a href="/home-Gd" class="module-card garden-theme">
                <div class="module-icon-wrapper garden-icon">
                    <i data-lucide="sprout"></i>
                </div>
                <h2 class="module-title">Quản Lý Vườn Cây</h2>
                <p class="module-description">
                    Giám sát sức khỏe cây trồng, lịch trình bón phân và bản đồ lô thửa giúp tối ưu năng suất khai thác
                    mủ.
                </p>
                <div class="module-footer">
                    TRUY CẬP HỆ THỐNG <i data-lucide="move-right" class="arrow-icon"></i>
                </div>
            </a>
            <a href="/home-factory" class="module-card">
                <div class="module-icon-wrapper factory-icon">
                    <i data-lucide="factory"></i>
                </div>
                <h2 class="module-title">Quản Lý Nhà Máy</h2>
                <p class="module-description">
                    Số hóa quy trình xử lý các loại mủ cao su, quản lý đóng thùng và theo dõi chuỗi sản xuất thời gian
                    thực.
                </p>
                <div class="module-footer">
                    TRUY CẬP HỆ THỐNG <i data-lucide="move-right" class="arrow-icon"></i>
                </div>
            </a>
        </div>

        <div class="footer">
            <p>&copy; 2026 CAO SU ĐIỆN BIÊN • NỀN TẢNG QUẢN TRỊ THÔNG MINH</p>
        </div>
    </div>

    <script>
        // Khởi tạo Lucide Icons
        lucide.createIcons();
    </script>
</body>

</html>