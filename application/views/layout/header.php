<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title : 'Toko Sembako' ?></title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet" integrity="sha512-B8BQlKNPWcbZU5/ShRba2OR/RCGVzxzY1xPYMtYhO0wJnE74pVuGP75zZ9LTBQNlNzDdZ6db5r4JeM+50h72Vg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <!-- Premium Custom CSS -->
    <script>
        // Sticky navbar shrink on scroll
        document.addEventListener('scroll', function () {
            const nav = document.querySelector('.glass-nav');
            if (window.scrollY > 50) {
                nav.classList.add('shrink');
            } else {
                nav.classList.remove('shrink');
            }
        });
    </script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet" integrity="sha512-B8BQlKNPWcbZU5/ShRba2OR/RCGVzxzY1xPYMtYhO0wJnE74pVuGP75zZ9LTBQNlNzDdZ6db5r4JeM+50h72Vg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        :root {
            --primary: #1e6b27; /* Warm Leaf Green */
            --primary-light: #2e7d32; /* Emerald Green */
            --primary-dark: #113f17; /* Deep Forest Green */
            --secondary: #e67e22; /* Marigold Orange */
            --secondary-light: #f39c12; /* Warm Amber */
            --accent-yellow: #f1c40f; /* Gold Yellow */
            --bg-light: #f6fcf8; /* Soft Warm Mint/White */
            --card-border: rgba(214, 233, 219, 0.7);
            --text-dark: #09170c; /* Very Dark Forest Green */
            --text-muted: #526759; /* Forest Grey-Green */
            --glass-nav: rgba(17, 63, 23, 0.95);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        h1, h2, h3, h4, h5, h6, .brand-font {
            font-family: 'Outfit', sans-serif;
        }

        /* Splash Screen Premium Styling */
        .splash-screen {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: radial-gradient(circle at center, #10341c 0%, #07150b 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 99999;
            color: #ffffff;
            transition: all 0.8s cubic-bezier(0.77, 0, 0.175, 1);
            overflow: hidden;
        }

        .splash-screen.fade-out {
            opacity: 0;
            visibility: hidden;
            transform: scale(1.05);
        }

        .splash-content {
            text-align: center;
            max-width: 600px;
            padding: 20px;
        }

        .splash-logo-container {
            width: 180px;
            height: 180px;
            margin: 0 auto 30px;
            animation: splashLogoScale 1.5s cubic-bezier(0.34, 1.56, 0.64, 1) infinite alternate;
        }

        @keyframes splashLogoScale {
            0% { transform: scale(0.96); filter: drop-shadow(0 0 15px rgba(255, 152, 0, 0.2)); }
            100% { transform: scale(1.04); filter: drop-shadow(0 0 35px rgba(46, 125, 50, 0.5)); }
        }

        .splash-logo {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .splash-welcome-text {
            font-size: 2.25rem;
            font-weight: 800;
            margin-bottom: 12px;
            letter-spacing: -0.5px;
            font-family: 'Outfit', sans-serif;
            color: #ffffff;
            min-height: 45px;
        }

        /* Letter animation */
        .splash-welcome-text span {
            display: inline-block;
            opacity: 0;
            transform: translateY(25px) rotate(5deg);
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            color: #ffffff;
        }

        .splash-welcome-text span.active {
            opacity: 1;
            transform: translateY(0) rotate(0);
        }

        .splash-welcome-text span.highlight {
            color: var(--secondary-light);
            font-weight: 900;
        }

        .splash-tagline {
            font-size: 1.1rem;
            letter-spacing: 2px;
            color: rgba(255, 255, 255, 0.7);
            font-weight: 500;
            text-transform: uppercase;
            margin-top: 15px;
            opacity: 0;
            transform: translateY(10px);
            animation: fadeInUp 0.8s ease-out 1.5s forwards;
        }

        .btn-skip-splash {
            position: absolute;
            bottom: 50px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            color: #ffffff;
            padding: 10px 24px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .btn-skip-splash:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
            border-color: rgba(255, 255, 255, 0.4);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }

        @keyframes fadeInUp {
            to { opacity: 1; transform: translateY(0); }
        }

        /* Navbar Styling */
        .glass-nav {
            background: var(--glass-nav);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 4px 30px rgba(9, 23, 12, 0.1);
            transition: all 0.3s ease;
        }

        .navbar-brand {
            font-weight: 800;
            letter-spacing: -0.5px;
            font-size: 1.5rem;
            color: #ffffff !important;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .glass-nav.shrink {
            padding-top: 0.5rem;
            padding-bottom: 0.5rem;
            background: rgba(17, 63, 23, 0.98);
        }
        .glass-nav.shrink .navbar-brand {
            font-size: 1.35rem;
        }
        .glass-nav.shrink .nav-link {
            font-size: 0.88rem;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.85) !important;
            font-weight: 500;
            font-size: 0.95rem;
            padding: 0.5rem 1rem !important;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .nav-link:hover, .nav-link.active {
            color: #ffffff !important;
            background: rgba(255, 255, 255, 0.1);
        }

        .nav-btn-login {
            background-color: var(--secondary);
            color: #ffffff !important;
            font-weight: 600;
            border-radius: 8px;
            padding: 0.5rem 1.25rem !important;
            transition: all 0.2s ease;
            box-shadow: 0 4px 10px rgba(230, 126, 34, 0.25);
        }

        .nav-btn-login:hover {
            background-color: #d35400;
            color: #ffffff !important;
            transform: translateY(-1px);
            box-shadow: 0 6px 15px rgba(230, 126, 34, 0.35);
        }

        /* Premium Cards */
        .premium-card {
            background: #ffffff;
            border: 1px solid var(--card-border);
            border-radius: 18px;
            box-shadow: 0 10px 25px -5px rgba(30, 107, 39, 0.04), 0 4px 10px -4px rgba(30, 107, 39, 0.03);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
        }

        .premium-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 30px -5px rgba(30, 107, 39, 0.08), 0 8px 15px -6px rgba(30, 107, 39, 0.06);
            border-color: rgba(46, 125, 50, 0.4);
        }

        /* Buttons Styling */
        .btn-premium {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            padding: 0.6rem 1.5rem;
            transition: all 0.25s ease;
            box-shadow: 0 4px 10px rgba(46, 125, 50, 0.15);
        }

        .btn-premium:hover {
            background: linear-gradient(135deg, var(--primary-light), var(--primary));
            color: #ffffff;
            box-shadow: 0 6px 16px rgba(46, 125, 50, 0.25);
            transform: translateY(-1px);
        }

        .btn-premium-outline {
            background: transparent;
            color: var(--primary);
            border: 2px solid var(--primary);
            border-radius: 10px;
            font-weight: 600;
            padding: 0.5rem 1.5rem;
            transition: all 0.25s ease;
        }

        .btn-premium-outline:hover {
            background-color: var(--primary);
            color: #ffffff;
        }

        /* Badges */
        .badge-premium {
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.35em 0.65em;
            border-radius: 6px;
        }

        .badge-cart {
            position: relative;
        }

        .badge-cart .badge-count {
            position: absolute;
            top: -4px;
            right: -8px;
            background-color: var(--secondary);
            color: #ffffff;
            font-weight: 700;
            font-size: 0.7rem;
            padding: 2px 6px;
            border-radius: 50px;
            border: 2px solid var(--primary-dark);
        }

        /* Alert notifications */
        .toast-container-custom {
            position: fixed;
            top: 24px;
            right: 24px;
            z-index: 1060;
        }

        .main-content {
            flex: 1 0 auto;
            padding-top: 2rem;
            padding-bottom: 4rem;
        }
    </style>
</head>
<body>

    <!-- Welcome Splash Screen Overlay -->
    <div id="splash-screen" class="splash-screen" style="display: none;">
        <div class="splash-content">
            <div class="splash-logo-container" style="display:flex; align-items:center; justify-content:center; background: rgba(255,255,255,0.1); border-radius: 30px;">
                <i class="fa-solid fa-store fa-5x text-white"></i>
            </div>
            <h1 id="splash-welcome-text" class="splash-welcome-text"></h1>
            <div class="splash-tagline">Lengkap • Hemat • Terpercaya</div>
        </div>
        <button class="btn-skip-splash" id="btn-skip-splash">Mulai Belanja <i class="fa-solid fa-arrow-right ms-1"></i></button>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const splashScreen = document.getElementById("splash-screen");
            const welcomeText = document.getElementById("splash-welcome-text");
            const skipBtn = document.getElementById("btn-skip-splash");
            
            // sessionStorage gating: only play on first load in this session
            if (!sessionStorage.getItem("asnah_splash_shown")) {
                splashScreen.style.display = "flex";
                
                const textStr = "Selamat Datang di Toko Asnah";
                // Convert text string into letters and wrap in span
                welcomeText.innerHTML = textStr.split("").map((char, idx) => {
                    if (char === " ") return `<span style="width: 10px;">&nbsp;</span>`;
                    // Highlight the brand name "Asnah"
                    if (idx >= 29) {
                        return `<span class="highlight">${char}</span>`;
                    }
                    return `<span>${char}</span>`;
                }).join("");
                
                const spans = welcomeText.querySelectorAll("span");
                
                // Sequential transition trigger
                spans.forEach((span, index) => {
                    setTimeout(() => {
                        span.classList.add("active");
                    }, 300 + (index * 45));
                });
                
                const dismissSplash = () => {
                    splashScreen.classList.add("fade-out");
                    setTimeout(() => {
                        splashScreen.style.display = "none";
                        sessionStorage.setItem("asnah_splash_shown", "true");
                    }, 800);
                };
                
                // Auto dismiss when letter animations are complete + reading time
                const totalAnimTime = 300 + (textStr.length * 45) + 1200;
                const autoTimer = setTimeout(dismissSplash, totalAnimTime);
                
                // Skip Button
                skipBtn.addEventListener("click", function() {
                    clearTimeout(autoTimer);
                    dismissSplash();
                });
                
            } else {
                splashScreen.style.display = "none";
            }
        });
    </script>

    <!-- Navigation Header -->
    <nav class="navbar navbar-expand-lg navbar-dark glass-nav sticky-top py-3">
        <div class="container">
            <a class="navbar-brand brand-font" href="<?= base_url('home') ?>">
                <img src="<?= base_url('assets/img/logo.svg') ?>" alt="Logo Asnah" style="height: 38px; width: auto;" class="animate__animated animate__fadeIn">
                <span class="fw-extrabold text-white">Sembako <span style="color: var(--secondary-light);">Asnah</span></span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4 gap-2">
                    <li class="nav-item">
                        <a class="nav-link <?= ($this->uri->segment(2) == '') ? 'active' : '' ?>" href="<?= base_url('home') ?>">
                            <i class="fa-solid fa-store me-1"></i> Katalog
                        </a>
                    </li>
                    <?php if($this->session->userdata('logged')): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= ($this->uri->segment(2) == 'orders') ? 'active' : '' ?>" href="<?= base_url('home/orders') ?>">
                            <i class="fa-solid fa-receipt me-1"></i> Pesanan Saya
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($this->uri->segment(2) == 'debts') ? 'active' : '' ?>" href="<?= base_url('home/debts') ?>">
                            <i class="fa-solid fa-book me-1"></i> Buku Hutang
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>

                <!-- Cart and Login Area -->
                <div class="d-flex align-items-center gap-3">
                    <?php 
                        $cart = $this->session->userdata('cart');
                        $cart_count = 0;
                        if (!empty($cart)) {
                            foreach($cart as $item) {
                                $cart_count += $item['qty'];
                            }
                        }
                    ?>
                    <a href="<?= base_url('home/cart') ?>" class="nav-link badge-cart pe-3 me-2">
                        <i class="fa-solid fa-cart-shopping fa-lg"></i>
                        <?php if ($cart_count > 0): ?>
                            <span class="badge-count"><?= $cart_count ?></span>
                        <?php endif; ?>
                    </a>

                    <?php if($this->session->userdata('logged')): ?>
                        <div class="dropdown">
                            <button class="btn btn-link text-white text-decoration-none dropdown-toggle d-flex align-items-center gap-2 py-1 px-3 border border-secondary rounded-pill" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fa-solid fa-circle-user fa-lg text-secondary"></i>
                                <span class="d-none d-sm-inline fw-semibold"><?= $this->session->userdata('nama_pelanggan') ?></span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-3" aria-labelledby="userDropdown">
                                <li>
                                    <div class="px-3 py-2 text-muted small border-bottom mb-1">
                                        Username: <strong><?= $this->session->userdata('username') ?></strong>
                                    </div>
                                </li>
                                <li><a class="dropdown-item py-2" href="<?= base_url('home/orders') ?>"><i class="fa-solid fa-clock-rotate-left text-muted me-2"></i> Riwayat Belanja</a></li>
                                <li><a class="dropdown-item py-2" href="<?= base_url('home/debts') ?>"><i class="fa-solid fa-book-bookmark text-muted me-2"></i> Catatan Hutang</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item py-2 text-danger" href="<?= base_url('auth/logout') ?>"><i class="fa-solid fa-right-from-bracket me-2"></i> Keluar</a></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a href="<?= base_url('auth/login') ?>" class="nav-btn-login text-decoration-none"><i class="fa-solid fa-arrow-right-to-bracket me-1"></i> Masuk</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Floating Alerts -->
    <div class="toast-container-custom">
        <?php if($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show shadow-lg border-0 rounded-4 px-4 py-3" role="alert" style="border-left: 5px solid #22c55e !important;">
                <div class="d-flex align-items-center gap-2">
                    <i class="fa-solid fa-circle-check text-success fa-lg"></i>
                    <div><?= $this->session->flashdata('success') ?></div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if($this->session->flashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show shadow-lg border-0 rounded-4 px-4 py-3" role="alert" style="border-left: 5px solid #ef4444 !important;">
                <div class="d-flex align-items-center gap-2">
                    <i class="fa-solid fa-circle-exclamation text-danger fa-lg"></i>
                    <div><?= $this->session->flashdata('error') ?></div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if($this->session->flashdata('warning')): ?>
            <div class="alert alert-warning alert-dismissible fade show shadow-lg border-0 rounded-4 px-4 py-3" role="alert" style="border-left: 5px solid #f59e0b !important;">
                <div class="d-flex align-items-center gap-2">
                    <i class="fa-solid fa-triangle-exclamation text-warning fa-lg"></i>
                    <div><?= $this->session->flashdata('warning') ?></div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
    </div>

    <!-- Main Content Container -->
    <main class="main-content">
