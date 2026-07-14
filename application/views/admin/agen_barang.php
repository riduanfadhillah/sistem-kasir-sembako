<div class="container-fluid p-0">
    <div class="admin-card mb-4">
        <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
            <h5 class="brand-font fw-bold text-dark m-0">
                <i class="fa-solid fa-truck-loading text-secondary me-2"></i>Penerimaan Stok Sales
            </h5>
            <div class="d-flex gap-2">
                <a href="<?= base_url('admin/products') ?>" class="btn btn-sm btn-outline-success">
                    <i class="fa-solid fa-box me-1"></i> Daftar Produk
                </a>
                <a href="<?= base_url('admin/add_product') ?>" class="btn btn-sm btn-outline-warning">
                    <i class="fa-solid fa-plus me-1"></i> Tambah Produk Baru
                </a>
                <a href="<?= base_url('admin/riwayat_agen') ?>" class="btn btn-sm btn-outline-primary">
                    <i class="fa-solid fa-clock-rotate-left me-1"></i> Riwayat Kunjungan
                </a>
            </div>
        </div>

        <form action="<?= base_url('admin/proses_agen') ?>" method="POST" enctype="multipart/form-data">
            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <label for="id_agen" class="form-label text-muted small fw-bold">PILIH PERUSAHAAN AGEN</label>
                    <select class="form-select border-primary shadow-sm" id="id_agen" name="id_agen" onchange="window.location.href='<?= base_url('admin/agen_barang?id_agen=') ?>' + this.value;">
                        <option value="">-- Semua Agen --</option>
                        <?php foreach($agens as $agen): ?>
                            <option value="<?= $agen['id_agen'] ?>" <?= (isset($selected_agen) && $selected_agen == $agen['id_agen']) ? 'selected' : '' ?>>
                                <?= $agen['nama_agen'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="nama_sales" class="form-label text-muted small fw-bold">NAMA SALES</label>
                    <input type="text" class="form-control border-primary shadow-sm" id="nama_sales" name="nama_sales" placeholder="Contoh: Budi" required>
                </div>
                <div class="col-md-3">
                    <label for="tanggal" class="form-label text-muted small fw-bold">TANGGAL KUNJUNGAN</label>
                    <input type="date" class="form-control border-primary shadow-sm" id="tanggal" name="tanggal" value="<?= date('Y-m-d') ?>" required>
                </div>
                <div class="col-md-3">
                    <label for="nota" class="form-label text-muted small fw-bold">UPLOAD NOTA (Opsional)</label>
                    <input type="file" class="form-control border-primary shadow-sm" id="nota" name="nota" accept="image/*,.pdf">
                    <small class="text-muted">Maks 5MB (JPG, PNG, PDF)</small>
                </div>
            </div>

            <h6 class="fw-bold mb-3 border-bottom pb-2">Daftar Produk untuk Restok</h6>
            
            <div class="table-responsive mb-4">
                <table class="table table-hover align-middle border">
                    <thead class="table-light text-muted small uppercase">
                        <tr>
                            <th class="ps-3">NAMA PRODUK</th>
                            <th>KATEGORI</th>
                            <th class="text-center">SISA STOK</th>
                            <th class="text-center" style="width: 200px;">STOK MASUK (+)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($products)): ?>
                            <?php foreach($products as $p): ?>
                                <tr>
                                    <td class="ps-3 fw-semibold text-dark">
                                        <?= $p['nama_produk'] ?>
                                        <br><small class="text-muted"><?= $p['satuan'] ?></small>
                                    </td>
                                    <td><span class="badge bg-secondary"><?= $p['nama_kategori'] ?></span></td>
                                    <td class="text-center">
                                        <span class="badge <?= $p['stok'] > 10 ? 'bg-success' : 'bg-danger' ?> fs-6">
                                            <?= $p['stok'] ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <input type="number" class="form-control text-center mx-auto" style="max-width: 120px;" name="stok_masuk[<?= $p['id_produk'] ?>]" min="0" placeholder="0">
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">Data produk belum tersedia.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="row align-items-center mb-4">
                <div class="col-md-6 offset-md-6">
                    <div class="p-3 bg-light rounded border border-warning shadow-sm">
                        <label for="total_pembayaran" class="form-label text-dark fw-bold mb-1"><i class="fa-solid fa-money-bill-wave text-success me-2"></i>Total Pembayaran ke Agen (Rp)</label>
                        <p class="small text-muted mb-2">Opsional. Masukkan jika ada pembayaran tunai/transfer untuk dicatat sebagai <strong>Pengeluaran</strong> di Laporan Keuangan.</p>
                        <div class="input-group">
                            <span class="input-group-text bg-white fw-bold">Rp</span>
                            <input type="number" class="form-control form-control-lg text-end fw-bold font-monospace" id="total_pembayaran" name="total_pembayaran" placeholder="0" min="0">
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-end">
                <button type="submit" class="btn btn-admin btn-lg px-5">
                    <i class="fa-solid fa-save me-2"></i>Simpan & Update Stok
                </button>
            </div>
        </form>
    </div>
</div>
