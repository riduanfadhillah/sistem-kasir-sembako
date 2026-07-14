<div class="container-fluid p-0">
    <div class="admin-card">
        <div class="d-flex flex-sm-row flex-column justify-content-between align-items-start align-items-sm-center gap-2 mb-4">
            <h5 class="brand-font fw-bold text-dark mb-0"><i class="fa-solid fa-boxes-stacked text-secondary me-2"></i>Semua Produk Sembako</h5>
            <div class="d-flex gap-2">
                <a href="<?= base_url('admin/agen_barang') ?>" class="btn btn-outline-secondary"><i class="fa-solid fa-arrow-left me-1"></i>Kembali ke Penerimaan Agen</a>
                <a href="<?= base_url('admin/add_product') ?>" class="btn btn-admin"><i class="fa-solid fa-plus-circle me-1"></i>Tambah Produk Baru</a>
            </div>
        </div>

        <?php if(empty($products)): ?>
            <div class="text-center py-5 text-muted small">
                <i class="fa-solid fa-box fa-3x mb-2 opacity-30"></i>
                <div>Produk belum ada. Silakan tambahkan produk baru.</div>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table align-middle table-hover">
                    <thead>
                        <tr class="text-muted small uppercase">
                            <th class="ps-3" style="width: 80px;">GAMBAR</th>
                            <th>NAMA PRODUK</th>
                            <th>KATEGORI</th>
                            <th class="text-center">SATUAN</th>
                            <th class="text-end">HARGA</th>
                            <th class="text-center" style="width: 100px;">STOK</th>
                            <th class="text-center" style="width: 130px;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($products as $p): ?>
                            <tr>
                                <td class="ps-3">
                                    <div class="rounded-3 overflow-hidden d-flex align-items-center justify-content-center bg-light border" style="width: 50px; height: 50px;">
                                        <?php 
                                            $img_path = './uploads/' . $p['gambar'];
                                            $show_fallback = TRUE;
                                            if (!empty($p['gambar']) && file_exists($img_path)) {
                                                $show_fallback = FALSE;
                                            }

                                            // Fallback Icons
                                            $fallback_icon = 'fa-basket-shopping';
                                            $fallback_bg = '#e2e8f0';
                                            $fallback_color = '#64748b';
                                            if (stripos($p['nama_produk'], 'beras') !== false) {
                                                $fallback_icon = 'fa-wheat-awn';
                                                $fallback_bg = '#fef3c7';
                                                $fallback_color = '#d97706';
                                            } elseif (stripos($p['nama_produk'], 'minyak') !== false) {
                                                $fallback_icon = 'fa-bottle-droplet';
                                                $fallback_bg = '#fef9c3';
                                                $fallback_color = '#ca8a04';
                                            } elseif (stripos($p['nama_produk'], 'gula') !== false) {
                                                $fallback_icon = 'fa-cubes-stacked';
                                                $fallback_bg = '#ecfeff';
                                                $fallback_color = '#0891b2';
                                            } elseif (stripos($p['nama_produk'], 'indomie') !== false || stripos($p['nama_produk'], 'mie') !== false) {
                                                $fallback_icon = 'fa-bowl-food';
                                                $fallback_bg = '#ffedd5';
                                                $fallback_color = '#ea580c';
                                            }
                                        ?>
                                        <?php if ($show_fallback): ?>
                                            <div class="w-100 h-100 d-flex align-items-center justify-content-center" style="background-color: <?= $fallback_bg ?>; color: <?= $fallback_color ?>;" title="Gambar Default">
                                                <i class="fa-solid <?= $fallback_icon ?>"></i>
                                            </div>
                                        <?php else: ?>
                                            <img src="<?= base_url('uploads/' . $p['gambar']) ?>" class="w-100 h-100 object-fit-cover" alt="img">
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark"><?= $p['nama_produk'] ?></div>
                                    <span class="text-muted small" style="font-size: 0.75rem;">ID Produk: #<?= $p['id_produk'] ?></span>
                                </td>
                                <td>
                                    <span class="badge bg-light border text-dark fw-semibold"><?= $p['nama_kategori'] ?></span>
                                </td>
                                <td class="text-center font-monospace text-muted small"><?= $p['satuan'] ?></td>
                                <td class="text-end font-monospace fw-bold text-teal">Rp <?= number_format($p['harga'], 0, ',', '.') ?></td>
                                <td class="text-center font-monospace">
                                    <?php if ($p['stok'] > 0): ?>
                                        <span class="badge bg-success-subtle text-success border border-success border-opacity-15 font-semibold px-2.5 py-1.5" style="font-size: 0.8rem;"><?= $p['stok'] ?> Pcs</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger-subtle text-danger border border-danger border-opacity-15 font-semibold px-2.5 py-1.5" style="font-size: 0.8rem;">Habis</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="<?= base_url('admin/edit_product/' . $p['id_produk']) ?>" class="btn btn-sm btn-outline-primary border-0 p-2" title="Edit">
                                            <i class="fa-solid fa-pen-to-square fa-lg"></i>
                                        </a>
                                        <a href="<?= base_url('admin/delete_product/' . $p['id_produk']) ?>" class="btn btn-sm btn-outline-danger border-0 p-2" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?');">
                                            <i class="fa-solid fa-trash-can fa-lg"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
