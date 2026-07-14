<div class="container-fluid p-0">
    <div class="admin-card mb-4">
        <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
            <h5 class="brand-font fw-bold text-dark m-0">
                <i class="fa-solid fa-clock-rotate-left text-secondary me-2"></i>Riwayat Kunjungan Sales
            </h5>
            <a href="<?= base_url('admin/agen_barang') ?>" class="btn btn-sm btn-admin">
                <i class="fa-solid fa-plus me-1"></i> Penerimaan Baru
            </a>
        </div>

        <?php if(empty($riwayat)): ?>
            <div class="text-center py-5 text-muted small">
                <i class="fa-solid fa-folder-open fa-3x mb-3 opacity-30"></i>
                <p>Belum ada riwayat kunjungan sales.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle border">
                    <thead class="table-light text-muted small uppercase">
                        <tr>
                            <th class="ps-3" style="width: 80px;">ID</th>
                            <th>TANGGAL KUNJUNGAN</th>
                            <th>NAMA SALES</th>
                            <th>PERUSAHAAN AGEN</th>
                            <th class="text-center">NOTA</th>
                            <th class="text-center" style="width: 150px;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($riwayat as $r): ?>
                            <tr>
                                <td class="ps-3 font-monospace fw-bold text-dark">#<?= $r['id_agen_trx'] ?></td>
                                <td>
                                    <div class="fw-semibold text-dark"><?= date('d M Y', strtotime($r['tanggal'])) ?></div>
                                    <small class="text-muted"><?= date('H:i', strtotime($r['tanggal'])) ?> WIB</small>
                                </td>
                                <td class="fw-semibold text-dark"><?= isset($r['nama_sales']) ? $r['nama_sales'] : '-' ?></td>
                                <td class="fw-semibold text-muted"><?= $r['nama_agen'] ?></td>
                                <td class="text-center">
                                    <?php if(!empty($r['nota_gambar'])): ?>
                                        <a href="<?= base_url('uploads/' . $r['nota_gambar']) ?>" target="_blank" class="btn btn-sm btn-outline-info">
                                            <i class="fa-solid fa-file-image me-1"></i> Lihat Nota
                                        </a>
                                    <?php else: ?>
                                        <span class="badge bg-light text-muted border">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="lihatDetail(<?= $r['id_agen_trx'] ?>, '<?= $r['nama_agen'] ?>')">
                                        <i class="fa-solid fa-list me-1"></i> Detail
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Detail Kunjungan -->
<div class="modal fade" id="modalDetailAgen" tabindex="-1" aria-labelledby="modalDetailLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header border-bottom-0 pb-0">
        <h5 class="modal-title brand-font fw-bold text-dark" id="modalDetailLabel">Detail Kunjungan Sales <span id="agenName" class="text-primary"></span></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body pt-3">
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light text-muted small uppercase">
                    <tr>
                        <th>NAMA PRODUK</th>
                        <th class="text-center" style="width: 150px;">JUMLAH MASUK</th>
                    </tr>
                </thead>
                <tbody id="detailTbody">
                    <!-- Loaded via AJAX -->
                </tbody>
            </table>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
function lihatDetail(id, nama) {
    document.getElementById('agenName').innerText = nama;
    
    // Tampilkan loading
    document.getElementById('detailTbody').innerHTML = '<tr><td colspan="2" class="text-center py-4 text-muted"><i class="fa-solid fa-spinner fa-spin me-2"></i> Memuat detail...</td></tr>';
    
    // Buka Modal
    var myModal = new bootstrap.Modal(document.getElementById('modalDetailAgen'));
    myModal.show();
    
    // Fetch Data
    fetch('<?= base_url('admin/detail_agen/') ?>' + id)
        .then(response => response.json())
        .then(data => {
            let html = '';
            if (data.length > 0) {
                data.forEach(item => {
                    html += `
                        <tr>
                            <td class="fw-semibold">${item.nama_produk}</td>
                            <td class="text-center font-monospace fw-bold text-success">+${item.jumlah_tambah}</td>
                        </tr>
                    `;
                });
            } else {
                html = '<tr><td colspan="2" class="text-center text-muted">Tidak ada detail produk.</td></tr>';
            }
            document.getElementById('detailTbody').innerHTML = html;
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('detailTbody').innerHTML = '<tr><td colspan="2" class="text-center text-danger">Gagal memuat data.</td></tr>';
        });
}
</script>
