<div class="container-fluid p-0">
    <div class="row g-4">
        <!-- Form Tambah Kategori -->
        <div class="col-lg-4">
            <div class="admin-card">
                <h5 class="brand-font fw-bold text-dark border-bottom pb-2 mb-3"><i class="fa-solid fa-plus-circle text-secondary me-2"></i>Tambah Kategori Baru</h5>
                
                <form action="<?= base_url('admin/categories') ?>" method="POST">
                    <div class="mb-3">
                        <label for="nama_kategori" class="form-label text-muted small fw-bold">NAMA KATEGORI</label>
                        <input type="text" class="form-control" id="nama_kategori" name="nama_kategori" placeholder="Contoh: Bumbu Dapur" required>
                        <?= form_error('nama_kategori', '<small class="text-danger mt-1 d-block">', '</small>') ?>
                    </div>
                    <button type="submit" class="btn btn-admin w-100"><i class="fa-solid fa-save me-1"></i>Simpan Kategori</button>
                </form>
            </div>
        </div>

        <!-- Daftar Kategori Aktif -->
        <div class="col-lg-8">
            <div class="admin-card">
                <h5 class="brand-font fw-bold text-dark border-bottom pb-2 mb-4"><i class="fa-solid fa-tags text-secondary me-2"></i>Kategori Sembako Aktif</h5>
                
                <?php if(empty($categories)): ?>
                    <div class="text-center py-5 text-muted small">
                        <i class="fa-solid fa-tags fa-3x mb-2 opacity-30"></i>
                        <div>Kategori belum ada. Silakan tambahkan melalui form di samping.</div>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr class="text-muted small uppercase">
                                    <th class="ps-3" style="width: 100px;">ID</th>
                                    <th>NAMA KATEGORI</th>
                                    <th class="text-center" style="width: 150px;">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($categories as $cat): ?>
                                    <tr>
                                        <td class="ps-3 font-monospace fw-bold text-dark">#<?= $cat['id_kategori'] ?></td>
                                        <td class="fw-semibold text-dark"><?= $cat['nama_kategori'] ?></td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-2">
                                                <a href="<?= base_url('admin/edit_category/' . $cat['id_kategori']) ?>" class="btn btn-sm btn-outline-primary border-0 p-2" title="Edit">
                                                    <i class="fa-solid fa-pen-to-square fa-lg"></i>
                                                </a>
                                                <a href="<?= base_url('admin/delete_category/' . $cat['id_kategori']) ?>" class="btn btn-sm btn-outline-danger border-0 p-2" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus kategori ini?');">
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
    </div>
</div>
