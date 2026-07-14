<div class="container-fluid p-0">
    <div class="row">
        <div class="col-lg-6 mx-auto">
            <div class="admin-card">
                <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-4">
                    <h5 class="brand-font fw-bold text-dark mb-0"><i class="fa-solid fa-pen-to-square text-secondary me-2"></i>Edit Kategori</h5>
                    <a href="<?= base_url('admin/categories') ?>" class="btn btn-sm btn-admin-outline"><i class="fa-solid fa-arrow-left me-1"></i>Kembali</a>
                </div>

                <form action="<?= base_url('admin/edit_category/' . $cat['id_kategori']) ?>" method="POST">
                    <div class="mb-4">
                        <label for="nama_kategori" class="form-label text-muted small fw-bold">NAMA KATEGORI</label>
                        <input type="text" class="form-control" id="nama_kategori" name="nama_kategori" value="<?= set_value('nama_kategori', $cat['nama_kategori']) ?>" required>
                        <?= form_error('nama_kategori', '<small class="text-danger mt-1 d-block">', '</small>') ?>
                    </div>
                    
                    <button type="submit" class="btn btn-admin w-100 py-2.5"><i class="fa-solid fa-save me-1"></i>Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>
</div>
