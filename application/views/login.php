<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
    :root {
        --primary: #3b82f6; /* Modern Blue */
        --primary-light: #60a5fa;
        --primary-dark: #2563eb;
        --secondary: #f59e0b; /* Amber */
        --glass-bg: rgba(15, 23, 42, 0.6); /* Slate 900 Glass */
        --glass-border: rgba(255, 255, 255, 0.1);
        --text-light: #f8fafc;
        --text-muted: #94a3b8;
    }

    body, html {
        margin: 0;
        padding: 0;
        height: 100%;
        font-family: 'Inter', sans-serif;
        background-color: #020617; /* Very dark slate */
        color: var(--text-light);
        overflow: hidden;
    }

    /* Abstract Animated Background */
    .bg-abstract {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: -1;
        overflow: hidden;
        background: radial-gradient(circle at center, #0f172a 0%, #020617 100%);
    }

    .orb {
        position: absolute;
        border-radius: 50%;
        filter: blur(80px);
        opacity: 0.5;
        animation: float 20s infinite ease-in-out alternate;
    }

    .orb-1 {
        width: 400px;
        height: 400px;
        background: #3b82f6;
        top: -100px;
        left: -100px;
        animation-delay: 0s;
    }

    .orb-2 {
        width: 500px;
        height: 500px;
        background: #8b5cf6;
        bottom: -200px;
        right: -100px;
        animation-delay: -5s;
    }
    
    .orb-3 {
        width: 300px;
        height: 300px;
        background: #10b981;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        animation-delay: -10s;
    }

    @keyframes float {
        0% { transform: translate(0, 0) scale(1); }
        50% { transform: translate(50px, 30px) scale(1.1); }
        100% { transform: translate(-30px, -50px) scale(0.9); }
    }

    /* Login Container */
    .login-wrapper {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .login-glass-card {
        background: var(--glass-bg);
        backdrop-filter: blur(24px);
        -webkit-backdrop-filter: blur(24px);
        border: 1px solid var(--glass-border);
        border-radius: 28px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        width: 100%;
        max-width: 440px;
        padding: 40px;
        position: relative;
        overflow: hidden;
        animation: slideUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    .login-glass-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 4px;
        background: linear-gradient(90deg, #3b82f6, #8b5cf6, #ec4899);
    }

    @keyframes slideUp {
        0% { opacity: 0; transform: translateY(40px) scale(0.95); }
        100% { opacity: 1; transform: translateY(0) scale(1); }
    }

    /* Typography */
    .brand-title {
        font-family: 'Outfit', sans-serif;
        font-weight: 900;
        font-size: 2.2rem;
        letter-spacing: -1px;
        margin-bottom: 5px;
        background: linear-gradient(to right, #fff, #94a3b8);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .brand-subtitle {
        color: var(--text-muted);
        font-size: 0.95rem;
        font-weight: 500;
        margin-bottom: 30px;
    }

    /* Form Controls */
    .form-floating {
        position: relative;
        margin-bottom: 20px;
    }

    .form-control {
        background: #1e293b;
        border: 1px solid #334155;
        color: #f8fafc;
        border-radius: 12px;
        padding: 16px 20px;
        height: 60px;
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        background: #1e293b;
        border-color: #6366f1;
        color: #f8fafc;
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.15);
    }

    .form-control::placeholder {
        color: transparent;
    }

    .form-floating label {
        color: #94a3b8;
        padding: 16px 20px;
        transition: all 0.2s ease;
    }

    .form-floating>.form-control:focus~label,
    .form-floating>.form-control:not(:placeholder-shown)~label {
        transform: scale(0.85) translateY(-0.85rem) translateX(0.15rem);
        color: #818cf8;
        background: transparent;
    }

    .input-icon {
        position: absolute;
        right: 20px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        transition: color 0.3s ease;
    }

    .form-control:focus + label + .input-icon {
        color: #818cf8;
    }

    /* Button */
    .btn-glow {
        background: linear-gradient(135deg, #6366f1, #a855f7);
        color: white;
        border: none;
        border-radius: 12px;
        padding: 16px;
        font-weight: 700;
        font-size: 1.05rem;
        width: 100%;
        margin-top: 10px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        z-index: 1;
    }

    .btn-glow:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(99, 102, 241, 0.4);
        color: white;
    }

    .btn-glow:active {
        transform: translateY(1px);
    }

    /* Demo info */
    .demo-info {
        background: #1e293b;
        border: 1px solid #334155;
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 25px;
        font-size: 0.85rem;
        color: #93c5fd;
    }

    /* Custom Alert */
    .alert-glass {
        background: rgba(239, 68, 68, 0.1);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(239, 68, 68, 0.2);
        color: #fca5a5;
        border-radius: 12px;
    }

    .alert-glass-success {
        background: rgba(34, 197, 94, 0.1);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(34, 197, 94, 0.2);
        color: #86efac;
        border-radius: 12px;
    }
    
    .footer-text {
        position: absolute;
        bottom: 20px;
        left: 0;
        right: 0;
        text-align: center;
        color: rgba(255,255,255,0.3);
        font-size: 0.8rem;
    }
    </style>
</head>
<body>

    <!-- Abstract Background -->
    <div class="bg-abstract">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>
    </div>

    <div class="login-wrapper">
        <div class="login-glass-card">
            
            <div class="text-center mb-4">
                <div class="mb-3">
                    <div class="d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px; background: rgba(255,255,255,0.1); border-radius: 20px; border: 1px solid rgba(255,255,255,0.05); box-shadow: 0 10px 20px rgba(0,0,0,0.2);">
                        <i class="fa-solid fa-store fa-2x text-white"></i>
                    </div>
                </div>
                <h1 class="brand-title" style="font-size: 1.8rem; color: #f8fafc; background: none; -webkit-text-fill-color: initial;">Sembakoo POS</h1>
                <p class="brand-subtitle" style="font-size: 0.85rem;">Silakan autentikasi untuk masuk ke sistem kasir</p>
            </div>

            <!-- Alerts -->
            <?php if($this->session->flashdata('success')): ?>
                <div class="alert alert-glass-success alert-dismissible fade show py-2 px-3 mb-4 text-sm" role="alert">
                    <i class="fa-solid fa-check-circle me-2"></i><?= $this->session->flashdata('success') ?>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close" style="font-size: 0.7rem;"></button>
                </div>
            <?php endif; ?>

            <?php if($this->session->flashdata('error')): ?>
                <div class="alert alert-glass alert-dismissible fade show py-2 px-3 mb-4 text-sm" role="alert">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i><?= $this->session->flashdata('error') ?>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close" style="font-size: 0.7rem;"></button>
                </div>
            <?php endif; ?>

            <!-- Demo Info -->
            <div class="demo-info d-flex align-items-center">
                <i class="fa-solid fa-shield-halved fa-lg me-3 text-primary"></i>
                <div>
                    <strong style="color: #93c5fd;">Sistem Terenkripsi</strong><br>
                    <span style="opacity: 0.7; color: #94a3b8; font-size: 0.8rem;">Gunakan kredensial admin Anda untuk login.</span>
                </div>
            </div>

            <!-- Form -->
            <form action="<?= base_url('auth/login'); ?>" method="POST">
                <div class="form-floating mb-3 position-relative">
                    <input type="text" class="form-control" id="username" name="username" placeholder="Username" value="<?= set_value('username'); ?>" required autocomplete="off">
                    <label for="username">Nama Pengguna</label>
                    <i class="fa-solid fa-user input-icon"></i>
                    <?= form_error('username', '<small class="text-danger mt-1 d-block ps-2">', '</small>'); ?>
                </div>

                <div class="form-floating mb-4 position-relative">
                    <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                    <label for="password">Kata Sandi</label>
                    <i class="fa-solid fa-lock input-icon"></i>
                    <?= form_error('password', '<small class="text-danger mt-1 d-block ps-2">', '</small>') ?>
                </div>

                <button type="submit" class="btn btn-glow">
                    Otorisasi Akses <i class="fa-solid fa-arrow-right-to-bracket ms-2"></i>
                </button>
            </form>

        </div>
    </div>

    <div class="footer-text">
        &copy; <?= date('Y') ?> Secure POS System - Ver 2.0
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
