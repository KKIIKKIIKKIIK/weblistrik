<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>CompuParts | Pusat Hardware Gaming</title>
    <meta content="Pusat belanja part komputer terlengkap dan termurah" name="description">
    <meta content="komputer, vga, ram, processor, pc gaming, rakit pc" name="keywords">

    <link href="/assets/img/favicon.png" rel="icon">
    <link href="/assets/img/apple-touch-icon.png" rel="apple-touch-icon">

    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

    <link href="/assets/vendor/aos/aos.css" rel="stylesheet">
    <link href="/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="/assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
    <link href="/assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
    <link href="/assets/vendor/remixicon/remixicon.css" rel="stylesheet">
    <link href="/assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

    <style>
        /* =======================================================
         * GAMING RED THEME VARIABLES
         * ======================================================== */
        :root {
            --bg-body: #0f0f0f;
            --bg-card: #1a1a1a;
            --bg-input: #252525;
            --primary-red: #ff0000;
            --secondary-red: #cc0000;
            --dark-red: #8b0000;
            --accent-orange: #ff4400;
            --accent-gold: #ffa500;
            --text-main: #ffffff;
            --text-muted: #b0b0b0;
            --glow-red: 0 0 20px rgba(255, 0, 0, 0.6);
            --glow-orange: 0 0 15px rgba(255, 68, 0, 0.5);
        }

        /* Gaming Background */
        body {
            font-family: "Open Sans", sans-serif;
            background: #0f0f0f;
            background-image:
                radial-gradient(circle at 20% 50%, rgba(255, 0, 0, 0.08) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 68, 0, 0.06) 0%, transparent 50%),
                radial-gradient(circle at 40% 80%, rgba(139, 0, 0, 0.05) 0%, transparent 50%);
            color: var(--text-main);
            overflow-x: hidden;
            position: relative;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image:
                repeating-linear-gradient(0deg, transparent, transparent 3px, rgba(255, 0, 0, 0.02) 3px, rgba(255, 0, 0, 0.02) 6px),
                repeating-linear-gradient(90deg, transparent, transparent 3px, rgba(255, 0, 0, 0.02) 3px, rgba(255, 0, 0, 0.02) 6px);
            pointer-events: none;
            z-index: -1;
        }

        a {
            text-decoration: none;
            transition: all 0.3s ease;
        }
        a:hover {
            color: var(--accent-orange);
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: "Raleway", sans-serif;
            color: #fff;
        }

        /* =======================================================
         * GAMING HEADER & NAVBAR
         * ======================================================== */
        #header {
            transition: all 0.5s;
            z-index: 997;
            padding: 15px 0;
            background: rgba(15, 15, 15, 0.95);
            backdrop-filter: blur(15px);
            border-bottom: 2px solid var(--primary-red);
            box-shadow: 0 5px 20px rgba(255, 0, 0, 0.3);
        }

        .logo h1 a {
            font-size: 32px;
            font-weight: 900;
            background: linear-gradient(135deg, var(--primary-red) 0%, var(--accent-orange) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-transform: uppercase;
            letter-spacing: 2px;
            filter: drop-shadow(0 0 15px rgba(255, 0, 0, 0.6));
        }

        #navbar {
            display: flex;
            align-items: center;
        }

        #navbar ul {
            margin: 0;
            padding: 0;
            display: flex;
            list-style: none;
            align-items: center;
        }

        #navbar li {
            position: relative;
            margin-left: 30px;
        }

        .navbar a, .navbar a:focus {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0;
            font-family: "Open Sans", sans-serif;
            font-size: 15px;
            font-weight: 700;
            color: var(--text-main);
            white-space: nowrap;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
            position: relative;
        }

        .navbar a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--primary-red), var(--accent-orange));
            transition: width 0.3s;
            box-shadow: var(--glow-red);
        }

        .navbar a:hover::after, .navbar .active::after {
            width: 100%;
        }

        .navbar a:hover, .navbar .active, .navbar .active:focus {
            color: var(--primary-red);
        }

        /* Gaming Auth Button */
        .btn-auth {
            background: linear-gradient(135deg, var(--primary-red), var(--accent-orange));
            color: white !important;
            border-radius: 25px;
            padding: 8px 25px !important;
            box-shadow: var(--glow-red);
            border: 2px solid var(--primary-red);
            position: relative;
            overflow: hidden;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }

        .btn-auth:hover {
            background: linear-gradient(135deg, var(--accent-orange), var(--accent-gold));
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 0 25px rgba(255, 0, 0, 0.8);
            color: #fff !important;
        }

        /* Dropdown Menu */
        #navbar .dropdown-menu {
            background: linear-gradient(135deg, rgba(26, 26, 26, 0.98), rgba(37, 37, 37, 0.98));
            border: 2px solid var(--primary-red);
            top: 100%;
            margin-top: 15px;
            box-shadow: 0 15px 40px rgba(255, 0, 0, 0.4);
            min-width: 220px;
            display: none;
            position: absolute;
            right: 0;
            left: auto;
            flex-direction: column;
            z-index: 9999;
            border-radius: 10px;
            backdrop-filter: blur(15px);
        }

        #navbar .dropdown-menu.show {
            display: block;
            animation: dropdownSlide 0.3s ease;
        }

        @keyframes dropdownSlide {
            from { opacity: 0; transform: translateY(-15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .dropdown-item {
            color: var(--text-muted);
            padding: 12px 20px;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }

        .dropdown-item:hover {
            background: linear-gradient(90deg, rgba(255, 0, 0, 0.15), transparent);
            color: var(--primary-red);
            border-left-color: var(--primary-red);
        }

        .mobile-nav-toggle {
            color: var(--primary-red);
            font-size: 28px;
            cursor: pointer;
            display: none;
            line-height: 0;
            transition: 0.5s;
            margin-left: 20px;
        }

        @media (max-width: 991px) {
            .mobile-nav-toggle { display: block; }
            #navbar ul { display: none; }
        }

        /* =======================================================
         * HERO SECTION
         * ======================================================== */
        #hero {
            width: 100%;
            height: 90vh;
            display: flex;
            align-items: center;
            position: relative;
            background:
                radial-gradient(circle at 30% 40%, rgba(255, 0, 0, 0.12), transparent 60%),
                radial-gradient(circle at 70% 60%, rgba(255, 68, 0, 0.1), transparent 60%);
            overflow: hidden;
        }

        #hero h1 {
            font-size: 52px;
            font-weight: 900;
            line-height: 1.2;
            margin-bottom: 25px;
            background: linear-gradient(135deg, #fff 0%, var(--primary-red) 50%, var(--accent-orange) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        #hero h2 {
            font-size: 20px;
            color: var(--text-muted);
            margin-bottom: 40px;
        }

        .btn-get-started {
            font-family: "Raleway", sans-serif;
            font-weight: 700;
            font-size: 16px;
            letter-spacing: 2px;
            display: inline-block;
            padding: 15px 45px;
            border-radius: 30px;
            transition: all 0.4s ease;
            color: #fff;
            background: linear-gradient(135deg, var(--primary-red) 0%, var(--accent-orange) 100%);
            box-shadow: var(--glow-red);
            text-transform: uppercase;
            border: 2px solid var(--primary-red);
        }

        .btn-get-started:hover {
            background: linear-gradient(135deg, var(--accent-orange) 0%, var(--accent-gold) 100%);
            transform: scale(1.08) translateY(-5px);
            box-shadow: 0 0 30px rgba(255, 0, 0, 0.8);
            color: #fff;
        }

        .hero-img img {
            max-width: 85%;
            animation: heroFloat 5s ease-in-out infinite;
            filter: drop-shadow(0 0 30px rgba(255, 0, 0, 0.4));
        }

        @keyframes heroFloat {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-25px); }
        }

        /* =======================================================
         * PRODUCT SECTION
         * ======================================================== */
        .section-title h2 {
            font-size: 38px;
            font-weight: 900;
            text-transform: uppercase;
            position: relative;
            background: linear-gradient(135deg, var(--primary-red), var(--accent-orange));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .section-title h2::after {
            content: '';
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-red), var(--accent-orange));
            position: absolute;
            bottom: -15px;
            left: calc(50% - 40px);
            box-shadow: var(--glow-red);
        }

        /* Filter Tabs */
        #portfolio-flters li {
            cursor: pointer;
            display: inline-block;
            padding: 10px 25px;
            font-size: 14px;
            font-weight: 700;
            color: var(--text-muted);
            margin: 0 8px 15px 8px;
            transition: all 0.3s ease;
            border-radius: 25px;
            background: var(--bg-card);
            border: 2px solid rgba(255, 0, 0, 0.2);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        #portfolio-flters li:hover, #portfolio-flters li.filter-active {
            background: linear-gradient(135deg, var(--primary-red), var(--accent-orange));
            color: #fff;
            box-shadow: var(--glow-red);
            transform: translateY(-3px) scale(1.05);
            border-color: var(--accent-orange);
        }

        /* Product Card */
        .portfolio-wrap {
            background: linear-gradient(135deg, rgba(26, 26, 26, 0.9), rgba(37, 37, 37, 0.9));
            border-radius: 15px;
            overflow: hidden;
            position: relative;
            transition: all 0.4s ease;
            border: 2px solid rgba(255, 0, 0, 0.2);
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .portfolio-wrap:hover {
            transform: translateY(-12px) scale(1.02);
            box-shadow: 0 20px 50px rgba(255, 0, 0, 0.4);
            border-color: var(--primary-red);
        }

        .img-container {
            width: 100%;
            height: 250px;
            overflow: hidden;
            position: relative;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.95), rgba(245, 245, 245, 0.95));
        }

        .portfolio-wrap img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            transition: all 0.4s ease;
            padding: 20px;
        }

        .portfolio-wrap:hover img {
            transform: scale(1.1);
            filter: drop-shadow(0 0 15px rgba(255, 0, 0, 0.4));
        }

        .portfolio-info {
            padding: 25px;
            background: linear-gradient(135deg, var(--bg-card), rgba(37, 37, 37, 0.8));
            border-top: 2px solid rgba(255, 0, 0, 0.3);
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .portfolio-info h4 {
            font-size: 18px;
            font-weight: 800;
            margin-bottom: 8px;
            color: #fff;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .portfolio-info p {
            color: var(--text-muted);
            font-size: 13px;
            margin-bottom: 15px;
        }

        .price-tag {
            color: var(--accent-orange);
            font-weight: 900;
            font-size: 18px;
            margin-bottom: 15px;
            display: block;
            letter-spacing: 1px;
            text-shadow: 0 0 10px rgba(255, 68, 0, 0.5);
        }

        .portfolio-links { display: flex; gap: 12px; }

        .btn-action {
            flex: 1;
            text-align: center;
            padding: 10px 0;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            border: 2px solid transparent;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-detail {
            background: rgba(255, 0, 0, 0.1);
            color: var(--primary-red);
            border-color: var(--primary-red);
        }
        .btn-detail:hover {
            background: var(--primary-red);
            color: #fff;
            box-shadow: var(--glow-red);
        }

        .btn-buy {
            background: linear-gradient(135deg, var(--primary-red), var(--accent-orange));
            color: #fff;
            border-color: var(--primary-red);
            border: none;
        }
        .btn-buy:hover {
            background: linear-gradient(135deg, var(--accent-orange), var(--accent-gold));
            box-shadow: 0 0 20px rgba(255, 0, 0, 0.7);
            transform: translateY(-3px);
        }

        /* =======================================================
         * MODAL DARK THEME
         * ======================================================== */
        .modal-content {
            background: linear-gradient(135deg, rgba(26, 26, 26, 0.98), rgba(37, 37, 37, 0.98));
            color: var(--text-main);
            border: 2px solid var(--primary-red);
            box-shadow: 0 0 60px rgba(255, 0, 0, 0.5);
            border-radius: 15px;
            backdrop-filter: blur(15px);
        }

        .modal-header {
            border-bottom: 2px solid rgba(255, 0, 0, 0.3);
            background: linear-gradient(90deg, rgba(255, 0, 0, 0.1), transparent);
        }

        .modal-footer {
            border-top: 2px solid rgba(255, 0, 0, 0.3);
            background: linear-gradient(90deg, transparent, rgba(255, 68, 0, 0.1));
        }

        .btn-close {
            filter: invert(1);
            opacity: 1;
        }
        .btn-close:hover {
            filter: invert(1) drop-shadow(0 0 8px var(--primary-red));
        }

        .form-control {
            background-color: var(--bg-input);
            border: 2px solid rgba(255, 0, 0, 0.3);
            color: #fff;
            border-radius: 8px;
            transition: all 0.3s;
        }

        .form-control:focus {
            background-color: var(--bg-input);
            border-color: var(--primary-red);
            color: #fff;
            box-shadow: 0 0 0 0.25rem rgba(255, 0, 0, 0.25);
        }

        /* =======================================================
         * FOOTER
         * ======================================================== */
        #footer {
            background: linear-gradient(135deg, #0f0f0f, #1a1a1a);
            padding: 30px 0;
            color: #fff;
            font-size: 14px;
            border-top: 3px solid var(--primary-red);
            margin-top: 50px;
            box-shadow: 0 -5px 20px rgba(255, 0, 0, 0.3);
        }

        #footer a {
            color: var(--primary-red);
            transition: all 0.3s;
        }

        #footer a:hover {
            color: var(--accent-orange);
        }

        .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 0, 0, 0.1);
            border: 2px solid var(--primary-red);
            margin: 0 5px;
            transition: all 0.3s;
            color: #fff;
        }

        .social-links a:hover {
            background: linear-gradient(135deg, var(--primary-red), var(--accent-orange));
            border-color: var(--accent-orange);
            transform: translateY(-5px) rotate(360deg);
            box-shadow: var(--glow-red);
        }

        .back-to-top {
            background: linear-gradient(135deg, var(--primary-red), var(--accent-orange)) !important;
            box-shadow: var(--glow-red);
            border: 2px solid var(--primary-red);
            transition: all 0.3s;
        }

        .back-to-top:hover {
            transform: translateY(-5px) scale(1.1);
        }
    </style>
