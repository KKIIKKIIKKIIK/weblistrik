<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>KOMIKU - Toko Komik Terbaik</title>
    <meta content="Toko komik terlengkap dengan koleksi manga, comic, dan novel grafis terbaik" name="description">
    <meta content="komik, manga, comic, graphic novel, toko buku" name="keywords">

    <!-- Favicons -->
    <link href="/assets/img/favicon.png" rel="icon">
    <link href="/assets/img/apple-touch-icon.png" rel="apple-touch-icon">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bangers&family=Comic+Neue:wght@300;400;700&family=Permanent+Marker&family=Bungee&display=swap" rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="/assets/vendor/aos/aos.css" rel="stylesheet">
    <link href="/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="/assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
    <link href="/assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
    <link href="/assets/vendor/remixicon/remixicon.css" rel="stylesheet">
    <link href="/assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

    <!-- Template Main CSS File -->
    <link href="/assets/css/style.css" rel="stylesheet">

    <!-- Custom Styles -->
    <style>
        :root {
            --comic-yellow: #FFD700;
            --comic-red: #FF2D55;
            --comic-blue: #00B8D4;
            --comic-purple: #9B59B6;
            --comic-orange: #FF6B35;
            --comic-green: #2ECC71;
            --comic-pink: #FF69B4;
            --dark-panel: #1a1a2e;
            --darker-panel: #0f0f1e;
            --light-text: #FFFFFF;
            --gray-text: #B0B0B0;
            --comic-border: #000000;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Comic Neue', cursive, sans-serif;
            background: var(--darker-panel);
            color: var(--light-text);
            overflow-x: hidden;
            position: relative;
        }

        /* Comic book halftone background */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image:
                radial-gradient(circle, rgba(255, 215, 0, 0.05) 1px, transparent 1px),
                radial-gradient(circle, rgba(255, 45, 85, 0.05) 1px, transparent 1px);
            background-size: 20px 20px, 30px 30px;
            background-position: 0 0, 10px 10px;
            z-index: -1;
            animation: halftone-scroll 20s linear infinite;
        }

        @keyframes halftone-scroll {
            0% { background-position: 0 0, 10px 10px; }
            100% { background-position: 20px 20px, 30px 30px; }
        }

        /* Comic panel grid pattern */
        body::after {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image:
                linear-gradient(90deg, rgba(255, 215, 0, 0.03) 1px, transparent 1px),
                linear-gradient(rgba(255, 215, 0, 0.03) 1px, transparent 1px);
            background-size: 100px 100px;
            z-index: -1;
            pointer-events: none;
        }

        /* Header - Comic Book Style */
        #header {
            background: linear-gradient(135deg, #1a1a2e 0%, #2a2a4e 100%);
            backdrop-filter: blur(10px);
            border-bottom: 4px solid var(--comic-yellow);
            box-shadow:
                0 4px 0 var(--comic-border),
                0 8px 20px rgba(255, 215, 0, 0.3);
            transition: all 0.3s ease;
            position: relative;
        }

        #header::before {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 100%;
            height: 4px;
            background: repeating-linear-gradient(
                90deg,
                var(--comic-red) 0px,
                var(--comic-red) 10px,
                var(--comic-blue) 10px,
                var(--comic-blue) 20px,
                var(--comic-yellow) 20px,
                var(--comic-yellow) 30px
            );
            animation: rainbow-slide 3s linear infinite;
        }

        @keyframes rainbow-slide {
            0% { transform: translateX(0); }
            100% { transform: translateX(30px); }
        }

        #header.header-scrolled {
            box-shadow:
                0 4px 0 var(--comic-border),
                0 12px 30px rgba(255, 215, 0, 0.4),
                0 0 40px rgba(255, 45, 85, 0.2);
        }

        .logo h1 {
            font-family: 'Bangers', cursive;
            font-size: 2.5rem;
            letter-spacing: 3px;
            margin: 0;
            color: var(--comic-yellow);
            text-shadow:
                3px 3px 0 var(--comic-red),
                6px 6px 0 var(--comic-border),
                0 0 20px rgba(255, 215, 0, 0.5);
            transform: rotate(-2deg);
            transition: all 0.3s ease;
        }

        .logo h1 a {
            text-decoration: none;
            color: var(--comic-yellow);
            display: inline-block;
        }

        .logo h1:hover {
            transform: rotate(2deg) scale(1.05);
            text-shadow:
                3px 3px 0 var(--comic-blue),
                6px 6px 0 var(--comic-border),
                0 0 30px rgba(0, 184, 212, 0.8);
        }

        /* Navigation - Comic Style */
        .navbar ul {
            display: flex;
            gap: 1.5rem;
            align-items: center;
        }

        .navbar ul li {
            list-style: none;
        }

        .navbar ul li a {
            color: var(--light-text);
            font-weight: 700;
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
            padding: 0.5rem 1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.95rem;
        }

        .navbar ul li a::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 3px;
            background: var(--comic-yellow);
            transform: translateX(-50%);
            transition: width 0.3s ease;
        }

        .navbar ul li a::after {
            content: '';
            position: absolute;
            bottom: -3px;
            left: 50%;
            width: 0;
            height: 3px;
            background: var(--comic-red);
            transform: translateX(-50%);
            transition: width 0.3s ease 0.1s;
        }

        .navbar ul li a:hover,
        .navbar ul li a.active {
            color: var(--comic-yellow);
            transform: translateY(-2px);
        }

        .navbar ul li a:hover::before,
        .navbar ul li a.active::before {
            width: 100%;
        }

        .navbar ul li a:hover::after,
        .navbar ul li a.active::after {
            width: 100%;
        }

        /* Comic Book Buttons */
        .getstarted {
            background: linear-gradient(135deg, var(--comic-red) 0%, var(--comic-pink) 100%);
            color: white !important;
            padding: 0.7rem 2rem;
            border-radius: 0;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            position: relative;
            border: 3px solid var(--comic-border);
            box-shadow:
                4px 4px 0 var(--comic-border),
                0 0 20px rgba(255, 45, 85, 0.3);
            clip-path: polygon(5% 0%, 100% 0%, 95% 100%, 0% 100%);
        }

        .getstarted::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, transparent 0%, rgba(255, 255, 255, 0.2) 50%, transparent 100%);
            transform: translateX(-100%);
            transition: transform 0.6s ease;
        }

        .getstarted:hover {
            transform: translate(-2px, -2px);
            box-shadow:
                6px 6px 0 var(--comic-border),
                0 0 30px rgba(255, 45, 85, 0.5);
        }

        .getstarted:hover::before {
            transform: translateX(100%);
        }

        .getstarted::after {
            display: none;
        }

        /* Hero Section - Comic Panel Style */
        #hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 140px 0 60px;
            position: relative;
            overflow: hidden;
        }

        /* Action lines background */
        #hero::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 200%;
            height: 200%;
            background-image: repeating-linear-gradient(
                0deg,
                transparent,
                transparent 2px,
                rgba(255, 215, 0, 0.03) 2px,
                rgba(255, 215, 0, 0.03) 4px
            );
            transform: translate(-50%, -50%) rotate(15deg);
            animation: action-lines 15s linear infinite;
            pointer-events: none;
        }

        @keyframes action-lines {
            0% { transform: translate(-50%, -50%) rotate(15deg) scale(1); }
            50% { transform: translate(-50%, -50%) rotate(15deg) scale(1.1); }
            100% { transform: translate(-50%, -50%) rotate(15deg) scale(1); }
        }

        #hero h1 {
            font-family: 'Bangers', cursive;
            font-size: clamp(3.5rem, 8vw, 7rem);
            line-height: 0.95;
            margin-bottom: 2rem;
            color: var(--comic-yellow);
            letter-spacing: 4px;
            text-transform: uppercase;
            animation: bounce-in 0.8s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            position: relative;
            text-shadow:
                4px 4px 0 var(--comic-red),
                8px 8px 0 var(--comic-border),
                0 0 40px rgba(255, 215, 0, 0.5);
        }

        @keyframes bounce-in {
            0% {
                opacity: 0;
                transform: scale(0.3) rotate(-10deg);
            }
            50% {
                transform: scale(1.05) rotate(2deg);
            }
            70% {
                transform: scale(0.95) rotate(-1deg);
            }
            100% {
                opacity: 1;
                transform: scale(1) rotate(0deg);
            }
        }

        #hero h1 span {
            color: var(--light-text);
            display: block;
            text-shadow:
                4px 4px 0 var(--comic-blue),
                8px 8px 0 var(--comic-border),
                0 0 40px rgba(0, 184, 212, 0.5);
            animation: bounce-in 0.8s cubic-bezier(0.68, -0.55, 0.265, 1.55) 0.2s backwards;
        }

        #hero h2 {
            font-family: 'Comic Neue', cursive;
            font-size: clamp(1.2rem, 2.5vw, 1.6rem);
            color: var(--gray-text);
            font-weight: 400;
            margin-bottom: 3rem;
            max-width: 600px;
            line-height: 1.8;
            animation: slide-up 0.8s ease 0.4s backwards;
            position: relative;
            padding: 1.5rem;
            background: rgba(255, 255, 255, 0.03);
            border-left: 5px solid var(--comic-yellow);
            box-shadow: 5px 5px 0 rgba(0, 0, 0, 0.2);
        }

        @keyframes slide-up {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Speech Bubble Button */
        .btn-get-started {
            display: inline-flex;
            align-items: center;
            gap: 1rem;
            background: linear-gradient(135deg, var(--comic-yellow) 0%, var(--comic-orange) 100%);
            color: var(--comic-border);
            padding: 1.3rem 3.5rem;
            border-radius: 0;
            font-family: 'Bangers', cursive;
            font-size: 1.5rem;
            font-weight: 400;
            text-decoration: none;
            text-transform: uppercase;
            letter-spacing: 2px;
            transition: all 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            position: relative;
            border: 4px solid var(--comic-border);
            box-shadow:
                6px 6px 0 var(--comic-border),
                0 0 30px rgba(255, 215, 0, 0.4);
            animation: slide-up 0.8s ease 0.6s backwards;
            clip-path: polygon(0% 0%, 95% 0%, 100% 50%, 95% 100%, 5% 100%, 0% 50%);
        }

        .btn-get-started::before {
            content: '★';
            position: absolute;
            left: -30px;
            font-size: 2rem;
            color: var(--comic-yellow);
            animation: star-spin 3s linear infinite;
        }

        .btn-get-started::after {
            content: '★';
            position: absolute;
            right: -30px;
            font-size: 2rem;
            color: var(--comic-yellow);
            animation: star-spin 3s linear infinite reverse;
        }

        @keyframes star-spin {
            0%, 100% {
                transform: rotate(0deg) scale(1);
                opacity: 1;
            }
            50% {
                transform: rotate(180deg) scale(1.3);
                opacity: 0.7;
            }
        }

        .btn-get-started:hover {
            transform: translate(-3px, -3px) scale(1.05);
            box-shadow:
                9px 9px 0 var(--comic-border),
                0 0 50px rgba(255, 215, 0, 0.6);
            background: linear-gradient(135deg, var(--comic-orange) 0%, var(--comic-yellow) 100%);
        }

        /* Comic Book Hero Image */
        .hero-img {
            position: relative;
            animation: float-hero 6s ease-in-out infinite;
        }

        @keyframes float-hero {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(2deg); }
        }

        .hero-img::before {
            content: '';
            position: absolute;
            top: -30px;
            left: -30px;
            right: 30px;
            bottom: 30px;
            background: var(--comic-yellow);
            opacity: 0.2;
            border: 5px solid var(--comic-border);
            z-index: -1;
            clip-path: polygon(10% 0%, 100% 5%, 95% 100%, 0% 90%);
        }

        .hero-img::after {
            content: '';
            position: absolute;
            top: -20px;
            left: -20px;
            right: 20px;
            bottom: 20px;
            background: var(--comic-red);
            opacity: 0.15;
            border: 5px solid var(--comic-border);
            z-index: -2;
            clip-path: polygon(5% 5%, 95% 0%, 100% 95%, 5% 100%);
        }

        /* Comic POW/BOOM Effects */
        .comic-splash {
            position: absolute;
            font-family: 'Bungee', cursive;
            font-size: 5rem;
            color: var(--comic-yellow);
            text-shadow:
                -4px -4px 0 var(--comic-border),
                4px -4px 0 var(--comic-border),
                -4px 4px 0 var(--comic-border),
                4px 4px 0 var(--comic-border),
                0 0 30px rgba(255, 215, 0, 0.8);
            transform: rotate(-15deg);
            animation: explosion 2s ease-in-out infinite;
            z-index: 10;
            top: -50px;
            right: -50px;
        }

        @keyframes explosion {
            0%, 100% {
                transform: rotate(-15deg) scale(1);
                filter: hue-rotate(0deg);
            }
            50% {
                transform: rotate(-15deg) scale(1.15);
                filter: hue-rotate(30deg);
            }
        }

        /* Section Title - Comic Style */
        .section-title {
            margin-bottom: 4rem;
            text-align: center;
            position: relative;
            padding: 2rem 0;
        }

        .section-title::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 150px;
            height: 6px;
            background: repeating-linear-gradient(
                90deg,
                var(--comic-yellow) 0px,
                var(--comic-yellow) 10px,
                var(--comic-red) 10px,
                var(--comic-red) 20px,
                var(--comic-blue) 20px,
                var(--comic-blue) 30px
            );
            border-radius: 3px;
        }

        .section-title h2 {
            font-family: 'Bangers', cursive;
            font-size: clamp(3rem, 6vw, 5rem);
            color: var(--comic-yellow);
            margin-bottom: 1.5rem;
            letter-spacing: 4px;
            text-transform: uppercase;
            position: relative;
            display: inline-block;
            text-shadow:
                4px 4px 0 var(--comic-red),
                8px 8px 0 var(--comic-border),
                0 0 30px rgba(255, 215, 0, 0.4);
        }

        .section-title h2 span {
            color: var(--light-text);
            position: relative;
            text-shadow:
                4px 4px 0 var(--comic-blue),
                8px 8px 0 var(--comic-border),
                0 0 30px rgba(0, 184, 212, 0.4);
        }

        .section-title p {
            font-size: 1.3rem;
            color: var(--gray-text);
            max-width: 700px;
            margin: 0 auto;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Filter Counter Badge */
        .filter-count {
            display: inline-block;
            background: var(--comic-red);
            color: white;
            font-size: 0.8rem;
            padding: 0.3rem 0.8rem;
            border-radius: 50%;
            margin-left: 0.7rem;
            font-weight: 700;
            border: 2px solid var(--comic-border);
            box-shadow: 2px 2px 0 var(--comic-border);
        }

        /* Portfolio Filter - Comic Panel Tabs */
        #portfolio-flters {
            display: flex;
            flex-wrap: wrap;
            gap: 1.2rem;
            justify-content: center;
            margin-bottom: 3rem;
            padding: 0;
            list-style: none;
        }

        #portfolio-flters li {
            padding: 1rem 2.5rem;
            background: var(--dark-panel);
            border: 4px solid var(--comic-border);
            border-radius: 0;
            color: var(--light-text);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            position: relative;
            box-shadow: 4px 4px 0 var(--comic-border);
            clip-path: polygon(8% 0%, 100% 0%, 92% 100%, 0% 100%);
        }

        #portfolio-flters li::before {
            content: '';
            position: absolute;
            top: -4px;
            left: -4px;
            right: -4px;
            bottom: -4px;
            background: linear-gradient(135deg, var(--comic-yellow), var(--comic-red), var(--comic-blue));
            z-index: -1;
            opacity: 0;
            transition: opacity 0.3s ease;
            clip-path: polygon(8% 0%, 100% 0%, 92% 100%, 0% 100%);
        }

        #portfolio-flters li:hover {
            transform: translate(-2px, -2px);
            box-shadow: 6px 6px 0 var(--comic-border);
        }

        #portfolio-flters li:hover::before {
            opacity: 1;
        }

        #portfolio-flters li.filter-active {
            background: linear-gradient(135deg, var(--comic-yellow) 0%, var(--comic-orange) 100%);
            color: var(--comic-border);
            transform: translate(-2px, -2px);
            box-shadow: 6px 6px 0 var(--comic-border);
        }

        /* Portfolio Items - Comic Panels */
        .portfolio-item {
            margin-bottom: 2.5rem;
            animation: panel-appear 0.6s ease backwards;
        }

        @keyframes panel-appear {
            from {
                opacity: 0;
                transform: scale(0.8) rotate(-5deg);
            }
            to {
                opacity: 1;
                transform: scale(1) rotate(0deg);
            }
        }

        .portfolio-wrap {
            background: var(--dark-panel);
            border-radius: 0;
            overflow: hidden;
            position: relative;
            border: 5px solid var(--comic-border);
            transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            height: 100%;
            box-shadow:
                8px 8px 0 var(--comic-border),
                0 0 30px rgba(0, 0, 0, 0.3);
            clip-path: polygon(0% 5%, 5% 0%, 100% 0%, 100% 95%, 95% 100%, 0% 100%);
        }

        .portfolio-wrap::before {
            content: '';
            position: absolute;
            top: 10px;
            left: 10px;
            right: 10px;
            bottom: 10px;
            border: 2px dashed rgba(255, 215, 0, 0.3);
            opacity: 0;
            transition: opacity 0.4s ease;
            pointer-events: none;
            z-index: 2;
        }

        .portfolio-wrap:hover {
            transform: translate(-4px, -4px) rotate(-1deg);
            box-shadow:
                12px 12px 0 var(--comic-border),
                0 0 50px rgba(255, 215, 0, 0.4);
        }

        .portfolio-wrap:hover::before {
            opacity: 1;
        }

        .portfolio-wrap img {
            width: 100%;
            height: 380px;
            object-fit: cover;
            transition: all 0.5s ease;
            filter: brightness(0.85) contrast(1.1);
        }

        .portfolio-wrap:hover img {
            transform: scale(1.1);
            filter: brightness(1) contrast(1.2);
        }

        .portfolio-info {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top,
                rgba(26, 26, 46, 0.98) 0%,
                rgba(26, 26, 46, 0.95) 60%,
                rgba(26, 26, 46, 0.85) 80%,
                transparent 100%);
            padding: 3rem 1.8rem 1.8rem;
            transform: translateY(15px);
            transition: all 0.4s ease;
        }

        .portfolio-wrap:hover .portfolio-info {
            transform: translateY(0);
            background: linear-gradient(to top,
                rgba(26, 26, 46, 1) 0%,
                rgba(26, 26, 46, 0.98) 70%,
                rgba(26, 26, 46, 0.9) 85%,
                transparent 100%);
        }

        .portfolio-info h4 {
            font-family: 'Permanent Marker', cursive;
            font-size: 2.2rem;
            color: var(--comic-yellow);
            margin-bottom: 0.5rem;
            letter-spacing: 1px;
            text-shadow:
                2px 2px 0 var(--comic-border),
                0 0 20px rgba(255, 215, 0, 0.5);
            line-height: 1.2;
        }

        .portfolio-info p {
            color: var(--gray-text);
            font-size: 1.1rem;
            margin-bottom: 1.5rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .portfolio-links {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            opacity: 0;
            transform: translateY(15px);
            transition: all 0.3s ease 0.1s;
        }

        .portfolio-wrap:hover .portfolio-links {
            opacity: 1;
            transform: translateY(0);
        }

        .portfolio-links a,
        .portfolio-links button {
            padding: 0.8rem 1.8rem;
            border-radius: 0;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.95rem;
            border: 3px solid var(--comic-border);
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.7rem;
            letter-spacing: 1px;
            box-shadow: 3px 3px 0 var(--comic-border);
            clip-path: polygon(5% 0%, 100% 0%, 95% 100%, 0% 100%);
        }

        .portfolio-links a {
            background: var(--light-text);
            color: var(--comic-border);
        }

        .portfolio-links button {
            background: linear-gradient(135deg, var(--comic-red) 0%, var(--comic-pink) 100%);
            color: white;
        }

        .portfolio-links a:hover {
            background: var(--comic-yellow);
            transform: translate(-2px, -2px);
            box-shadow: 5px 5px 0 var(--comic-border);
        }

        .portfolio-links button:hover {
            background: linear-gradient(135deg, var(--comic-pink) 0%, var(--comic-red) 100%);
            transform: translate(-2px, -2px);
            box-shadow: 5px 5px 0 var(--comic-border);
        }

        /* Search Box - Comic Style */
        .search-wrapper {
            max-width: 600px;
            margin: 0 auto 3rem;
            position: relative;
        }

        .search-box {
            width: 100%;
            padding: 1.2rem 4rem 1.2rem 1.8rem;
            background: var(--dark-panel);
            border: 4px solid var(--comic-border);
            border-radius: 0;
            color: var(--light-text);
            font-size: 1.1rem;
            font-weight: 700;
            transition: all 0.3s ease;
            box-shadow: 4px 4px 0 var(--comic-border);
            clip-path: polygon(3% 0%, 100% 0%, 97% 100%, 0% 100%);
        }

        .search-box:focus {
            outline: none;
            transform: translate(-2px, -2px);
            box-shadow: 6px 6px 0 var(--comic-border);
            border-color: var(--comic-yellow);
        }

        .search-box::placeholder {
            color: var(--gray-text);
            font-weight: 400;
        }

        .search-icon {
            position: absolute;
            right: 2rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--comic-yellow);
            font-size: 1.5rem;
        }

        /* Modal - Comic Panel */
        .modal-content {
            background: var(--dark-panel);
            border-radius: 0;
            border: 5px solid var(--comic-border);
            overflow: hidden;
            box-shadow:
                10px 10px 0 var(--comic-border),
                0 0 50px rgba(0, 0, 0, 0.5);
            clip-path: polygon(0% 3%, 3% 0%, 100% 0%, 100% 97%, 97% 100%, 0% 100%);
        }

        .modal-header {
            background: linear-gradient(135deg, var(--comic-yellow) 0%, var(--comic-orange) 100%);
            border: none;
            padding: 2rem 2.5rem;
            position: relative;
            border-bottom: 5px solid var(--comic-border);
        }

        .modal-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: repeating-linear-gradient(
                45deg,
                transparent,
                transparent 10px,
                rgba(0, 0, 0, 0.05) 10px,
                rgba(0, 0, 0, 0.05) 20px
            );
            pointer-events: none;
        }

        .modal-title {
            font-family: 'Bangers', cursive;
            font-size: 2.5rem;
            color: var(--comic-border);
            letter-spacing: 2px;
            text-transform: uppercase;
            text-shadow:
                2px 2px 0 rgba(255, 255, 255, 0.5),
                4px 4px 0 rgba(0, 0, 0, 0.2);
            position: relative;
            z-index: 1;
        }

        .btn-close {
            filter: brightness(0);
            opacity: 1;
            transition: all 0.3s ease;
            width: 40px;
            height: 40px;
            background: var(--comic-red);
            border: 3px solid var(--comic-border);
            border-radius: 50%;
            box-shadow: 2px 2px 0 var(--comic-border);
            position: relative;
            z-index: 1;
        }

        .btn-close:hover {
            transform: rotate(90deg) scale(1.1);
            background: var(--comic-border);
            box-shadow: 3px 3px 0 var(--comic-red);
        }

        .card {
            background: transparent;
            border: none;
        }

        .card-img-top {
            height: 320px;
            object-fit: cover;
            border-radius: 0;
            border: 3px solid var(--comic-border);
        }

        .card-body {
            padding: 2.5rem;
            background: rgba(15, 15, 30, 0.7);
        }

        .card-title {
            font-family: 'Permanent Marker', cursive;
            font-size: 2.3rem;
            color: var(--comic-yellow);
            margin-bottom: 2rem;
            letter-spacing: 1px;
            text-shadow: 2px 2px 0 var(--comic-border);
        }

        .card-text {
            font-size: 1.1rem;
            color: var(--gray-text);
            margin-bottom: 1.2rem;
            padding: 1rem 0;
            border-bottom: 2px dashed rgba(255, 215, 0, 0.2);
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 600;
        }

        .card-text strong {
            color: var(--light-text);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .card-text:last-of-type {
            border-bottom: none;
        }

        .form-label {
            color: var(--light-text);
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 0.8rem;
            display: block;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.05);
            border: 3px solid var(--comic-border);
            border-radius: 0;
            color: var(--light-text);
            padding: 1.2rem 1.5rem;
            font-size: 1.1rem;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 3px 3px 0 var(--comic-border);
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: var(--comic-yellow);
            transform: translate(-2px, -2px);
            box-shadow: 5px 5px 0 var(--comic-border);
            outline: none;
            color: var(--light-text);
        }

        .modal-footer {
            border: none;
            padding: 1.5rem 2.5rem 2.5rem;
            gap: 1.5rem;
        }

        .btn-secondary {
            background: var(--light-text);
            border: 3px solid var(--comic-border);
            color: var(--comic-border);
            padding: 1rem 2.5rem;
            border-radius: 0;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            box-shadow: 4px 4px 0 var(--comic-border);
            clip-path: polygon(5% 0%, 100% 0%, 95% 100%, 0% 100%);
        }

        .btn-secondary:hover {
            background: var(--gray-text);
            color: var(--comic-border);
            transform: translate(-2px, -2px);
            box-shadow: 6px 6px 0 var(--comic-border);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--comic-red) 0%, var(--comic-pink) 100%);
            border: 3px solid var(--comic-border);
            color: white;
            padding: 1rem 2.5rem;
            border-radius: 0;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            box-shadow: 4px 4px 0 var(--comic-border);
            clip-path: polygon(0% 0%, 95% 0%, 100% 50%, 95% 100%, 0% 100%);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--comic-pink) 0%, var(--comic-red) 100%);
            transform: translate(-2px, -2px);
            box-shadow: 6px 6px 0 var(--comic-border);
        }

        /* Footer - Comic Style */
        #footer {
            background: var(--dark-panel);
            border-top: 5px solid var(--comic-yellow);
            padding: 3rem 0;
            margin-top: 5rem;
            position: relative;
        }

        #footer::before {
            content: '';
            position: absolute;
            top: -5px;
            left: 0;
            width: 100%;
            height: 5px;
            background: repeating-linear-gradient(
                90deg,
                var(--comic-red) 0px,
                var(--comic-red) 20px,
                var(--comic-blue) 20px,
                var(--comic-blue) 40px
            );
        }

        #footer a {
            color: var(--gray-text);
            text-decoration: none;
            transition: all 0.3s ease;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        #footer a:hover {
            color: var(--comic-yellow);
            text-shadow: 0 0 10px rgba(255, 215, 0, 0.5);
        }

        .copyright {
            font-weight: 600;
        }

        .copyright strong {
            color: var(--comic-yellow);
            font-family: 'Bangers', cursive;
            font-size: 1.3rem;
            letter-spacing: 2px;
            text-shadow: 2px 2px 0 var(--comic-border);
        }

        .footer-links {
            display: flex;
            gap: 2.5rem;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        /* Back to Top - POW Style */
        .back-to-top {
            position: fixed;
            bottom: 2.5rem;
            right: 2.5rem;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--comic-yellow) 0%, var(--comic-orange) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--comic-border);
            transition: all 0.3s ease;
            text-decoration: none;
            opacity: 0;
            visibility: hidden;
            border: 4px solid var(--comic-border);
            box-shadow:
                4px 4px 0 var(--comic-border),
                0 0 30px rgba(255, 215, 0, 0.5);
        }

        .back-to-top.active {
            opacity: 1;
            visibility: visible;
        }

        .back-to-top:hover {
            transform: translateY(-5px) rotate(10deg) scale(1.1);
            box-shadow:
                6px 6px 0 var(--comic-border),
                0 0 50px rgba(255, 215, 0, 0.7);
        }

        .back-to-top i {
            font-size: 2rem;
            font-weight: 900;
            animation: bounce-arrow 2s infinite;
        }

        @keyframes bounce-arrow {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }

        /* Staggered animations */
        .portfolio-item:nth-child(1) { animation-delay: 0.1s; }
        .portfolio-item:nth-child(2) { animation-delay: 0.2s; }
        .portfolio-item:nth-child(3) { animation-delay: 0.3s; }
        .portfolio-item:nth-child(4) { animation-delay: 0.4s; }
        .portfolio-item:nth-child(5) { animation-delay: 0.5s; }
        .portfolio-item:nth-child(6) { animation-delay: 0.6s; }

        /* Empty State - Comic Style */
        .no-results {
            text-align: center;
            padding: 5rem 2rem;
            color: var(--gray-text);
        }

        .no-results i {
            font-size: 5rem;
            color: var(--comic-yellow);
            margin-bottom: 1.5rem;
            display: block;
            text-shadow: 3px 3px 0 var(--comic-border);
            animation: search-wobble 2s ease-in-out infinite;
        }

        @keyframes search-wobble {
            0%, 100% { transform: rotate(0deg); }
            25% { transform: rotate(-10deg); }
            75% { transform: rotate(10deg); }
        }

        .no-results h3 {
            font-family: 'Bangers', cursive;
            font-size: 3rem;
            color: var(--comic-yellow);
            margin-bottom: 1rem;
            text-shadow: 3px 3px 0 var(--comic-border);
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .no-results p {
            font-size: 1.2rem;
            font-weight: 600;
        }

        /* Dropdown - Comic Style */
        .dropdown-menu {
            background: var(--dark-panel);
            border: 4px solid var(--comic-border);
            border-radius: 0;
            padding: 0.8rem;
            box-shadow: 6px 6px 0 var(--comic-border);
            clip-path: polygon(5% 0%, 100% 0%, 95% 100%, 0% 100%);
        }

        .dropdown-menu li a {
            color: var(--light-text);
            padding: 0.8rem 1.2rem;
            border-radius: 0;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .dropdown-menu li a:hover {
            background: var(--comic-yellow);
            color: var(--comic-border);
        }

        .bg-info {
            background: var(--comic-red) !important;
            color: white !important;
            border: 2px solid var(--comic-border);
            box-shadow: 2px 2px 0 var(--comic-border);
        }

        .btn-outline-success {
            background: transparent;
            border: 3px solid var(--comic-red);
            color: var(--comic-red);
            border-radius: 0;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            box-shadow: 3px 3px 0 var(--comic-border);
            clip-path: polygon(5% 0%, 100% 0%, 95% 100%, 0% 100%);
        }

        .btn-outline-success:hover {
            background: linear-gradient(135deg, var(--comic-red) 0%, var(--comic-pink) 100%);
            border-color: var(--comic-border);
            color: white;
            transform: translate(-2px, -2px);
            box-shadow: 5px 5px 0 var(--comic-border);
        }

        /* Responsive */
        @media (max-width: 992px) {
            .navbar ul {
                flex-direction: column;
                gap: 1rem;
            }

            .footer-links {
                justify-content: center;
                margin-top: 1.5rem;
            }

            .comic-splash {
                font-size: 3rem;
                top: -30px;
                right: -30px;
            }
        }

        @media (max-width: 768px) {
            #hero {
                padding: 120px 0 50px;
            }

            .hero-img {
                margin-top: 3rem;
            }

            .btn-get-started {
                padding: 1rem 2.5rem;
                font-size: 1.2rem;
            }

            .portfolio-wrap img {
                height: 280px;
            }

            .section-title h2 {
                font-size: 2.5rem;
            }

            #portfolio-flters li {
                padding: 0.8rem 1.5rem;
                font-size: 0.9rem;
            }
        }

        /* Smooth scrolling */
        html {
            scroll-behavior: smooth;
        }

        /* Custom Scrollbar - Comic Style */
        ::-webkit-scrollbar {
            width: 12px;
        }

        ::-webkit-scrollbar-track {
            background: var(--darker-panel);
            border-left: 3px solid var(--comic-border);
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, var(--comic-yellow), var(--comic-red));
            border: 2px solid var(--comic-border);
            border-radius: 0;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(180deg, var(--comic-red), var(--comic-yellow));
        }

        /* Comic book reading direction arrow */
        @keyframes reading-arrow {
            0%, 100% {
                transform: translateX(0) rotate(45deg);
                opacity: 0.5;
            }
            50% {
                transform: translateX(10px) rotate(45deg);
                opacity: 1;
            }
        }
    </style>
