<?php
// Statistik Ringkas Riwayat
$total_selesai = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_transaksi FROM rentals WHERE status_transaksi = 'selesai'"));
$total_batal   = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_transaksi FROM rentals WHERE status_transaksi = 'batal'"));
?>

<style>
    .history-card { border-radius: 20px; transition: 0.3s; }
    
    /* Status Badge Style */
    .st-pill { padding: 6px 14px; border-radius: 10px; font-weight: 800; font-size: 0.65rem; text-transform: uppercase; letter-spacing: 1px; }
    .st-selesai { background: rgba(34, 197, 94, 0.1); color: #4ade80; border: 1px solid rgba(74, 222, 128, 0.2); }
    .st-batal { background: rgba(239, 68, 68, 0.1); color: #f87171; border: 1px solid rgba(248, 113, 113, 0.2); }

    /* Dark Mode Adjustment (Hitam Pekat) */
    [data-bs-theme="dark"] .history-card { background: #0a0a0a; border: 1px solid #222; }
    [data-bs-theme="dark"] .table thead th { background: #111 !important; color: #38bdf8 !important; }
    [data-bs-theme="dark"] .text-date { color: #aaaaaa !important; font-size: 0.85rem; }
    [data-bs-theme="dark"] .text-price { color: #ffffff !important; font-weight: 700; }
    [data-bs-theme="dark"] .table-hover tbody tr:hover { background: rgba(255,255,255,0.02) !important; }
</style>

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <h3 class="fw-bold text-dark">Arsip Transaksi</h3>
        <p class="text-muted">Data permanen untuk pesanan yang telah ditutup atau dibatalkan.</p>
    </div>
    <div class="col-md-3">
        <div class="card history-card p-3 shadow-sm border-0 border-start border-success border-4">
            <small class="text-muted-custom fw-bold text-uppercase d-block mb-1" style="font-size: 0.6rem;">Berhasil Selesai</small>
            <h4 class="fw-bold mb-0 text-success"><?= $total_selesai ?> <small class="text-muted fs-6">Unit</small></h4>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card history-card p-3 shadow-sm border-0 border-start border-danger border-4">
            <small class="text-muted-custom fw-bold text-uppercase d-block mb-1" style="font-size: 0.6rem;">Dibatalkan</small>
            <h4 class="fw-bold mb-0 text-danger"><?= $total_batal ?> <small class="text-muted fs-6">Unit</small></h4>
        </div>
    </div>
</div>

<div class="card history-card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4 py-3 border-0">ID & Pelanggan</th>
                        <th class="py-3 border-0">Unit Produk</th>
                        <th class="py-3 border-0">Masa Sewa</th>
                        <th class="py-3 border-0">Pendapatan</th>
                        <th class="py-3 border-0 text-center">Status Akhir</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $q = "SELECT rentals.*, users.nama AS nama_pelanggan, products.nama_jenis 
                          FROM rentals 
                          LEFT JOIN users ON rentals.penyewa_id = users.id_users 
                          LEFT JOIN inventories ON rentals.inventaris_id = inventories.id_inventaris
                          LEFT JOIN products ON inventories.jenis_id = products.id_barang
                          WHERE rentals.status_transaksi IN ('selesai', 'batal')
                          ORDER BY rentals.id_transaksi DESC";
                    
                    $res = mysqli_query($koneksi, $q);
                    
                    if(mysqli_num_rows($res) > 0) {
                        while($row = mysqli_fetch_assoc($res)):
                            $is_done = ($row['status_transaksi'] == 'selesai');
                    ?>
                    <tr>
                        <td class="ps-4 py-4">
                            <div class="text-primary fw-bold small mb-1">#TRX-<?= $row['id_transaksi'] ?></div>
                            <div class="fw-bold text-dark"><?= !empty($row['nama_pelanggan']) ? $row['nama_pelanggan'] : 'User Terhapus' ?></div>
                        </td>
                        <td>
                            <div class="text-dark fw-semibold"><?= $row['nama_jenis'] ?></div>
                        </td>
                        <td>
                            <div class="text-date">
                                <i class="bi bi-calendar-check me-1"></i>
                                <?= date('d/m/y', strtotime($row['tanggal_mulai'])) ?> - <?= date('d/m/y', strtotime($row['tanggal_selesai'])) ?>
                            </div>
                        </td>
                        <td>
                            <div class="text-price">Rp <?= number_format($row['total_harga']) ?></div>
                        </td>
                        <td class="text-center">
                            <span class="st-pill <?= $is_done ? 'st-selesai' : 'st-batal' ?>">
                                <?= strtoupper($row['status_transaksi']) ?>
                            </span>
                        </td>
                    </tr>
                    <?php 
                        endwhile; 
                    } else {
                        echo "<tr><td colspan='5' class='text-center py-5 text-muted'>Belum ada riwayat transaksi.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>