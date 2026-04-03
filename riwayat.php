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
    $id_transaksi = mysqli_real_escape_string($koneksi, $_GET['batal_id']);
    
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

        echo "<script>alert('Pesanan berhasil dibatalkan. Stok telah dikembalikan.'); window.location='riwayat.php';</script>";
    } else {
        echo "<script>alert('Pesanan tidak bisa dibatalkan (Mungkin sudah dibayar/diproses).'); window.location='riwayat.php';</script>";
    }
}
// ---------------------------------

// Query Data Riwayat (Ditambahkan pengambilan gambar_produk)
$query = "SELECT rentals.*, products.nama_jenis, products.gambar_produk 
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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan - Srome Console</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #fafafa; }
        body > div.container:nth-of-type(1) { padding-top: 120px !important; }
        
        .history-card { background: #fff; border-radius: 20px; border: 1px solid #eaeaea; box-shadow: 0 10px 30px rgba(0,0,0,0.02); transition: 0.3s; overflow: hidden; }
        .history-card:hover { transform: translateY(-3px); box-shadow: 0 15px 35px rgba(0,0,0,0.05); }
        
        .img-box { background: #f8f9fa; border-radius: 16px; width: 100px; height: 100px; display: flex; align-items: center; justify-content: center; overflow: hidden; border: 1px solid #eee; flex-shrink: 0; }
        .img-box img { width: 100%; height: 100%; object-fit: cover; }
        
        .btn-black { background: #000; color: #fff; padding: 10px 24px; border-radius: 50px; text-decoration: none; font-weight: 600; transition: 0.3s; border: 1px solid #000; display: inline-block; }
        .btn-black:hover { background: #333; color: #fff; transform: translateY(-2px); box-shadow: 0 8px 15px rgba(0,0,0,0.1); }
        
        .status-badge { padding: 6px 16px; border-radius: 50px; font-weight: 600; font-size: 0.8rem; letter-spacing: 0.5px; }
        .bg-soft-warning { background-color: #fff3cd; color: #856404; }
        .bg-soft-info { background-color: #d1ecf1; color: #0c5460; }
        .bg-soft-primary { background-color: #cce5ff; color: #004085; }
        .bg-soft-success { background-color: #d4edda; color: #155724; }
        .bg-soft-danger { background-color: #f8d7da; color: #721c24; }
        
        /* Empty State */
        .empty-state { background: #fff; border-radius: 24px; border: 1px dashed #ccc; padding: 60px 20px; text-align: center; }
    </style>
</head>
<body>

    <?php include 'navbar.php'; ?>

    <div class="container py-5 mb-5 mt-5">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <div>
                <h2 class="fw-bold mb-1">Riwayat Pesanan.</h2>
                <p class="text-muted mb-0">Lacak status penyewaan dan tagihan Anda di sini.</p>
            </div>
        </div>
        
        <?php if (mysqli_num_rows($result) > 0): ?>
            <div class="row g-4">
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                    
                    <?php
                        // Styling Status Dinamis ala Srome
                        $bg_badge = "bg-secondary text-white";
                        $icon_status = "bi-clock";
                        
                        if($row['status_transaksi'] == 'menunggu_pembayaran') { $bg_badge = "bg-soft-warning"; $icon_status = "bi-wallet2"; }
                        elseif($row['status_transaksi'] == 'menunggu_konfirmasi') { $bg_badge = "bg-soft-info"; $icon_status = "bi-hourglass-split"; }
                        elseif($row['status_transaksi'] == 'dikonfirmasi') { $bg_badge = "bg-soft-primary"; $icon_status = "bi-box-seam"; }
                        elseif($row['status_transaksi'] == 'berjalan') { $bg_badge = "bg-soft-success"; $icon_status = "bi-controller"; }
                        elseif($row['status_transaksi'] == 'selesai') { $bg_badge = "bg-dark text-white"; $icon_status = "bi-check2-all"; }
                        elseif($row['status_transaksi'] == 'batal') { $bg_badge = "bg-soft-danger"; $icon_status = "bi-x-circle"; }
                        
                        // Cek Gambar Produk
                        $foto = "uploads/produk/" . $row['gambar_produk'];
                        $ada_foto = (!empty($row['gambar_produk']) && file_exists($foto));
                    ?>

                    <div class="col-lg-6">
                        <div class="history-card p-4 h-100 d-flex flex-column">
                            
                            <div class="d-flex justify-content-between align-items-start mb-4 border-bottom pb-3">
                                <div>
                                    <span class="text-muted small d-block mb-1">ID Pesanan: #TRX-<?= str_pad($row['id_transaksi'], 4, '0', STR_PAD_LEFT) ?></span>
                                    <span class="text-dark small fw-medium"><i class="bi bi-calendar-event me-1"></i> <?= date('d M Y, H:i', strtotime($row['created_at'])) ?></span>
                                </div>
                                <span class="status-badge <?= $bg_badge ?>"><i class="bi <?= $icon_status ?> me-1"></i> <?= strtoupper(str_replace('_', ' ', $row['status_transaksi'])) ?></span>
                            </div>

                            <div class="d-flex gap-4 mb-4">
                                <div class="img-box shadow-sm">
                                    <?php if($ada_foto): ?>
                                        <img src="<?= $foto ?>" alt="<?= $row['nama_jenis'] ?>">
                                    <?php else: ?>
                                        <i class="bi bi-joystick text-muted opacity-25" style="font-size: 3rem;"></i>
                                    <?php endif; ?>
                                </div>
                                <div class="flex-grow-1">
                                    <h5 class="fw-bold mb-2 text-dark"><?= $row['nama_jenis'] ?></h5>
                                    <p class="text-muted small mb-1">
                                        <i class="bi bi-calendar-check text-primary me-1"></i> Mulai: <span class="fw-bold text-dark"><?= date('d M Y', strtotime($row['tanggal_mulai'])) ?></span>
                                    </p>
                                    <p class="text-muted small mb-0">
                                        <i class="bi bi-calendar-x text-danger me-1"></i> Kembali: <span class="fw-bold text-dark"><?= date('d M Y', strtotime($row['tanggal_selesai'])) ?></span>
                                    </p>
                                </div>
                            </div>

                            <?php if($row['status_transaksi'] == 'selesai' && $row['jumlah_denda'] > 0): ?>
                                <div class="alert alert-danger border-0 bg-soft-danger py-2 px-3 mb-4 rounded-3 d-flex align-items-center">
                                    <i class="bi bi-exclamation-triangle-fill text-danger me-2"></i>
                                    <div class="small">
                                        <span class="fw-bold d-block text-danger">Denda Keterlambatan/Kerusakan: Rp <?= number_format($row['jumlah_denda']) ?></span>
                                        <span class="text-danger opacity-75"><?= $row['alasan_denda'] ?></span>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <div class="mt-auto d-flex flex-column flex-sm-row justify-content-between align-items-center bg-light p-3 rounded-4 border">
                                <div class="mb-3 mb-sm-0 text-center text-sm-start">
                                    <small class="text-muted d-block">Total Pembayaran</small>
                                    <span class="fw-bold text-dark fs-5">Rp <?= number_format($row['total_harga']) ?></span>
                                </div>
                                
                                <div class="d-flex gap-2">
                                    <?php if ($row['status_transaksi'] == 'menunggu_pembayaran'): ?>
                                        <a href="riwayat.php?batal_id=<?= $row['id_transaksi'] ?>" class="btn btn-outline-danger rounded-pill px-4" onclick="return confirm('Yakin ingin membatalkan pesanan ini?')">Batal</a>
                                        <a href="bayar.php?id=<?= $row['id_transaksi'] ?>" class="btn-black">💳 Bayar Sekarang</a>
                                    
                                    <?php elseif ($row['status_transaksi'] == 'berjalan'): ?>
                                        <div class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill px-4 py-2 fw-medium">
                                            <i class="bi bi-controller me-1"></i> Sedang Anda Mainkan
                                        </div>
                                    <?php elseif ($row['status_transaksi'] == 'batal'): ?>
                                        <div class="badge bg-light text-muted border rounded-pill px-4 py-2 fw-medium">
                                            Dibatalkan
                                        </div>
                                    <?php else: ?>
                                        <a href="detail.php?id=<?= $row['inventaris_id'] ?>" class="btn btn-outline-dark rounded-pill px-4 text-nowrap">Sewa Lagi</a>
                                    <?php endif; ?>
                                </div>
                            </div>

                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty-state shadow-sm">
                <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 100px; height: 100px;">
                    <i class="bi bi-bag-x text-muted" style="font-size: 3rem;"></i>
                </div>
                <h3 class="fw-bold text-dark mb-2">Belum Ada Transaksi</h3>
                <p class="text-muted mb-4">Anda belum pernah menyewa apapun. Ayo mulai petualangan gaming Anda sekarang!</p>
                <a href="katalog.php" class="btn-black px-5 py-3 fs-6">Eksplorasi Katalog</a>
            </div>
        <?php endif; ?>
    </div>
    
    <?php include 'footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>