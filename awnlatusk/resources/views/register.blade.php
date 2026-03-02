<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Toko Suku Cadang Otomotif</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800;900&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-red: #dc0000;
            --secondary-red: #ff0000;
            --dark-blue: #001f3f;
            --navy-blue: #0a2540;
            --black: #0d0d0d;
            --white: #ffffff;
            --gold: #ffd700;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, var(--black) 0%, var(--navy-blue) 50%, var(--dark-blue) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        /* Animated Background */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background:
                radial-gradient(circle at 20% 50%, rgba(220, 0, 0, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(0, 31, 63, 0.25) 0%, transparent 50%);
            animation: pulse 8s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 0.5; }
            50% { opacity: 1; }
        }

        /* Floating Particles */
        .particles {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 1;
        }

        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: var(--primary-red);
            border-radius: 50%;
            opacity: 0.3;
            animation: float 15s infinite ease-in-out;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0) translateX(0);
                opacity: 0;
            }
            10% {
                opacity: 0.6;
            }
            90% {
                opacity: 0.6;
            }
            100% {
                transform: translateY(-100vh) translateX(50px);
                opacity: 0;
            }
        }

        .container {
            position: relative;
            z-index: 10;
        }

        /* Card Styles */
        .card {
            border-radius: 30px;
            border: none;
            box-shadow:
                0 30px 80px rgba(0, 0, 0, 0.8),
                inset 0 1px 0 rgba(255, 255, 255, 0.1);
            background: linear-gradient(135deg, rgba(10, 37, 64, 0.95) 0%, rgba(0, 31, 63, 0.95) 100%);
            backdrop-filter: blur(20px);
            border: 3px solid rgba(220, 0, 0, 0.3);
            overflow: hidden;
            animation: slideUp 0.8s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .card::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(135deg, var(--primary-red), var(--gold), var(--secondary-red));
            border-radius: 30px;
            z-index: -1;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .card:hover::before {
            opacity: 0.5;
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary-red) 0%, #b30000 100%);
            color: var(--white);
            font-size: 28px;
            font-weight: 900;
            text-align: center;
            border-radius: 30px 30px 0 0;
            padding: 30px;
            border: none;
            font-family: 'Orbitron', sans-serif;
            letter-spacing: 2px;
            text-transform: uppercase;
            box-shadow: 0 10px 30px rgba(220, 0, 0, 0.4);
            position: relative;
            overflow: hidden;
        }

        .card-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            animation: shine 3s infinite;
        }

        @keyframes shine {
            0% {
                left: -100%;
            }
            50%, 100% {
                left: 100%;
            }
        }

        .card-header i {
            font-size: 32px;
            margin-right: 15px;
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-10px);
            }
        }

        .card-body {
            padding: 40px;
            background: linear-gradient(135deg, rgba(13, 13, 13, 0.95) 0%, rgba(10, 37, 64, 0.9) 100%);
        }

        /* Alert Styles */
        .alert {
            border-radius: 15px;
            border: none;
            font-weight: 600;
            animation: slideDown 0.5s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-success {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            box-shadow: 0 10px 30px rgba(40, 167, 69, 0.3);
        }

        .alert-danger {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
            box-shadow: 0 10px 30px rgba(220, 53, 69, 0.3);
        }

        .alert ul {
            margin: 0;
            padding-left: 20px;
        }

        /* Form Styles */
        .form-label {
            color: var(--white);
            font-weight: 600;
            font-size: 16px;
            margin-bottom: 10px;
            letter-spacing: 0.5px;
        }

        .form-label i {
            color: var(--primary-red);
            margin-right: 8px;
            font-size: 18px;
        }

        .form-control {
            border-radius: 15px;
            border: 2px solid rgba(220, 0, 0, 0.3);
            padding: 15px 20px;
            background: rgba(0, 31, 63, 0.3);
            color: var(--white);
            font-weight: 500;
            font-size: 16px;
            transition: all 0.3s;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.4);
        }

        .form-control:focus {
            background: rgba(0, 31, 63, 0.5);
            border-color: var(--primary-red);
            box-shadow: 0 0 25px rgba(220, 0, 0, 0.4);
            color: var(--white);
            transform: translateY(-2px);
        }

        /* Password Toggle */
        .password-wrapper {
            position: relative;
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--white);
            cursor: pointer;
            font-size: 18px;
            opacity: 0.6;
            transition: all 0.3s;
        }

        .password-toggle:hover {
            opacity: 1;
            color: var(--primary-red);
        }

        /* Button Styles */
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-red) 0%, #b30000 100%);
            border: none;
            border-radius: 50px;
            padding: 16px 40px;
            font-size: 18px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            box-shadow: 0 10px 30px rgba(220, 0, 0, 0.4);
            transition: all 0.4s;
            position: relative;
            overflow: hidden;
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .btn-primary:hover::before {
            width: 300px;
            height: 300px;
        }

        .btn-primary:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(220, 0, 0, 0.6);
            background: linear-gradient(135deg, #b30000 0%, var(--primary-red) 100%);
        }

        .btn-primary i {
            margin-right: 10px;
            font-size: 20px;
        }

        /* Divider */
        hr {
            border-color: rgba(220, 0, 0, 0.3);
            margin: 30px 0;
            opacity: 0.5;
        }

        /* Link Styles */
        .text-center p {
            color: rgba(255, 255, 255, 0.8);
            font-size: 16px;
            font-weight: 500;
        }

        .text-center a {
            color: var(--primary-red);
            text-decoration: none;
            font-weight: 700;
            transition: all 0.3s;
            letter-spacing: 0.5px;
        }

        .text-center a:hover {
            color: var(--secondary-red);
            text-shadow: 0 0 10px rgba(220, 0, 0, 0.5);
            transform: translateX(5px);
        }

        /* Logo/Brand */
        .brand {
            text-align: center;
            margin-bottom: 30px;
            animation: fadeIn 1s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        .brand i {
            font-size: 80px;
            background: linear-gradient(135deg, var(--primary-red) 0%, var(--gold) 50%, var(--secondary-red) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: shimmer 3s infinite linear;
            background-size: 200% 100%;
            filter: drop-shadow(0 0 20px rgba(220, 0, 0, 0.5));
        }

        @keyframes shimmer {
            0% {
                background-position: -200% 0;
            }
            100% {
                background-position: 200% 0;
            }
        }

        .brand h1 {
            font-family: 'Orbitron', sans-serif;
            font-size: 32px;
            font-weight: 900;
            color: var(--white);
            margin-top: 15px;
            letter-spacing: 3px;
            text-shadow: 0 0 20px rgba(220, 0, 0, 0.5);
        }

        /* Form Input Icon Animation */
        .mb-3 {
            animation: slideIn 0.6s ease-out backwards;
        }

        .mb-3:nth-child(1) {
            animation-delay: 0.1s;
        }

        .mb-3:nth-child(2) {
            animation-delay: 0.2s;
        }

        .mb-3:nth-child(3) {
            animation-delay: 0.3s;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Loading State */
        .btn-primary:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .card-header {
                font-size: 22px;
                padding: 25px;
            }

            .card-body {
                padding: 30px 25px;
            }

            .brand h1 {
                font-size: 26px;
            }

            .brand i {
                font-size: 60px;
            }
        }

        /* Input Validation States */
        .form-control:invalid:not(:placeholder-shown) {
            border-color: #dc3545;
        }

        .form-control:valid:not(:placeholder-shown) {
            border-color: #28a745;
        }

        /* Strength Indicator for Password */
        .password-strength {
            height: 4px;
            border-radius: 2px;
            margin-top: 8px;
            background: rgba(255, 255, 255, 0.1);
            overflow: hidden;
        }

        .password-strength-bar {
            height: 100%;
            width: 0%;
            transition: all 0.3s;
            background: linear-gradient(90deg, #dc3545, #ffc107, #28a745);
        }
    </style>
</head>

<body>

    <!-- Floating Particles -->
    <div class="particles">
        <div class="particle" style="left: 10%; animation-delay: 0s;"></div>
        <div class="particle" style="left: 20%; animation-delay: 2s;"></div>
        <div class="particle" style="left: 30%; animation-delay: 4s;"></div>
        <div class="particle" style="left: 40%; animation-delay: 1s;"></div>
        <div class="particle" style="left: 50%; animation-delay: 3s;"></div>
        <div class="particle" style="left: 60%; animation-delay: 5s;"></div>
        <div class="particle" style="left: 70%; animation-delay: 2.5s;"></div>
        <div class="particle" style="left: 80%; animation-delay: 4.5s;"></div>
        <div class="particle" style="left: 90%; animation-delay: 1.5s;"></div>
    </div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">

                <!-- Brand Logo -->
                <div class="brand">
                    <i class="fas fa-tools"></i>
                    <h1>TOKO OTOMOTIF</h1>
                </div>

                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-user-plus"></i> DAFTAR AKUN BARU
                    </div>

                    <div class="card-body">

                        @if(session('message'))
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle me-2"></i>
                                {{ session('message') }}
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                <strong>Terjadi Kesalahan:</strong>
                                <ul class="mb-0 mt-2">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('actionregister') }}" method="POST" id="registerForm">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="fas fa-envelope"></i> Alamat Email
                                </label>
                                <input type="email"
                                       name="email"
                                       class="form-control"
                                       placeholder="contoh@email.com"
                                       value="{{ old('email') }}"
                                       required
                                       autocomplete="email">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="fas fa-user"></i> Username
                                </label>
                                <input type="text"
                                       name="username"
                                       class="form-control"
                                       placeholder="Masukkan username"
                                       value="{{ old('username') }}"
                                       required
                                       autocomplete="username"
                                       minlength="3">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="fas fa-lock"></i> Password
                                </label>
                                <div class="password-wrapper">
                                    <input type="password"
                                           name="password"
                                           id="password"
                                           class="form-control"
                                           placeholder="Minimal 8 karakter"
                                           required
                                           autocomplete="new-password"
                                           minlength="8">
                                    <button type="button" class="password-toggle" onclick="togglePassword()">
                                        <i class="fas fa-eye" id="toggleIcon"></i>
                                    </button>
                                </div>
                                <div class="password-strength">
                                    <div class="password-strength-bar" id="strengthBar"></div>
                                </div>
                            </div>

                            <!-- ROLE (AMAN) -->
                            <input type="hidden" name="role" value="Guest">

                            <button type="submit" class="btn btn-primary w-100 mt-4" id="submitBtn">
                                <i class="fas fa-user-check"></i> Daftar Sekarang
                            </button>

                            <hr>

                            <p class="text-center mb-0">
                                Sudah punya akun?
                                <a href="/admin">
                                    Login di sini <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            </p>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Toggle Password Visibility
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        // Password Strength Indicator
        const passwordInput = document.getElementById('password');
        const strengthBar = document.getElementById('strengthBar');

        passwordInput.addEventListener('input', function() {
            const password = this.value;
            let strength = 0;

            if (password.length >= 8) strength += 25;
            if (password.length >= 12) strength += 25;
            if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength += 25;
            if (/[0-9]/.test(password)) strength += 15;
            if (/[^a-zA-Z0-9]/.test(password)) strength += 10;

            strengthBar.style.width = strength + '%';
        });

        // Form Submission Loading State
        const form = document.getElementById('registerForm');
        const submitBtn = document.getElementById('submitBtn');

        form.addEventListener('submit', function() {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mendaftarkan...';
        });

        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);

        // Input focus animation
        const inputs = document.querySelectorAll('.form-control');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'scale(1.02)';
                this.parentElement.style.transition = 'transform 0.3s';
            });

            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'scale(1)';
            });
        });
    </script>

</body>
</html>
