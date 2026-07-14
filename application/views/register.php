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
            --bg-light: #f6fcf8;
            --bg-dark: #0b1f11;
            --glass-bg: rgba(255, 255, 255, 0.95);
            --glass-border: rgba(30, 107, 39, 0.15);
            --gradient-bg: radial-gradient(circle at 10% 20%, #174820 0%, #08170b 100%);
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--gradient-bg);
            background-attachment: fixed;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            color: #0c2010;
        }

        .register-card {
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.35);
            overflow: hidden;
            background: var(--glass-bg);
            width: 100%;
            max-width: 650px;
            animation: fadeInUp 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        @keyframes fadeInUp {
            0% {opacity: 0; transform: translateY(30px);}
            100% {opacity: 1; transform: translateY(0);}
        }

        .register-header {
            background: linear-gradient(135deg, var(--primary-dark), #09170c);
            color: #ffffff;
            padding: 35px 30px;
            text-align: center;
            border-bottom: 3px solid var(--secondary);
        }

        .register-header .logo-img {
            max-height: 85px;
            width: auto;
            margin-bottom: 12px;
            filter: drop-shadow(0 4px 8px rgba(0,0,0,0.25));
        }

        .register-header h2 {
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            margin-bottom: 5px;
            letter-spacing: -0.5px;
            font-size: 1.6rem;
        }

        .register-body {
            padding: 2.5rem;
            background: #ffffff;
        }

        .form-control {
            border-radius: 12px;
            padding: 10px 16px;
            border: 1.5px solid #cbd5e1;
            font-size: 0.95rem;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            border-color: var(--primary-light);
            box-shadow: 0 0 0 4px rgba(46, 125, 50, 0.15);
        }

        .form-label {
            font-weight: 700;
            font-size: 0.82rem;
            color: var(--text-muted);
            letter-spacing: 0.5px;
            margin-bottom: 6px;
        }

        .btn-register {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: #ffffff;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            padding: 12px;
            width: 100%;
            transition: all 0.25s ease;
            box-shadow: 0 4px 10px rgba(46, 125, 50, 0.2);
        }

        .btn-register:hover {
            background: linear-gradient(135deg, var(--primary-light), var(--primary));
            color: #ffffff;
            box-shadow: 0 8px 18px rgba(46, 125, 50, 0.35);
            transform: translateY(-1.5px);
        }

        .back-link {
            color: var(--primary);
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.9rem;
            transition: all 0.2s ease;
        }

        .back-link:hover {
            color: var(--secondary);
        }
    </style>
</head>
<body>

    <div class="register-card">
        <div class="register-header">
            <img src="<?= base_url('assets/img/logo.svg') ?>" alt="Logo Toko Sembakoo" class="logo-img animate__animated animate__fadeInDown">
            <h2>Daftar Akun Belanja</h2>
            <p class="mb-0 text-white-50 small">Lengkapi data di bawah untuk mulai memesan sembako murah</p>
        </div>

        <div class="register-body">
            <!-- Form Register -->
            <form action="<?= base_url('auth/register') ?>" method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nama_pelanggan" class="form-label">NAMA LENGKAP</label>
                        <input type="text" class="form-control" id="nama_pelanggan" name="nama_pelanggan" placeholder="Nama lengkap Anda" value="<?= set_value('nama_pelanggan') ?>" required>
                        <?= form_error('nama_pelanggan', '<small class="text-danger mt-1 d-block">', '</small>') ?>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="username" class="form-label">USERNAME</label>
                        <input type="text" class="form-control" id="username" name="username" placeholder="Untuk login (min 4 karakter)" value="<?= set_value('username') ?>" required>
                        <?= form_error('username', '<small class="text-danger mt-1 d-block">', '</small>') ?>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">EMAIL</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="contoh@domain.com" value="<?= set_value('email') ?>" required>
                        <?= form_error('email', '<small class="text-danger mt-1 d-block">', '</small>') ?>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="no_hp" class="form-label">NOMOR HP / WHATSAPP</label>
                        <input type="text" class="form-control" id="no_hp" name="no_hp" placeholder="Contoh: 0812345678" value="<?= set_value('no_hp') ?>" required>
                        <?= form_error('no_hp', '<small class="text-danger mt-1 d-block">', '</small>') ?>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">PASSWORD</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Minimal 6 karakter" required>
                    <?= form_error('password', '<small class="text-danger mt-1 d-block">', '</small>') ?>
                </div>

                <div class="mb-4">
                    <label for="alamat" class="form-label">ALAMAT LENGKAP PENGIRIMAN</label>
                    <textarea class="form-control" id="alamat" name="alamat" rows="3" placeholder="Masukkan alamat lengkap rumah Anda untuk mempermudah kurir mengantar sembako" required><?= set_value('alamat') ?></textarea>
                    <?= form_error('alamat', '<small class="text-danger mt-1 d-block">', '</small>') ?>
                </div>

                <div class="mb-4">
                    <button type="submit" class="btn btn-register"><i class="fa-solid fa-user-plus me-2"></i>Daftar Sekarang</button>
                </div>
            </form>

            <div class="text-center small text-muted">
                Sudah punya akun? <a href="<?= base_url('auth/login') ?>" class="text-decoration-none fw-bold" style="color: var(--primary);">Login Masuk</a>
            </div>

            <hr class="my-4" style="opacity: 0.15;">

            <div class="text-center">
                <a href="<?= base_url('home') ?>" class="back-link"><i class="fa-solid fa-arrow-left"></i> Kembali ke Katalog Belanja</a>
            </div>
        </div>
    </div>
    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
