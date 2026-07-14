<div class="container-fluid p-0">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="admin-card">
                <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-4">
                    <h5 class="brand-font fw-bold text-dark mb-0"><i class="fa-solid fa-pen-to-square text-secondary me-2"></i>Edit Data Produk</h5>
                    <a href="<?= base_url('admin/products') ?>" class="btn btn-sm btn-admin-outline"><i class="fa-solid fa-arrow-left me-1"></i>Kembali</a>
                </div>

                <form action="<?= base_url('admin/edit_product/' . $product['id_produk']) ?>" method="POST" enctype="multipart/form-data">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="nama_produk" class="form-label text-muted small fw-bold">NAMA PRODUK</label>
                            <input type="text" class="form-control" id="nama_produk" name="nama_produk" value="<?= set_value('nama_produk', $product['nama_produk']) ?>" required>
                            <?= form_error('nama_produk', '<small class="text-danger">', '</small>') ?>
                        </div>
                        <div class="col-md-4">
                            <label for="barcode" class="form-label text-muted small fw-bold">BARCODE</label>
                            <div class="input-group">
                                <input type="text" class="form-control font-monospace" id="barcode" name="barcode" value="<?= set_value('barcode', $product['barcode'] ?? '') ?>">
                                <button class="btn btn-outline-secondary" type="button" data-bs-toggle="modal" data-bs-target="#scannerModal" id="btnOpenScanner"><i class="fa-solid fa-camera"></i></button>
                            </div>
                            <div class="form-text small" style="font-size: 0.65rem;">Scan alat atau ketik manual</div>
                        </div>
                        <div class="col-md-2">
                            <label for="id_kategori" class="form-label text-muted small fw-bold">KATEGORI</label>
                            <div class="input-group">
                                <select class="form-select form-control" id="id_kategori" name="id_kategori" required>
                                    <option value="">-- Pilih --</option>
                                    <?php foreach($categories as $cat): ?>
                                        <option value="<?= $cat['id_kategori'] ?>" <?= set_select('id_kategori', $cat['id_kategori'], ($cat['id_kategori'] == $product['id_kategori']) ? TRUE : FALSE) ?>><?= $cat['nama_kategori'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button class="btn btn-outline-primary px-2" type="button" data-bs-toggle="modal" data-bs-target="#kategoriModal" title="Tambah Kategori"><i class="fa-solid fa-plus"></i></button>
                            </div>
                            <?= form_error('id_kategori', '<small class="text-danger">', '</small>') ?>
                        </div>
                        <div class="col-md-2">
                            <label for="id_agen" class="form-label text-muted small fw-bold">AGEN</label>
                            <div class="input-group">
                                <select class="form-select form-control" id="id_agen" name="id_agen">
                                    <option value="">-- Pilih --</option>
                                    <?php foreach($agens as $agen): ?>
                                        <option value="<?= $agen['id_agen'] ?>" <?= set_select('id_agen', $agen['id_agen'], ($agen['id_agen'] == $product['id_agen']) ? TRUE : FALSE) ?>><?= $agen['nama_agen'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button class="btn btn-outline-success px-2" type="button" data-bs-toggle="modal" data-bs-target="#agenModal" title="Tambah Agen"><i class="fa-solid fa-plus"></i></button>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="harga" class="form-label text-muted small fw-bold">HARGA JUAL (RP)</label>
                            <input type="number" class="form-control font-monospace" id="harga" name="harga" value="<?= set_value('harga', (int)$product['harga']) ?>" required>
                            <?= form_error('harga', '<small class="text-danger">', '</small>') ?>
                        </div>
                        <div class="col-md-4">
                            <label for="stok" class="form-label text-muted small fw-bold">STOK</label>
                            <input type="number" class="form-control font-monospace" id="stok" name="stok" value="<?= set_value('stok', $product['stok']) ?>" required>
                            <?= form_error('stok', '<small class="text-danger">', '</small>') ?>
                        </div>
                        <div class="col-md-4">
                            <label for="satuan" class="form-label text-muted small fw-bold">SATUAN</label>
                            <input type="text" class="form-control" id="satuan" name="satuan" value="<?= set_value('satuan', $product['satuan']) ?>" required>
                            <?= form_error('satuan', '<small class="text-danger">', '</small>') ?>
                        </div>
                    </div>

                    <!-- Preview Gambar Saat Ini -->
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold d-block">GAMBAR SAAT INI</label>
                        <div class="rounded-3 overflow-hidden d-flex align-items-center justify-content-center bg-light border mb-2" style="width: 100px; height: 100px;">
                            <?php 
                                $img_path = './uploads/' . $product['gambar'];
                                if (!empty($product['gambar']) && file_exists($img_path)): 
                            ?>
                                <img src="<?= base_url('uploads/' . $product['gambar']) ?>" class="w-100 h-100 object-fit-cover" alt="current-img">
                            <?php else: ?>
                                <div class="small text-muted font-monospace text-center p-2">Tidak Ada Foto</div>
                            <?php endif; ?>
                        </div>
                        
                        <label for="gambar" class="form-label text-muted small fw-bold">GANTI GAMBAR (OPSIONAL)</label>
                        <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
                        <div class="form-text small text-muted">Format gambar: gif, jpg, jpeg, png. Ukuran maksimum 2MB. Biarkan kosong jika tidak ingin mengganti gambar.</div>
                    </div>

                    <div class="mb-4">
                        <label for="deskripsi" class="form-label text-muted small fw-bold">DESKRIPSI PRODUK</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4"><?= set_value('deskripsi', $product['deskripsi']) ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-admin w-100 py-2.5"><i class="fa-solid fa-save me-1"></i>Simpan Pembaruan</button>
                </form>
            </div>
        </div>
    </div>
    </div>
</div>

<!-- Modal Scanner -->
<div class="modal fade" id="scannerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fa-solid fa-camera me-2"></i>Scan Barcode Kamera</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" id="btnCloseScanner"></button>
            </div>
            <div class="modal-body text-center position-relative">
                <!-- Video Element untuk ZXing -->
                <div class="overflow-hidden rounded-3 border border-3 border-primary position-relative" style="background: #000; width: 100%; height: 300px;">
                    <video id="videoElem" style="width: 100%; height: 100%; object-fit: cover;"></video>
                    <!-- Laser Line Overlay -->
                    <div style="position: absolute; top: 50%; left: 10%; right: 10%; height: 2px; background: red; box-shadow: 0 0 10px red; transform: translateY(-50%); z-index: 10;"></div>
                    <div style="position: absolute; top: 10%; bottom: 10%; left: 20%; right: 20%; border: 2px solid rgba(255,255,255,0.5); z-index: 9; border-radius: 10px;"></div>
                </div>
                <p class="mt-3 small text-muted">Arahkan garis merah tepat ke tengah barcode.</p>
                <div class="mt-2">
                    <select id="cameraSelect" class="form-select form-select-sm"></select>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/@zxing/library@latest"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        let selectedDeviceId;
        const codeReader = new ZXing.BrowserMultiFormatReader();
        const modal = document.getElementById('scannerModal');
        const barcodeInput = document.getElementById('barcode');
        const cameraSelect = document.getElementById('cameraSelect');

        // Dapatkan daftar kamera
        codeReader.listVideoInputDevices()
            .then((videoInputDevices) => {
                if (videoInputDevices.length >= 1) {
                    videoInputDevices.forEach((element) => {
                        const sourceOption = document.createElement('option');
                        sourceOption.text = element.label || `Camera ${cameraSelect.length + 1}`;
                        sourceOption.value = element.deviceId;
                        cameraSelect.appendChild(sourceOption);
                    });
                    
                    selectedDeviceId = videoInputDevices[0].deviceId;
                    for (let i = 0; i < videoInputDevices.length; i++) {
                        if (videoInputDevices[i].label.toLowerCase().includes('back') || videoInputDevices[i].label.toLowerCase().includes('environment')) {
                            selectedDeviceId = videoInputDevices[i].deviceId;
                            cameraSelect.value = selectedDeviceId;
                            break;
                        }
                    }
                }
            })
            .catch((err) => {
                console.error(err);
            });

        cameraSelect.addEventListener('change', () => {
            selectedDeviceId = cameraSelect.value;
            codeReader.reset();
            startScanning();
        });

        function startScanning() {
            codeReader.decodeFromVideoDevice(selectedDeviceId, 'videoElem', (result, err) => {
                if (result) {
                    barcodeInput.value = result.text;
                    codeReader.reset();
                    
                    const audio = new Audio('data:audio/wav;base64,UklGRl9vT19XQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YU'+Array(1e3).join('123')); 
                    audio.play().catch(e=>{});

                    bootstrap.Modal.getInstance(modal).hide();
                }
                if (err && !(err instanceof ZXing.NotFoundException)) {
                    console.error(err);
                }
            });
        }

        modal.addEventListener('shown.bs.modal', function () {
            startScanning();
        });

        modal.addEventListener('hidden.bs.modal', function () {
            codeReader.reset();
        });
    });

    // Kategori & Agen AJAX
    function simpanKategori() {
        const nama = document.getElementById('newNamaKategori').value;
        if(!nama) return alert('Nama tidak boleh kosong');
        fetch('<?= base_url("admin/add_kategori_ajax") ?>', {
            method: 'POST', body: JSON.stringify({nama_kategori: nama})
        }).then(res=>res.json()).then(data=>{
            if(data.success) {
                const sel = document.getElementById('id_kategori');
                sel.add(new Option(data.nama, data.id, true, true));
                bootstrap.Modal.getInstance(document.getElementById('kategoriModal')).hide();
                document.getElementById('newNamaKategori').value = '';
            } else alert(data.message);
        });
    }

    function simpanAgen() {
        const nama = document.getElementById('newNamaAgen').value;
        if(!nama) return alert('Nama tidak boleh kosong');
        fetch('<?= base_url("admin/add_agen_ajax") ?>', {
            method: 'POST', body: JSON.stringify({nama_agen: nama})
        }).then(res=>res.json()).then(data=>{
            if(data.success) {
                const sel = document.getElementById('id_agen');
                sel.add(new Option(data.nama, data.id, true, true));
                bootstrap.Modal.getInstance(document.getElementById('agenModal')).hide();
                document.getElementById('newNamaAgen').value = '';
            } else alert(data.message);
        });
    }
</script>

<!-- Modals -->
<div class="modal fade" id="kategoriModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-header"><h6 class="modal-title">Tambah Kategori</h6><button class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <input type="text" id="newNamaKategori" class="form-control" placeholder="Nama Kategori">
            </div>
            <div class="modal-footer"><button class="btn btn-primary btn-sm" onclick="simpanKategori()">Simpan</button></div>
        </div>
    </div>
</div>
<div class="modal fade" id="agenModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-header"><h6 class="modal-title">Tambah Agen</h6><button class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <input type="text" id="newNamaAgen" class="form-control" placeholder="Nama Agen">
            </div>
            <div class="modal-footer"><button class="btn btn-primary btn-sm" onclick="simpanAgen()">Simpan</button></div>
        </div>
    </div>
</div>