</head>

<body>
    <!--======= Header =======-->
    <header id="header" class="fixed-top d-flex align-items-center">
        <div class="container d-flex align-items-center justify-content-between">
            <div class="logo">
                <h1><a href="/">KOMIKU</a></h1>
            </div>
            <nav id="navbar" class="navbar">
                <ul>
                    <li><a class="nav-link scrollto active" href="/">Home</a></li>
                    <li><a class="nav-link scrollto" href="#produk">Koleksi</a></li>
                    @if (!Auth::check())
                        <li><a class="getstarted scrollto" href="/admin">Login</a></li>
                    @else
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                <b>{{ Auth::user()->email }}</b>
                            </a>
                            <ul class="dropdown-menu">
                                <li class="p-2 bg-info text-bold">Level: {{ Auth::user()->role }}</li>
                                <li class="p-2 text-bold"><a href="/admin">Dashboard</a></li>
                                <li><hr class="dropdown-divider" style="border-color: var(--comic-border);"></li>
                                <li class="p-2">
                                    <form method="post" action="{{ route('logout') }}">
                                        @csrf
                                        <button class="btn btn-outline-success w-100" type="submit">Log Out</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endif
                    @if (!Auth::check())
                        <li><a class="getstarted scrollto" href="/register">Register</a></li>
                    @endif
                </ul>
                <i class="bi bi-list mobile-nav-toggle"></i>
            </nav>
        </div>
    </header><!-- End Header -->

    <!-- ======= Hero Section ======= -->
    <section id="hero" class="d-flex align-items-center">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 pt-5 pt-lg-0 order-2 order-lg-1">
                    <h1 data-aos="fade-up">
                        Temukan Komik <span>Favorit Kamu</span>
                    </h1>
                    <h2 data-aos="fade-up" data-aos-delay="200">
                        Koleksi lengkap manga, comic, dan novel grafis dari seluruh dunia. Siap menemani petualanganmu!
                    </h2>
                    <div data-aos="fade-up" data-aos-delay="400">
                        <a href="#produk" class="btn-get-started scrollto">Lihat Koleksi</a>
                    </div>
                </div>
                <div class="col-lg-6 order-1 order-lg-2 hero-img" data-aos="fade-left" data-aos-delay="300">
                    <div class="comic-splash">POW!</div>
                    <svg width="100%" height="100%" viewBox="0 0 500 500" xmlns="http://www.w3.org/2000/svg">
                        <!-- Comic panel background -->
                        <defs>
                            <pattern id="dots" x="0" y="0" width="20" height="20" patternUnits="userSpaceOnUse">
                                <circle cx="10" cy="10" r="2" fill="rgba(255,215,0,0.3)"/>
                            </pattern>
                            <filter id="shadow">
                                <feDropShadow dx="6" dy="6" stdDeviation="3" flood-color="#000"/>
                            </filter>
                        </defs>

                        <!-- Main comic stack with borders -->
                        <g filter="url(#shadow)">
                            <!-- Back panel -->
                            <rect x="200" y="120" width="180" height="260" fill="#2a2a4e" stroke="#000" stroke-width="5"/>
                            <rect x="205" y="125" width="170" height="250" fill="url(#dots)"/>
                            <text x="240" y="170" font-family="Bangers" font-size="28" fill="#FFD700"
                                  text-anchor="middle" transform="rotate(-5 240 170)">BOOM!</text>

                            <!-- Middle panel -->
                            <rect x="150" y="100" width="180" height="260" fill="#1a1a2e" stroke="#000" stroke-width="5"/>
                            <rect x="155" y="105" width="170" height="250" fill="url(#dots)"/>
                            <line x1="155" y1="205" x2="325" y2="205" stroke="#FFD700" stroke-width="3"/>
                            <text x="240" y="190" font-family="Permanent Marker" font-size="24" fill="#FF2D55">MANGA</text>
                            <text x="240" y="240" font-family="Comic Neue" font-size="18" fill="#00B8D4">Action!</text>

                            <!-- Front panel -->
                            <rect x="100" y="140" width="180" height="260" fill="#0f0f1e" stroke="#000" stroke-width="5"/>
                            <rect x="105" y="145" width="170" height="250" fill="url(#dots)"/>
                            <circle cx="190" cy="200" r="40" fill="none" stroke="#FF2D55" stroke-width="4"/>
                            <text x="190" y="210" font-family="Bungee" font-size="32" fill="#FFD700"
                                  text-anchor="middle">★</text>
                            <text x="190" y="300" font-family="Permanent Marker" font-size="20" fill="#9B59B6"
                                  text-anchor="middle">COMIC</text>
                        </g>

                        <!-- Action lines -->
                        <line x1="50" y1="80" x2="90" y2="60" stroke="#FFD700" stroke-width="3"/>
                        <line x1="50" y1="100" x2="90" y2="90" stroke="#FF2D55" stroke-width="2"/>
                        <line x1="400" y1="150" x2="450" y2="130" stroke="#00B8D4" stroke-width="3"/>
                        <line x1="400" y1="170" x2="450" y2="160" stroke="#FFD700" stroke-width="2"/>

                        <!-- Decorative stars and elements -->
                        <text x="80" y="180" font-family="Bungee" font-size="40" fill="#FFD700">★</text>
                        <text x="400" y="350" font-family="Bungee" font-size="35" fill="#FF2D55">★</text>
                        <text x="350" y="100" font-family="Bangers" font-size="28" fill="#00B8D4"
                              transform="rotate(15 350 100)">ZAP!</text>
                    </svg>
                </div>
            </div>
        </div>
    </section><!-- End Hero -->

    <main id="main">
        <!-- ======= Portfolio Section ======= -->
        <section id="produk" class="portfolio py-5">
            <div class="container">
                <div class="section-title" data-aos="fade-up">
                    <h2>Koleksi <span>Komik Kami</span></h2>
                    <p>Temukan komik sesuai genre favorit kamu</p>
                </div>

                <!-- Search Box -->
                <div class="search-wrapper" data-aos="fade-up" data-aos-delay="100">
                    <input type="text" class="search-box" id="searchInput" placeholder="Cari komik...">
                    <i class="bi bi-search search-icon"></i>
                </div>

                <div class="row" data-aos="fade-up" data-aos-delay="200">
                    <div class="col-lg-12 d-flex justify-content-center">
                        <ul id="portfolio-flters">
                            <li data-filter="*" class="filter-active">Semua</li>
                            @foreach ($produk as $p)
                                <li data-filter=".{{ $p->nama }}">{{ $p->nama }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <div class="row portfolio-container" data-aos="fade-up" data-aos-delay="400">
                    @foreach ($produk as $p)
                        <div class="col-lg-4 col-md-6 portfolio-item {{ $p->nama }}">
                            <div class="portfolio-wrap">
                                <img src="storage/{{ $p->image }}" class="img-fluid" alt="{{ $p->nama }}">
                                <div class="portfolio-info">
                                    <h4>{{ $p->nama }}</h4>
                                    <p>{{ $p->tipe }}</p>
                                    <div class="portfolio-links">
                                        <a href="storage/{{ $p->image }}" data-gallery="portfolioGallery"
                                            class="portfolio-lightbox" title="{{ $p->nama . ' ' . $p->tipe }}">
                                            <i class="bx bx-search"></i> Lihat
                                        </a>
                                        @if (Auth::check() && Auth::user()->role == 'Guest')
                                            <button type="button" data-bs-toggle="modal"
                                                data-bs-target="#ModalTambahpembelian{{ $p->kode }}">
                                                <i class="bx bx-cart"></i> Beli
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Form Pembelian -->
                        <div class="modal fade" id="ModalTambahpembelian{{ $p->kode }}" tabindex="-1"
                            aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h1 class="modal-title" id="exampleModalLabel">Beli Komik</h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>

                                    <div class="modal-body p-0">
                                        <div class="card">
                                            <img src="storage/{{ $p->image }}" class="card-img-top" alt="{{ $p->nama }}">
                                            <div class="card-body">
                                                <h5 class="card-title">{{ $p->nama }}</h5>
                                                <p class="card-text">
                                                    <strong>Tipe:</strong> {{ $p->tipe }}
                                                </p>
                                                <p class="card-text">
                                                    <strong>Jenis:</strong> {{ $p->jenis }}
                                                </p>
                                                <p class="card-text">
                                                    <strong>Harga:</strong>
                                                    <span style="color: var(--comic-red); font-weight: 700; font-size: 1.3rem; text-shadow: 2px 2px 0 var(--comic-border);">
                                                        Rp {{ number_format($p->harga, 0, ',', '.') }}
                                                    </span>
                                                </p>
                                                <p class="card-text">
                                                    <strong>Stok:</strong> {{ $p->stok }} tersedia
                                                </p>

                                                <form action="/pembelian/storeinput" method="post" class="mt-3">
                                                    @csrf
                                                    <input type="hidden" name="kodeproduk" value="{{ $p->id }}">
                                                    <input type="hidden" name="harga" value="{{ $p->harga }}">

                                                    <label for="banyak{{ $p->kode }}" class="form-label">
                                                        Jumlah
                                                    </label>
                                                    <input type="number"
                                                           id="banyak{{ $p->kode }}"
                                                           name="banyak"
                                                           required
                                                           min="1"
                                                           max="{{ $p->stok }}"
                                                           class="form-control"
                                                           placeholder="Masukkan jumlah">

                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-primary">
                                                            Beli Sekarang
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section><!-- End Portfolio Section -->
    </main><!-- End #main -->

    <!-- ======= Footer ======= -->
    <footer id="footer">
        <div class="container">
            <div class="row d-flex align-items-center">
                <div class="col-lg-6 text-lg-left text-center mb-3 mb-lg-0">
                    <div class="copyright">
                        &copy; 2024 <strong>KOMIKU</strong>. All Rights Reserved
                    </div>
                    <div class="credits mt-2">
                        Designed by <a href="https://rpl-tamsis2jakarta.webnode.page/">RPL Tamsis 2</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <nav class="footer-links text-lg-right text-center">
                        <a href="/">Home</a>
                        <a href="#produk">Koleksi</a>
                        <a href="#">Privacy</a>
                        <a href="#">Terms</a>
                    </nav>
                </div>
            </div>
        </div>
    </footer><!-- End Footer -->

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center">
        <i class="bi bi-arrow-up-short"></i>
    </a>

    <!-- Vendor JS Files -->
    <script src="/vendor/purecounter/purecounter_vanilla.js"></script>
    <script src="/assets/vendor/aos/aos.js"></script>
    <script src="/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="/assets/vendor/glightbox/js/glightbox.min.js"></script>
    <script src="/assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
    <script src="/assets/vendor/swiper/swiper-bundle.min.js"></script>
    <script src="/assets/vendor/php-email-form/validate.js"></script>

    <!-- Template Main JS File -->
    <script src="/assets/js/main.js"></script>

    <!-- Enhanced JavaScript -->
    <script>
        // Header scroll effect
        window.addEventListener('scroll', () => {
            const header = document.getElementById('header');
            const backToTop = document.querySelector('.back-to-top');

            if (window.scrollY > 100) {
                header.classList.add('header-scrolled');
                backToTop.classList.add('active');
            } else {
                header.classList.remove('header-scrolled');
                backToTop.classList.remove('active');
            }
        });

        // Enhanced functionality
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const portfolioItems = document.querySelectorAll('.portfolio-item');
            const filterButtons = document.querySelectorAll('#portfolio-flters li');
            const portfolioContainer = document.querySelector('.portfolio-container');

            // Search filter
            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    const searchTerm = this.value.toLowerCase();
                    let hasResults = false;

                    portfolioItems.forEach(item => {
                        const title = item.querySelector('.portfolio-info h4').textContent.toLowerCase();
                        const type = item.querySelector('.portfolio-info p').textContent.toLowerCase();

                        if (title.includes(searchTerm) || type.includes(searchTerm)) {
                            item.style.display = 'block';
                            hasResults = true;
                        } else {
                            item.style.display = 'none';
                        }
                    });

                    // Show/hide no results message
                    let noResultsMsg = document.querySelector('.no-results');
                    if (!hasResults && searchTerm !== '') {
                        if (!noResultsMsg) {
                            noResultsMsg = document.createElement('div');
                            noResultsMsg.className = 'col-12 no-results';
                            noResultsMsg.innerHTML = `
                                <i class="bi bi-search"></i>
                                <h3>Tidak Ada Hasil</h3>
                                <p>Tidak dapat menemukan komik yang cocok dengan pencarian "${searchTerm}"</p>
                            `;
                            portfolioContainer.appendChild(noResultsMsg);
                        }
                    } else if (noResultsMsg) {
                        noResultsMsg.remove();
                    }
                });
            }

            // Enhanced filter functionality
            filterButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Remove active class from all buttons
                    filterButtons.forEach(btn => btn.classList.remove('filter-active'));
                    // Add active class to clicked button
                    this.classList.add('filter-active');

                    const filterValue = this.getAttribute('data-filter');

                    // Clear search input when filtering
                    if (searchInput) searchInput.value = '';

                    // Remove no results message if exists
                    const noResultsMsg = document.querySelector('.no-results');
                    if (noResultsMsg) noResultsMsg.remove();

                    portfolioItems.forEach(item => {
                        if (filterValue === '*') {
                            item.style.display = 'block';
                        } else {
                            if (item.classList.contains(filterValue.substring(1))) {
                                item.style.display = 'block';
                            } else {
                                item.style.display = 'none';
                            }
                        }
                    });
                });
            });

            // Smooth scroll for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });

            // Add filter count badges
            const updateFilterCount = () => {
                filterButtons.forEach(button => {
                    const filterValue = button.getAttribute('data-filter');
                    let count = 0;

                    if (filterValue === '*') {
                        count = portfolioItems.length;
                    } else {
                        portfolioItems.forEach(item => {
                            if (item.classList.contains(filterValue.substring(1))) {
                                count++;
                            }
                        });
                    }

                    // Remove existing count badge if any
                    const existingBadge = button.querySelector('.filter-count');
                    if (existingBadge) {
                        existingBadge.remove();
                    }

                    // Add count badge
                    const badge = document.createElement('span');
                    badge.className = 'filter-count';
                    badge.textContent = count;
                    button.appendChild(badge);
                });
            };

            updateFilterCount();

            // Add comic book sound effects on hover (optional fun feature)
            const portfolioWraps = document.querySelectorAll('.portfolio-wrap');
            portfolioWraps.forEach(wrap => {
                wrap.addEventListener('mouseenter', function() {
                    this.style.animation = 'none';
                    setTimeout(() => {
                        this.style.animation = '';
                    }, 10);
                });
            });
        });
    </script>
</body>

</html>
