<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #1e6b27;
            --primary-light: #2e7d32;
            --primary-dark: #113f17;
            --secondary: #e67e22;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, .brand-font {
            font-family: 'Outfit', sans-serif;
        }

        /* Navbar */
        .navbar-custom {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            padding: 15px 0;
            transition: all 0.3s ease;
        }

        .navbar-brand {
            font-weight: 800;
            color: var(--primary-dark) !important;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-login {
            background: linear-gradient(135deg, var(--secondary), #d35400);
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 50px;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(230, 126, 34, 0.3);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(230, 126, 34, 0.4);
            color: white;
        }

        /* Hero Section */
        .hero-section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
            position: relative;
            padding-top: 80px;
            overflow: hidden;
        }

        .hero-shapes {
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            overflow: hidden;
            z-index: 0;
        }
        
        .shape-1 {
            position: absolute;
            width: 500px; height: 500px;
            background: rgba(46, 125, 50, 0.1);
            border-radius: 50%;
            top: -100px; right: -100px;
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }

        .hero-title {
            font-size: 4rem;
            font-weight: 800;
            color: var(--primary-dark);
            line-height: 1.2;
            margin-bottom: 20px;
            opacity: 0;
            animation: fadeUp 1s ease 0.3s forwards;
        }

        .hero-subtitle {
            font-size: 1.2rem;
            color: #475569;
            margin-bottom: 30px;
            opacity: 0;
            animation: fadeUp 1s ease 0.6s forwards;
        }

        /* Animated Logo */
        .floating-logo {
            width: 100%;
            max-width: 450px;
            animation: float 4s ease-in-out infinite, fadeInScale 1.5s ease forwards;
            filter: drop-shadow(0 20px 30px rgba(0,0,0,0.15));
        }

        /* Animations */
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeInScale {
            from { opacity: 0; transform: scale(0.8); }
            to { opacity: 1; transform: scale(1); }
        }

        /* About Section */
        .about-section {
            padding: 100px 0;
            background: white;
        }

        .feature-card {
            padding: 40px 30px;
            border-radius: 20px;
            background: #fff;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            text-align: center;
            transition: transform 0.3s;
            height: 100%;
        }

        .feature-card:hover {
            transform: translateY(-10px);
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            background: var(--primary-light);
            color: white;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin: 0 auto 25px;
            transform: rotate(-10deg);
            transition: transform 0.3s;
        }

        .feature-card:hover .feature-icon {
            transform: rotate(0deg);
        }

        /* Footer */
        .footer {
            background: var(--primary-dark);
            color: white;
            padding: 60px 0 30px;
        }

    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom fixed-top">
        <div class="container">
            <a class="navbar-brand brand-font" href="#">
                <i class="fa-solid fa-store" style="color: var(--primary)"></i>
                Sembakoo
            </a>
            <div class="d-flex ms-auto">
                <a href="<?= base_url('auth/login') ?>" class="btn btn-login">
                    <i class="fa-solid fa-lock me-2"></i> Login Kasir
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-shapes">
            <div class="shape-1"></div>
        </div>
        <div class="container hero-content">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0 text-center text-lg-start">
                    <h1 class="hero-title">Grosir & Eceran <br><span style="color: var(--primary)">Terlengkap</span></h1>
                    <p class="hero-subtitle">Kami menyediakan berbagai macam kebutuhan pokok keluarga Anda dengan harga yang jujur, bersahabat, dan mutu yang selalu terjaga kualitasnya.</p>
                    <div style="opacity: 0; animation: fadeUp 1s ease 0.9s forwards;">
                        <a href="#about" class="btn btn-outline-success btn-lg rounded-pill px-4 fw-bold">
                            Tentang Kami <i class="fa-solid fa-arrow-down ms-2"></i>
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <!-- Gunakan ikon atau logo toko sebagai animasi -->
                    <div class="position-relative d-inline-block">
                        <i class="fa-solid fa-shop text-success floating-logo" style="font-size: 15rem; filter: drop-shadow(0px 20px 20px rgba(0,0,0,0.1));"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about-section">
        <div class="container">
            <div class="text-center mb-5">
                <h6 class="text-success fw-bold text-uppercase tracking-wide">Mengapa Memilih Kami?</h6>
                <h2 class="brand-font fw-bold mb-4" style="font-size: 2.5rem; color: var(--primary-dark)">Pelayanan Terbaik Untuk Anda</h2>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fa-solid fa-tags"></i>
                        </div>
                        <h4 class="brand-font fw-bold mb-3">Harga Bersaing</h4>
                        <p class="text-muted mb-0">Dapatkan harga grosir untuk pembelian eceran. Kami selalu memastikan Anda mendapatkan penawaran terbaik setiap harinya.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fa-solid fa-boxes-stacked"></i>
                        </div>
                        <h4 class="brand-font fw-bold mb-3">Stok Selalu Ada</h4>
                        <p class="text-muted mb-0">Barang kebutuhan sehari-hari Anda selalu tersedia dengan sistem manajemen stok kami yang handal dan terpercaya.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fa-solid fa-handshake"></i>
                        </div>
                        <h4 class="brand-font fw-bold mb-3">Pelayanan Ramah</h4>
                        <p class="text-muted mb-0">Senyum sapa pelanggan adalah prioritas kami. Kasir kami siap melayani Anda dengan sistem POS yang cepat dan akurat.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container text-center">
            <i class="fa-solid fa-store fa-3x mb-3 text-success"></i>
            <h3 class="brand-font fw-bold mb-3">Sembakoo</h3>
            <p class="text-white-50 mb-4">Melayani kebutuhan rumah tangga sejak lama. Solusi belanja cerdas, cepat, dan hemat.</p>
            <hr style="opacity: 0.2">
            <p class="mb-0 text-white-50 small">&copy; <?= date('Y') ?> Sembakoo. All rights reserved. <br>Sistem Kasir Internal Terpadu.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
