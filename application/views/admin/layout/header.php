<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title : 'Admin Dashboard' ?></title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #0f172a; /* Deep Navy Blue */
            --primary-light: #1e293b;
            --primary-dark: #020617;
            --secondary: #eab308; /* Premium Gold */
            --bg-dashboard: #f8fafc;
            --text-dark: #0f172a;
            --text-muted: #64748b;
            --sidebar-width: 260px;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-dashboard);
            color: var(--text-dark);
            min-height: 100vh;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6, .brand-font {
            font-family: 'Outfit', sans-serif;
        }

        /* Sidebar Styling */
        .admin-sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: linear-gradient(180deg, #020617 0%, #0f172a 100%);
            color: #ffffff;
            z-index: 100;
            box-shadow: 4px 0 15px rgba(15, 23, 42, 0.05);
            padding: 24px 16px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .sidebar-brand {
            font-size: 1.4rem;
            font-weight: 800;
            color: #ffffff;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 8px 24px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 24px;
        }

        .sidebar-brand i {
            color: var(--secondary);
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 6px;
            flex-grow: 1;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            color: rgba(255, 255, 255, 0.75);
            text-decoration: none;
            padding: 12px 16px;
            border-radius: 10px;
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.2s ease;
        }

        .sidebar-link:hover, .sidebar-link.active {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.1);
        }

        .sidebar-link.active {
            font-weight: 600;
            box-shadow: inset 3px 0 0 var(--secondary);
        }

        .sidebar-footer {
            padding-top: 16px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Main Container Styling */
        .admin-main {
            margin-left: var(--sidebar-width);
            padding: 40px;
            min-height: 100vh;
            transition: all 0.3s ease;
        }

        /* Cards & Components */
        .admin-card {
            background-color: #ffffff;
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(15, 23, 42, 0.02), 0 2px 4px -2px rgba(15, 23, 42, 0.02);
            padding: 24px;
        }

        .stat-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 24px;
            border-radius: 16px;
            background-color: #ffffff;
            border: 1px solid rgba(226, 232, 240, 0.8);
            box-shadow: 0 4px 6px -1px rgba(15, 23, 42, 0.02), 0 2px 4px -2px rgba(15, 23, 42, 0.02);
        }

        .stat-icon {
            width: 54px;
            height: 54px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .btn-admin {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            padding: 10px 20px;
            transition: all 0.2s ease;
        }

        .btn-admin:hover {
            background: linear-gradient(135deg, var(--primary-light), var(--primary));
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(20, 184, 166, 0.25);
            transform: translateY(-1px);
        }

        .btn-admin-outline {
            background: transparent;
            color: var(--primary);
            border: 1.5px solid var(--primary);
            border-radius: 10px;
            font-weight: 600;
            padding: 9px 20px;
            transition: all 0.2s ease;
        }

        .btn-admin-outline:hover {
            background-color: var(--primary);
            color: #ffffff;
        }

        /* Top header bar */
        .admin-top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
        }

        /* Floating Alert notifications */
        .toast-container-admin {
            position: fixed;
            top: 24px;
            right: 24px;
            z-index: 1060;
        }

        /* Responsive */
        @media (max-width: 991.98px) {
            .admin-sidebar {
                left: -260px;
            }
            .admin-sidebar.show {
                left: 0;
            }
            .admin-main {
                margin-left: 0;
                padding: 20px;
            }
            .admin-main.shifted {
                margin-left: var(--sidebar-width);
            }
        }

        /* =============================================
           BELL NOTIFICATION - STOK MENIPIS
        ============================================= */
        .notif-bell-btn {
            position: relative;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #ffffff;
            border: 1.5px solid rgba(226,232,240,0.9);
            color: #64748b;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            box-shadow: 0 2px 8px rgba(15,23,42,0.06);
            padding: 0;
        }

        .notif-bell-btn:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: var(--primary);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(15,23,42,0.1);
        }

        .notif-bell-btn.has-notif {
            border-color: #f59e0b;
            color: #d97706;
        }

        @keyframes bellRing {
            0%, 100% { transform: rotate(0deg); }
            10% { transform: rotate(15deg); }
            20% { transform: rotate(-14deg); }
            30% { transform: rotate(12deg); }
            40% { transform: rotate(-10deg); }
            50% { transform: rotate(8deg); }
            60% { transform: rotate(-6deg); }
            70% { transform: rotate(4deg); }
            80% { transform: rotate(-2deg); }
        }

        .bell-ring {
            display: inline-block;
            animation: bellRing 2s ease-in-out infinite;
            transform-origin: top center;
        }

        .notif-badge {
            position: absolute;
            top: -4px;
            right: -4px;
            background: #ef4444;
            color: #fff;
            font-size: 0.65rem;
            font-weight: 700;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #fff;
            line-height: 1;
        }

        .notif-bell-wrapper {
            z-index: 200;
        }

        .notif-dropdown {
            display: none;
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            width: 320px;
            background: #ffffff;
            border: 1px solid rgba(226,232,240,0.9);
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(15,23,42,0.15), 0 4px 16px rgba(15,23,42,0.08);
            overflow: hidden;
            z-index: 300;
            animation: dropdownFadeIn 0.2s ease;
        }

        @keyframes dropdownFadeIn {
            from { opacity: 0; transform: translateY(-8px) scale(0.97); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }

        .notif-dropdown.show {
            display: block;
        }

        .notif-dropdown-header {
            display: flex;
            align-items: center;
            padding: 14px 16px;
            border-bottom: 1px solid rgba(226,232,240,0.8);
            background: linear-gradient(135deg, #fffbeb, #fef3c7);
        }

        .notif-count-badge {
            background: #f59e0b;
            color: #fff;
            font-size: 0.7rem;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 20px;
        }

        .notif-dropdown-body {
            max-height: 280px;
            overflow-y: auto;
        }

        .notif-dropdown-body::-webkit-scrollbar { width: 4px; }
        .notif-dropdown-body::-webkit-scrollbar-track { background: #f1f5f9; }
        .notif-dropdown-body::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }

        .notif-empty {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 28px 16px;
            color: #94a3b8;
        }

        .notif-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            text-decoration: none;
            color: inherit;
            border-bottom: 1px solid rgba(226,232,240,0.5);
            transition: background 0.15s ease;
        }

        .notif-item:last-child { border-bottom: none; }

        .notif-item:hover { background: #f8fafc; }

        .notif-item-warning { border-left: 3px solid #f59e0b; }
        .notif-item-danger  { border-left: 3px solid #ef4444; }
        .notif-item-critical { border-left: 3px solid #7f1d1d; background: #fff5f5; }

        .notif-item-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
            flex-shrink: 0;
        }

        .notif-item-warning .notif-item-icon  { background: #fef3c7; color: #d97706; }
        .notif-item-danger  .notif-item-icon  { background: #fee2e2; color: #dc2626; }
        .notif-item-critical .notif-item-icon { background: #fee2e2; color: #7f1d1d; }

        .notif-item-body { flex: 1; min-width: 0; }

        .notif-item-name {
            font-size: 0.85rem;
            font-weight: 600;
            color: #0f172a;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .notif-item-detail { margin-top: 3px; }

        .notif-stok-badge {
            display: inline-block;
            font-size: 0.7rem;
            font-weight: 700;
            color: #fff;
            padding: 2px 8px;
            border-radius: 20px;
        }

        .notif-dropdown-footer {
            padding: 10px 16px;
            border-top: 1px solid rgba(226,232,240,0.8);
            text-align: center;
            background: #f8fafc;
        }

        .notif-dropdown-footer a {
            font-size: 0.8rem;
            font-weight: 600;
            color: #0f172a;
            text-decoration: none;
        }

        .notif-dropdown-footer a:hover { color: #f59e0b; }
    </style>
</head>
<body>

    <!-- Admin Floating Alerts -->
    <div class="toast-container-admin">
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
    </div>

    <!-- Sidebar Menu -->
    <?php if(!isset($hide_sidebar) || !$hide_sidebar): ?>
    <aside class="admin-sidebar" id="adminSidebar">
        <div>
            <a href="<?= base_url('admin') ?>" class="sidebar-brand brand-font">
                <i class="fa-solid fa-basket-shopping fa-spin-hover text-secondary me-2"></i> Sembakoo Admin
            </a>
            
            <nav class="sidebar-menu">
                <a href="<?= base_url('admin/dashboard') ?>" class="sidebar-link <?= ($this->uri->segment(2) == 'dashboard') ? 'active' : '' ?>">
                    <i class="fa-solid fa-chart-line fa-fw"></i> Dashboard
                </a>
                <a href="<?= base_url('admin/agen_barang') ?>" class="sidebar-link <?= ($this->uri->segment(2) == 'agen_barang') ? 'active' : '' ?>">
                    <i class="fa-solid fa-truck-loading fa-fw"></i> Penerimaan Stok
                </a>
                <a href="<?= base_url('admin/riwayat_agen') ?>" class="sidebar-link <?= ($this->uri->segment(2) == 'riwayat_agen') ? 'active' : '' ?>">
                    <i class="fa-solid fa-clock-rotate-left fa-fw"></i> Riwayat Sales
                </a>
                <a href="<?= base_url('admin/categories') ?>" class="sidebar-link <?= ($this->uri->segment(2) == 'categories' || $this->uri->segment(2) == 'edit_category') ? 'active' : '' ?>">
                    <i class="fa-solid fa-layer-group fa-fw"></i> Kelola Kategori
                </a>


                <a href="<?= base_url('admin/debts') ?>" class="sidebar-link <?= ($this->uri->segment(2) == 'debts' || $this->uri->segment(2) == 'debt_detail') ? 'active' : '' ?>">
                    <i class="fa-solid fa-book-open-reader fa-fw"></i> Buku Hutang
                </a>
                <a href="<?= base_url('admin/reports') ?>" class="sidebar-link <?= ($this->uri->segment(2) == 'reports') ? 'active' : '' ?>">
                    <i class="fa-solid fa-file-invoice-dollar fa-fw"></i> Laporan Keuangan
                </a>
            </nav>
        </div>

        <div class="sidebar-footer">
            <a href="<?= base_url('admin') ?>" class="sidebar-link text-warning fw-semibold mb-2">
                <i class="fa-solid fa-house-chimney fa-fw"></i> Kembali ke Menu Utama
            </a>
            <a href="<?= base_url('auth/logout') ?>" class="sidebar-link text-danger fw-semibold">
                <i class="fa-solid fa-power-off fa-fw"></i> Keluar
            </a>
        </div>
    </aside>
    <?php endif; ?>

    <!-- Main Section -->
    <main class="admin-main" id="adminMain" style="<?= isset($hide_sidebar) && $hide_sidebar ? 'margin-left: 0; padding: 0;' : '' ?>">
        <?php if(!isset($hide_sidebar) || !$hide_sidebar): ?>
        <!-- Top Bar with User Info & Burger Menu -->
        <header class="admin-top-bar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-light d-lg-none rounded-3 p-2" id="sidebarToggle">
                    <i class="fa-solid fa-bars fa-lg"></i>
                </button>
                <div>
                    <h5 class="brand-font fw-bold text-dark mb-0"><?= isset($title) ? $title : 'Panel Administrator' ?></h5>
                    <span class="small text-muted">Selamat datang, <strong><?= $this->session->userdata('nama_admin') ?></strong></span>
                </div>
            </div>

            <div class="d-flex align-items-center gap-3">
                <?php
                $stok_menipis_list = isset($stok_menipis) ? $stok_menipis : [];
                $jml_stok_menipis  = count($stok_menipis_list);
                ?>

                <!-- Bell Notifikasi Stok Menipis -->
                <div class="notif-bell-wrapper position-relative" id="notifBellWrapper">
                    <button class="btn notif-bell-btn <?= $jml_stok_menipis > 0 ? 'has-notif' : '' ?>" id="notifBellBtn" title="Peringatan Stok Menipis">
                        <i class="fa-solid fa-bell <?= $jml_stok_menipis > 0 ? 'bell-ring' : '' ?>"></i>
                        <?php if ($jml_stok_menipis > 0): ?>
                            <span class="notif-badge"><?= $jml_stok_menipis ?></span>
                        <?php endif; ?>
                    </button>

                    <!-- Dropdown Notifikasi -->
                    <div class="notif-dropdown" id="notifDropdown">
                        <div class="notif-dropdown-header">
                            <i class="fa-solid fa-triangle-exclamation text-warning me-2"></i>
                            <strong>Stok Menipis</strong>
                            <span class="notif-count-badge ms-auto"><?= $jml_stok_menipis ?> Produk</span>
                        </div>
                        <div class="notif-dropdown-body">
                            <?php if ($jml_stok_menipis == 0): ?>
                                <div class="notif-empty">
                                    <i class="fa-solid fa-box-open fa-2x mb-2 opacity-30"></i>
                                    <div class="small text-muted">Semua stok aman!</div>
                                </div>
                            <?php else: ?>
                                <?php foreach ($stok_menipis_list as $p): ?>
                                    <a href="<?= base_url('admin/products') ?>" class="notif-item <?= $p['stok'] == 0 ? 'notif-item-critical' : ($p['stok'] <= 5 ? 'notif-item-danger' : 'notif-item-warning') ?>">
                                        <div class="notif-item-icon">
                                            <?php if ($p['stok'] == 0): ?>
                                                <i class="fa-solid fa-xmark"></i>
                                            <?php elseif ($p['stok'] <= 5): ?>
                                                <i class="fa-solid fa-circle-exclamation"></i>
                                            <?php else: ?>
                                                <i class="fa-solid fa-triangle-exclamation"></i>
                                            <?php endif; ?>
                                        </div>
                                        <div class="notif-item-body">
                                            <div class="notif-item-name"><?= htmlspecialchars($p['nama_produk']) ?></div>
                                            <div class="notif-item-detail">
                                                <span class="notif-stok-badge <?= $p['stok'] == 0 ? 'bg-danger' : ($p['stok'] <= 5 ? 'bg-danger' : 'bg-warning') ?>">
                                                    Stok: <?= $p['stok'] ?> <?= htmlspecialchars($p['satuan'] ?? '') ?>
                                                </span>
                                            </div>
                                        </div>
                                    </a>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                        <div class="notif-dropdown-footer">
                            <a href="<?= base_url('admin/products') ?>">Lihat Semua Produk <i class="fa-solid fa-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                </div>

                <div class="d-none d-md-flex align-items-center gap-2 px-3 py-1.5 bg-white border rounded-pill small">
                    <i class="fa-solid fa-circle text-success" style="font-size: 0.6rem;"></i>
                    <span class="fw-semibold text-muted">Server Online</span>
                </div>
            </div>
        </header>
        <?php endif; ?>
