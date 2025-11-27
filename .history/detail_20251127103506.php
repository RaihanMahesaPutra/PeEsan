<?php
include 'koneksi.php';

// Ambil ID dari URL (misal: detail.php?id=1)
$id_barang = $_GET['id'];

// Query Detail Barang
$query = "SELECT products.*, platforms.nama_platform, categories.nama_kategori 
          FROM products 
          JOIN platforms ON products.platform_id = platforms.id_platform
          JOIN categories ON products.kategori_id = categories.id_kategori
          WHERE products.id_barang = '$id_barang'";

$result = mysqli_query($koneksi, $query);
$data   = mysqli_fetch_assoc($result);

if (!$data) {
    die("Barang tidak ditemukan!");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sewa <?= $data['nama_jenis'] ?></title>
    <style>
        body { font-family: sans-serif; padding: 20px; background: #f4f4f4; }
        .container { max-width: 800px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .header-produk { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #ddd; padding-bottom: 20px; }
        .harga { color: #28a745; font-size: 24px; font-weight: bold; }
        .btn-sewa { background: #007bff; color: white; padding: 15px 30px; text-decoration: none; border-radius: 5px; font-size: 18px; display: inline-block; margin-top: 20px; }
        .spec-box { background: #f9f9f9; padding: 15px; margin-top: 10px; border-radius: 5px; }
    </style>
</head>
<body>

<div class="container">
    <a href="index.php">← Kembali ke Daftar</a>
    
    <div class="header-produk">
        <div>
            <h1><?= $data['nama_jenis'] ?></h1>
            <span style="background:#eee; padding:5px 10px; border-radius:15px;"><?= $data['nama_platform'] ?></span>
            <span style="background:#eee; padding:5px 10px; border-radius:15px;"><?= $data['nama_kategori'] ?></span>
        </div>
        <div class="harga">
            Rp <?= number_format($data['harga_sewa_per_hari']) ?> <small style="color:#666; font-size:14px;">/ hari</small>
        </div>
    </div>

    <h3>Deskripsi & Kelengkapan</h3>
    <p><?= nl2br($data['deskripsi'] ? $data['deskripsi'] : "- Tidak ada deskripsi -") ?></p>

    <div class="spec-box">
        <b>Kondisi Fisik:</b> <?= $data['kondisi_default'] ?><br>
        <b>Status Stok:</b> 
        <?php 
        // Cek stok tersedia di tabel inventories (Nanti kita sempurnakan)
        if($data['status'] == 'Aktif') echo "<span style='color:blue'>Tersedia</span>"; 
        else echo "<span style='color:red'>Tidak Tersedia</span>";
        ?>
    </div>

    <center>
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'user'): ?>
            <a href="checkout.php?id=<?= $data['id_barang'] ?>" class="btn-sewa">📅 Sewa Sekarang</a>
        
        <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
            <p style="color:red; margin-top:20px;">Admin tidak bisa menyewa barang.</p>
        
        <?php else: ?>
            <br>
            <a href="login.php" class="btn-sewa" style="background:grey;">Login untuk Menyewa</a>
        <?php endif; ?>
    </center>

</div>

</body>
</html>