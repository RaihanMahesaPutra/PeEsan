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
<html>
<head>
    <title>Riwayat Sewa Saya</title>
    <style>
        body { font-family: sans-serif; padding: 20px; background: #f9f9f9; }
        .card { background: white; border: 1px solid #ddd; padding: 15px; margin-bottom: 15px; border-radius: 5px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .header-card { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #eee; padding-bottom: 10px; margin-bottom: 10px; }
        
        .status { font-weight: bold; padding: 5px 10px; border-radius: 4px; font-size: 12px; text-transform: uppercase; display: inline-block;}
        .menunggu_pembayaran { background: #ffc107; color: #856404; }
        .menunggu_konfirmasi { background: #17a2b8; color: white; }
        .dikonfirmasi { background: #007bff; color: white; }
        .berjalan { background: #28a745; color: white; }
        .selesai { background: #6c757d; color: white; }
        .batal { background: #dc3545; color: white; }
        
        .btn { padding: 8px 15px; border-radius: 4px; text-decoration: none; color: white; font-size: 14px; margin-right: 5px; display: inline-block; margin-top: 10px;}
        .btn-bayar { background: #007bff; }
        .btn-batal { background: #dc3545; }
    </style>
</head>
<body>

    <h2>Riwayat Penyewaan & Transaksi</h2>
    <a href="index.php" style="text-decoration:none;">← Kembali ke Beranda</a>
    <hr>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
            <div class="card">
                <div class="header-card">
                    <h3 style="margin:0;"><?= $row['nama_jenis'] ?></h3>
                    <span class="status <?= $row['status_transaksi'] ?>">
                        <?= str_replace('_', ' ', $row['status_transaksi']) ?>
                    </span>
                </div>
                
                <p style="color:#555; font-size: 14px;">
                    📅 <b>Jadwal:</b> <?= date('d M Y', strtotime($row['tanggal_mulai'])) ?> s/d <?= date('d M Y', strtotime($row['tanggal_selesai'])) ?><br>
                    💰 <b>Total Tagihan:</b> Rp <?= number_format($row['total_harga']) ?>
                </p>

                <?php if ($row['status_transaksi'] == 'menunggu_pembayaran'): ?>
                    <p style="color:red; font-size:13px; margin:0;">Stok barang ini sedang kami tahan untuk Anda. Segera bayar atau batalkan.</p>
                    <br>
                    <a href="bayar.php?id=<?= $row['id_transaksi'] ?>" class="btn btn-bayar">💳 Bayar Sekarang</a>
                    
                    <a href="riwayat.php?batal_id=<?= $row['id_transaksi'] ?>" class="btn btn-batal" onclick="return confirm('Yakin ingin membatalkan pesanan? Stok akan dilepas.')">❌ Batal</a>
                
                <?php elseif ($row['status_transaksi'] == 'menunggu_konfirmasi'): ?>
                    <p style="color:#17a2b8;">Bukti pembayaran sudah dikirim. Menunggu Admin memverifikasi.</p>

                <?php elseif ($row['status_transaksi'] == 'dikonfirmasi'): ?>
                    <p style="color:blue;"><b>Pembayaran Lunas!</b> Silakan datang ke toko untuk mengambil barang atau tunggu kurir.</p>

                <?php elseif ($row['status_transaksi'] == 'berjalan'): ?>
                    <p style="color:green;">Barang sedang Anda sewa.</p>

                <?php elseif ($row['status_transaksi'] == 'batal'): ?>
                    <p style="color:#999;"><i>Transaksi ini telah dibatalkan.</i></p>

                <?php elseif ($row['status_transaksi'] == 'selesai'): ?>
                    <p style="color:green;">Terima kasih! Transaksi selesai.</p>
                    
                    <?php if($row['jumlah_denda'] > 0): ?>
                        <div style="background: #ffeeba; padding: 10px; border-radius: 5px; margin-top: 5px; font-size: 14px;">
                            ⚠️ <b>Catatan Denda:</b><br>
                            Nominal: Rp <?= number_format($row['jumlah_denda']) ?><br>
                            Alasan: <?= $row['alasan_denda'] ?><br>
                            Status: <b><?= strtoupper($row['status_denda']) ?></b>
                        </div>
                    <?php endif; ?>

                <?php endif; ?>

            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>Belum ada riwayat transaksi.</p>
        <a href="index.php">Mulai Sewa Barang</a>
    <?php endif; ?>

</body>
</html>