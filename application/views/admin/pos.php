<!-- Midtrans Snap.js - dimuat di halaman Kasir agar popup QRIS muncul di sini -->
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="Mid-client-aTwKA7MMPgHLKyUZ"></script>

<style>
    /* Styling khusus untuk layar POS agar ringkas dan fokus */
    .pos-container {
        display: flex;
        gap: 20px;
        align-items: flex-start;
    }
    
    .pos-cart {
        flex: 1;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        padding: 20px;
    }

    .pos-payment {
        width: 350px;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        padding: 20px;
        position: sticky;
        top: 20px;
    }

    .total-display {
        background: var(--primary);
        color: white;
        padding: 20px;
        border-radius: 8px;
        text-align: right;
        margin-bottom: 20px;
    }
    
    .total-display h5 {
        margin: 0;
        font-size: 1.2rem;
        opacity: 0.9;
    }

    .total-display h2 {
        margin: 0;
        font-size: 2.5rem;
        font-weight: 800;
    }

    .table-cart th {
        background: #f8fafc;
        color: var(--text-muted);
        font-size: 0.85rem;
        text-transform: uppercase;
        border-bottom: 2px solid #e2e8f0;
    }

    .table-cart td {
        vertical-align: middle;
    }

    /* Barcode Scanner specific styles */
    #reader {
        width: 100%;
        margin-bottom: 20px;
        display: none;
    }
    /* Sidebar dihilangkan penuh via PHP header, tidak butuh CSS tambahan */
</style>

<!-- Script Quagga2 -->
<script src="https://cdn.jsdelivr.net/npm/@ericblade/quagga2/dist/quagga.min.js"></script>

