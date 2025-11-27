<?php
include 'koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id_users'];

// Query join tabel rentals, inventories, dan products
// Tujuannya agar bisa menampilkan Nama Barang di riwayat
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
        .status { font-weight: bold; padding: 5px 10px; border-radius: 4px; font-size: 12px; text-transform: uppercase; }
        .menunggu_pembayaran { background: #ffc107; color: #856404; }
        .berjalan { background: #17a2b8; color: white; }
        .selesai { background: #28a745; color: white; }
        .denda { background: #dc3545; color: white; }
        
        .btn-bayar { background: #007bff; color: white; text-decoration: none; padding: 8px 15px; border-radius: 4px; display: inline-block; margin-top: 10px; }
    </style>
</head>
<body>

    <h2>Riwayat Penyewaan & Transaksi</h2>
    <a href="index.php">← Kembali ke Beranda</a>
    <hr>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
            <div class="card">
                <div style="display:flex; justify-content:space-between;">
                    <h3><?= $row['nama_jenis'] ?></h3>
                    <span class="status <?= $row['status_transaksi'] ?>">
                        <?= str_replace('_', ' ', $row['status_transaksi']) ?>
                    </span>
                </div>
                
                <p>
                    📅 <b>Tanggal:</b> <?= date('d M Y', strtotime($row['tanggal_mulai'])) ?> s/d <?= date('d M Y', strtotime($row['tanggal_selesai'])) ?><br>
                    💰 <b>Total Biaya:</b> Rp <?= number_format($row['total_harga']) ?>
                </p>

                <?php if ($row['status_transaksi'] == 'menunggu_pembayaran'): ?>
                    <p style="color:red; font-size:14px;">Segera lakukan pembayaran agar pesanan diproses.</p>
                    <a href="bayar.php?id=<?= $row['id_transaksi'] ?>" class="btn-bayar">💳 Bayar Sekarang</a>
                
                <?php elseif ($row['status_transaksi'] == 'berjalan'): ?>
                    <p style="color:blue;">Barang sedang Anda sewa. Harap kembalikan tepat waktu.</p>

                <?php elseif ($row['status_transaksi'] == 'selesai'): ?>
                    <p style="color:green;">Terima kasih! Transaksi selesai.</p>
                <?php endif; ?>

            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>Belum ada riwayat transaksi.</p>
    <?php endif; ?>

</body>
</html>