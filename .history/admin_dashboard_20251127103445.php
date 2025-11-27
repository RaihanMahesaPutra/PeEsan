<?php
include 'koneksi.php';

// Cek apakah yang akses adalah Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin - Rental PS</title>
    <style>
        body { font-family: sans-serif; display: flex; min-height: 100vh; margin: 0; }
        .sidebar { width: 250px; background: #343a40; color: white; padding: 20px; }
        .sidebar a { display: block; color: #ddd; padding: 10px; text-decoration: none; margin-bottom: 5px; }
        .sidebar a:hover { background: #495057; color: white; }
        .content { flex: 1; padding: 20px; background: #f8f9fa; }
        .card { background: white; padding: 20px; border: 1px solid #ddd; border-radius: 5px; display: inline-block; margin-right: 10px; min-width: 200px; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h3>Admin Panel</h3>
        <p>Halo, <?= $_SESSION['nama'] ?></p>
        <hr style="border-color: #555;">
        
        <a href="admin_dashboard.php">🏠 Dashboard Utama</a>
        <a href="index.php">🌏 Lihat Website</a>
        <br>
        <label style="color:#aaa; font-size:12px; margin-left:10px;">TRANSAKSI</label>
        <a href="admin_pesanan.php">📦 Pesanan Masuk (Baru)</a>
        <a href="admin_transaksi.php">🔄 Transaksi Berjalan</a>
        <a href="admin_riwayat.php">✅ Riwayat Selesai</a>
        <br>
        <label style="color:#aaa; font-size:12px; margin-left:10px;">DATA MASTER</label>
        <a href="tambah.php">➕ Tambah Jenis Barang</a>
        <a href="admin_stok.php">📦 Kelola Stok (Unit)</a>
        <br>
        <a href="logout.php" style="background: #dc3545; color: white;">🚪 Logout</a>
    </div>

    <div class="content">
        <h1>Dashboard Ringkasan</h1>
        <p>Selamat datang di panel kontrol administrator.</p>
        
        <div class="card">
            <h3>Pesanan Baru</h3>
            <p style="font-size: 30px; font-weight: bold; margin: 0;">0</p>
            <small>Perlu konfirmasi</small>
        </div>

        <div class="card">
            <h3>Sedang Disewa</h3>
            <p style="font-size: 30px; font-weight: bold; margin: 0;">0</p>
            <small>Unit di pelanggan</small>
        </div>
    </div>

</body>
</html>