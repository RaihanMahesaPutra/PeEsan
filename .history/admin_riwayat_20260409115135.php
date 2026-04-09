<?php
// Ambil Statistik Sederhana untuk Header
$total_riwayat = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_transaksi FROM rentals WHERE status_transaksi IN ('selesai', 'batal')"));
$total_pendapatan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(total_harga) as total FROM rentals WHERE status_transaksi = 'selesai'"))['total'];
?>

<style>
    .history-card { border-radius: 20px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.02); }
    .table-container { padding: 0 20px 20px 20px; }
    
    /* Status Styling */
    .badge-selesai { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; padding: 6px 12px; border-radius: 10px; font-weight: 700; font-size: 0.7rem; }
    .badge-batal { background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; padding: 6px 12px; border-radius: 10px; font-weight: 700; font-size: 0.7rem; }

    /* Info Grouping */
    .user-info { display: flex; align-items: center; gap: 12px; }
    .user-avatar { width: 35px; height: 35px; background: #f1f5f9; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-weight: bold; color: #64748b; }
    
    .text-date { font-size: 0.85rem; color: #64748b; font-weight: 500; }
    .text-price { font-weight: 700; color: #1e293b; }

    /* Dark Mode Optimization */
    [data-bs-theme="dark"] .history-card { background: #0f172a; border: 1px solid #1e293b; }
    [data-bs-theme="dark"] .text-date { color: #94a3b8 !important; } /* Tanggal tajam tidak memutih */
    [data-bs-theme="dark"] .text-price { color: #f1f5f9 !important; }
    [data-bs-theme="dark"] .user-avatar { background: #1e293b; color: #38bdf8; }
    [data-bs-theme="dark"] .badge-selesai { background: rgba(21, 128, 61, 0.15); color: #4ade80; border-color: rgba(74, 222, 128, 0.2); }
    [data-bs-theme="dark"] .badge-batal { background: rgba(185, 28, 28, 0.15); color: #f87171; border-color: rgba(248, 113, 113, 0.2); }
    [data-bs-theme="dark"] thead th { background: #1e293b !important; color: #38bdf8 !important; }
</style>

<div class="row mb-4 g-3">
    <div class="col-md-6">
        <h3 class="fw-bold text-dark mb-1">History Transaksi</h3>
        <p class="text-muted small">Laporan riwayat transaksi yang sudah selesai atau dibatalkan.</p>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3 rounded-4 bg-primary bg-opacity-10">
            <small class="text-primary fw-bold text-uppercase" style="font-size: 0.65rem;">Total Transaksi</small>
            <h4 class="fw-bold mb-0 text-primary"><?= $total_riwayat ?></h4>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3 rounded-4 bg-success bg-opacity-10">
            <small class="text-success fw-bold text-uppercase" style="font-size: 0.65rem;">Omzet Selesai</small>
            <h4 class="fw-bold mb-0 text-success">Rp <?= number_format($total_pendapatan) ?></h4>
        </div>
    </div>
</div>

<div class="card history-card">
    <div class="card-header bg-transparent border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0 text-dark">Data Riwayat</h5>
        <div class="dropdown">
            <button class="btn btn-sm btn-light border dropdown-toggle rounded-pill px-3" type="button" data-bs-toggle="dropdown">
                Filter Status
            </button>
            <ul class="dropdown-menu shadow border-0 rounded-4">
                <li><a class="dropdown-item small" href="?page=riwayat">Semua</a></li>
                <li><a class="dropdown-item small" href="?page=riwayat&filter=selesai">Hanya Selesai</a></li>
                <li><a class="dropdown-item small" href="?page=riwayat&filter=batal">Hanya Batal</a></li>
            </ul>
        </div>
    </div>

    <div class="table-container mt-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr class="small text-uppercase text-muted">
                        <th class="ps-3 py-3 border-0">Pelanggan</th>
                        <th class="py-3 border-0">Produk</th>
                        <th class="py-3 border-0">Durasi Sewa</th>
                        <th class="py-3 border-0">Total</th>
                        <th class="py-3 border-0 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
    <?php
    $filter = isset($_GET['filter']) ? $_GET['filter'] : '';
    $where_clause = "WHERE rentals.status_transaksi IN ('selesai', 'batal')";
    if($filter != '') { $where_clause .= " AND rentals.status_transaksi = '$filter'"; }

    // PERBAIKAN: Pastikan JOIN ke tabel users benar dan kolom 'nama' yang diambil
    $q = "SELECT rentals.*, users.nama AS nama_pelanggan, products.nama_jenis 
          FROM rentals 
          LEFT JOIN users ON rentals.penyewa_id = users.id_users 
          LEFT JOIN inventories ON rentals.inventaris_id = inventories.id_inventaris
          LEFT JOIN products ON inventories.jenis_id = products.id_barang
          $where_clause ORDER BY rentals.id_transaksi DESC";
    
    $res = mysqli_query($koneksi, $q);
    
    if(mysqli_num_rows($res) > 0) {
        while($row = mysqli_fetch_assoc($res)):
            $is_selesai = ($row['status_transaksi'] == 'selesai');
            // Jika nama kosong, beri nama anonim
            $display_nama = !empty($row['nama_pelanggan']) ? $row['nama_pelanggan'] : 'User Terhapus';
    ?>
    <tr>
        <td class="ps-3 py-3">
            <div class="user-info">
                <div class="user-avatar"><?= substr($display_nama, 0, 1) ?></div>
                <div>
                    <div class="fw-bold text-dark small"><?= $display_nama ?></div>
                    <div class="text-muted" style="font-size: 0.7rem;">ID: #<?= $row['id_transaksi'] ?></div>
                </div>
            </div>
        </td>
        <td>
            <div class="fw-bold text-dark small"><?= $row['nama_jenis'] ?></div>
        </td>
        <td>
            <div class="text-date">
                <i class="bi bi-calendar3 me-1"></i> <?= date('d/m/y', strtotime($row['tanggal_mulai'])) ?> - <?= date('d/m/y', strtotime($row['tanggal_selesai'])) ?>
            </div>
        </td>
        <td>
            <div class="text-price small">Rp <?= number_format($row['total_harga']) ?></div>
        </td>
        <td class="text-center">
            <span class="<?= $is_selesai ? 'badge-selesai' : 'badge-batal' ?>">
                <?= strtoupper($row['status_transaksi']) ?>
            </span>
        </td>
    </tr>
    <?php 
        endwhile; 
    } else {
        echo "<tr><td colspan='5' class='text-center py-5 text-muted small'>Belum ada data riwayat.</td></tr>";
    }
    ?>
</tbody>
            </table>
        </div>
    </div>
</div>