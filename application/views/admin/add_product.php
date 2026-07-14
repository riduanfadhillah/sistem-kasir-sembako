<div class="container-fluid p-0">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="admin-card">
                <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-4">
                    <h5 class="brand-font fw-bold text-dark mb-0"><i class="fa-solid fa-plus-circle text-secondary me-2"></i>Tambah Produk Baru</h5>
                    <a href="<?= base_url('admin/products') ?>" class="btn btn-sm btn-admin-outline"><i class="fa-solid fa-arrow-left me-1"></i>Kembali</a>
                </div>

                <!-- Form Upload Multi-part -->
                <form action="<?= base_url('admin/add_product') ?>" method="POST" enctype="multipart/form-data">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="nama_produk" class="form-label text-muted small fw-bold">NAMA PRODUK</label>
                            <input type="text" class="form-control" id="nama_produk" name="nama_produk" placeholder="Contoh: Beras Pandan Wangi 5kg" value="<?= set_value('nama_produk') ?>" required>
                            <?= form_error('nama_produk', '<small class="text-danger">', '</small>') ?>
                        </div>
                        <div class="col-md-4">
                            <label for="barcode" class="form-label text-muted small fw-bold">BARCODE (KODE BARANG)</label>
                            <div class="input-group">
                                <input type="text" class="form-control font-monospace" id="barcode" name="barcode" placeholder="Scan/ketik barcode" value="<?= set_value('barcode', $this->input->get('barcode', TRUE)) ?>">
                                <button class="btn btn-outline-secondary" type="button" data-bs-toggle="modal" data-bs-target="#scannerModal" id="btnOpenScanner"><i class="fa-solid fa-camera"></i></button>
                            </div>
                            <div class="form-text small" style="font-size: 0.65rem;">Bisa discan pakai alat/kamera.</div>
                        </div>
                        <div class="col-md-2">
                            <label for="id_kategori" class="form-label text-muted small fw-bold">KATEGORI</label>
                            <div class="input-group">
                                <select class="form-select form-control" id="id_kategori" name="id_kategori" required>
                                    <option value="">-- Pilih --</option>
                                    <?php foreach($categories as $cat): ?>
                                        <option value="<?= $cat['id_kategori'] ?>" <?= set_select('id_kategori', $cat['id_kategori']) ?>><?= $cat['nama_kategori'] ?></option>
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
                                        <option value="<?= $agen['id_agen'] ?>" <?= set_select('id_agen', $agen['id_agen']) ?>><?= $agen['nama_agen'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button class="btn btn-outline-success px-2" type="button" data-bs-toggle="modal" data-bs-target="#agenModal" title="Tambah Agen"><i class="fa-solid fa-plus"></i></button>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="harga" class="form-label text-muted small fw-bold">HARGA JUAL (RP)</label>
                            <input type="number" class="form-control font-monospace" id="harga" name="harga" placeholder="Contoh: 15000" value="<?= set_value('harga') ?>" required>
                            <?= form_error('harga', '<small class="text-danger">', '</small>') ?>
                        </div>
                        <div class="col-md-4">
                            <label for="stok" class="form-label text-muted small fw-bold">STOK AWAL</label>
                            <input type="number" class="form-control font-monospace" id="stok" name="stok" placeholder="Contoh: 50" value="<?= set_value('stok') ?>" required>
                            <?= form_error('stok', '<small class="text-danger">', '</small>') ?>
                        </div>
                        <div class="col-md-4">
                            <label for="satuan" class="form-label text-muted small fw-bold">SATUAN</label>
                            <input type="text" class="form-control" id="satuan" name="satuan" placeholder="Contoh: Pcs, Kg, Karung" value="<?= set_value('satuan') ?>" required>
                            <?= form_error('satuan', '<small class="text-danger">', '</small>') ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="gambar" class="form-label text-muted small fw-bold">FOTO / GAMBAR PRODUK</label>
                        <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
                        <div class="form-text small text-muted">Format gambar: gif, jpg, jpeg, png. Ukuran maksimum 2MB.</div>
                    </div>

                    <div class="mb-4">
                        <label for="deskripsi" class="form-label text-muted small fw-bold">DESKRIPSI PRODUK</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" placeholder="Keterangan lengkap produk sembako..."><?= set_value('deskripsi') ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-admin w-100 py-2.5"><i class="fa-solid fa-save me-1"></i>Simpan Produk Baru</button>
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
                <style>
                    #quaggaContainer video { width: 100%; height: 100%; object-fit: cover; }
                    #quaggaContainer canvas.drawingBuffer { position: absolute; left: 0; top: 0; width: 100%; height: 100%; object-fit: cover; z-index: 5;}
                </style>
                <!-- Video Element untuk Quagga -->
                <div id="quaggaContainer" class="overflow-hidden rounded-3 border border-3 border-primary position-relative" style="background: #000; width: 100%; height: 300px;">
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

<script src="https://cdn.jsdelivr.net/npm/@ericblade/quagga2/dist/quagga.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        let selectedDeviceId = null;
        let isScanning = false;
        const modal = document.getElementById('scannerModal');
        const barcodeInput = document.getElementById('barcode');
        const cameraSelect = document.getElementById('cameraSelect');

        // Populate camera list
        navigator.mediaDevices.enumerateDevices().then(function(devices) {
            const videoDevices = devices.filter(device => device.kind === 'videoinput');
            videoDevices.forEach(function(device, index) {
                const option = document.createElement('option');
                option.value = device.deviceId;
                option.text = device.label || 'Camera ' + (index + 1);
                cameraSelect.appendChild(option);
                
                if(device.label.toLowerCase().includes('back') || device.label.toLowerCase().includes('environment')) {
                    selectedDeviceId = device.deviceId;
                    cameraSelect.value = selectedDeviceId;
                }
            });
            if(!selectedDeviceId && videoDevices.length > 0) {
                selectedDeviceId = videoDevices[0].deviceId;
            }
        });

        cameraSelect.addEventListener('change', function() {
            selectedDeviceId = this.value;
            if(isScanning) {
                Quagga.stop();
                setTimeout(startQuagga, 500);
            }
        });

        function startQuagga() {
            isScanning = true;
            Quagga.init({
                inputStream: {
                    name: "Live",
                    type: "LiveStream",
                    target: document.querySelector('#quaggaContainer'),
                    constraints: {
                        width: { min: 640 },
                        height: { min: 480 },
                        facingMode: "environment",
                        deviceId: selectedDeviceId ? { exact: selectedDeviceId } : undefined
                    }
                },
                locator: {
                    patchSize: "medium",
                    halfSample: true
                },
                numOfWorkers: navigator.hardwareConcurrency || 2,
                decoder: {
                    readers: ["ean_reader", "ean_8_reader", "upc_reader", "upc_e_reader", "code_128_reader", "code_39_reader"]
                },
                locate: true
            }, function(err) {
                if (err) {
                    console.error(err);
                    return;
                }
                Quagga.start();
            });

            Quagga.onDetected(function(result) {
                if (result.codeResult && result.codeResult.code) {
                    barcodeInput.value = result.codeResult.code;
                    
                    const audio = new Audio('data:audio/wav;base64,UklGRl9vT19XQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YU'+Array(1e3).join('123')); 
                    audio.play().catch(e=>{});

                    Quagga.stop();
                    isScanning = false;
                    bootstrap.Modal.getInstance(modal).hide();
                }
            });
        }

        modal.addEventListener('shown.bs.modal', function () {
            startQuagga();
        });

        modal.addEventListener('hidden.bs.modal', function () {
            if(isScanning) {
                Quagga.stop();
                isScanning = false;
            }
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

<script>
    // Auto-fill barcode dari URL param (diarahkan dari halaman POS)
    document.addEventListener('DOMContentLoaded', function() {
        const urlParams = new URLSearchParams(window.location.search);
        const barcodeFromPOS = urlParams.get('barcode');
        if (barcodeFromPOS) {
            const barcodeField = document.getElementById('barcode');
            if (barcodeField && !barcodeField.value) {
                barcodeField.value = barcodeFromPOS;
            }
            // Tampilkan notif info di atas form
            const cardEl = document.querySelector('.admin-card');
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-info alert-dismissible fade show mb-4';
            alertDiv.style.borderLeft = '4px solid #0dcaf0';
            alertDiv.innerHTML = `
                <i class="fa-solid fa-barcode me-2"></i>
                <strong>Barcode dari Scanner POS:</strong> Kode <code>${barcodeFromPOS}</code> telah diisi otomatis. Lengkapi data produk lalu simpan.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            cardEl.insertBefore(alertDiv, cardEl.firstChild);
            // Fokus ke field nama produk
            document.getElementById('nama_produk').focus();
        }
    });
</script>
