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
    <title>Admin Dashboard - Clean White</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            /* Warna Glass Putih */
            --glass-bg: rgba(255, 255, 255, 0.75); 
            --glass-border: 1px solid rgba(255, 255, 255, 0.8);
            --glass-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.1); /* Shadow halus biru */
            --primary-color: #6f42c1; /* Ungu Utama */
            --text-dark: #333;
        }

        body {
            font-family: 'Poppins', sans-serif;
            /* Background Soft Gradient (Supaya kaca putihnya terlihat) */
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            color: var(--text-dark);
            overflow-x: hidden;
        }

        /* --- SIDEBAR GLASS WHITE --- */
        .sidebar {
            min-height: 100vh;
            width: 260px;
            background: var(--glass-bg);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border-right: 1px solid rgba(255,255,255,0.5);
            position: fixed;
            top: 0; left: 0;
            z-index: 999;
            box-shadow: 5px 0 15px rgba(0,0,0,0.02);
            transition: all 0.3s ease;
        }

        .sidebar-header {
            padding: 30px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        .sidebar a {
            padding: 15px 25px;
            text-decoration: none;
            color: #666; /* Abu-abu */
            display: flex;
            align-items: center;
            transition: 0.3s;
            border-radius: 12px;
            margin: 8px 15px;
            font-weight: 500;
        }

        .sidebar a:hover, .sidebar a.active {
            background: white;
            color: var(--primary-color);
            box-shadow: 0 5px 15px rgba(111, 66, 193, 0.15);
        }

        .sidebar a i { margin-right: 12px; font-size: 1.2rem; }

        /* --- CONTENT AREA --- */
        .main-content {
            margin-left: 260px;
            padding: 30px;
            transition: all 0.3s;
        }

        /* --- CARD STYLE (CLEAN WHITE) --- */
        .card {
            background: rgba(255, 255, 255, 0.85) !important;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.9);
            border-radius: 20px;
            box-shadow: var(--glass-shadow);
            border: none;
        }
        
        .card-header {
            background: rgba(255, 255, 255, 0.5) !important;
            border-bottom: 1px solid rgba(0,0,0,0.05) !important;
            color: var(--primary-color) !important;
            font-weight: bold;
        }

        /* TABLE STYLE */
        .table { vertical-align: middle; }
        .table thead th { 
            background: rgba(111, 66, 193, 0.05) !important; 
            color: var(--primary-color);
            border: none;
        }
        
        /* FORM INPUT STYLE */
        .form-control, .form-select {
            background: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            padding: 10px 15px;
        }
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(111, 66, 193, 0.1);
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .sidebar { margin-left: -260px; }
            .sidebar.active { margin-left: 0; }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>

    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h4 class="fw-bold text-uppercase" style="letter-spacing: 1px; color: var(--primary-color);">
                <i class="bi bi-controller"></i> RENTAL<span style="color: #0dcaf0;">PS</span>
            </h4>
            <div class="mt-4 d-flex align-items-center bg-white p-3 rounded-4 shadow-sm">
                <div class="rounded-circle bg-light p-1 border">
                    <img src="https://ui-avatars.com/api/?name=<?= $_SESSION['nama'] ?>&background=random" class="rounded-circle" width="35">
                </div>
                <div class="ms-3 lh-1">
                    <span class="fw-bold d-block text-dark small"><?= explode(' ', $_SESSION['nama'])[0] ?></span>
                    <small class="text-muted" style="font-size: 0.7rem;">Administrator</small>
                </div>
            </div>
        </div>
        
        <div class="mt-3">
            <small class="text-muted ms-4 mb-2 d-block fw-bold" style="font-size: 0.7rem;">MENU UTAMA</small>
            <a href="?page=home" class="<?= $page=='home'?'active':'' ?>"><i class="bi bi-grid"></i> Dashboard</a>
            <a href="index.php" target="_blank"><i class="bi bi-globe"></i> Lihat Website</a>
            
            <small class="text-muted ms-4 mt-4 mb-2 d-block fw-bold" style="font-size: 0.7rem;">TRANSAKSI</small>
            <a href="?page=pesanan" class="<?= $page=='pesanan'?'active':'' ?>"><i class="bi bi-bell"></i> Pesanan Masuk</a>
            <a href="?page=transaksi" class="<?= $page=='transaksi'?'active':'' ?>"><i class="bi bi-arrow-repeat"></i> Sedang Jalan</a>
            <a href="?page=riwayat" class="<?= $page=='riwayat'?'active':'' ?>"><i class="bi bi-check2-circle"></i> Riwayat Selesai</a>
            
            <small class="text-muted ms-4 mt-4 mb-2 d-block fw-bold" style="font-size: 0.7rem;">INVENTARIS</small>
            <a href="?page=stok" class="<?= $page=='stok'?'active':'' ?>"><i class="bi bi-box-seam"></i> Data Stok</a>
            <a href="?page=tambah_produk" class="<?= $page=='tambah_produk'?'active':'' ?>"><i class="bi bi-plus-square"></i> Tambah Produk</a>
        </div>
        
        <div class="mt-5 px-3">
            <a href="logout.php" class="btn btn-light text-danger w-100 fw-bold shadow-sm" onclick="return confirm('Yakin ingin keluar?')">
                <i class="bi bi-box-arrow-left"></i> Logout
            </a>
        </div>
    </div>

    <div class="main-content">
        <nav class="navbar navbar-light bg-white d-md-none mb-4 rounded shadow-sm">
            <div class="container-fluid">
                <button class="btn" id="menu-toggle"><i class="bi bi-list fs-2"></i></button>
                <span class="fw-bold">Admin Panel</span>
            </div>
        </nav>

        <?php
            // Routing Halaman
            switch ($page) {
                case 'home': include 'admin_home.php'; break;
                case 'pesanan': include 'admin_pesanan.php'; break;
                case 'transaksi': include 'admin_transaksi.php'; break;
                case 'riwayat': include 'admin_riwayat.php'; break;
                case 'stok': include 'admin_stok.php'; break;
                case 'tambah_produk': include 'tambah.php'; break;
                case 'tambah_stok': include 'tambah_stok.php'; break;
                case 'pengembalian': include 'admin_pengembalian.php'; break;
                default: echo "<div class='alert alert-danger'>Halaman tidak ditemukan</div>"; break;
            }
        ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('menu-toggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
        });
    </script>
</body>
</html>