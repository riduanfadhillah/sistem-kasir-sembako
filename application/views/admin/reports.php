<div class="container-fluid p-0">
    <!-- Header dengan Tombol Cetak / Print -->
    <div class="d-flex justify-content-between align-items-center mb-4 d-print-none">
        <h5 class="brand-font fw-bold text-dark mb-0"><i class="fa-solid fa-file-invoice-dollar text-secondary me-2"></i>Laporan Keuangan Penjualan Sembako</h5>
        <button onclick="window.print();" class="btn btn-admin"><i class="fa-solid fa-print me-1"></i>Cetak Laporan Keuangan</button>
    </div>

    <!-- Kop Cetak Khusus Mode Print (Hanya Tampil Saat Dicetak) -->
    <div class="d-none d-print-block text-center mb-5 border-bottom pb-4">
        <h2 class="brand-font fw-bold mb-1">LAPORAN KEUANGAN PENJUALAN TOKO SEMBAKO</h2>
        <p class="text-muted mb-0">Jl. Raya Sembako No. 88, Kota XAMPP | Email: support@tokosembako.com</p>
        <span class="small font-monospace text-muted">Tanggal Cetak Jurnal: <?= date('d F Y H:i') ?> WIB</span>
    </div>

    <!-- Ringkasan Statistik Laporan -->
    <div class="row g-4 mb-5">
        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div>
                    <span class="text-muted small uppercase fw-bold d-block mb-1">TOTAL OMSET TRANSAKSI</span>
                    <h3 class="brand-font fw-extrabold text-teal mb-0 font-monospace">Rp <?= number_format($stats['total_omset'], 0, ',', '.') ?></h3>
                </div>
                <div class="stat-icon bg-success-subtle text-success">
                    <i class="fa-solid fa-cash-register"></i>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div>
                    <span class="text-muted small uppercase fw-bold d-block mb-1">SISA PIUTANG TOKO</span>
                    <h3 class="brand-font fw-extrabold text-danger mb-0 font-monospace">Rp <?= number_format($stats['total_hutang_aktif'], 0, ',', '.') ?></h3>
                </div>
                <div class="stat-icon bg-danger-subtle text-danger">
                    <i class="fa-solid fa-hand-holding-dollar"></i>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div>
                    <span class="text-muted small uppercase fw-bold d-block mb-1">JUMLAH PELANGGAN</span>
                    <h3 class="brand-font fw-extrabold text-indigo mb-0"><?= $stats['jumlah_pelanggan'] ?></h3>
                </div>
                <div class="stat-icon bg-indigo-subtle text-indigo">
                    <i class="fa-solid fa-users"></i>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div>
                    <span class="text-muted small uppercase fw-bold d-block mb-1">JUMLAH TRANSAKSI</span>
                    <h3 class="brand-font fw-extrabold text-dark mb-0"><?= count($reports) ?> Log</h3>
                </div>
                <div class="stat-icon bg-dark-subtle text-dark">
                    <i class="fa-solid fa-chart-pie"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart Laporan Keuangan -->
    <div class="admin-card mb-4 d-print-none">
        <h5 class="brand-font fw-bold text-dark border-bottom pb-2 mb-4"><i class="fa-solid fa-chart-line text-primary me-2"></i>Grafik Pemasukan (Tahun Ini)</h5>
        <canvas id="financeChart" height="80"></canvas>
    </div>

    <!-- Filter Laporan -->
    <div class="admin-card mb-4 d-print-none bg-light border-0">
        <div class="row align-items-center">
            <div class="col-md-3">
                <h6 class="mb-0 fw-bold"><i class="fa-solid fa-filter text-muted me-2"></i>Filter Laporan:</h6>
            </div>
            <div class="col-md-4">
                <select id="filterBulan" class="form-select form-select-sm border-0 shadow-sm">
                    <option value="">Semua Bulan</option>
                    <option value="01">Januari</option>
                    <option value="02">Februari</option>
                    <option value="03">Maret</option>
                    <option value="04">April</option>
                    <option value="05">Mei</option>
                    <option value="06">Juni</option>
                    <option value="07">Juli</option>
                    <option value="08">Agustus</option>
                    <option value="09">September</option>
                    <option value="10">Oktober</option>
                    <option value="11">November</option>
                    <option value="12">Desember</option>
                </select>
            </div>
            <div class="col-md-3">
                <select id="filterTahun" class="form-select form-select-sm border-0 shadow-sm">
                    <option value="">Semua Tahun</option>
                    <?php 
                    $tahun_sekarang = date('Y');
                    for($i=0; $i<5; $i++){ 
                        $t = $tahun_sekarang - $i;
                        echo "<option value='{$t}'>{$t}</option>";
                    } 
                    ?>
                </select>
            </div>
            <div class="col-md-2 text-end">
                <button id="btnFilter" class="btn btn-sm btn-primary w-100 rounded-pill"><i class="fa-solid fa-search me-1"></i>Terapkan</button>
            </div>
        </div>
    </div>

    <!-- Jurnal Arus Kas -->
    <div class="admin-card">
        <h5 class="brand-font fw-bold text-dark border-bottom pb-2 mb-4"><i class="fa-solid fa-scale-balanced text-secondary me-2"></i>Jurnal Buku Laporan Keuangan</h5>

        <?php if(empty($reports)): ?>
            <div class="text-center py-5 text-muted small">
                <i class="fa-solid fa-receipt fa-3x mb-2 opacity-30"></i>
                <div>Belum ada log keuangan tercatat.</div>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table align-middle table-hover">
                    <thead>
                        <tr class="text-muted small uppercase" style="font-size: 0.75rem;">
                            <th class="ps-3">ID JURNAL</th>
                            <th>PESANAN</th>
                            <th>JENIS LOG</th>
                            <th>TANGGAL JURNAL</th>
                            <th>KETERANGAN LOG</th>
                            <th class="text-end">NOMINAL ALIRAN KAS</th>
                        </tr>
                    </thead>
                    <tbody id="laporanTableBody">
                        <?php foreach($reports as $r): 
                            // Tanggal untuk filter data attribute
                            $tglRaw = $r['tanggal_pesanan'] ?? date('Y-m-d H:i:s');
                            $bln = date('m', strtotime($tglRaw));
                            $thn = date('Y', strtotime($tglRaw));
                        ?>
                            <tr class="log-row" data-bulan="<?= $bln ?>" data-tahun="<?= $thn ?>">
                                <td class="ps-3 font-monospace fw-bold text-dark">#JURNAL-<?= $r['id_laporan'] ?></td>
                                <td class="font-monospace fw-bold text-muted">
                                    <?php if ($r['id_pesanan']): ?>
                                        <a href="<?= base_url('admin/order_detail/' . $r['id_pesanan']) ?>" class="text-teal text-decoration-none d-print-none">#PESANAN-<?= $r['id_pesanan'] ?></a>
                                        <span class="d-none d-print-inline">#PESANAN-<?= $r['id_pesanan'] ?></span>
                                    <?php else: ?>
                                        <span class="text-secondary">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($r['jenis_laporan'] == 'penjualan'): ?>
                                        <span class="badge bg-primary-subtle text-primary border border-primary border-opacity-15 font-semibold px-2 py-1" style="font-size: 0.7rem;">PENJUALAN</span>
                                    <?php elseif($r['jenis_laporan'] == 'pengeluaran'): ?>
                                        <span class="badge bg-danger-subtle text-danger border border-danger border-opacity-15 font-semibold px-2 py-1" style="font-size: 0.7rem;">PENGELUARAN</span>
                                    <?php else: ?>
                                        <span class="badge bg-success-subtle text-success border border-success border-opacity-15 font-semibold px-2 py-1" style="font-size: 0.7rem;">PENDAPATAN</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="small fw-semibold text-dark"><?= date('d M Y', strtotime($tglRaw)) ?></div>
                                </td>
                                <td class="small text-muted" style="max-width: 300px;"><?= $r['keterangan'] ?></td>
                                <td class="text-end font-monospace fw-bold <?= ($r['jenis_laporan'] == 'pengeluaran') ? 'text-danger' : (($r['jenis_laporan'] == 'penjualan') ? 'text-teal' : 'text-success') ?>">
                                    <?= ($r['jenis_laporan'] == 'pengeluaran') ? '- ' : '+ ' ?>Rp <?= number_format($r['total_nominal'], 0, ',', '.') ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Filter Table Logic
    const btnFilter = document.getElementById('btnFilter');
    const filterBulan = document.getElementById('filterBulan');
    const filterTahun = document.getElementById('filterTahun');
    const rows = document.querySelectorAll('.log-row');

    if(btnFilter) {
        btnFilter.addEventListener('click', function() {
            const valBulan = filterBulan.value;
            const valTahun = filterTahun.value;

            rows.forEach(row => {
                const rowBulan = row.getAttribute('data-bulan');
                const rowTahun = row.getAttribute('data-tahun');
                
                let matchBulan = (valBulan === '' || valBulan === rowBulan);
                let matchTahun = (valTahun === '' || valTahun === rowTahun);

                if(matchBulan && matchTahun) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }

    // Chart.js implementation for Finance
    const chartBulan = <?= json_encode($stats['chart_bulan']) ?>;
    const ctxFin = document.getElementById('financeChart');
    if(ctxFin) {
        new Chart(ctxFin.getContext('2d'), {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                datasets: [{
                    label: 'Pemasukan (Rp)',
                    data: chartBulan,
                    backgroundColor: 'rgba(32, 201, 151, 0.8)',
                    borderRadius: 5,
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });
    }
});
</script>

<!-- Tambahan Style CSS Khusus Cetak / Print -->
<style>
    @media print {
        body {
            background-color: #ffffff !important;
            color: #000000 !important;
        }
        .admin-sidebar, .d-print-none, .admin-top-bar, #sidebarToggle, .stat-icon {
            display: none !important;
        }
        .admin-main {
            margin-left: 0 !important;
            padding: 0 !important;
            width: 100% !important;
        }
        .admin-card {
            border: none !important;
            box-shadow: none !important;
            padding: 0 !important;
        }
        .stat-card {
            border: 1px solid #000000 !important;
            box-shadow: none !important;
            margin-bottom: 15px !important;
        }
    }
</style>
