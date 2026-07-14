<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?></title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            height: 100vh;
            display: flex;
            background-color: #0f172a; /* Slate 900 */
            overflow: hidden;
        }

        .panel {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-decoration: none;
            color: white;
            position: relative;
            transition: all 0.6s cubic-bezier(0.25, 1, 0.5, 1);
            overflow: hidden;
        }

        /* Gradient Backgrounds */
        .panel-left {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); /* Deep Navy Blue */
        }

        .panel-right {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); /* Amber */
        }

        /* Hover Expansion Effect */
        .panel:hover {
            flex: 1.5;
        }

        .panel:hover .icon-container {
            transform: scale(1.1) translateY(-10px);
        }

        .panel:hover h2 {
            transform: translateY(-5px);
            letter-spacing: 2px;
        }

        .panel:hover p {
            opacity: 1;
            transform: translateY(0);
        }

        /* Content Styling */
        .content {
            z-index: 2;
            text-align: center;
            transition: transform 0.5s ease;
        }

        .icon-container {
            width: 120px;
            height: 120px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 20px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.5s ease;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }

        .icon-container svg {
            width: 60px;
            height: 60px;
            fill: none;
            stroke: white;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        h2 {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 15px;
            text-transform: uppercase;
            transition: all 0.5s ease;
            text-shadow: 0 4px 10px rgba(0,0,0,0.3);
        }

        p {
            font-size: 1.1rem;
            opacity: 0.7;
            max-width: 300px;
            margin: 0 auto;
            transform: translateY(20px);
            transition: all 0.5s ease;
            line-height: 1.5;
        }

        /* Overlay Pattern */
        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: radial-gradient(rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 30px 30px;
            opacity: 0.3;
            z-index: 1;
        }
        
        /* Logout Button */
        .logout-btn {
            position: absolute;
            top: 30px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 10;
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(5px);
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 30px;
            font-weight: 600;
            border: 1px solid rgba(255,255,255,0.2);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .logout-btn:hover {
            background: rgba(239, 68, 68, 0.8); /* Red 500 */
            border-color: rgba(239, 68, 68, 1);
        }

        /* Page Load Animation */
        @keyframes slideInLeft {
            from { transform: translateX(-100%); }
            to { transform: translateX(0); }
        }
        @keyframes slideInRight {
            from { transform: translateX(100%); }
            to { transform: translateX(0); }
        }

        .panel-left { animation: slideInLeft 0.8s cubic-bezier(0.25, 1, 0.5, 1) forwards; }
        .panel-right { animation: slideInRight 0.8s cubic-bezier(0.25, 1, 0.5, 1) forwards; }
        
        /* Mobile Responsive */
        @media (max-width: 768px) {
            body {
                flex-direction: column;
            }
            .panel {
                width: 100%;
                height: 50vh;
            }
            .panel:hover {
                flex: 1.2;
            }
            h2 { font-size: 2rem; }
            .icon-container { width: 90px; height: 90px; }
            .icon-container svg { width: 45px; height: 45px; }
        }
    </style>
</head>
<body>

    <a href="<?= base_url('auth/logout') ?>" class="logout-btn">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
        Keluar
    </a>

    <!-- Transaksi Panel -->
    <a href="<?= base_url('admin/pos') ?>" class="panel panel-left">
        <div class="overlay"></div>
        <div class="content">
            <div class="icon-container">
                <!-- Shopping Cart Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <circle cx="9" cy="21" r="1"></circle>
                    <circle cx="20" cy="21" r="1"></circle>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                </svg>
            </div>
            <h2>Transaksi</h2>
            <p>Buka sistem kasir POS untuk melayani pelanggan dan mencatat penjualan baru.</p>
        </div>
    </a>

    <!-- Dashboard Panel -->
    <a href="<?= base_url('admin/dashboard') ?>" class="panel panel-right">
        <div class="overlay"></div>
        <div class="content">
            <div class="icon-container">
                <!-- Bar Chart Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <line x1="18" y1="20" x2="18" y2="10"></line>
                    <line x1="12" y1="20" x2="12" y2="4"></line>
                    <line x1="6" y1="20" x2="6" y2="14"></line>
                </svg>
            </div>
            <h2>Dashboard</h2>
            <p>Lihat laporan keuangan, kelola produk, pelanggan, dan riwayat transaksi.</p>
        </div>
    </a>

    <script>
        document.querySelectorAll('.panel').forEach(panel => {
            panel.addEventListener('click', function(e) {
                e.preventDefault();
                const targetUrl = this.getAttribute('href');
                
                // Animasi Wipe Full Screen
                this.style.zIndex = '100';
                this.style.transition = 'all 0.6s cubic-bezier(0.85, 0, 0.15, 1)';
                
                if (this.classList.contains('panel-left')) {
                    this.style.width = '100vw';
                } else {
                    this.style.width = '100vw';
                    this.style.transform = 'translateX(-50vw)'; // Adjust position to cover left side since it's flex
                    this.style.position = 'absolute';
                    this.style.right = '0';
                    this.style.top = '0';
                    this.style.height = '100vh';
                }
                
                // Fade out text
                this.querySelector('.content').style.opacity = '0';
                
                setTimeout(() => {
                    window.location.href = targetUrl;
                }, 600);
            });
        });
    </script>
</body>
</html>
