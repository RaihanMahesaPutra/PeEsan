<?php
include 'koneksi.php';

// Cek Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php"); exit;
}

// Logika Halaman Dinamis
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Rental PS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        body { min-height: 100vh; overflow-x: hidden; }
        .sidebar { min-height: 100vh; width: 250px; background: #212529; color: white; position: fixed; top: 0; left: 0; padding-top: 20px; transition: all 0.3s; z-index: 999; }
        .sidebar a { padding: 15px 25px; text-decoration: none; font-size: 16px; color: #bbb; display: block; border-left: 3px solid transparent; }
        .sidebar a:hover { color: #fff; background: #343a40; }
        .sidebar a.active { background: #0d6efd; color: white; border-left: 3px solid #fff; }
        .main-content { margin-left: 250px; padding: 20px; background: #f8f9fa; min-height: 100vh; }
        .sidebar-header { text-align: center; margin-bottom: 20px; padding-bottom: 20px; border-bottom: 1px solid #444; }
        
        /* Responsif untuk HP */
        @media (max-width: 768px) {
            .sidebar { margin-left: -250px; }
            .sidebar.active { margin-left: 0; }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>

    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h4>🎮 Rental Admin</h4>
            <small>Halo, <?= $_SESSION['nama'] ?></small>
        </div>
        
        <a href="?page=home" class="<?= $page=='home'?'active':'' ?>"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a href="index.php" target="_blank"><i class="bi bi-globe"></i> Lihat Website</a>
        
        <small class="text-muted ms-3 mt-3 d-block">TRANSAKSI</small>
        <a href="?page=pesanan" class="<?= $page=='pesanan'?'active':'' ?>"><i class="bi bi-cart-check"></i> Pesanan Masuk</a>
        <a href="?page=transaksi" class="<?= $page=='transaksi'?'active':'' ?>"><i class="bi bi-arrow-repeat"></i> Sedang Jalan</a>
        <a href="?page=riwayat" class="<?= $page=='riwayat'?'active':'' ?>"><i class="bi bi-clock-history"></i> Riwayat Selesai</a>
        
        <small class="text-muted ms-3 mt-3 d-block">DATA MASTER</small>
        <a href="?page=stok" class="<?= $page=='stok'?'active':'' ?>"><i class="bi bi-box-seam"></i> Kelola Stok Unit</a>
        <a href="?page=tambah_produk" class="<?= $page=='tambah_produk'?'active':'' ?>"><i class="bi bi-plus-circle"></i> Tambah Produk</a>
        
        <br><br>
        <a href="logout.php" class="text-danger"><i class="bi bi-box-arrow-left"></i> Logout</a>
    </div>

    <div class="main-content">
        <nav class="navbar navbar-light bg-light d-md-none mb-3 border-bottom">
            <div class="container-fluid">
                <button class="btn btn-primary" id="menu-toggle">☰ Menu</button>
            </div>
        </nav>

        <div class="container-fluid">
            <?php
            // LOGIKA PEMANGGILAN HALAMAN
            switch ($page) {
                case 'home':
                    include 'admin_home.php';
                    break;
                case 'pesanan':
                    include 'admin_pesanan.php';
                    break;
                case 'transaksi':
                    include 'admin_transaksi.php';
                    break;
                case 'riwayat':
                    include 'admin_riwayat.php';
                    break;
                case 'stok':
                    include 'admin_stok.php';
                    break;
                case 'tambah_produk':
                    include 'tambah.php';
                    break;
                    // --- KODE TAMBAHAN AGAR HALAMAN PENGEMBALIAN BISA DIBUKA ---
                case 'tambah_stok':
                    include 'tambah_stok.php';
                    break;

                case 'pengembalian':
                    include 'admin_pengembalian.php';
                    break;
                // -----------------------------------------------------------
                default:
                    echo "<h3>Halaman tidak ditemukan</h3>";
                    break;
            }
            ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('menu-toggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
        });
    </script>
</body>
</html>