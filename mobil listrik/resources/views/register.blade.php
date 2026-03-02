<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VoltParts — Register User</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Oxanium:wght@300;400;500;600;700;800&family=Rajdhani:wght@400;500;600;700&family=JetBrains+Mono:wght@300;400;500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --ocean:      #0A6EBD;
            --ocean-l:    #1A8FDF;
            --cyan:       #00C2E0;
            --stone-dk:   #0E1217;
            --stone-bg:   #131820;
            --stone-1:    #191F29;
            --stone-2:    #1E2630;
            --stone-rim:  #2C3645;
            --stone-lt:   #8A9DB5;
            --cloud:      #EEF4FA;
            --volt:       #39E27A;
            --fd: 'Oxanium', sans-serif;
            --fc: 'Rajdhani', sans-serif;
            --fm: 'JetBrains Mono', monospace;
        }

        body {
            font-family: var(--fc);
            background: var(--stone-bg);
            color: var(--cloud);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            overflow-x: hidden;
            position: relative;
        }

        /* Background Decor */
        .bg-grid {
            position: absolute;
            inset: 0;
            z-index: 0;
            background-image: linear-gradient(rgba(44,54,69,0.3) 1px,transparent 1px),linear-gradient(90deg,rgba(44,54,69,0.3) 1px,transparent 1px);
            background-size: 50px 50px;
        }

        .bg-glow {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(10,110,189,0.15) 0%, transparent 70%);
            z-index: 0;
        }

        .register-container {
            width: 100%;
            max-width: 480px;
            padding: 20px;
            position: relative;
            z-index: 10;
        }

        .register-card {
            background: var(--stone-1);
            border: 1px solid var(--stone-rim);
            border-top: 3px solid var(--ocean);
            padding: 40px;
            border-radius: 4px;
            box-shadow: 0 24px 60px rgba(0,0,0,0.5);
        }

        .brand-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .brand-logo {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, var(--ocean), var(--cyan));
            clip-path: polygon(50% 0%, 100% 25%, 100% 75%, 50% 100%, 0% 75%, 0% 25%);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            color: white;
            font-size: 1.5rem;
        }

        .brand-name {
            font-family: var(--fd);
            font-size: 1.8rem;
            font-weight: 800;
            letter-spacing: 4px;
        }

        .brand-name em {
            color: var(--cyan);
            font-style: normal;
        }

        .form-label {
            font-family: var(--fm);
            font-size: 0.65rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--stone-lt);
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-label i {
            color: var(--ocean-l);
        }

        .form-control {
            background: var(--stone-2);
            border: 1px solid var(--stone-rim);
            color: var(--cloud);
            padding: 12px 15px;
            font-family: var(--fd);
            border-radius: 2px;
            transition: all 0.2s;
        }

        .form-control:focus {
            background: var(--stone-2);
            border-color: var(--cyan);
            box-shadow: 0 0 10px rgba(0, 194, 224, 0.2);
            color: var(--cloud);
        }

        .form-control[readonly] {
            background: rgba(44,54,69,0.3);
            color: var(--volt);
            font-weight: 600;
        }

        .btn-register {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, var(--ocean), var(--ocean-l));
            border: none;
            color: white;
            font-family: var(--fd);
            font-weight: 700;
            font-size: 0.9rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            border-radius: 2px;
            margin-top: 10px;
            transition: all 0.3s;
            box-shadow: 0 4px 18px rgba(10,110,189,0.4);
        }

        .btn-register:hover {
            filter: brightness(1.1);
            transform: translateY(-2px);
        }

        .login-link {
            text-align: center;
            margin-top: 25px;
            font-size: 0.9rem;
            color: var(--stone-lt);
        }

        .login-link a {
            color: var(--cyan);
            text-decoration: none;
            font-weight: 600;
            transition: 0.2s;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .alert-success {
            background: rgba(57, 226, 122, 0.1);
            border: 1px solid var(--volt);
            color: var(--volt);
            border-radius: 2px;
            font-family: var(--fc);
            font-weight: 500;
        }

        hr { border-color: var(--stone-rim); opacity: 0.5; }
    </style>
</head>

<body>
    <div class="bg-grid"></div>
    <div class="bg-glow"></div>

    <div class="register-container">
        <div class="register-card">
            <div class="brand-header">
                <div class="brand-logo"><i class="bi bi-lightning-charge-fill"></i></div>
                <div class="brand-name">VOLT<em>PARTS</em></div>
                <div style="font-family: var(--fm); font-size: 0.55rem; letter-spacing: 3px; color: var(--stone-lt); text-transform: uppercase; margin-top: 5px;">
                    Registration Portal
                </div>
            </div>

            @if (session('message'))
                <div class="alert alert-success text-center">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('message') }}
                </div>
            @endif

            <form action="{{ route('actionregister') }}" method="post">
                @csrf

                <div class="mb-3">
                    <label class="form-label"><i class="bi bi-envelope-at-fill"></i> Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="user@voltparts.id" required>
                </div>

                <div class="mb-3">
                    <label class="form-label"><i class="bi bi-person-badge-fill"></i> Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Choose username" required>
                </div>

                <div class="mb-3">
                    <label class="form-label"><i class="bi bi-shield-lock-fill"></i> Secret Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>

                <div class="mb-4">
                    <label class="form-label"><i class="bi bi-briefcase-fill"></i> Access Role</label>
                    <input type="text" name="role" class="form-control" value="Guest" readonly>
                </div>

                <button type="submit" class="btn-register">
                    <i class="bi bi-person-plus-fill me-2"></i> Create Account
                </button>

                <hr class="my-4">

                <div class="login-link">
                    Sudah memiliki akun? <br>
                    <a href="/admin"><i class="bi bi-box-arrow-in-right"></i> Login ke Dashboard</a>
                </div>
            </form>
        </div>

        <div style="text-align: center; margin-top: 20px; font-family: var(--fc); font-size: 0.75rem; color: var(--stone-rim2);">
            &copy; 2026 VoltParts. Secured Registration.
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
