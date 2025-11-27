<?php
include 'koneksi.php';

// Cek Login
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id_users'];

// --- LOGIKA PEMBATALAN PESANAN ---
if (isset($_GET['batal_id'])) {
    $id_transaksi = $_GET['batal_id'];
    
    // 1. Ambil data transaksi dulu untuk cek kepemilikan & ID unit
    $cek_query = "SELECT * FROM rentals WHERE id_transaksi = '$id_transaksi' AND penyewa_id = '$id_user'";
    $cek_result = mysqli_query($koneksi, $cek_query);
    $data_transaksi = mysqli_fetch_assoc($cek_result);

    // Hanya boleh batal jika status masih 'menunggu_pembayaran'
    if ($data_transaksi && $data_transaksi['status_transaksi'] == 'menunggu_pembayaran') {
        
        $id_unit = $data_transaksi['inventaris_id'];

        // A. Ubah Status Transaksi jadi 'batal'
        mysqli_query($koneksi, "UPDATE rentals SET status_transaksi = 'batal' WHERE id_transaksi = '$id_transaksi'");

        // B. KEMBALIKAN STOK JADI 'Tersedia' (PENTING!)
        mysqli_query($koneksi, "UPDATE inventories SET status_ketersediaan = 'Tersedia' WHERE id_inventaris = '$id_unit'");

        echo "<script>alert('Pesanan berhasil dibatalkan. Stok dikembalikan.'); window.location='riwayat.php';</script>";
    } else {
        echo "<script>alert('Pesanan tidak bisa dibatalkan (Mungkin sudah dibayar/diproses).'); window.location='riwayat.php';</script>";
    }
}
// ---------------------------------

// Query Data Riwayat
$query = "SELECT rentals.*, products.nama_jenis 
          FROM rentals 
          JOIN inventories ON rentals.inventaris_id = inventories.id_inventaris
          JOIN products ON inventories.jenis_id = products.id_barang
          WHERE rentals.penyewa_id = '$id_user' 
          ORDER BY rentals.id_transaksi DESC";

$result = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Riwayat Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">

    <?php include 'navbar.php'; ?>

    <div class="container py-5">
        <h3 class="mb-4 fw-bold">📦 Riwayat Pesanan Saya</h3>
        
        <?php if (mysqli_num_rows($result) > 0): ?>
            <div class="row">
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                    
                    <?php
                        // Tentukan Warna Badge
                        $bg_badge = "bg-secondary";
                        if($row['status_transaksi'] == 'menunggu_pembayaran') $bg_badge = "bg-warning text-dark";
                        elseif($row['status_transaksi'] == 'menunggu_konfirmasi') $bg_badge = "bg-info text-dark";
                        elseif($row['status_transaksi'] == 'dikonfirmasi') $bg_badge = "bg-primary";
                        elseif($row['status_transaksi'] == 'berjalan') $bg_badge = "bg-success";
                        elseif($row['status_transaksi'] == 'batal') $bg_badge = "bg-danger";
                    ?>

                    <div class="col-md-6 mb-4">
                        <div class="card shadow-sm h-100 border-start border-4 border-primary">
                            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                                <span class="badge <?= $bg_badge ?> py-2 px-3"><?= strtoupper(str_replace('_', ' ', $row['status_transaksi'])) ?></span>
                                <small class="text-muted"><?= date('d M Y', strtotime($row['created_at'])) ?></small>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title fw-bold"><?= $row['nama_jenis'] ?></h5>
                                <div class="row mt-3">
                                    <div class="col-6">
                                        <small class="text-muted">Tanggal Sewa</small>
                                        <p class="mb-0 fw-bold"><?= date('d/m', strtotime($row['tanggal_mulai'])) ?> s/d <?= date('d/m', strtotime($row['tanggal_selesai'])) ?></p>
                                    </div>
                                    <div class="col-6 text-end">
                                        <small class="text-muted">Total Tagihan</small>
                                        <p class="mb-0 fw-bold text-success fs-5">Rp <?= number_format($row['total_harga']) ?></p>
                                    </div>
                                </div>

                                <?php if($row['status_transaksi'] == 'selesai' && $row['jumlah_denda'] > 0): ?>
                                    <div class="alert alert-danger mt-3 mb-0 py-2">
                                        <small><b>Denda:</b> Rp <?= number_format($row['jumlah_denda']) ?> (<?= $row['alasan_denda'] ?>)</small>
                                    </div>
                                <?php endif; ?>

                                <div class="mt-4 d-grid gap-2 d-md-flex">
                                    <?php if ($row['status_transaksi'] == 'menunggu_pembayaran'): ?>
                                        <a href="bayar.php?id=<?= $row['id_transaksi'] ?>" class="btn btn-primary btn-sm flex-fill">💳 Bayar</a>
                                        <a href="riwayat.php?batal_id=<?= $row['id_transaksi'] ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Batalkan pesanan?')">Batal</a>
                                    
                                    <?php elseif ($row['status_transaksi'] == 'berjalan'): ?>
                                        <div class="alert alert-success w-100 mb-0 py-2 text-center small">Barang sedang disewa</div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="bi bi-cart-x display-1 text-muted"></i>
                <p class="mt-3">Belum ada riwayat transaksi.</p>
                <a href="index.php" class="btn btn-primary">Mulai Sewa</a>
            </div>
        <?php endif; ?>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>