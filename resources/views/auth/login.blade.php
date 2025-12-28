<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ورود به سیستم | شرکت علم و صنعت</title>

    <!-- Fonts -->
    <link href="https://cdn.jsdelivr.net/npm/vazirmatn@33.003/font.css" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Custom CSS -->
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #e74c3c;
            --light-color: #ecf0f1;
            --dark-color: #2c3e50;
            --success-color: #27ae60;
            --warning-color: #f39c12;
            --danger-color: #e74c3c;
        }

        body {
            font-family: 'Vazirmatn', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-container {
            max-width: 450px;
            width: 100%;
            animation: fadeIn 0.5s ease;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .login-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            padding: 40px 30px;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .login-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 20px 20px;
            animation: float 20s linear infinite;
        }

        .logo {
            width: 80px;
            height: 80px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .logo i {
            font-size: 40px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .login-header h1 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 10px;
            position: relative;
            z-index: 1;
        }

        .login-header p {
            font-size: 14px;
            opacity: 0.9;
            position: relative;
            z-index: 1;
        }

        .login-body {
            padding: 40px;
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark-color);
            font-size: 14px;
        }

        .input-group {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-group .icon {
            position: absolute;
            right: 15px;
            color: var(--secondary-color);
            font-size: 18px;
            z-index: 2;
        }

        .form-control {
            width: 100%;
            padding: 15px 50px 15px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 15px;
            transition: all 0.3s;
            background: #f8f9fa;
            font-family: 'Vazirmatn', sans-serif;
        }

        .form-control:focus {
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
            background: white;
        }

        .form-control.is-invalid {
            border-color: var(--danger-color);
        }

        .invalid-feedback {
            font-size: 13px;
            margin-top: 5px;
            color: var(--danger-color);
        }

        .captcha-container {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .captcha-image {
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            overflow: hidden;
            cursor: pointer;
            transition: transform 0.3s;
        }

        .captcha-image:hover {
            transform: scale(1.05);
        }

        .captcha-image img {
            width: 150px;
            height: 50px;
            display: block;
        }

        .refresh-captcha {
            background: none;
            border: none;
            color: var(--secondary-color);
            font-size: 20px;
            cursor: pointer;
            padding: 10px;
            border-radius: 50%;
            transition: all 0.3s;
        }

        .refresh-captcha:hover {
            background: #f8f9fa;
            transform: rotate(180deg);
        }

        .remember-forgot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            font-size: 14px;
        }

        .form-check {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-check-input {
            width: 18px;
            height: 18px;
            border-radius: 4px;
            border: 2px solid #ddd;
            cursor: pointer;
        }

        .form-check-input:checked {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
        }

        .form-check-label {
            cursor: pointer;
            color: var(--dark-color);
        }

        .forgot-link {
            color: var(--secondary-color);
            text-decoration: none;
            transition: color 0.3s;
        }

        .forgot-link:hover {
            color: var(--primary-color);
            text-decoration: underline;
        }

        .login-btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, var(--secondary-color), var(--primary-color));
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-family: 'Vazirmatn', sans-serif;
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 20px rgba(52, 152, 219, 0.3);
        }

        .login-btn:active {
            transform: translateY(0);
        }

        .login-btn:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        .divider {
            text-align: center;
            margin: 30px 0;
            position: relative;
        }

        .divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: #e0e0e0;
        }

        .divider span {
            background: white;
            padding: 0 15px;
            color: #777;
            font-size: 14px;
            position: relative;
        }

        .login-footer {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
            font-size: 14px;
            color: #666;
        }

        .register-link {
            color: var(--secondary-color);
            text-decoration: none;
            font-weight: 500;
            margin-right: 5px;
        }

        .register-link:hover {
            text-decoration: underline;
        }

        .alert {
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 25px;
            border: none;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .alert-danger {
            background: #fee;
            color: var(--danger-color);
            border-right: 4px solid var(--danger-color);
        }

        .alert-success {
            background: #e8f7ef;
            color: var(--success-color);
            border-right: 4px solid var(--success-color);
        }

        .alert-warning {
            background: #fff8e6;
            color: var(--warning-color);
            border-right: 4px solid var(--warning-color);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes float {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @media (max-width: 576px) {
            .login-body {
                padding: 30px 20px;
            }

            .captcha-container {
                flex-direction: column;
                align-items: stretch;
            }

            .captcha-image {
                align-self: center;
            }
        }

        .password-toggle {
            position: absolute;
            left: 15px;
            background: none;
            border: none;
            color: #777;
            cursor: pointer;
            font-size: 18px;
            padding: 0;
            z-index: 3;
        }

        .password-toggle:hover {
            color: var(--secondary-color);
        }
    </style>
</head>
<body>
<div class="login-container">
    <div class="login-card">
        <!-- Header -->
        <div class="login-header">
            <div class="logo">
                <i class="fas fa-microchip"></i>
            </div>
            <h1>شرکت علم و صنعت</h1>
            <p>سیستم مدیریت خدمات حضوری و از راه دور</p>
        </div>

        <!-- Body -->
        <div class="login-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" id="loginForm">
                @csrf

                <!-- Email -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-envelope"></i> ایمیل
                    </label>
                    <div class="input-group">
                        <input type="email"
                               name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}"
                               placeholder="example@domain.com"
                               required
                               autofocus>
                        <div class="icon">
                            <i class="fas fa-at"></i>
                        </div>
                    </div>
                    @error('email')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-lock"></i> رمز عبور
                    </label>
                    <div class="input-group">
                        <input type="password"
                               name="password"
                               id="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="حداقل ۶ کاراکتر"
                               required>
                        <div class="icon">
                            <i class="fas fa-key"></i>
                        </div>
                        <button type="button" class="password-toggle" id="togglePassword">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    @error('password')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>

                <!-- Captcha -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-shield-alt"></i> کد امنیتی
                    </label>
                    <div class="captcha-container">
                        <div class="captcha-image">
                            <img src="{{ captcha_src() }}" alt="CAPTCHA" id="captchaImage">
                        </div>
                        <button type="button" class="refresh-captcha" id="refreshCaptcha">
                            <i class="fas fa-redo"></i>
                        </button>
                        <input type="text"
                               name="captcha"
                               class="form-control @error('captcha') is-invalid @enderror"
                               placeholder="کد تصویر را وارد کنید"
                               required>
                    </div>
                    @error('captcha')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>

                <!-- Remember & Forgot -->
                <div class="remember-forgot">
                    <div class="form-check">
                        <input type="checkbox" name="remember" id="remember" class="form-check-input">
                        <label for="remember" class="form-check-label">
                            مرا به خاطر بسپار
                        </label>
                    </div>
                   {{-- <a href="{{ route('password.request') }}" class="forgot-link">
                        رمز عبور را فراموش کرده‌اید؟
                    </a>--}}
                </div>

                <!-- Submit Button -->
                <button type="submit" class="login-btn" id="loginButton">
                    <i class="fas fa-sign-in-alt"></i>
                    <span>ورود به سیستم</span>
                    <div class="spinner-border spinner-border-sm d-none" role="status" id="loadingSpinner"></div>
                </button>
            </form>

            <!-- Divider -->
            <div class="divider">
                <span>یا</span>
            </div>

            <!-- Footer -->
            <div class="login-footer">
                <p>
                    حساب کاربری ندارید؟
                    {{--<a href="{{ route('register') }}" class="register-link">
                        ثبت‌نام کنید
                    </a>--}}
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Custom JavaScript -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle password visibility
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const eyeIcon = togglePassword.querySelector('i');

        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            eyeIcon.classList.toggle('fa-eye');
            eyeIcon.classList.toggle('fa-eye-slash');
        });

        // Refresh captcha
        const refreshCaptcha = document.getElementById('refreshCaptcha');
        const captchaImage = document.getElementById('captchaImage');

        refreshCaptcha.addEventListener('click', function() {
            captchaImage.src = '{{ captcha_src() }}?' + Date.now();
            this.querySelector('i').classList.add('fa-spin');
            setTimeout(() => {
                this.querySelector('i').classList.remove('fa-spin');
            }, 500);
        });

        // Form submission
        const loginForm = document.getElementById('loginForm');
        const loginButton = document.getElementById('loginButton');
        const loadingSpinner = document.getElementById('loadingSpinner');
        const buttonText = loginButton.querySelector('span');

        loginForm.addEventListener('submit', function() {
            loginButton.disabled = true;
            buttonText.textContent = 'در حال ورود...';
            loadingSpinner.classList.remove('d-none');
        });

        // Auto focus on captcha after password
        passwordInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                document.querySelector('input[name="captcha"]').focus();
            }
        });

        // Prevent multiple submissions
        let isSubmitting = false;
        loginForm.addEventListener('submit', function(e) {
            if (isSubmitting) {
                e.preventDefault();
                return;
            }

            isSubmitting = true;
            setTimeout(() => {
                isSubmitting = false;
            }, 3000);
        });

        // Show remaining attempts
        @if(session('remaining_attempts'))
        const remainingAttempts = {{ session('remaining_attempts') }};
        if (remainingAttempts < 3) {
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-warning';
            alertDiv.innerHTML = `
                        <i class="fas fa-exclamation-triangle"></i>
                        <div>
                            <strong>هشدار!</strong>
                            شما ${remainingAttempts} تلاش باقی مانده دارید.
                        </div>
                    `;
            loginForm.parentNode.insertBefore(alertDiv, loginForm);
        }
        @endif
    });
</script>
</body>
</html>