</head>

<body>

    <header id="header" class="fixed-top d-flex align-items-center">
        <div class="container d-flex align-items-center justify-content-between">

            <div class="logo">
                <h1><a href="/">CompuParts<span style="color:var(--primary-red)">.</span></a></h1>
            </div>

            <nav id="navbar" class="navbar">
                <ul>
                    <li><a class="nav-link scrollto active" href="/">Home</a></li>
                    <li><a class="nav-link scrollto" href="#produk">Hardware</a></li>

                    @if (!Auth::check())
                        <li><a class="getstarted scrollto btn-auth" href="/admin">Login</a></li>
                    @else
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle btn-auth" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Hi, {{ explode('@', Auth::user()->email)[0] }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                <li><span class="dropdown-item disabled text-uppercase" style="font-size:12px; font-weight:bold; letter-spacing:1px; color:#fff;">Role: {{ Auth::user()->role }}</span></li>
                                <li><a class="dropdown-item" href="/admin"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a></li>
                                <li><hr class="dropdown-divider" style="border-color:rgba(255,0,0,0.3)"></li>
                                <li>
                                    <form method="post" action="{{ route('logout') }}" class="px-3 py-2">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-danger w-100 fw-bold" type="submit" style="border-color:var(--primary-red); color: var(--primary-red);">Log Out</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endif

                    @if (!Auth::check())
                        <li><a class="nav-link" style="color:var(--text-muted); font-size:12px;" href="/register">Register</a></li>
                    @endif
                </ul>
                <i class="bi bi-list mobile-nav-toggle"></i>
            </nav>

        </div>
    </header>

    <section id="hero" class="d-flex align-items-center">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 pt-5 pt-lg-0 order-2 order-lg-1 d-flex flex-column justify-content-center">
                    <h1 data-aos="fade-up">Rakit PC Impianmu<br>Dengan <span style="color:var(--primary-red)">Performa Maksimal</span></h1>
                    <h2 data-aos="fade-up" data-aos-delay="400">Pusat komponen PC terlengkap: Processor, VGA, RAM, dan Gaming Gear berkualitas.</h2>
                    <div data-aos="fade-up" data-aos-delay="800">
                        <a href="#produk" class="btn-get-started scrollto"><i class="bi bi-cart-fill me-2"></i> Mulai Belanja</a>
                    </div>
                </div>
                <div class="col-lg-6 order-1 order-lg-2 hero-img text-center" data-aos="fade-left" data-aos-delay="200">
                    <img src="assets/img/hero-computer.png" class="img-fluid animated" alt="Gaming PC Setup">
                </div>
            </div>
        </div>
    </section>

    <main id="main">

        <section id="produk" class="portfolio section-bg">
            <div class="container">

                <div class="section-title text-center mb-5" data-aos="fade-up">
                    <h2>Katalog Hardware</h2>
                    <p class="mt-2" style="color: var(--text-muted);">Pilih komponen terbaik untuk rig gaming atau workstation Anda</p>
                </div>

                <div class="row" data-aos="fade-up" data-aos-delay="100">
                    <div class="col-lg-12 d-flex justify-content-center">
                        <ul id="portfolio-flters">
                            <li data-filter="*" class="filter-active">All Items</li>
                            @foreach ($produk as $p)
                                <li data-filter=".{{ str_replace(' ', '-', $p->nama) }}">{{ $p->nama }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <div class="row portfolio-container" data-aos="fade-up" data-aos-delay="200">
                    @foreach ($produk as $p)
                        <div class="col-lg-3 col-md-6 portfolio-item {{ str_replace(' ', '-', $p->nama) }} mb-4">
                            <div class="portfolio-wrap">
                                <div class="img-container">
                                    <img src="storage/{{ $p->image }}" class="img-fluid" alt="{{ $p->nama }}">
                                </div>

                                <div class="portfolio-info">
                                    <div>
                                        <h4>{{ $p->nama }}</h4>
                                        <p class="text-truncate">{{ $p->tipe }}</p>
                                        <span class="price-tag">Rp {{ number_format($p->harga, 0, ',', '.') }}</span>
                                    </div>

                                    <div class="portfolio-links mt-3">
                                        <a href="storage/{{ $p->image }}" data-gallery="portfolioGallery" class="portfolio-lightbox btn-action btn-detail" title="{{ $p->nama }}">
                                            <i class="bx bx-zoom-in"></i> Detail
                                        </a>

                                        @if (Auth::check() && Auth::user()->role == 'Guest')
                                            <button type="button" class="btn-action btn-buy" data-bs-toggle="modal" data-bs-target="#ModalBeli{{ $p->kode }}">
                                                <i class="bx bx-cart-add"></i> Beli
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="modal fade" id="ModalBeli{{ $p->kode }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title fw-bold" style="color:var(--primary-red)"><i class="bx bx-cart"></i> Konfirmasi Pesanan</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="/pembelian/storeinput" method="post">
                                        @csrf
                                        <div class="modal-body">
                                            <div class="d-flex gap-3 align-items-center mb-3">
                                                <img src="storage/{{ $p->image }}" style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px; border: 2px solid var(--primary-red);">
                                                <div>
                                                    <h5 class="mb-1 fw-bold text-white">{{ $p->nama }}</h5>
                                                    <small class="text-muted">{{ $p->tipe }}</small>
                                                    <div class="fw-bold mt-1" style="color:var(--accent-orange)">Rp {{ number_format($p->harga, 0, ',', '.') }}</div>
                                                </div>
                                            </div>

                                            <input type="hidden" name="kodeproduk" value="{{ $p->id }}">
                                            <input type="hidden" name="harga" value="{{ $p->harga }}">

                                            <div class="form-group mb-3">
                                                <label for="banyak" class="form-label text-muted small text-uppercase fw-bold">Jumlah Barang (Stok: {{ $p->stok }})</label>
                                                <input type="number" name="banyak" required class="form-control" min="1" max="{{ $p->stok }}" placeholder="Masukkan jumlah..." value="1">
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal" style="color:#fff; border-color:grey;">Batal</button>
                                            <button type="submit" class="btn btn-buy btn-sm px-4">Checkout</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endforeach
                </div>

            </div>
        </section>

    </main>

    <footer id="footer">
        <div class="container d-md-flex py-4">
            <div class="me-md-auto text-center text-md-start">
                <div class="copyright">
                    BY awan <strong><span>CompuParts</span></strong>. All Rights Reserved
                </div>
            </div>
            <div class="social-links text-center text-md-right pt-3 pt-md-0">
                <a href="#" class="twitter"><i class="bx bxl-twitter"></i></a>
                <a href="#" class="facebook"><i class="bx bxl-facebook"></i></a>
                <a href="#" class="instagram"><i class="bx bxl-instagram"></i></a>
            </div>
        </div>
    </footer>

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

    <script src="/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="/vendor/purecounter/purecounter_vanilla.js"></script>
    <script src="/assets/vendor/aos/aos.js"></script>
    <script src="/assets/vendor/glightbox/js/glightbox.min.js"></script>
    <script src="/assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
    <script src="/assets/vendor/swiper/swiper-bundle.min.js"></script>
    <script src="/assets/vendor/php-email-form/validate.js"></script>

    <script src="/assets/js/main.js"></script>

</body>

</html>
