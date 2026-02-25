<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>AutoParts Pro - Toko Suku Cadang Otomotif Premium</title>
    <meta content="Toko Suku Cadang Otomotif Terpercaya" name="description">
    <meta content="suku cadang, spare part motor, spare part mobil, otomotif" name="keywords">

    <!-- Favicons -->
    <link href="/assets/img/favicon.png" rel="icon">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Rajdhani:wght@500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">

    <!-- GLightbox CSS -->
    <link href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" rel="stylesheet">

    <style>
        :root {
            --primary-red: #E63946;
            --dark-red: #C1121F;
            --navy-blue: #1D3557;
            --light-blue: #457B9D;
            --sky-blue: #A8DADC;
            --cream: #F1FAEE;
            --dark-bg: #0A0E27;
            --card-bg: #141B3D;
            --text-light: #E8EAF6;
            --border-color: #2A3355;
            --shadow-glow: rgba(230, 57, 70, 0.4);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--dark-bg);
            color: var(--text-light);
            overflow-x: hidden;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: var(--dark-bg);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--primary-red);
            border-radius: 5px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--dark-red);
        }

        /* Navbar */
        .navbar {
            background: rgba(10, 14, 39, 0.98) !important;
            backdrop-filter: blur(20px);
            box-shadow: 0 2px 20px rgba(230, 57, 70, 0.2);
            border-bottom: 1px solid rgba(230, 57, 70, 0.3);
            padding: 1rem 0;
            transition: all 0.3s ease;
        }

        .navbar.scrolled {
            padding: 0.5rem 0;
            box-shadow: 0 4px 30px rgba(230, 57, 70, 0.3);
        }

        .navbar-brand {
            font-family: 'Rajdhani', sans-serif;
            font-weight: 700;
            font-size: 1.8rem;
            color: var(--primary-red) !important;
            text-transform: uppercase;
            letter-spacing: 2px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .navbar-brand i {
            font-size: 2rem;
            animation: rotateGear 8s linear infinite;
        }

        @keyframes rotateGear {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .navbar-brand:hover i {
            animation: rotateGearFast 2s linear infinite;
        }

        @keyframes rotateGearFast {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .nav-link {
            color: var(--text-light) !important;
            font-weight: 500;
            padding: 0.5rem 1.2rem !important;
            transition: all 0.3s;
            position: relative;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 2px;
            background: var(--primary-red);
            transition: width 0.3s;
        }

        .nav-link:hover::after,
        .nav-link.active::after {
            width: 70%;
        }

        .nav-link:hover {
            color: var(--primary-red) !important;
        }

        .btn-nav {
            padding: 0.6rem 1.8rem;
            border-radius: 8px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.9rem;
            transition: all 0.3s;
            margin-left: 0.5rem;
        }

        .btn-outline-custom {
            border: 2px solid var(--sky-blue);
            color: var(--sky-blue);
            background: transparent;
        }

        .btn-outline-custom:hover {
            background: var(--sky-blue);
            color: var(--dark-bg);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(168, 218, 220, 0.3);
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary-red), var(--dark-red));
            border: none;
            color: white;
            box-shadow: 0 4px 15px var(--shadow-glow);
        }

        .btn-primary-custom:hover {
            background: linear-gradient(135deg, var(--dark-red), var(--primary-red));
            transform: translateY(-2px);
            box-shadow: 0 6px 20px var(--shadow-glow);
        }

        /* User Dropdown */
        .user-dropdown {
            background: rgba(230, 57, 70, 0.15);
            border: 2px solid var(--primary-red);
            border-radius: 8px;
            padding: 0.6rem 1.2rem;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-dropdown:hover {
            background: rgba(230, 57, 70, 0.25);
            transform: translateY(-2px);
        }

        .user-dropdown i.bi-person-circle {
            font-size: 1.5rem;
            color: var(--primary-red);
        }

        .dropdown-menu {
            background: var(--card-bg) !important;
            border: 2px solid var(--primary-red);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
            border-radius: 10px;
            margin-top: 0.5rem !important;
        }

        .dropdown-item {
            color: var(--text-light) !important;
            padding: 0.8rem 1.5rem;
            transition: all 0.3s;
        }

        .dropdown-item:hover {
            background: rgba(230, 57, 70, 0.2) !important;
            color: var(--primary-red) !important;
            padding-left: 2rem;
        }

        .dropdown-header {
            color: var(--primary-red) !important;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .dropdown-divider {
            border-color: var(--border-color);
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, var(--dark-bg) 0%, var(--navy-blue) 100%);
            padding: 140px 0 100px;
            min-height: 85vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 50%;
            height: 100%;
            background: radial-gradient(circle at center, rgba(230, 57, 70, 0.1) 0%, transparent 70%);
            pointer-events: none;
        }

        .hero-content h1 {
            font-family: 'Rajdhani', sans-serif;
            font-size: 3.5rem;
            font-weight: 800;
            color: white;
            margin-bottom: 1.5rem;
            line-height: 1.2;
        }

        .hero-content h1 .highlight {
            color: var(--primary-red);
            text-shadow: 0 0 30px var(--shadow-glow);
        }

        .hero-content p {
            font-size: 1.2rem;
            color: var(--sky-blue);
            margin-bottom: 2.5rem;
            line-height: 1.8;
        }

        .hero-stats {
            display: flex;
            gap: 3rem;
            margin-top: 3rem;
        }

        .stat-item {
            text-align: center;
        }

        .stat-item h3 {
            font-family: 'Rajdhani', sans-serif;
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-red);
            margin-bottom: 0.5rem;
        }

        .stat-item p {
            font-size: 0.9rem;
            color: var(--text-light);
            opacity: 0.8;
        }

        .btn-hero {
            background: linear-gradient(135deg, var(--primary-red), var(--dark-red));
            color: white;
            border: none;
            padding: 1.2rem 3rem;
            font-size: 1.1rem;
            font-weight: 700;
            border-radius: 10px;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            box-shadow: 0 6px 25px var(--shadow-glow);
        }

        .btn-hero:hover {
            background: linear-gradient(135deg, var(--dark-red), var(--primary-red));
            transform: translateY(-5px);
            box-shadow: 0 10px 35px var(--shadow-glow);
        }

        .hero-image {
            position: relative;
        }

        .hero-gear {
            font-size: 20rem;
            color: var(--primary-red);
            opacity: 0.2;
            animation: rotateGear 15s linear infinite;
            filter: drop-shadow(0 0 50px var(--shadow-glow));
        }

        /* Features */
        .features {
            background: var(--navy-blue);
            padding: 80px 0;
            position: relative;
        }

        .features::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--primary-red), transparent);
        }

        .feature-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 15px;
            padding: 2.5rem;
            text-align: center;
            transition: all 0.4s;
            height: 100%;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            border-color: var(--primary-red);
            box-shadow: 0 15px 40px rgba(230, 57, 70, 0.3);
            background: linear-gradient(135deg, var(--card-bg), rgba(230, 57, 70, 0.05));
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary-red), var(--dark-red));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            transition: all 0.4s;
        }

        .feature-card:hover .feature-icon {
            transform: scale(1.1) rotateY(360deg);
            box-shadow: 0 10px 30px var(--shadow-glow);
        }

        .feature-icon i {
            font-size: 2.5rem;
            color: white;
        }

        .feature-card h5 {
            font-family: 'Rajdhani', sans-serif;
            font-size: 1.4rem;
            font-weight: 700;
            color: white;
            margin-bottom: 1rem;
        }

        .feature-card p {
            color: var(--sky-blue);
            font-size: 0.95rem;
            line-height: 1.6;
        }

        /* Products Section */
        .products {
            padding: 100px 0;
            background: var(--dark-bg);
        }

        .section-header {
            text-align: center;
            margin-bottom: 4rem;
        }

        .section-header h2 {
            font-family: 'Rajdhani', sans-serif;
            font-size: 3rem;
            font-weight: 800;
            color: white;
            margin-bottom: 1rem;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .section-header h2 i {
            color: var(--primary-red);
            margin-right: 15px;
        }

        .section-header p {
            font-size: 1.2rem;
            color: var(--sky-blue);
        }

        /* Filter Pills */
        .filter-pills {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 4rem;
            flex-wrap: wrap;
        }

        .filter-pill {
            background: var(--card-bg);
            color: var(--text-light);
            border: 2px solid var(--border-color);
            padding: 0.9rem 2.5rem;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.9rem;
        }

        .filter-pill:hover {
            border-color: var(--primary-red);
            color: var(--primary-red);
            transform: translateY(-3px);
            box-shadow: 0 5px 20px rgba(230, 57, 70, 0.3);
        }

        .filter-pill.active {
            background: linear-gradient(135deg, var(--primary-red), var(--dark-red));
            border-color: var(--primary-red);
            color: white;
            box-shadow: 0 5px 20px var(--shadow-glow);
        }

        .filter-pill i {
            margin-right: 8px;
            font-size: 1.1rem;
        }

        /* Product Card Premium */
        .product-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.4s;
            margin-bottom: 2rem;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .product-card:hover {
            transform: translateY(-15px);
            border-color: var(--primary-red);
            box-shadow: 0 20px 50px rgba(230, 57, 70, 0.4);
        }

        .product-image-wrapper {
            position: relative;
            height: 280px;
            overflow: hidden;
            background: linear-gradient(135deg, #1a1a2e, #16213e);
        }

        .product-image-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .product-card:hover .product-image-wrapper img {
            transform: scale(1.15);
        }

        .product-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            background: linear-gradient(135deg, var(--primary-red), var(--dark-red));
            color: white;
            padding: 0.6rem 1.2rem;
            border-radius: 50px;
            font-weight: 700;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 5px 15px var(--shadow-glow);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .product-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to top, rgba(10, 14, 39, 0.9) 0%, transparent 50%);
            opacity: 0;
            transition: opacity 0.4s;
            display: flex;
            align-items: flex-end;
            padding: 2rem;
        }

        .product-card:hover .product-overlay {
            opacity: 1;
        }

        .quick-view-btn {
            background: white;
            color: var(--dark-bg);
            border: none;
            padding: 0.7rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .quick-view-btn:hover {
            background: var(--primary-red);
            color: white;
            transform: scale(1.05);
        }

        .product-info {
            padding: 2rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .product-category {
            color: var(--sky-blue);
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 0.5rem;
        }

        .product-title {
            font-family: 'Rajdhani', sans-serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
            margin-bottom: 1rem;
            line-height: 1.3;
        }

        .product-description {
            color: var(--text-light);
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
            opacity: 0.8;
            flex-grow: 1;
        }

        .product-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--border-color);
        }

        .product-price {
            font-family: 'Rajdhani', sans-serif;
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--primary-red);
        }

        .product-stock {
            background: rgba(76, 175, 80, 0.2);
            color: #4CAF50;
            padding: 0.4rem 1rem;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            border: 1px solid #4CAF50;
        }

        .product-actions {
            display: flex;
            gap: 0.8rem;
        }

        .btn-action {
            flex: 1;
            padding: 0.9rem;
            border-radius: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.9rem;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-view {
            background: transparent;
            border: 2px solid var(--light-blue);
            color: var(--light-blue);
        }

        .btn-view:hover {
            background: var(--light-blue);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(69, 123, 157, 0.4);
        }

        .btn-buy {
            background: linear-gradient(135deg, var(--primary-red), var(--dark-red));
            color: white;
            box-shadow: 0 5px 15px var(--shadow-glow);
        }

        .btn-buy:hover {
            background: linear-gradient(135deg, var(--dark-red), var(--primary-red));
            transform: translateY(-3px);
            box-shadow: 0 8px 25px var(--shadow-glow);
        }

        /* Modal Premium */
        .modal-content {
            background: var(--card-bg);
            border: 2px solid var(--primary-red);
            border-radius: 20px;
            overflow: hidden;
        }

        .modal-header {
            background: linear-gradient(135deg, var(--navy-blue), var(--dark-bg));
            border-bottom: 2px solid var(--border-color);
            padding: 1.5rem 2rem;
        }

        .modal-title {
            font-family: 'Rajdhani', sans-serif;
            color: white;
            font-weight: 700;
            font-size: 1.5rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .modal-title i {
            color: var(--primary-red);
            margin-right: 10px;
        }

        .modal-body {
            padding: 2rem;
        }

        .modal-product-image {
            border-radius: 15px;
            overflow: hidden;
            margin-bottom: 2rem;
            border: 2px solid var(--border-color);
        }

        .modal-product-image img {
            width: 100%;
            height: auto;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .info-item {
            background: var(--dark-bg);
            padding: 1.2rem;
            border-radius: 10px;
            border: 1px solid var(--border-color);
        }

        .info-label {
            font-size: 0.85rem;
            color: var(--sky-blue);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 0.5rem;
        }

        .info-value {
            font-size: 1.1rem;
            color: white;
            font-weight: 600;
        }

        .info-value.price {
            font-family: 'Rajdhani', sans-serif;
            font-size: 1.8rem;
            color: var(--primary-red);
        }

        .form-group-custom {
            margin-bottom: 2rem;
        }

        .form-label-custom {
            color: var(--sky-blue);
            font-weight: 600;
            margin-bottom: 1rem;
            display: block;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.9rem;
        }

        .form-control-custom {
            background: var(--dark-bg);
            border: 2px solid var(--border-color);
            color: white;
            padding: 1rem;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            transition: all 0.3s;
        }

        .form-control-custom:focus {
            background: var(--dark-bg);
            border-color: var(--primary-red);
            color: white;
            box-shadow: 0 0 20px var(--shadow-glow);
            outline: none;
        }

        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .qty-btn {
            width: 50px;
            height: 50px;
            background: var(--primary-red);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.5rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .qty-btn:hover {
            background: var(--dark-red);
            transform: scale(1.1);
        }

        .qty-btn:disabled {
            background: var(--border-color);
            cursor: not-allowed;
            opacity: 0.5;
        }

        .qty-input {
            flex: 1;
            text-align: center;
        }

        .total-section {
            background: linear-gradient(135deg, var(--navy-blue), var(--dark-bg));
            padding: 2rem;
            border-radius: 15px;
            margin-top: 2rem;
            border: 2px solid var(--primary-red);
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .total-label {
            font-size: 1.1rem;
            color: var(--sky-blue);
            font-weight: 600;
        }

        .total-value {
            font-family: 'Rajdhani', sans-serif;
            font-size: 1.3rem;
            color: white;
            font-weight: 700;
        }

        .grand-total {
            padding-top: 1.5rem;
            border-top: 2px solid var(--border-color);
            margin-top: 1rem;
        }

        .grand-total .total-label {
            font-size: 1.3rem;
            color: white;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .grand-total .total-value {
            font-size: 2.5rem;
            color: var(--primary-red);
            text-shadow: 0 0 20px var(--shadow-glow);
        }

        .modal-footer {
            background: var(--dark-bg);
            border-top: 2px solid var(--border-color);
            padding: 1.5rem 2rem;
        }

        .modal-footer .btn {
            padding: 1rem 2rem;
            border-radius: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s;
        }

        .btn-secondary-custom {
            background: transparent;
            border: 2px solid var(--border-color);
            color: var(--text-light);
        }

        .btn-secondary-custom:hover {
            background: var(--border-color);
            color: white;
            transform: translateY(-2px);
        }

        .btn-submit {
            background: linear-gradient(135deg, var(--primary-red), var(--dark-red));
            border: none;
            color: white;
            box-shadow: 0 5px 20px var(--shadow-glow);
        }

        .btn-submit:hover {
            background: linear-gradient(135deg, var(--dark-red), var(--primary-red));
            transform: translateY(-2px);
            box-shadow: 0 8px 30px var(--shadow-glow);
        }

        .btn-close {
            filter: invert(1);
        }

        /* Footer */
        footer {
            background: var(--navy-blue);
            padding: 4rem 0 2rem;
            border-top: 2px solid var(--primary-red);
            margin-top: 6rem;
        }

        .footer-brand {
            font-family: 'Rajdhani', sans-serif;
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-red);
            margin-bottom: 1rem;
        }

        .footer-text {
            color: var(--sky-blue);
            line-height: 1.8;
        }

        .footer-links {
            display: flex;
            gap: 2rem;
            flex-wrap: wrap;
        }

        .footer-links a {
            color: var(--text-light);
            text-decoration: none;
            transition: all 0.3s;
            font-weight: 500;
        }

        .footer-links a:hover {
            color: var(--primary-red);
            transform: translateX(5px);
        }

        .footer-bottom {
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 1px solid var(--border-color);
            text-align: center;
            color: var(--text-light);
            opacity: 0.8;
        }

        .footer-bottom a {
            color: var(--primary-red);
            text-decoration: none;
            font-weight: 600;
        }

        /* Back to Top */
        .back-to-top {
            position: fixed;
            bottom: 40px;
            right: 40px;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary-red), var(--dark-red));
            color: white;
            border-radius: 50%;
            display: none;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
            border: none;
            z-index: 1000;
            box-shadow: 0 5px 20px var(--shadow-glow);
        }

        .back-to-top.show {
            display: flex;
        }

        .back-to-top:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 30px var(--shadow-glow);
        }

        /* Loading */
        .loading {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--dark-bg);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            transition: opacity 0.5s;
        }

        .loading.hidden {
            opacity: 0;
            pointer-events: none;
        }

        .spinner-wrapper {
            text-align: center;
        }

        .spinner {
            width: 80px;
            height: 80px;
            border: 5px solid var(--border-color);
            border-top-color: var(--primary-red);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 1rem;
        }

        .loading-text {
            color: var(--primary-red);
            font-family: 'Rajdhani', sans-serif;
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: 2px;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .hero-content h1 {
                font-size: 2.5rem;
            }

            .hero-stats {
                gap: 2rem;
            }

            .hero-gear {
                font-size: 12rem;
            }

            .section-header h2 {
                font-size: 2.2rem;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .hero-content h1 {
                font-size: 2rem;
            }

            .hero-content p {
                font-size: 1rem;
            }

            .hero-stats {
                flex-direction: column;
                gap: 1.5rem;
            }

            .filter-pills {
                flex-direction: column;
            }

            .filter-pill {
                width: 100%;
            }

            .footer-links {
                flex-direction: column;
                gap: 1rem;
            }
        }
    </style>
</head>

<body>
    <!-- Loading -->
    <div class="loading" id="loading">
        <div class="spinner-wrapper">
            <div class="spinner"></div>
            <div class="loading-text">LOADING...</div>
        </div>
    </div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="/">
                <i class="bi bi-gear-fill"></i> AutoParts Pro
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link active" href="/">HOME</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#produk">PRODUK</a>
                    </li>
                    @if (!Auth::check())
                        <li class="nav-item">
                            <a class="btn btn-nav btn-outline-custom" href="/admin">
                                <i class="bi bi-box-arrow-in-right"></i> LOGIN
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-nav btn-primary-custom" href="/register">
                                <i class="bi bi-person-plus-fill"></i> REGISTER
                            </a>
                        </li>
                    @else
                        <li class="nav-item dropdown">
                            <div class="user-dropdown" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle"></i>
                                <span>{{ Auth::user()->email }}</span>
                                <i class="bi bi-chevron-down"></i>
                            </div>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <h6 class="dropdown-header">
                                        <i class="bi bi-shield-fill-check"></i> {{ Auth::user()->role }}
                                    </h6>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item" href="/admin">
                                        <i class="bi bi-speedometer2"></i> Dashboard
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="post" action="{{ route('logout') }}">
                                        @csrf
                                        <button class="dropdown-item text-danger" type="submit">
                                            <i class="bi bi-box-arrow-right"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 hero-content">
                    <h1>
                        SUKU CADANG <span class="highlight">PREMIUM</span><br>
                        UNTUK KENDARAAN ANDA
                    </h1>
                    <p>
                        Spare Part Motor & Mobil Terlengkap dengan Kualitas Original.<br>
                        Harga Terbaik • Garansi Resmi • Pengiriman Cepat
                    </p>
                    <a href="#produk" class="btn btn-hero">
                        <i class="bi bi-cart-check-fill"></i> BELANJA SEKARANG
                    </a>
                    <div class="hero-stats">
                        <div class="stat-item">
                            <h3>5000+</h3>
                            <p>Produk Tersedia</p>
                        </div>
                        <div class="stat-item">
                            <h3>10K+</h3>
                            <p>Pelanggan Puas</p>
                        </div>
                        <div class="stat-item">
                            <h3>100%</h3>
                            <p>Original Parts</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 hero-image text-center">
                    <i class="bi bi-gear-fill hero-gear"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section class="features">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-patch-check-fill"></i>
                        </div>
                        <h5>ORIGINAL 100%</h5>
                        <p>Suku cadang asli dengan sertifikat keaslian dan garansi resmi dari distributor</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-tags-fill"></i>
                        </div>
                        <h5>HARGA TERBAIK</h5>
                        <p>Penawaran kompetitif dengan sistem pembayaran yang fleksibel dan promo menarik</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-truck"></i>
                        </div>
                        <h5>PENGIRIMAN CEPAT</h5>
                        <p>Layanan pengiriman express ke seluruh Indonesia dengan tracking real-time</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-headset"></i>
                        </div>
                        <h5>KONSULTASI GRATIS</h5>
                        <p>Tim ahli mekanik siap membantu 24/7 untuk konsultasi spare part yang tepat</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section class="products" id="produk">
        <div class="container">
            <div class="section-header">
                <h2><i class="bi bi-tools"></i> KATALOG SUKU CADANG</h2>
                <p>Pilih Spare Part Berkualitas Sesuai Kebutuhan Kendaraan Anda</p>
            </div>

            <!-- Filter Pills -->
            <div class="filter-pills">
                <button class="filter-pill active" data-filter="*">
                    <i class="bi bi-grid-3x3-gap-fill"></i> SEMUA PRODUK
                </button>
                @foreach ($produk as $p)
                    @php
                        $filterClass = strtolower($p->nama);
                    @endphp
                    @if (!isset($displayedFilters[$filterClass]))
                        @php $displayedFilters[$filterClass] = true; @endphp

                    @endif
                @endforeach
            </div>

            <!-- Products Grid -->
            <div class="row g-4" id="productsGrid">
                @foreach ($produk as $p)
                    <div class="col-lg-4 col-md-6 product-item {{ strtolower($p->nama) }}">
                        <div class="product-card">
                            <div class="product-image-wrapper">
                                <span class="product-badge">
                                    @if(strtolower($p->nama) == 'motor')
                                        <i class="bi bi-bicycle"></i> MOTOR
                                    @else
                                        <i class="bi bi-car-front"></i> MOBIL
                                    @endif
                                </span>
                                <img src="storage/{{ $p->image }}" alt="{{ $p->tipe }}">
                                <div class="product-overlay">
                                    <a href="storage/{{ $p->image }}" class="quick-view-btn glightbox" data-gallery="products">
                                        <i class="bi bi-zoom-in"></i> QUICK VIEW
                                    </a>
                                </div>
                            </div>
                            <div class="product-info">
                                <div class="product-category">
                                    <i class="bi bi-tag-fill"></i> {{ $p->jenis }}
                                </div>
                                <h4 class="product-title">{{ strtoupper($p->tipe) }}</h4>
                                <p class="product-description">
                                    Spare part original berkualitas tinggi dengan garansi resmi untuk performa optimal kendaraan Anda.
                                </p>
                                <div class="product-meta">
                                    <div class="product-price">
                                        Rp {{ number_format($p->harga, 0, ',', '.') }}
                                    </div>
                                    <div class="product-stock">
                                        <i class="bi bi-box-seam-fill"></i> {{ $p->stok }} Unit
                                    </div>
                                </div>
                                <div class="product-actions">
                                    <button class="btn-action btn-view" onclick="window.open('storage/{{ $p->image }}', '_blank')">
                                        <i class="bi bi-eye-fill"></i> LIHAT
                                    </button>
                                    @if (Auth::check() && Auth::user()->role == 'Guest')
                                        <button type="button" class="btn-action btn-buy" data-bs-toggle="modal" data-bs-target="#modal{{ $p->id }}">
                                            <i class="bi bi-cart-plus-fill"></i> BELI
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Pembelian Premium -->
                    <div class="modal fade" id="modal{{ $p->id }}" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">
                                        <i class="bi bi-bag-check-fill"></i> FORM PEMBELIAN
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="modal-product-image">
                                        <img src="storage/{{ $p->image }}" alt="{{ $p->tipe }}">
                                    </div>

                                    <h4 class="product-title mb-4">{{ $p->tipe }}</h4>

                                    <div class="info-grid">
                                        <div class="info-item">
                                            <div class="info-label">
                                                <i class="bi bi-tag-fill"></i> Jenis Produk
                                            </div>
                                            <div class="info-value">{{ $p->jenis }}</div>
                                        </div>
                                        <div class="info-item">
                                            <div class="info-label">
                                                <i class="bi bi-box-seam-fill"></i> Stok Tersedia
                                            </div>
                                            <div class="info-value">{{ $p->stok }} Unit</div>
                                        </div>
                                        <div class="info-item">
                                            <div class="info-label">
                                                <i class="bi bi-cash-coin"></i> Harga Satuan
                                            </div>
                                            <div class="info-value price" id="unitPrice{{ $p->id }}">
                                                Rp {{ number_format($p->harga, 0, ',', '.') }}
                                            </div>
                                        </div>
                                        <div class="info-item">
                                            <div class="info-label">
                                                <i class="bi bi-shield-check"></i> Garansi
                                            </div>
                                            <div class="info-value">Original</div>
                                        </div>
                                    </div>

                                    <form action="/pembelian/storeinput" method="post" id="purchaseForm{{ $p->id }}">
                                        @csrf
                                        <input type="hidden" name="kodeproduk" value="{{ $p->id }}">
                                        <input type="hidden" name="harga" value="{{ $p->harga }}">

                                        <div class="form-group-custom">
                                            <label class="form-label-custom">
                                                <i class="bi bi-calculator-fill"></i> JUMLAH PEMBELIAN
                                            </label>
                                            <div class="quantity-controls">
                                                <button type="button" class="qty-btn" onclick="decreaseQty('{{ $p->id }}')">
                                                    <i class="bi bi-dash"></i>
                                                </button>
                                                <input type="number"
                                                       name="banyak"
                                                       id="quantity{{ $p->id }}"
                                                       class="form-control-custom qty-input"
                                                       value="1"
                                                       min="1"
                                                       max="{{ $p->stok }}"
                                                       required
                                                       onchange="calculateTotal('{{ $p->id }}', {{ $p->harga }}, {{ $p->stok }})">
                                                <button type="button" class="qty-btn" onclick="increaseQty('{{ $p->id }}', {{ $p->stok }})">
                                                    <i class="bi bi-plus"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <div class="total-section">
                                            <div class="total-row">
                                                <div class="total-label">Harga Satuan:</div>
                                                <div class="total-value">Rp {{ number_format($p->harga, 0, ',', '.') }}</div>
                                            </div>
                                            <div class="total-row">
                                                <div class="total-label">Jumlah:</div>
                                                <div class="total-value" id="qtyDisplay{{ $p->id }}">1 Unit</div>
                                            </div>
                                            <div class="total-row grand-total">
                                                <div class="total-label">
                                                    <i class="bi bi-cash-stack"></i> TOTAL HARGA:
                                                </div>
                                                <div class="total-value" id="totalPrice{{ $p->id }}">
                                                    Rp {{ number_format($p->harga, 0, ',', '.') }}
                                                </div>
                                            </div>
                                        </div>

                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary-custom" data-bs-dismiss="modal">
                                                <i class="bi bi-x-circle-fill"></i> BATAL
                                            </button>
                                            <button type="submit" class="btn btn-submit">
                                                <i class="bi bi-check-circle-fill"></i> KONFIRMASI PEMBELIAN
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <div class="footer-brand">
                        <i class="bi bi-gear-fill"></i> AutoParts Pro
                    </div>
                    <p class="footer-text">
                        Toko suku cadang otomotif terpercaya dengan produk original dan layanan profesional untuk semua kebutuhan kendaraan Anda.
                    </p>
                </div>
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <h5 class="text-white mb-3">Kontak Kami</h5>
                    <p class="footer-text">
                        <i class="bi bi-geo-alt-fill text-danger"></i> Jakarta, Indonesia<br>
                        <i class="bi bi-telephone-fill text-danger"></i> +62 812-3456-7890<br>
                        <i class="bi bi-envelope-fill text-danger"></i> info@autopartspro.com
                    </p>
                </div>
                <div class="col-lg-4">
                    <h5 class="text-white mb-3">Navigasi</h5>
                    <div class="footer-links">
                        <a href="/"><i class="bi bi-house-fill"></i> Home</a>
                        <a href="#produk"><i class="bi bi-cart-fill"></i> Produk</a>
                        <a href="#"><i class="bi bi-shield-fill-check"></i> Privacy</a>
                        <a href="#"><i class="bi bi-file-earmark-text-fill"></i> Terms</a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026 <strong>AutoParts Pro</strong>. All Rights Reserved | Designed by <a href="https://rpl-tamsis2jakarta.webnode.page/">RPL TAMSIS 2 JAKARTA</a></p>
            </div>
        </div>
    </footer>

    <!-- Back to Top -->
    <button class="back-to-top" id="backToTop">
        <i class="bi bi-arrow-up-circle-fill fs-3"></i>
    </button>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- GLightbox JS -->
    <script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>

    <script>
        // Loading
        window.addEventListener('load', function() {
            setTimeout(() => {
                document.getElementById('loading').classList.add('hidden');
            }, 1000);
        });

        // GLightbox
        const lightbox = GLightbox({
            selector: '.glightbox'
        });

        // Navbar Scroll Effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Filter Products
        const filterButtons = document.querySelectorAll('.filter-pill');
        const productItems = document.querySelectorAll('.product-item');

        filterButtons.forEach(button => {
            button.addEventListener('click', function() {
                const filter = this.getAttribute('data-filter');

                filterButtons.forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');

                productItems.forEach(item => {
                    if (filter === '*' || item.classList.contains(filter.substring(1))) {
                        item.style.display = 'block';
                        setTimeout(() => {
                            item.style.opacity = '1';
                            item.style.transform = 'scale(1)';
                        }, 10);
                    } else {
                        item.style.opacity = '0';
                        item.style.transform = 'scale(0.9)';
                        setTimeout(() => {
                            item.style.display = 'none';
                        }, 300);
                    }
                });
            });
        });

        productItems.forEach(item => {
            item.style.transition = 'all 0.3s ease';
        });

        // Quantity Controls
        function increaseQty(productId, maxStock) {
            const input = document.getElementById('quantity' + productId);
            let value = parseInt(input.value);
            if (value < maxStock) {
                input.value = value + 1;
                const form = document.getElementById('purchaseForm' + productId);
                const price = parseInt(form.querySelector('input[name="harga"]').value);
                calculateTotal(productId, price, maxStock);
            }
        }

        function decreaseQty(productId) {
            const input = document.getElementById('quantity' + productId);
            let value = parseInt(input.value);
            if (value > 1) {
                input.value = value - 1;
                const form = document.getElementById('purchaseForm' + productId);
                const price = parseInt(form.querySelector('input[name="harga"]').value);
                const maxStock = parseInt(input.getAttribute('max'));
                calculateTotal(productId, price, maxStock);
            }
        }

        function calculateTotal(productId, unitPrice, maxStock) {
            const quantityInput = document.getElementById('quantity' + productId);
            let quantity = parseInt(quantityInput.value);

            // Validate quantity
            if (isNaN(quantity) || quantity < 1) {
                quantity = 1;
                quantityInput.value = 1;
            } else if (quantity > maxStock) {
                quantity = maxStock;
                quantityInput.value = maxStock;
                alert(`⚠️ Stok maksimal hanya ${maxStock} unit!`);
            }

            const total = unitPrice * quantity;

            // Update displays
            document.getElementById('qtyDisplay' + productId).textContent = quantity + ' Unit';
            document.getElementById('totalPrice' + productId).textContent =
                'Rp ' + total.toLocaleString('id-ID');
        }

        // Form Validation
        document.querySelectorAll('form[id^="purchaseForm"]').forEach(form => {
            form.addEventListener('submit', function(e) {
                const input = this.querySelector('input[name="banyak"]');
                const value = parseInt(input.value);
                const max = parseInt(input.getAttribute('max'));

                if (value <= 0) {
                    e.preventDefault();
                    alert('⚠️ Jumlah pembelian minimal 1 unit!');
                    return false;
                }

                if (value > max) {
                    e.preventDefault();
                    alert(`⚠️ Stok tersedia hanya ${max} unit!`);
                    return false;
                }

                // Show loading on submit button
                const submitBtn = this.querySelector('.btn-submit');
                submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> MEMPROSES...';
                submitBtn.disabled = true;
            });
        });

        // Initialize total calculations when modals open
        document.querySelectorAll('.modal').forEach(modal => {
            modal.addEventListener('shown.bs.modal', function() {
                const modalId = this.id.replace('modal', '');
                const form = document.getElementById('purchaseForm' + modalId);
                if (form) {
                    const price = parseInt(form.querySelector('input[name="harga"]').value);
                    const input = form.querySelector('input[name="banyak"]');
                    const maxStock = parseInt(input.getAttribute('max'));
                    calculateTotal(modalId, price, maxStock);
                }
            });
        });

        // Back to Top
        const backToTop = document.getElementById('backToTop');

        window.addEventListener('scroll', function() {
            if (window.scrollY > 300) {
                backToTop.classList.add('show');
            } else {
                backToTop.classList.remove('show');
            }
        });

        backToTop.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        // Smooth Scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });

                    // Close mobile menu if open
                    const navbarCollapse = document.querySelector('.navbar-collapse');
                    if (navbarCollapse.classList.contains('show')) {
                        document.querySelector('.navbar-toggler').click();
                    }
                }
            });
        });

        // Close mobile menu on link click
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', function() {
                const navbarCollapse = document.querySelector('.navbar-collapse');
                if (navbarCollapse.classList.contains('show')) {
                    document.querySelector('.navbar-toggler').click();
                }
            });
        });
    </script>
</body>

</html>