<div class="d-flex align-items-center mb-4 justify-content-between">
    <div class="d-flex align-items-center">
        <i class="fa-solid fa-cash-register fa-2x me-3" style="color: var(--primary)"></i>
        <div>
            <h2 class="mb-0 fw-bold brand-font">Transaksi Kasir (POS)</h2>
            <span class="text-muted small">Scan barcode atau ketik nama barang untuk menambahkan ke keranjang</span>
        </div>
    </div>
    <div class="d-flex gap-3 align-items-center">
        <a href="<?= base_url('admin') ?>" class="btn btn-outline-secondary fw-bold rounded-pill px-4 shadow-sm">
            <i class="fa-solid fa-house-chimney me-2"></i> Kembali ke Menu Utama
        </a>
        
        <?php if($this->session->flashdata('print_receipt')): ?>
            <div>
                <a href="<?= base_url('admin/cetak_struk/'.$this->session->flashdata('print_receipt')) ?>" target="_blank" class="btn btn-warning btn-lg fw-bold shadow-sm" style="animation: pulse 2s infinite;">
                    <i class="fa-solid fa-print me-2"></i> CETAK STRUK SEKARANG
                </a>
                <style>
                    @keyframes pulse {
                        0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.7); }
                        70% { transform: scale(1.05); box-shadow: 0 0 0 10px rgba(245, 158, 11, 0); }
                        100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(245, 158, 11, 0); }
                    }
                </style>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="pos-container flex-column flex-xl-row">
    <!-- Area Keranjang (Kiri) -->
    <div class="pos-cart">
        <div class="mb-4 position-relative">
            <div class="input-group input-group-lg shadow-sm">
                <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-barcode text-muted"></i></span>
                <!-- Fitur pencarian/scan -->
                <input type="text" id="barcodeInput" class="form-control border-start-0 shadow-none" placeholder="Scan Barcode / Cari Nama Barang (Tekan Enter)..." autofocus autocomplete="off">
                <button class="btn btn-outline-primary" type="button" id="btnToggleScanner" title="Scan menggunakan kamera">
                    <i class="fa-solid fa-camera"></i>
                </button>
            </div>
            
            <div id="reader" class="mt-2 rounded border border-primary overflow-hidden shadow-sm position-relative" style="display:none; background:#000; width:100%; height:300px;">
                <style>
                    #reader video { width: 100%; height: 100%; object-fit: cover; }
                    #reader canvas.drawingBuffer { position: absolute; left: 0; top: 0; width: 100%; height: 100%; object-fit: cover; z-index: 5;}
                </style>
                <div style="position: absolute; top: 50%; left: 10%; right: 10%; height: 2px; background: red; box-shadow: 0 0 10px red; transform: translateY(-50%); z-index: 10;"></div>
            </div>
            
            <!-- Dropdown hasil pencarian manual -->
            <ul class="list-group position-absolute w-100 shadow-lg mt-1 d-none" id="searchResult" style="z-index: 1050; max-height: 400px; overflow-y: auto; border-radius: 0.5rem; top: 100%;">
                <?php foreach($products as $p): ?>
                <li class="list-group-item list-group-item-action product-item py-3 px-4 border-start-0 border-end-0 border-bottom" 
                    data-id="<?= $p['id_produk'] ?>" 
                    data-nama="<?= $p['nama_produk'] ?>" 
                    data-harga="<?= $p['harga'] ?>"
                    data-stok="<?= $p['stok'] ?>"
                    data-barcode="<?= $p['barcode'] ?? '' ?>"
                    style="cursor: pointer; transition: all 0.2s;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <strong class="fs-5 d-block text-dark mb-1"><?= $p['nama_produk'] ?></strong>
                            <?php if(!empty($p['barcode'])): ?>
                                <small class="text-muted"><i class="fa-solid fa-barcode me-1"></i><?= $p['barcode'] ?></small>
                            <?php else: ?>
                                <small class="text-muted fst-italic"><i class="fa-solid fa-barcode me-1"></i>Tanpa Barcode</small>
                            <?php endif; ?>
                            <span class="ms-3 badge bg-<?= $p['stok'] > 0 ? 'success' : 'danger' ?> bg-opacity-10 text-<?= $p['stok'] > 0 ? 'success' : 'danger' ?> border border-<?= $p['stok'] > 0 ? 'success' : 'danger' ?>"><i class="fa-solid fa-box me-1"></i>Stok: <?= $p['stok'] ?></span>
                        </div>
                        <span class="fs-5 fw-bold text-primary">Rp <?= number_format($p['harga'], 0, ',', '.') ?></span>
                    </div>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="table-responsive" style="min-height: 300px;">
            <table class="table table-hover table-cart align-middle">
                <thead>
                    <tr>
                        <th width="45%">Barang</th>
                        <th width="20%">Harga</th>
                        <th width="15%" class="text-center">Qty</th>
                        <th width="20%" class="text-end">Subtotal</th>
                        <th width="5%"></th>
                    </tr>
                </thead>
                <tbody id="cartTableBody">
                    <tr id="emptyCartRow">
                        <td colspan="5" class="text-center text-muted py-5">
                            <i class="fa-solid fa-cart-shopping fa-3x mb-3 opacity-25"></i>
                            <p class="mb-0">Keranjang masih kosong.</p>
                        </td>
                    </tr>
                    <!-- Item masuk ke sini via JS -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Area Pembayaran (Kanan) -->
    <div class="pos-payment">
        <div class="total-display">
            <h5>Total Tagihan</h5>
            <h2 id="totalAmmountDisplay">Rp 0</h2>
        </div>

        <form action="<?= base_url('admin/process_pos') ?>" method="POST" id="formPOS">
            <input type="hidden" name="cart_data" id="cartDataInput">
            <input type="hidden" name="total_belanja" id="totalBelanjaInput" value="0">
            
            <div class="mb-3">
                <label class="form-label fw-bold text-muted small">METODE PEMBAYARAN</label>
                <select class="form-select mb-3" name="metode_pembayaran" id="metodePembayaran">
                    <option value="Tunai">Tunai</option>
                    <option value="QRIS">QRIS</option>
                    <option value="Hutang">Hutang (Kasbon)</option>
                </select>
            </div>

            <div class="mb-3" id="pelangganSection">
                <label class="form-label fw-bold text-muted small">PELANGGAN / PEHUTANG</label>
                <!-- Hidden field untuk dikirim ke server -->
                <input type="hidden" name="id_pelanggan" id="idPelanggan" value="0">

                <div class="position-relative">
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fa-regular fa-user"></i></span>
                        <input type="text" id="pelangganSearch" class="form-control" placeholder="Cari nama pelanggan..." autocomplete="off">
                        <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalPelangganBaru" title="Tambah Pelanggan Baru">
                            <i class="fa-solid fa-user-plus"></i>
                        </button>
                    </div>
                    <!-- Dropdown hasil pencarian pelanggan -->
                    <ul class="list-group position-absolute w-100 shadow mt-1 d-none" id="pelangganResult" style="z-index: 1050; max-height: 200px; overflow-y: auto;">
                        <?php foreach($pelanggan as $p): ?>
                        <li class="list-group-item list-group-item-action pelanggan-item py-2"
                            data-id="<?= $p['id_pelanggan'] ?>"
                            data-nama="<?= $p['nama_pelanggan'] ?>">
                            <i class="fa-regular fa-user me-2 text-muted"></i>
                            <?= $p['nama_pelanggan'] ?>
                            <?php if($p['no_hp'] !== '-'): ?>
                                <small class="text-muted ms-1">(<?= $p['no_hp'] ?>)</small>
                            <?php endif; ?>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div id="selectedPelangganInfo" class="d-none mt-2 p-2 rounded" style="background: #e8f5e9; border: 1px solid #a5d6a7;">
                    <i class="fa-solid fa-circle-check text-success me-1"></i>
                    <span id="selectedPelangganNama" class="fw-bold text-success small"></span>
                    <button type="button" class="btn btn-sm btn-link text-danger p-0 ms-2" id="btnClearPelanggan" style="font-size: 0.75rem;">Ganti</button>
                </div>
                <small class="text-danger d-none" id="errorPelanggan">Hutang wajib pilih pelanggan!</small>
            </div>

            <hr class="my-4" style="opacity: 0.1">

            <div class="mb-3">
                <label class="form-label fw-bold text-muted small">UANG DITERIMA (Rp)</label>
                <div class="input-group input-group-lg">
                    <span class="input-group-text bg-light">Rp</span>
                    <input type="number" class="form-control fw-bold text-end text-success" id="uangBayar" name="uang_bayar" placeholder="0" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold text-muted small">KEMBALIAN</label>
                <input type="text" class="form-control form-control-lg text-end fw-bold bg-light" id="uangKembali" value="Rp 0" readonly style="color: var(--secondary)">
            </div>

            <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold" id="btnSimpan" disabled>
                <i class="fa-solid fa-check-circle me-2"></i> BAYAR SEKARANG
            </button>
        </form>
    </div>
