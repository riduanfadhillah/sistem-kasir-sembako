    </main>

    <!-- Footer Section -->
    <style>
        .footer-premium {
            background-color: #0b1f11;
            border-top: 3px solid var(--primary);
            color: rgba(255, 255, 255, 0.85);
            font-size: 0.95rem;
        }
        .footer-premium .text-highlight {
            color: var(--secondary-light);
        }
        .footer-premium a.hover-brand:hover {
            color: var(--secondary-light) !important;
            transform: translateX(4px);
        }
        .footer-premium a {
            transition: all 0.2s ease;
        }
    </style>
    <footer class="footer-premium mt-auto py-5 text-white">
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-5 col-md-12">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <img src="<?= base_url('assets/img/logo.svg') ?>" alt="Logo Asnah" style="height: 40px; width: auto;">
                        <h5 class="brand-font fw-bold mb-0 text-white">Sembako <span class="text-highlight">Asnah</span></h5>
                    </div>
                    <p class="text-white-50 small mb-4">Penyedia aneka kebutuhan pangan pokok (sembako) bermutu tinggi dan bumbu masak dapur terlengkap di lingkungan Anda. Belanja hemat, pelayanan ramah, transaksi aman dengan opsi tunai & sistem catatan buku hutang terpercaya.</p>
                    <div class="d-flex gap-3 text-secondary">
                        <a href="#" class="text-white-50 hover-brand"><i class="fa-brands fa-facebook fa-lg"></i></a>
                        <a href="#" class="text-white-50 hover-brand"><i class="fa-brands fa-instagram fa-lg"></i></a>
                        <a href="#" class="text-white-50 hover-brand"><i class="fa-brands fa-whatsapp fa-lg"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h6 class="brand-font fw-bold text-white mb-3">Tautan Navigasi</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2">
                        <li><a href="<?= base_url('home') ?>" class="text-white-50 text-decoration-none hover-brand"><i class="fa-solid fa-chevron-right small me-1 opacity-50" style="font-size: 0.7rem;"></i> Katalog Produk</a></li>
                        <li><a href="<?= base_url('home/cart') ?>" class="text-white-50 text-decoration-none hover-brand"><i class="fa-solid fa-chevron-right small me-1 opacity-50" style="font-size: 0.7rem;"></i> Keranjang Belanja</a></li>
                        <?php if($this->session->userdata('logged')): ?>
                            <li><a href="<?= base_url('home/orders') ?>" class="text-white-50 text-decoration-none hover-brand"><i class="fa-solid fa-chevron-right small me-1 opacity-50" style="font-size: 0.7rem;"></i> Riwayat Pesanan</a></li>
                            <li><a href="<?= base_url('home/debts') ?>" class="text-white-50 text-decoration-none hover-brand"><i class="fa-solid fa-chevron-right small me-1 opacity-50" style="font-size: 0.7rem;"></i> Buku Catatan Hutang</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-6">
                    <h6 class="brand-font fw-bold text-white mb-3">Hubungi Kami</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2 text-white-50">
                        <li class="d-flex align-items-start gap-2">
                            <i class="fa-solid fa-location-dot mt-1 text-highlight"></i>
                            <span>Jl. Raya Sembako No. 88, Kota XAMPP, Indonesia</span>
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-phone text-highlight"></i>
                            <span>+62 812-3456-7890</span>
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-envelope text-highlight"></i>
                            <span>support@tokosembako.com</span>
                        </li>
                    </ul>
                </div>
            </div>
            <hr class="my-4 border-secondary opacity-25">
            <div class="d-flex flex-sm-row flex-column justify-content-between align-items-center gap-2 text-white-50 small">
                <div>&copy; 2026 Toko Sembakoo. All Rights Reserved. Built with CodeIgniter 3 & XAMPP.</div>
                <div>Layanan Administrator: <a href="<?= base_url('auth/login') ?>" class="text-highlight text-decoration-none fw-semibold">Login Admin</a></div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
