<div class="container-fluid p-0">
    <!-- Ringkasan Total Hutang Toko -->
    <?php 
        $total_piutang = 0;
        $total_lunas = 0;
        $total_belum_lunas = 0;
        foreach($debts as $d) {
            if($d['status_hutang'] == 'belum lunas') {
                $total_piutang += $d['sisa_hutang'];
                $total_belum_lunas++;
            } else {
                $total_lunas++;
            }
        }
    ?>
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="stat-card" style="border-left: 5px solid #ef4444;">
                <div>
                    <span class="text-muted small uppercase fw-bold d-block mb-1">TOTAL PIUTANG TOKO</span>
                    <h3 class="brand-font fw-extrabold text-danger mb-0 font-monospace">Rp <?= number_format($total_piutang, 0, ',', '.') ?></h3>
                </div>
                <div class="stat-icon bg-danger-subtle text-danger">
                    <i class="fa-solid fa-hand-holding-dollar"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card" style="border-left: 5px solid #ca8a04;">
                <div>
                    <span class="text-muted small uppercase fw-bold d-block mb-1">HUTANG BELUM LUNAS</span>
                    <h3 class="brand-font fw-extrabold text-warning mb-0"><?= $total_belum_lunas ?> Transaksi</h3>
                </div>
                <div class="stat-icon bg-warning-subtle text-warning">
                    <i class="fa-solid fa-clock"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card" style="border-left: 5px solid #16a34a;">
                <div>
                    <span class="text-muted small uppercase fw-bold d-block mb-1">HUTANG TELAH LUNAS</span>
                    <h3 class="brand-font fw-extrabold text-success mb-0"><?= $total_lunas ?> Transaksi</h3>
                </div>
                <div class="stat-icon bg-success-subtle text-success">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Buku Catatan Hutang -->
    <div class="admin-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="brand-font fw-bold text-dark mb-0"><i class="fa-solid fa-book-open-reader text-secondary me-2"></i>Buku Piutang Hutang Pelanggan</h5>
        </div>

        <?php if(empty($debts)): ?>
            <div class="text-center py-5 text-muted small">
                <i class="fa-solid fa-book fa-3x mb-2 opacity-30"></i>
                <div>Belum ada transaksi hutang tercatat.</div>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table align-middle table-hover">
                    <thead>
                        <tr class="text-muted small uppercase" style="font-size: 0.75rem;">
                            <th class="ps-3">KODE HUTANG</th>
                            <th>PELANGGAN</th>
                            <th>TANGGAL TRANSAKSI</th>
                            <th class="text-center">STATUS HUTANG</th>
                            <th class="text-end">NOMINAL HUTANG</th>
                            <th class="text-end">SISA PIUTANG</th>
                            <th class="text-center" style="width: 150px;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($debts as $d): ?>
                            <tr>
                                <td class="ps-3 font-monospace fw-bold text-dark">HUTANG #<?= $d['id_hutang'] ?></td>
                                <td>
                                    <div class="fw-bold text-dark"><?= $d['nama_pelanggan'] ?></div>
                                    <span class="small text-muted font-monospace" style="font-size: 0.75rem;"><i class="fa-solid fa-phone me-1 text-teal"></i><?= $d['no_hp'] ?></span>
                                </td>
                                <td>
                                    <div class="small fw-semibold text-dark"><?= date('d M Y', strtotime($d['tanggal_pesanan'])) ?></div>
                                </td>
                                <td class="text-center">
                                    <?php if($d['status_hutang'] == 'lunas'): ?>
                                        <span class="badge bg-success-subtle text-success border border-success border-opacity-15 px-3 py-1.5 fw-semibold" style="font-size: 0.75rem;">Lunas</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger-subtle text-danger border border-danger border-opacity-15 px-3 py-1.5 fw-semibold" style="font-size: 0.75rem;">Belum Lunas</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end font-monospace text-muted small">Rp <?= number_format($d['jumlah_hutang'], 0, ',', '.') ?></td>
                                <td class="text-end font-monospace fw-bold text-teal">Rp <?= number_format($d['sisa_hutang'], 0, ',', '.') ?></td>
                                <td class="text-center">
                                    <a href="<?= base_url('admin/debt_detail/' . $d['id_hutang']) ?>" class="btn btn-sm btn-premium py-1.5 px-3" style="font-size: 0.8rem;">
                                        <i class="fa-solid fa-wallet me-1"></i>Kelola Cicilan
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