</div>

<!-- Modal Daftar Pelanggan Baru (Dipindahkan ke LUAR form agar tidak konflik) -->
<div class="modal fade" id="modalPelangganBaru" tabindex="-1" aria-labelledby="modalPelangganBaruLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background: var(--primary); color: white;">
                <h5 class="modal-title brand-font" id="modalPelangganBaruLabel"><i class="fa-solid fa-user-plus me-2"></i>Daftar Pelanggan Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="alertModalPelanggan"></div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Pelanggan <span class="text-danger">*</span></label>
                    <input type="text" id="newNamaPelanggan" class="form-control" placeholder="Contoh: Budi Santoso">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">No. HP / WhatsApp</label>
                    <input type="text" id="newNoHp" class="form-control" placeholder="Contoh: 0812-3456-7890">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Alamat</label>
                    <input type="text" id="newAlamat" class="form-control" placeholder="Contoh: Jl. Mawar No. 5">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-success fw-bold" id="btnSimpanPelangganBaru">
                    <i class="fa-solid fa-floppy-disk me-1"></i> Simpan & Pilih
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const barcodeInput = document.getElementById('barcodeInput');
    const searchResult = document.getElementById('searchResult');
    const cartTableBody = document.getElementById('cartTableBody');
    const emptyCartRow = document.getElementById('emptyCartRow');
    const totalAmmountDisplay = document.getElementById('totalAmmountDisplay');
    const totalBelanjaInput = document.getElementById('totalBelanjaInput');
    const cartDataInput = document.getElementById('cartDataInput');
    const uangBayar = document.getElementById('uangBayar');
    const uangKembali = document.getElementById('uangKembali');
    const btnSimpan = document.getElementById('btnSimpan');
    const metodePembayaran = document.getElementById('metodePembayaran');
    const idPelanggan = document.getElementById('idPelanggan');
    const errorPelanggan = document.getElementById('errorPelanggan');

    // Handle Perubahan Metode Pembayaran
    metodePembayaran.addEventListener('change', function() {
        if(this.value === 'Hutang') {
            uangBayar.value = 0;
            uangBayar.readOnly = true;
        } else if(this.value === 'QRIS') {
            uangBayar.value = totalBelanjaInput.value; // set otomatis uang bayar = total kalau QRIS
            uangBayar.readOnly = false;
        } else {
            uangBayar.value = '';
            uangBayar.readOnly = false;
        }
        checkSubmitButton();
    });

    // ============================================
    // LOGIKA PENCARIAN & PENDAFTARAN PELANGGAN
    // ============================================
    const pelangganSearch    = document.getElementById('pelangganSearch');
    const pelangganResult    = document.getElementById('pelangganResult');
    const selectedPelangganInfo = document.getElementById('selectedPelangganInfo');
    const selectedPelangganNama = document.getElementById('selectedPelangganNama');
    const btnClearPelanggan  = document.getElementById('btnClearPelanggan');

    pelangganSearch.addEventListener('input', function() {
        const keyword = this.value.toLowerCase().trim();
        const items = pelangganResult.querySelectorAll('.pelanggan-item');
        let hasMatch = false;

        if(keyword.length > 0) {
            pelangganResult.classList.remove('d-none');
            items.forEach(item => {
                const nama = item.getAttribute('data-nama').toLowerCase();
                if(nama.includes(keyword)) {
                    item.style.display = 'block';
                    hasMatch = true;
                } else {
                    item.style.display = 'none';
                }
            });
            if(!hasMatch) pelangganResult.classList.add('d-none');
        } else {
            pelangganResult.classList.add('d-none');
        }
    });

    pelangganResult.addEventListener('click', function(e) {
        const item = e.target.closest('.pelanggan-item');
        if(item) {
            const id   = item.getAttribute('data-id');
            const nama = item.getAttribute('data-nama');
            selectPelanggan(id, nama);
        }
    });

    btnClearPelanggan.addEventListener('click', function() {
        clearPelanggan();
    });

    function selectPelanggan(id, nama) {
        document.getElementById('idPelanggan').value = id;
        selectedPelangganNama.textContent = nama;
        selectedPelangganInfo.classList.remove('d-none');
        pelangganSearch.classList.add('d-none');
        pelangganSearch.value = '';
        pelangganResult.classList.add('d-none');
        document.querySelector('#pelangganSection .input-group').classList.add('d-none');
        checkSubmitButton();
    }

    function clearPelanggan() {
        document.getElementById('idPelanggan').value = '0';
        selectedPelangganInfo.classList.add('d-none');
        pelangganSearch.classList.remove('d-none');
        document.querySelector('#pelangganSection .input-group').classList.remove('d-none');
        pelangganSearch.focus();
        checkSubmitButton();
    }

    // Simpan pelanggan baru via AJAX
    document.getElementById('btnSimpanPelangganBaru').addEventListener('click', function() {
        const nama   = document.getElementById('newNamaPelanggan').value.trim();
        const no_hp  = document.getElementById('newNoHp').value.trim() || '-';
        const alamat = document.getElementById('newAlamat').value.trim() || '-';
        const alertBox = document.getElementById('alertModalPelanggan');

        if(!nama) {
            alertBox.innerHTML = '<div class="alert alert-danger py-2">Nama pelanggan wajib diisi!</div>';
            return;
        }

        this.disabled = true;
        this.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> Menyimpan...';

        fetch('<?= base_url('admin/add_pelanggan_ajax') ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ nama_pelanggan: nama, no_hp: no_hp, alamat: alamat })
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                // Tambahkan ke dropdown list pelanggan (untuk sesi ini)
                const li = document.createElement('li');
                li.className = 'list-group-item list-group-item-action pelanggan-item py-2';
                li.setAttribute('data-id', data.id);
                li.setAttribute('data-nama', nama);
                li.innerHTML = `<i class="fa-regular fa-user me-2 text-muted"></i>${nama}`;
                pelangganResult.appendChild(li);

                // Otomatis pilih pelanggan yang baru dibuat
                selectPelanggan(data.id, nama);

                // Tutup modal
                bootstrap.Modal.getInstance(document.getElementById('modalPelangganBaru')).hide();
                document.getElementById('newNamaPelanggan').value = '';
                document.getElementById('newNoHp').value = '';
                document.getElementById('newAlamat').value = '';
                alertBox.innerHTML = '';
            } else {
                alertBox.innerHTML = `<div class="alert alert-danger py-2">${data.message}</div>`;
            }
        })
        .catch(() => {
            alertBox.innerHTML = '<div class="alert alert-danger py-2">Terjadi kesalahan, silakan coba lagi.</div>';
        })
        .finally(() => {
            this.disabled = false;
            this.innerHTML = '<i class="fa-solid fa-floppy-disk me-1"></i> Simpan & Pilih';
        });
    });

    // Tutup dropdown pelanggan jika klik di luar
    document.addEventListener('click', function(e) {
        if(!pelangganSearch.contains(e.target) && !pelangganResult.contains(e.target)) {
            pelangganResult.classList.add('d-none');
        }
    });

    let cart = []; // Array untuk menyimpan item

    // Filter list produk saat mengetik
    barcodeInput.addEventListener('input', function() {
        const keyword = this.value.toLowerCase();
        let hasMatch = false;

        if (keyword.length > 0) {
            searchResult.classList.remove('d-none');
            const items = searchResult.querySelectorAll('.product-item');
            
            items.forEach(item => {
                const name = item.getAttribute('data-nama').toLowerCase();
                const barcode = (item.getAttribute('data-barcode') || '').toLowerCase();
                
                if (name.includes(keyword) || (barcode && barcode === keyword)) {
                    item.style.display = 'block';
                    hasMatch = true;
                } else {
                    item.style.display = 'none';
                }
            });

            if (!hasMatch) searchResult.classList.add('d-none');
        } else {
            searchResult.classList.add('d-none');
        }
    });

    // Simulasi klik enter untuk barang pertama jika discan pake scanner
    barcodeInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            const keyword = this.value.trim();
            const visibleItems = Array.from(searchResult.querySelectorAll('.product-item')).filter(item => item.style.display !== 'none');
            
            if (visibleItems.length > 0) {
                // Pilih yang pertama (biasanya kalau scan barcode, hasilnya cuma 1)
                visibleItems[0].click();
            } else if (keyword.length > 0) {
                // Tidak ada produk ditemukan → tawarkan daftar produk baru
                if(confirm('⚠️ Produk dengan barcode/nama "' + keyword + '" belum terdaftar.\n\nIngin mendaftarkan produk baru dengan barcode ini?')) {
                    window.location.href = '<?= base_url('admin/add_product') ?>?barcode=' + encodeURIComponent(keyword);
                } else {
                    this.value = '';
                    this.focus();
                }
            }
        }
    });

    // Scanner Kamera Barcode dengan Quagga2
    const btnToggleScanner = document.getElementById('btnToggleScanner');
    const readerDiv = document.getElementById('reader');
    let isScannerOpen = false;

    function onScanSuccess(decodedText) {
        // Hentikan scan sejenak
        Quagga.stop();
        
        // Masukkan text hasil scan ke input
        barcodeInput.value = decodedText;
        
        // Mainkan suara beep kecil
        const audio = new Audio('data:audio/wav;base64,UklGRl9vT19XQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YU'+Array(1e3).join('123')); 
        audio.play().catch(e=>{});

        // Cari produk berdasarkan barcode persis
        const items = searchResult.querySelectorAll('.product-item');
        let found = false;
        items.forEach(item => {
            const barcode = item.getAttribute('data-barcode');
            if(barcode && barcode === decodedText) {
                // Langsung klik produk
                item.click();
                found = true;
            }
        });

        if(!found) {
            // Barcode tidak ditemukan → tanya user mau daftarkan produk baru
            if(confirm('⚠️ Produk dengan barcode "' + decodedText + '" belum terdaftar.\n\nIngin mendaftarkan produk baru dengan barcode ini?')) {
                window.location.href = '<?= base_url('admin/add_product') ?>?barcode=' + encodeURIComponent(decodedText);
            } else {
                barcodeInput.value = '';
                barcodeInput.focus();
            }
        }

        // Resume scanner setelah 2 detik
        setTimeout(() => {
            if(isScannerOpen) {
                startQuaggaPOS();
            }
        }, 2000);
    }

    function startQuaggaPOS() {
        Quagga.init({
            inputStream: {
                name: "Live",
                type: "LiveStream",
                target: readerDiv,
                constraints: {
                    width: { ideal: 1280 },
                    height: { ideal: 720 },
                    facingMode: "environment"
                }
            },
            locator: {
                patchSize: "medium",
                halfSample: false
            },
            numOfWorkers: navigator.hardwareConcurrency || 4,
            decoder: {
                readers: ["ean_reader", "ean_8_reader", "upc_reader", "upc_e_reader", "code_128_reader"],
                multiple: false
            },
            frequency: 10,
            locate: true
        }, function(err) {
            if (err) {
                console.error(err);
                return;
            }
            Quagga.start();
        });
    }

    // === VALIDASI BARCODE CERDAS (SCAN SEKALI LANGSUNG BISA) ===
    // Terima barcode langsung jika:
    // 1. Error rate rendah (< 0.1) → hasil akurat
    // 2. Panjang digit sesuai format barcode → tidak misread
    let lastAcceptedTime = 0;
    const COOLDOWN_MS = 2000; // jeda 2 detik setelah scan berhasil

    // Panjang digit yang valid per format barcode
    const FORMAT_LENGTH = {
        'ean_reader':     13,
        'ean_8_reader':   8,
        'upc_reader':     12,
        'upc_e_reader':   8,
        'code_128_reader': null, // panjang bebas
    };

    Quagga.onDetected(function(result) {
        if (!result.codeResult || !result.codeResult.code) return;

        const now = Date.now();
        if (now - lastAcceptedTime < COOLDOWN_MS) return; // masih dalam jeda

        const code   = result.codeResult.code;
        const format = result.codeResult.format;

        // Hitung error rate dari decoded digits
        const decoded = (result.codeResult.decodedCodes || []).filter(c => c.error !== undefined);
        const errorRate = decoded.length > 0
            ? decoded.reduce((sum, c) => sum + c.error, 0) / decoded.length
            : 1;

        // 1. Tolak jika error rate terlalu tinggi
        if (errorRate > 0.1) return;

        // 2. Validasi panjang digit sesuai format
        const expectedLen = FORMAT_LENGTH[format];
        if (expectedLen !== null && code.length !== expectedLen) return;

        // ✅ Lolos semua validasi → terima sekarang
        lastAcceptedTime = now;
        onScanSuccess(code);
    });

    btnToggleScanner.addEventListener('click', function() {
        if(!isScannerOpen) {
            readerDiv.style.display = 'block';
            startQuaggaPOS();
            isScannerOpen = true;
            this.classList.remove('btn-outline-primary');
            this.classList.add('btn-danger');
            this.innerHTML = '<i class="fa-solid fa-camera-rotate"></i> Tutup Kamera';
        } else {
            Quagga.stop();
            readerDiv.style.display = 'none';
            isScannerOpen = false;
            this.classList.add('btn-outline-primary');
            this.classList.remove('btn-danger');
            this.innerHTML = '<i class="fa-solid fa-camera"></i>';
        }
    });

    // Menambahkan item ke keranjang
    searchResult.addEventListener('click', function(e) {
        const item = e.target.closest('.product-item');
        if (item) {
            const id = item.getAttribute('data-id');
            const nama = item.getAttribute('data-nama');
            const harga = parseInt(item.getAttribute('data-harga'));
            const stok = parseInt(item.getAttribute('data-stok'));

            addToCart(id, nama, harga, stok);
            
            // Reset input
            barcodeInput.value = '';
            searchResult.classList.add('d-none');
            barcodeInput.focus();
        }
    });

    function addToCart(id, nama, harga, maxStok) {
        // Cek jika sudah ada
        const existingItem = cart.find(i => i.id === id);
        
        if (existingItem) {
            if(existingItem.qty < maxStok) {
                existingItem.qty += 1;
            } else {
                alert('Stok tidak mencukupi!');
            }
        } else {
            cart.push({ id, nama, harga, qty: 1, maxStok });
        }
        
        renderCart();
    }

    function renderCart() {
        if (cart.length > 0) {
            emptyCartRow.style.display = 'none';
        } else {
            emptyCartRow.style.display = 'table-row';
        }

        // Hapus semua row kecuali row kosong
        const rows = cartTableBody.querySelectorAll('.cart-item-row');
        rows.forEach(r => r.remove());

        let totalTagihan = 0;

        cart.forEach((item, index) => {
            const subtotal = item.harga * item.qty;
            totalTagihan += subtotal;

            const tr = document.createElement('tr');
            tr.className = 'cart-item-row';
            tr.innerHTML = `
                <td><strong class="text-dark">${item.nama}</strong></td>
                <td>Rp ${item.harga.toLocaleString('id-ID')}</td>
                <td class="text-center">
                    <input type="number" class="form-control form-control-sm text-center qty-input mx-auto" style="width: 70px" data-index="${index}" value="${item.qty}" min="1" max="${item.maxStok}">
                </td>
                <td class="text-end fw-bold">Rp ${subtotal.toLocaleString('id-ID')}</td>
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-light text-danger btn-remove" data-index="${index}">
                        <i class="fa-solid fa-trash-can"></i>
                    </button>
                </td>
            `;
            cartTableBody.appendChild(tr);
        });

        // Update Total
        totalBelanjaInput.value = totalTagihan;
        totalAmmountDisplay.innerText = 'Rp ' + totalTagihan.toLocaleString('id-ID');
        cartDataInput.value = JSON.stringify(cart);

        calculateChange();
        checkSubmitButton();
    }

    // Event Listener untuk update qty dan hapus
    cartTableBody.addEventListener('input', function(e) {
        if (e.target.classList.contains('qty-input')) {
            const index = e.target.getAttribute('data-index');
            const newQty = parseInt(e.target.value);
            
            if(newQty > 0 && newQty <= cart[index].maxStok) {
                cart[index].qty = newQty;
                renderCart();
            }
        }
    });

    cartTableBody.addEventListener('click', function(e) {
        const btn = e.target.closest('.btn-remove');
        if (btn) {
            const index = btn.getAttribute('data-index');
            cart.splice(index, 1);
            renderCart();
        }
    });

    // Kalkulasi kembalian
    uangBayar.addEventListener('input', calculateChange);

    function calculateChange() {
        const total = parseInt(totalBelanjaInput.value) || 0;
        let bayar = parseInt(uangBayar.value) || 0;
        const metode = metodePembayaran.value;

        // Jika QRIS, otomatis uang bayar ngikutin total
        if(metode === 'QRIS') {
            uangBayar.value = total;
            bayar = total;
        }

        const kembali = bayar - total;

        if (metode === 'Hutang') {
            uangKembali.value = 'Rp 0 (Hutang)';
            uangKembali.classList.remove('text-danger');
            uangKembali.classList.add('text-secondary');
        } else if (kembali >= 0 && total > 0) {
            uangKembali.value = 'Rp ' + kembali.toLocaleString('id-ID');
            uangKembali.classList.remove('text-danger');
            uangKembali.classList.add('text-success');
        } else {
            uangKembali.value = (bayar > 0) ? 'Uang Kurang!' : 'Rp 0';
            uangKembali.classList.add('text-danger');
            uangKembali.classList.remove('text-success');
        }
        
        checkSubmitButton();
    }

    function checkSubmitButton() {
        const total = parseInt(totalBelanjaInput.value) || 0;
        const bayar = parseInt(uangBayar.value) || 0;
        const metode = metodePembayaran.value;
        const pelanggan = idPelanggan.value;

        let isValid = true;

        if(cart.length === 0) isValid = false;

        if(metode === 'Hutang') {
            if(pelanggan == '0') {
                errorPelanggan.classList.remove('d-none');
                isValid = false;
            } else {
                errorPelanggan.classList.add('d-none');
            }
        } else {
            errorPelanggan.classList.add('d-none');
            if(bayar < total) isValid = false;
        }

        btnSimpan.disabled = !isValid;
    }

    // Hindari submit form dengan enter di kolom barcode
    document.getElementById('formPOS').addEventListener('keypress', function(e) {
        if (e.key === 'Enter' && e.target.id !== 'uangBayar') {
            e.preventDefault();
        }
    });

    // ============================================================
    // INTERCEPT FORM SUBMIT: Jika QRIS, proses via AJAX lalu buka
    // popup Midtrans Snap langsung di halaman Kasir ini.
    // ============================================================
    document.getElementById('formPOS').addEventListener('submit', function(e) {
        const metode = metodePembayaran.value;
        if (metode !== 'QRIS') return; // Biarkan form submit biasa untuk Tunai/Hutang

        e.preventDefault(); // Stop redirect ke halaman lain

        // Disable tombol agar tidak double klik
        btnSimpan.disabled = true;
        btnSimpan.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Memproses...';

        // Kirim data ke endpoint AJAX khusus QRIS
        const formData = new FormData(this);

        fetch('<?= base_url('admin/process_pos_qris') ?>', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.snap_token) {
                // Buka popup Midtrans langsung di halaman ini!
                snap.pay(data.snap_token, {
                    onSuccess: function(result) {
                        // Transaksi sukses - arahkan ke kasir dengan notif sukses
                        window.location.href = '<?= base_url('admin/qris_success_ajax') ?>/' + data.id_pesanan;
                    },
                    onPending: function(result) {
                        alert('Pembayaran sedang menunggu konfirmasi.');
                        btnSimpan.disabled = false;
                        btnSimpan.innerHTML = '<i class="fa-solid fa-check-circle me-2"></i> BAYAR SEKARANG';
                    },
                    onError: function(result) {
                        alert('Pembayaran gagal. Silakan coba lagi.');
                        btnSimpan.disabled = false;
                        btnSimpan.innerHTML = '<i class="fa-solid fa-check-circle me-2"></i> BAYAR SEKARANG';
                    },
                    onClose: function() {
                        // User tutup popup tanpa bayar
                        btnSimpan.disabled = false;
                        btnSimpan.innerHTML = '<i class="fa-solid fa-check-circle me-2"></i> BAYAR SEKARANG';
                    }
                });
            } else {
                alert('Gagal membuat token QRIS: ' + (data.message || 'Error tidak diketahui'));
                btnSimpan.disabled = false;
                btnSimpan.innerHTML = '<i class="fa-solid fa-check-circle me-2"></i> BAYAR SEKARANG';
            }
        })
        .catch(err => {
            alert('Terjadi kesalahan koneksi. Coba lagi.');
            btnSimpan.disabled = false;
            btnSimpan.innerHTML = '<i class="fa-solid fa-check-circle me-2"></i> BAYAR SEKARANG';
        });
    });
});
</script>
