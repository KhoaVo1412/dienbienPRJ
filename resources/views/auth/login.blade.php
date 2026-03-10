<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Nhập - VRG</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: 
                /* linear-gradient(135deg, rgba(52, 168, 83, 0.85) 0%, rgba(34, 139, 34, 0.9) 100%), */
                url('/assets/images/rubber-9.jpeg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-container {
            max-width: 1000px;
            width: 100%;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .row {
            margin: 0;
        }

        .left-side {
            background: linear-gradient(135deg, #34A853 0%, #2d9248 100%);
            padding: 20px 20px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .left-side::before {
            content: '';
            position: absolute;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 50px 50px;
            animation: moveBackground 20s linear infinite;
        }

        @keyframes moveBackground {
            0% { transform: translate(0, 0); }
            100% { transform: translate(50px, 50px); }
        }

        .logo-container {
            position: relative;
            z-index: 1;
            margin-bottom: 30px;
        }

        .logo-container img {
            width: 150px;
            height: auto;
            background: white;
            padding: 10px;
            border-radius: 100px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            transition: transform 0.3s ease;
        }

        .logo-container img:hover {
            transform: scale(1.05);
        }

        .welcome-text {
            position: relative;
            z-index: 1;
        }

        .welcome-text h2 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 15px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .welcome-text p {
            font-size: 16px;
            opacity: 0.9;
            line-height: 1.6;
        }

        .features {
            position: relative;
            z-index: 1;
            margin-top: 20px;
            text-align: left;
        }

        .feature-item {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            animation: fadeIn 0.8s ease-out backwards;
        }

        .feature-item:nth-child(1) { animation-delay: 0.2s; }
        .feature-item:nth-child(2) { animation-delay: 0.4s; }
        .feature-item:nth-child(3) { animation-delay: 0.6s; }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .feature-icon {
            width: 50px;
            height: 50px;
            background: rgba(255,255,255,0.2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            backdrop-filter: blur(10px);
        }

        .feature-icon i {
            font-size: 24px;
        }

        .feature-text h5 {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .feature-text p {
            font-size: 13px;
            opacity: 0.8;
            margin: 0;
        }

        /* Right Side - Login Form */
        .right-side {
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-header {
            margin-bottom: 20px;
        }

        .form-header h3 {
            font-size: 28px;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 10px;
        }

        .form-header p {
            color: #718096;
            font-size: 15px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-label {
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .form-control {
            height: 50px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 20px;
            font-size: 15px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #34A853;
            box-shadow: 0 0 0 4px rgba(52, 168, 83, 0.1);
            outline: none;
        }

        .input-group {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #a0aec0;
            z-index: 10;
        }

        .form-control.has-icon {
            padding-left: 50px;
        }

        .password-toggle {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #a0aec0;
            transition: color 0.3s ease;
            z-index: 10;
        }

        .password-toggle:hover {
            color: #34A853;
        }

        .btn-login {
            width: 100%;
            height: 50px;
            background: linear-gradient(135deg, #34A853 0%, #2d9248 100%);
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(52, 168, 83, 0.3);
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(52, 168, 83, 0.4);
            background: linear-gradient(135deg, #2d9248 0%, #34A853 100%);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .forgot-password {
            text-align: center;
            margin-top: 20px;
        }

        .forgot-password a {
            color: #34A853;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .forgot-password a:hover {
            color: #2d9248;
            text-decoration: underline;
        }

        .alert {
            border-radius: 12px;
            margin-bottom: 25px;
            border: none;
        }

        .alert-danger {
            background: #fff5f5;
            color: #c53030;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .left-side {
                padding: 40px 30px;
                min-height: auto;
            }

            .right-side {
                padding: 10px 30px;
            }

            .welcome-text h2 {
                font-size: 24px;
            }

            .features {
                margin-top: 20px;
            }

            .feature-item {
                margin-bottom: 15px;
            }

            .form-header h3 {
                font-size: 24px;
            }
            .form-header{
              margin-bottom: 0px;
            }
        }

        /* Loading Animation */
        .btn-login.loading {
            pointer-events: none;
            opacity: 0.7;
        }

        .btn-login.loading::after {
            content: '';
            position: absolute;
            width: 16px;
            height: 16px;
            top: 50%;
            left: 50%;
            margin-left: -8px;
            margin-top: -8px;
            border: 2px solid #ffffff;
            border-radius: 50%;
            border-top-color: transparent;
            animation: spinner 0.6s linear infinite;
        }

        @keyframes spinner {
            to { transform: rotate(360deg); }
        }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="row g-0">
            <!-- Left Side - Branding -->
            <div class="col-lg-5 col-md-6 d-none d-md-flex">
                <div class="left-side">
                    <div class="logo-container">
                        <img src="/assets/images/1590726485_logo-VRG.png" alt="VRG Logo">
                    </div>
                    <div class="welcome-text">
                        <h2>Chào Mừng Trở Lại</h2>
                        <p>Hệ thống quản lý chất lượng cao su Điện Biên</p>
                    </div>
                    <div class="features">
                        <div class="feature-item">
                            <div class="feature-icon">
                                <i class="fas fa-leaf"></i>
                            </div>
                            <div class="feature-text">
                                <h5>Quản Lý Vườn Cây</h5>
                                <p>Theo dõi lô, công việc và sản lượng</p>
                            </div>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon">
                                <i class="fas fa-warehouse"></i>
                            </div>
                            <div class="feature-text">
                                <h5>Quản Lý Kho</h5>
                                <p>Nhập xuất vật tư và tồn kho</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side - Login Form -->
            <div class="col-lg-7 col-md-6">
                <div class="right-side">
                    <!-- Mobile Logo -->
                    <div class="d-md-none text-center mb-4">
                        <img src="/assets/images/1590726485_logo-VRG.png" alt="VRG Logo" style="width: 100px;">
                    </div>

                    <div class="form-header">
                        <h3>Đăng Nhập</h3>
                        <p>Nhập thông tin đăng nhập của bạn để tiếp tục</p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0" style="padding-left: 20px;">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form id="loginForm" action="{{ route('handle_login') }}" method="POST">
                        @csrf
                        
                        <div class="form-group">
                            <label for="email" class="form-label">Email</label>
                            <div class="input-group">
                                <i class="fas fa-envelope input-icon"></i>
                                <input type="email" 
                                       class="form-control has-icon" 
                                       id="email" 
                                       name="email" 
                                       placeholder="your.email@example.com"
                                       value="{{ old('email') }}"
                                       required 
                                       autofocus>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="password" class="form-label">Mật Khẩu</label>
                            <div class="input-group">
                                <i class="fas fa-lock input-icon"></i>
                                <input type="password" 
                                       class="form-control has-icon" 
                                       id="password" 
                                       name="password" 
                                       placeholder="••••••••"
                                       required>
                                <i class="fas fa-eye password-toggle" id="togglePassword"></i>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-login">
                            Đăng Nhập
                        </button>

                        <div class="forgot-password">
                            <a href="{{ route('forgotIndex') }}">Quên mật khẩu?</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Password Toggle
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');

        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });

        // Form Submit Animation
        const loginForm = document.getElementById('loginForm');
        const submitBtn = document.querySelector('.btn-login');

        loginForm.addEventListener('submit', function() {
            submitBtn.classList.add('loading');
            submitBtn.textContent = '';
        });

        // Input Focus Animation
        const inputs = document.querySelectorAll('.form-control');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.querySelector('.input-icon')?.classList.add('text-success');
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.querySelector('.input-icon')?.classList.remove('text-success');
            });
        });
    </script>
</body>

</html>