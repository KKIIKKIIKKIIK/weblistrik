<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Home | Sistem Penggajian</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #fdf2e9, #fae1c8);
            min-height: 100vh;
        }

        /* NAVBAR */
        .navbar-glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255,255,255,0.4);
        }

        .navbar-brand {
            font-weight: 600;
            color: #c05621 !important;
        }

        .nav-link {
            color: #7a3e00 !important;
            font-weight: 500;
        }

        .nav-link:hover {
            color: #c05621 !important;
        }

        .btn-nav {
            background: linear-gradient(135deg, #c05621, #f4a261);
            color: #fff !important;
            border-radius: 30px;
            padding: 6px 18px;
        }

        /* HERO */
        .hero-card {
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(12px);
            border-radius: 20px;
            padding: 50px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
        }

        .hero-title {
            color: #c05621;
            font-weight: 600;
        }

        .hero-text {
            color: #7a3e00;
        }

        .menu-card {
            background: #fff;
            border-radius: 18px;
            padding: 25px;
            text-align: center;
            transition: 0.3s;
            border: 1px solid #f4a261;
            height: 100%;
        }

        .menu-card:hover {
            transform: translateY(-8px);
            background: #fff3e0;
        }

        .menu-icon {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .menu-link {
            text-decoration: none;
            color: inherit;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-glass shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="/">💼 Sistem Penggajian</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>


    </div>
</nav>

<!-- HERO -->
<div class="container py-5">
    <div class="hero-card text-center">
        <h1 class="hero-title mb-3">Selamat Datang 👋</h1>
        <p class="hero-text mb-4">
            Sistem Informasi Penggajian Pegawai <br>
            Kelola data pegawai, golongan, lembur, dan gaji dengan mudah
        </p>

        <div class="row g-4 mt-4">

            <div class="col-md-3">
                <a href="/pegawai" class="menu-link">
                    <div class="menu-card">
                        <div class="menu-icon">👨‍💼</div>
                        <h6>Pegawai</h6>
                    </div>
                </a>
            </div>

            <div class="col-md-3">
                <a href="/golongan" class="menu-link">
                    <div class="menu-card">
                        <div class="menu-icon">🏷️</div>
                        <h6>Golongan</h6>
                    </div>
                </a>
            </div>

            <div class="col-md-3">
                <a href="/lembur" class="menu-link">
                    <div class="menu-card">
                        <div class="menu-icon">⏱️</div>
                        <h6>Lembur</h6>
                    </div>
                </a>
            </div>

            <div class="col-md-3">
                <a href="/gaji" class="menu-link">
                    <div class="menu-card">
                        <div class="menu-icon">💰</div>
                        <h6>Gaji</h6>
                    </div>
                </a>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
