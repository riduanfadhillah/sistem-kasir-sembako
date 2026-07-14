<div class="container">
    <h2 class="brand-font fw-bold text-dark mb-4"><i class="fa-solid fa-book-open-reader text-secondary me-2"></i>Buku Catatan Hutang Saya</h2>

    <?php 
        $total_hutang_aktif = 0;
        foreach($debts as $d) {
            if($d['status_hutang'] == 'belum lunas') {
                $total_hutang_aktif += $d['sisa_hutang'];
            }
        }
    ?>

    <!-- Kartu Ringkasan Sisa Hutang -->
    <div class="premium-card p-4 mb-4 bg-teal text-white border-0" style="background: linear-gradient(135deg, #0f766e 0%, #115e59 100%) !important;">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h5 class="brand-font fw-bold mb-1"><i class="fa-solid fa-wallet text-warning me-2"></i>Total Sisa Hutang Aktif</h5>
                <p class="small text-white-50 mb-0">Jumlah nominal hutang belanja sembako Anda yang belum lunas dan perlu dibayarkan.</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <span class="fs-2 fw-extrabold font-monospace text-warning">Rp <?= number_format($total_hutang_aktif, 0, ',', '.') ?></span>
            </div>
        </div>
    </div>

    <?php if (empty($debts)): ?>
        <div class="text-center py-5 my-4 premium-card">
            <i class="fa-solid fa-thumbs-up fa-5x text-success mb-3 opacity-30"></i>
            <h4 class="brand-font fw-bold text-dark">Luar Biasa, Anda Bebas Hutang!</h4>
            <p class="text-muted-50 max-width-md mx-auto px-3">Anda tidak memiliki catatan hutang aktif di Toko Sembako. Semua transaksi belanja Anda lunas terbayar.</p>
            <a href="<?= base_url('home') ?>" class="btn btn-premium mt-2"><i class="fa-solid fa-store me-1"></i>Belanja Lagi</a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <!-- Daftar Buku Catatan Hutang -->
            <div class="col-lg-12">
                <div class="premium-card p-4">
                    <h5 class="brand-font fw-bold text-dark border-bottom pb-2 mb-4"><i class="fa-solid fa-list-check text-secondary me-2"></i>Daftar Catatan Hutang Transaksi</h5>
                    
                    <div class="accordion accordion-flush" id="debtsAccordion">
                        <?php foreach($debts as $index => $d): ?>
                            <div class="accordion-item border rounded-3 mb-3 overflow-hidden shadow-sm">
                                <h2 class="accordion-header" id="heading-<?= $d['id_hutang'] ?>">
                                    <button class="accordion-button collapsed py-3 px-4" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-<?= $d['id_hutang'] ?>" aria-expanded="false" aria-controls="collapse-<?= $d['id_hutang'] ?>" style="background-color: #f8fafc;">
                                        <div class="d-flex flex-wrap align-items-center justify-content-between w-100 pe-3 gap-3">
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="font-monospace fw-bold text-dark">HUTANG #<?= $d['id_hutang'] ?></span>
                                                <span class="text-muted small">(Pesanan #<?= $d['id_pesanan'] ?>)</span>
                                            </div>
                                            
                                            <div class="d-flex align-items-center gap-4">
                                                <div>
                                                    <span class="text-muted small d-block" style="font-size: 0.7rem;">SISA HUTANG</span>
                                                    <span class="font-monospace fw-bold text-teal">Rp <?= number_format($d['sisa_hutang'], 0, ',', '.') ?></span>
                                                </div>
                                                <div>
                                                    <span class="text-muted small d-block" style="font-size: 0.7rem;">TOTAL HUTANG</span>
                                                    <span class="font-monospace fw-semibold text-muted">Rp <?= number_format($d['jumlah_hutang'], 0, ',', '.') ?></span>
                                                </div>
                                                <div>
                                                    <?php if($d['status_hutang'] == 'lunas'): ?>
                                                        <span class="badge bg-success-subtle text-success border border-success border-opacity-10 py-1.5 px-3">Lunas</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-danger-subtle text-danger border border-danger border-opacity-10 py-1.5 px-3">Belum Lunas</span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </button>
                                </h2>
                                <div id="collapse-<?= $d['id_hutang'] ?>" class="accordion-collapse collapse" aria-labelledby="heading-<?= $d['id_hutang'] ?>" data-bs-parent="#debtsAccordion">
                                    <div class="accordion-body p-4 bg-white">
                                        <div class="row">
                                            <div class="col-md-6 mb-3 mb-md-0">
                                                <h6 class="brand-font fw-bold text-dark mb-2"><i class="fa-solid fa-clock-rotate-left me-1"></i>Detail Transaksi Utama</h6>
                                                <ul class="list-unstyled small text-muted d-flex flex-column gap-1.5">
                                                    <li>Tanggal Transaksi: <strong class="text-dark"><?= date('d M Y H:i', strtotime($d['tanggal_pesanan'])) ?> WIB</strong></li>
                                                    <li>Jumlah Hutang Awal: <strong class="text-dark font-monospace">Rp <?= number_format($d['jumlah_hutang'], 0, ',', '.') ?></strong></li>
                                                    <li>Sisa Hutang: <strong class="text-teal font-monospace">Rp <?= number_format($d['sisa_hutang'], 0, ',', '.') ?></strong></li>
                                                    <li>
                                                        <a href="<?= base_url('home/order_detail/' . $d['id_pesanan']) ?>" class="btn btn-sm btn-link text-teal p-0 font-semibold text-decoration-none mt-1">
                                                            <i class="fa-solid fa-eye me-1"></i>Lihat Pesanan Terkait
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="col-md-6">
                                                <h6 class="brand-font fw-bold text-dark mb-2"><i class="fa-solid fa-receipt me-1"></i>Riwayat Pembayaran Angsuran</h6>
                                                
                                                <?php 
                                                    $log_payments = $payments[$d['id_hutang']];
                                                    if(empty($log_payments)):
                                                ?>
                                                    <div class="alert alert-light border small text-muted mb-0"><i class="fa-solid fa-circle-info me-1"></i>Belum ada catatan pembayaran angsuran untuk transaksi ini. Silakan hubungi admin toko untuk mencatatkan pelunasan.</div>
                                                <?php else: ?>
                                                    <div class="table-responsive" style="max-height: 180px; overflow-y: auto;">
                                                        <table class="table table-sm align-middle mb-0">
                                                            <thead>
                                                                <tr class="text-muted small uppercase" style="font-size: 0.7rem;">
                                                                    <th>TANGGAL BAYAR</th>
                                                                    <th class="text-end">NOMINAL ANGSURAN</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php foreach($log_payments as $pay): ?>
                                                                    <tr style="font-size: 0.8rem;">
                                                                        <td><?= date('d M Y H:i', strtotime($pay['tanggal_bayar'])) ?> WIB</td>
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
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
