<div class="container">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= base_url('home') ?>" class="text-teal text-decoration-none">Katalog</a></li>
            <li class="breadcrumb-item active" aria-current="page">Keranjang Belanja</li>
        </ol>
    </nav>

    <h2 class="brand-font fw-bold text-dark mb-4"><i class="fa-solid fa-cart-flatbed text-secondary me-2"></i>Keranjang Belanja Anda</h2>

    <?php if (empty($cart)): ?>
        <!-- Keranjang Kosong -->
        <div class="text-center py-5 my-4 premium-card">
            <i class="fa-solid fa-cart-shopping fa-5x text-muted mb-3 opacity-30"></i>
            <h4 class="brand-font fw-bold text-muted">Keranjang Belanja Anda Kosong</h4>
            <p class="text-muted-50 max-width-md mx-auto px-3">Anda belum menambahkan produk sembako apa pun ke keranjang belanja Anda. Silakan jelajahi katalog kami untuk menemukan penawaran menarik.</p>
            <a href="<?= base_url('home') ?>" class="btn btn-premium mt-3"><i class="fa-solid fa-bag-shopping me-2"></i>Mulai Berbelanja</a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <!-- List Item di Keranjang -->
            <div class="col-lg-8">
                <div class="premium-card p-4">
                    <form action="<?= base_url('home/update_cart') ?>" method="POST">
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead>
                                    <tr class="text-muted small uppercase">
                                        <th style="min-width: 250px;">PRODUK</th>
                                        <th class="text-center">HARGA SATUAN</th>
                                        <th class="text-center" style="width: 120px;">JUMLAH</th>
                                        <th class="text-end">SUBTOTAL</th>
                                        <th class="text-center" style="width: 60px;">AKSI</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $total_belanja = 0;
                                        $cart_count = 0;
                                        foreach ($cart as $item): 
                                            $subtotal = $item['price'] * $item['qty'];
                                            $total_belanja += $subtotal;
                                            $cart_count += $item['qty'];

                                            // Fallback icon for image
                                            $fallback_icon = 'fa-basket-shopping';
                                            $fallback_bg = '#e2e8f0';
                                            $fallback_color = '#64748b';
                                            if (stripos($item['name'], 'beras') !== false) {
                                                $fallback_icon = 'fa-wheat-awn';
                                                $fallback_bg = '#fef3c7';
                                                $fallback_color = '#d97706';
                                            } elseif (stripos($item['name'], 'minyak') !== false) {
                                                $fallback_icon = 'fa-bottle-droplet';
                                                $fallback_bg = '#fef9c3';
                                                $fallback_color = '#ca8a04';
                                            } elseif (stripos($item['name'], 'gula') !== false) {
                                                $fallback_icon = 'fa-cubes-stacked';
                                                $fallback_bg = '#ecfeff';
                                                $fallback_color = '#0891b2';
                                            } elseif (stripos($item['name'], 'indomie') !== false || stripos($item['name'], 'mie') !== false) {
                                                $fallback_icon = 'fa-bowl-food';
                                                $fallback_bg = '#ffedd5';
                                                $fallback_color = '#ea580c';
                                            }
                                            
                                            $img_path = './uploads/' . $item['image'];
                                            $show_fallback = TRUE;
                                            if (!empty($item['image']) && file_exists($img_path)) {
                                                $show_fallback = FALSE;
                                            }
                                    ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    <!-- Image Thumbnail -->
                                                    <div class="rounded-3 overflow-hidden d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; border: 1px solid var(--card-border); flex-shrink: 0;">
                                                        <?php if ($show_fallback): ?>
                                                            <div class="w-100 h-100 d-flex align-items-center justify-content-center" style="background-color: <?= $fallback_bg ?>; color: <?= $fallback_color ?>;">
                                                                <i class="fa-solid <?= $fallback_icon ?> fa-lg"></i>
                                                            </div>
                                                        <?php else: ?>
                                                            <img src="<?= base_url('uploads/' . $item['image']) ?>" class="w-100 h-100 object-fit-cover" alt="<?= $item['name'] ?>">
                                                        <?php endif; ?>
                                                    </div>
                                                    <div>
                                                        <h6 class="brand-font fw-bold mb-0 text-dark"><?= $item['name'] ?></h6>
                                                        <span class="small font-monospace text-muted"><?= $item['unit'] ?></span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center font-monospace text-dark">Rp <?= number_format($item['price'], 0, ',', '.') ?></td>
                                            <td>
                                                <input type="number" name="qty[<?= $item['id'] ?>]" class="form-control text-center font-monospace" value="<?= $item['qty'] ?>" min="1" required style="padding: 6px 10px;">
                                            </td>
                                            <td class="text-end font-monospace fw-bold text-teal">Rp <?= number_format($subtotal, 0, ',', '.') ?></td>
                                            <td class="text-center">
                                                <a href="<?= base_url('home/remove_from_cart/' . $item['id']) ?>" class="btn btn-sm btn-outline-danger border-0 rounded-circle p-2" title="Hapus barang">
                                                    <i class="fa-solid fa-trash-can fa-lg"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <a href="<?= base_url('home') ?>" class="btn btn-premium-outline"><i class="fa-solid fa-arrow-left me-2"></i>Tambah Belanjaan</a>
                            <button type="submit" class="btn btn-premium"><i class="fa-solid fa-rotate me-2"></i>Perbarui Keranjang</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Ringkasan Belanja -->
            <div class="col-lg-4">
                <div class="premium-card p-4">
                    <h5 class="brand-font fw-bold text-dark border-bottom pb-2 mb-3"><i class="fa-solid fa-file-invoice-dollar text-secondary me-2"></i>Ringkasan Belanja</h5>
                    
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted">Total Jumlah Barang</span>
                        <span class="fw-bold text-dark"><?= $cart_count ?> Pcs</span>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4 pt-3 border-top">
                        <span class="text-dark fw-bold">Total Belanja</span>
                        <span class="fs-4 fw-extrabold text-teal brand-font">Rp <?= number_format($total_belanja, 0, ',', '.') ?></span>
                    </div>

                    <div class="alert alert-info border-0 rounded-3 small mb-4">
                        <i class="fa-solid fa-circle-info text-info fa-lg me-2"></i>
                        <span>Anda dapat memilih opsi pembayaran <strong>Tunai</strong> atau mengajukan **Hutang** di halaman checkout berikutnya.</span>
                    </div>

                    <a href="<?= base_url('home/checkout') ?>" class="btn btn-premium w-100 py-3 text-uppercase fw-bold"><i class="fa-solid fa-cash-register me-2"></i>Lanjut Ke Checkout</a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
