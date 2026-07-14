<style>
    .qris-wrapper {
        min-height: 80vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .qris-card {
        background: #fff;
        border-radius: 24px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.12);
        padding: 50px 40px;
        text-align: center;
        max-width: 480px;
        width: 100%;
        animation: fadeInUp 0.5s ease;
    }
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .qris-icon {
        width: 90px;
        height: 90px;
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        border-radius: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 24px;
        animation: pulse-icon 2s infinite;
    }
    @keyframes pulse-icon {
        0%   { box-shadow: 0 0 0 0 rgba(99, 102, 241, 0.5); }
        70%  { box-shadow: 0 0 0 18px rgba(99, 102, 241, 0); }
        100% { box-shadow: 0 0 0 0 rgba(99, 102, 241, 0); }
    }
    .spinner-loading {
        display: inline-block;
        width: 14px;
        height: 14px;
        border: 2px solid rgba(255,255,255,0.5);
        border-top-color: #fff;
        border-radius: 50%;
        animation: spin 0.8s linear infinite;
        margin-right: 8px;
        vertical-align: middle;
    }
    @keyframes spin { to { transform: rotate(360deg); } }
</style>

<div class="qris-wrapper">
    <div class="qris-card">
        <div class="qris-icon">
            <i class="fa-solid fa-qrcode fa-2x text-white"></i>
        </div>
        <h4 class="fw-bold mb-2" style="color: #1e1e2e;">Pembayaran QRIS</h4>
        <p class="text-muted mb-1">Pesanan #<?= $id_pesanan ?></p>
        <p class="text-muted mb-4 small">Kode QR sedang disiapkan, jendela pembayaran akan terbuka otomatis...</p>

        <div id="statusArea">
            <div class="d-flex align-items-center justify-content-center gap-2 text-primary fw-semibold mb-4">
                <span class="spinner-loading"></span> Membuka jendela pembayaran...
            </div>
        </div>

        <div class="d-flex gap-3 justify-content-center">
            <button class="btn btn-primary rounded-pill px-4 fw-bold" id="pay-button" style="display:none;">
                <i class="fa-solid fa-expand me-2"></i> Tampilkan Ulang QRIS
            </button>
            <a href="<?= base_url('admin/pos') ?>" class="btn btn-outline-secondary rounded-pill px-4">
                <i class="fa-solid fa-arrow-left me-2"></i> Kembali ke Kasir
            </a>
        </div>
    </div>
</div>

<!-- Midtrans Snap.js -->
<script src="<?= $is_production ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' ?>" 
        data-client-key="<?= $client_key ?>"></script>

<script>
    const snapToken = '<?= $snap_token ?>';
    const successUrl = '<?= base_url('admin/qris_success/'.$id_pesanan) ?>';
    const payBtn = document.getElementById('pay-button');
    const statusArea = document.getElementById('statusArea');

    function openSnap() {
        snap.pay(snapToken, {
            onSuccess: function(result) {
                statusArea.innerHTML = '<div class="alert alert-success fw-semibold"><i class="fa-solid fa-circle-check me-2"></i>Pembayaran Berhasil! Mengalihkan...</div>';
                setTimeout(() => { window.location.href = successUrl; }, 1500);
            },
            onPending: function(result) {
                statusArea.innerHTML = '<div class="alert alert-warning fw-semibold"><i class="fa-solid fa-clock me-2"></i>Menunggu pembayaran dari pelanggan...</div>';
                payBtn.style.display = 'inline-block';
            },
            onError: function(result) {
                statusArea.innerHTML = '<div class="alert alert-danger fw-semibold"><i class="fa-solid fa-circle-xmark me-2"></i>Pembayaran gagal. Silakan coba lagi.</div>';
                payBtn.style.display = 'inline-block';
            },
            onClose: function() {
                statusArea.innerHTML = '<div class="alert alert-secondary fw-semibold"><i class="fa-solid fa-info-circle me-2"></i>Jendela ditutup. Tekan tombol di bawah untuk membuka ulang.</div>';
                payBtn.style.display = 'inline-block';
            }
        });
    }

    // Auto buka popup saat halaman selesai dimuat
    window.addEventListener('load', function() {
        setTimeout(openSnap, 800);
    });

    payBtn.addEventListener('click', openSnap);
</script>
