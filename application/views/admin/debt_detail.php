<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="brand-font fw-bold text-dark mb-0"><i class="fa-solid fa-receipt text-secondary me-2"></i>Kelola Angsuran Hutang #<?= $debt['id_hutang'] ?></h5>
        <a href="<?= base_url('admin/debts') ?>" class="btn btn-sm btn-admin-outline"><i class="fa-solid fa-arrow-left me-1"></i>Kembali ke Daftar</a>
    </div>

    <div class="row g-4">
        <!-- Form Bayar Cicilan & Info Utama -->
        <div class="col-lg-5">
            <!-- Informasi Utama -->
            <div class="admin-card mb-4">
                <h5 class="brand-font fw-bold text-dark border-bottom pb-2 mb-3"><i class="fa-solid fa-user-shield text-secondary me-2"></i>Informasi Buku Hutang</h5>
                <ul class="list-unstyled small text-muted d-flex flex-column gap-2.5 mb-0">
                    <li>Nama Pelanggan: <strong class="text-dark"><?= $debt['nama_pelanggan'] ?></strong></li>
                    <li>Nomor HP / WhatsApp: <strong class="text-dark font-monospace"><?= $debt['no_hp'] ?></strong></li>
                    <li>Kode Pesanan Terkait: <a href="<?= base_url('admin/order_detail/' . $debt['id_pesanan']) ?>" class="text-teal text-decoration-none fw-bold">#<?= $debt['id_pesanan'] ?></a></li>
                    <li>Tanggal Transaksi: <strong class="text-dark"><?= date('d M Y H:i', strtotime($debt['tanggal_pesanan'])) ?> WIB</strong></li>
                    <li class="border-top pt-2 mt-2">Hutang Awal Belanja: <strong class="text-dark font-monospace text-muted">Rp <?= number_format($debt['jumlah_hutang'], 0, ',', '.') ?></strong></li>
                    <li>Sisa Piutang Aktif: <strong class="text-danger font-monospace fs-5">Rp <?= number_format($debt['sisa_hutang'], 0, ',', '.') ?></strong></li>
                    <li>Status Hutang: 
                        <?php if($debt['status_hutang'] == 'lunas'): ?>
                            <span class="badge bg-success-subtle text-success border border-success border-opacity-15 px-3 py-1">Lunas</span>
                        <?php else: ?>
                            <span class="badge bg-danger-subtle text-danger border border-danger border-opacity-15 px-3 py-1">Belum Lunas</span>
                        <?php endif; ?>
                    </li>
                </ul>
            </div>

            <!-- Form Pencatatan Angsuran -->
            <?php if($debt['status_hutang'] == 'belum lunas'): ?>
                <div class="admin-card">
                    <h5 class="brand-font fw-bold text-dark border-bottom pb-2 mb-3"><i class="fa-solid fa-wallet text-secondary me-2"></i>Catat Angsuran Pembayaran</h5>
                    
                    <form action="<?= base_url('admin/pay_debt/' . $debt['id_hutang']) ?>" method="POST">
                        <div class="mb-3">
                            <label for="jumlah_bayar" class="form-label text-muted small fw-bold">NOMINAL ANGSURAN (RP)</label>
                            <input type="number" class="form-control font-monospace" id="jumlah_bayar" name="jumlah_bayar" max="<?= (int)$debt['sisa_hutang'] ?>" min="1" placeholder="Masukkan jumlah yang dibayarkan" required style="padding: 10px 14px;">
                            <div class="form-text small text-muted">Nominal angsuran maksimal: Rp <?= number_format($debt['sisa_hutang'], 0, ',', '.') ?></div>
                        </div>

                        <div class="mb-4">
                            <label for="keterangan" class="form-label text-muted small fw-bold">KETERANGAN / LOG CATATAN</label>
                            <input type="text" class="form-control" id="keterangan" name="keterangan" placeholder="Contoh: Titip lewat kurir, Bayar lunas di toko" required style="padding: 10px 14px;">
                        </div>

                        <button type="submit" class="btn btn-admin w-100 py-2.5"><i class="fa-solid fa-file-invoice-dollar me-1"></i>Simpan Angsuran</button>
                    </form>
                </div>
            <?php else: ?>
                <div class="alert alert-success border-0 rounded-4 p-4 shadow-sm text-center">
                    <i class="fa-solid fa-circle-check text-success fa-3x mb-2"></i>
                    <h6 class="brand-font fw-bold text-dark mb-0">Hutang Transaksi Ini Telah Lunas!</h6>
                    <span class="small text-muted">Seluruh nominal piutang transaksi belanja sudah diselesaikan dengan benar.</span>
                </div>
            <?php endif; ?>
        </div>

        <!-- Tabel Riwayat Angsuran Cicilan -->
        <div class="col-lg-7">
            <div class="admin-card h-100">
                <h5 class="brand-font fw-bold text-dark border-bottom pb-2 mb-3"><i class="fa-solid fa-clock-rotate-left text-secondary me-2"></i>Riwayat Pembayaran Angsuran</h5>
                
                <?php if(empty($payments)): ?>
                    <div class="text-center py-5 text-muted small">
                        <i class="fa-solid fa-receipt fa-3x mb-2 opacity-30"></i>
                        <div>Belum ada catatan angsuran pembayaran yang masuk.</div>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr class="text-muted small uppercase" style="font-size: 0.75rem;">
                                    <th>KODE BAYAR</th>
                                    <th>TANGGAL PEMBAYARAN</th>
                                    <th class="text-end">JUMLAH ANGSURAN</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($payments as $pay): ?>
                                    <tr>
                                        <td class="font-monospace fw-bold text-dark">#PAY-<?= $pay['id_pembayaran_hutang'] ?></td>
                                        <td>
                                            <div class="fw-semibold text-dark"><?= date('d M Y', strtotime($pay['tanggal_bayar'])) ?></div>
                                            <span class="small text-muted font-monospace" style="font-size: 0.7rem;"><?= date('H:i', strtotime($pay['tanggal_bayar'])) ?> WIB</span>
                                        </td>
                                        <td class="text-end font-monospace fw-bold text-success">Rp <?= number_format($pay['jumlah_bayar'], 0, ',', '.') ?></td>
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
