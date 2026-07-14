<div class="container-fluid p-0">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Stat Cards Grid -->
    <div class="row g-4 mb-4">
        <!-- Total Produk -->
        <div class="col-xl-3 col-md-6">
            <div class="card text-white bg-primary h-100 shadow-sm border-0" style="background: linear-gradient(45deg, #0d6efd, #0dcaf0) !important;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="mb-0 fw-bold"><?= number_format($stats['jumlah_produk']) ?></h3>
                            <div class="small">Total Produk di Toko</div>
                        </div>
                        <i class="fa-solid fa-box-open fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <!-- Total Transaksi -->
        <div class="col-xl-3 col-md-6">
            <div class="card text-white bg-success h-100 shadow-sm border-0" style="background: linear-gradient(45deg, #198754, #20c997) !important;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="mb-0 fw-bold"><?= number_format($stats['total_transaksi']) ?></h3>
                            <div class="small">Total Transaksi</div>
                        </div>
                        <i class="fa-solid fa-bag-shopping fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <!-- Total Income -->
        <div class="col-xl-3 col-md-6">
            <div class="card text-white bg-warning h-100 shadow-sm border-0" style="background: linear-gradient(45deg, #fd7e14, #ffc107) !important;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="mb-0 fw-bold">Rp <?= number_format($stats['total_omset'], 0, ',', '.') ?></h3>
                            <div class="small text-white">Total Income</div>
                        </div>
                        <i class="fa-solid fa-money-bill-wave fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <!-- Total Pelanggan -->
        <div class="col-xl-3 col-md-6">
            <div class="card text-white bg-danger h-100 shadow-sm border-0" style="background: linear-gradient(45deg, #dc3545, #f87171) !important;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="mb-0 fw-bold"><?= $stats['jumlah_pelanggan'] ?></h3>
                            <div class="small">Total Pelanggan Aktif</div>
                        </div>
                        <i class="fa-solid fa-user-check fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row 1 -->
    <div class="row g-4 mb-4">
        <!-- Penjualan Perbulan -->
        <div class="col-lg-8">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold text-muted">Penjualan Perbulan (Tahun <?= date('Y') ?>)</h6>
                </div>
                <div class="card-body">
                    <canvas id="monthlyChart" height="100"></canvas>
                </div>
            </div>
        </div>
        <!-- Penjualan Pertahun -->
        <div class="col-lg-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                    <h6 class="mb-0 fw-bold text-muted">Penjualan Pertahun</h6>
                </div>
                <div class="card-body">
                    <canvas id="yearlyChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row 2 -->
    <div class="row g-4 mb-4">
        <!-- Penjualan Barang Terbesar -->
        <div class="col-lg-8">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                    <h6 class="mb-0 fw-bold text-muted">Penjualan Barang Terbesar</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="text-muted small">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Barang</th>
                                    <th>Harga Satuan</th>
                                    <th>Jumlah (Qty)</th>
                                    <th>Total Penjualan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; foreach($stats['top_produk'] as $tp): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td class="fw-bold text-dark"><?= $tp['nama_produk'] ?></td>
                                    <td>Rp <?= number_format($tp['harga'], 0, ',', '.') ?></td>
                                    <td><span class="badge bg-light text-dark border"><?= $tp['total_qty'] ?></span></td>
                                    <td class="fw-bold text-success">Rp <?= number_format($tp['total_sales'], 0, ',', '.') ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <!-- Paling Banyak Terjual -->
        <div class="col-lg-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                    <h6 class="mb-0 fw-bold text-muted">Kategori Terlaris</h6>
                </div>
                <div class="card-body">
                    <canvas id="categoryChart"></canvas>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const chartBulan = <?= json_encode($stats['chart_bulan']) ?>;
    const chartTahunRaw = <?= json_encode($stats['chart_tahun']) ?>;
    const kategoriRaw = <?= json_encode($stats['kategori_terlaris']) ?>;

    // Monthly Chart
    const ctxMonthly = document.getElementById('monthlyChart').getContext('2d');
    new Chart(ctxMonthly, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            datasets: [{
                label: 'Omset',
                data: chartBulan,
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13, 110, 253, 0.1)',
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#0d6efd'
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });

    // Yearly Chart
    const labelsTahun = chartTahunRaw.map(x => x.tahun).reverse();
    const dataTahun = chartTahunRaw.map(x => x.total).reverse();
    const ctxYearly = document.getElementById('yearlyChart').getContext('2d');
    new Chart(ctxYearly, {
        type: 'bar',
        data: {
            labels: labelsTahun.length ? labelsTahun : ['<?= date('Y') ?>'],
            datasets: [{
                label: 'Omset Pertahun',
                data: dataTahun.length ? dataTahun : [0],
                backgroundColor: ['#20c997', '#ffc107', '#0dcaf0', '#dc3545', '#0d6efd'],
                borderRadius: 4
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });

    // Category Pie Chart
    const labelsKategori = kategoriRaw.map(x => x.nama_kategori);
    const dataKategori = kategoriRaw.map(x => x.total_sales);
    const ctxCategory = document.getElementById('categoryChart').getContext('2d');
    new Chart(ctxCategory, {
        type: 'doughnut',
        data: {
            labels: labelsKategori,
            datasets: [{
                data: dataKategori,
                backgroundColor: ['#0d6efd', '#20c997', '#ffc107', '#dc3545', '#6f42c1', '#fd7e14'],
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });
});
</script>
