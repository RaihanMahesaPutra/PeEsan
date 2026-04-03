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
    <title>Admin Dashboard - Glass Mode</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --glass-bg: rgba(255, 255, 255, 0.07);
            --glass-border: 1px solid rgba(255, 255, 255, 0.15);
            --glass-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
            --primary-neon: #0dcaf0;
            --secondary-neon: #d63384;
        }

        body {
            font-family: 'Poppins', sans-serif;
            /* Background Gelap Gaming dengan Gradient */
            background: radial-gradient(circle at top left, #2b1055, #1a1a2e);
            background-size: cover;
            background-attachment: fixed;
            color: #fff;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* --- SIDEBAR GLASS --- */
        .sidebar {
            min-height: 100vh;
            width: 260px;
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-right: var(--glass-border);
            position: fixed;
            top: 0; left: 0;
            z-index: 999;
            transition: all 0.3s ease;
        }

        .sidebar-header {
            padding: 30px 20px;
            text-align: center;
            border-bottom: var(--glass-border);
        }

        .sidebar a {
            padding: 15px 25px;
            text-decoration: none;
            color: rgba(255, 255, 255, 0.7);
            display: flex;
            align-items: center;
            transition: 0.3s;
            border-left: 4px solid transparent;
            margin: 5px 10px;
            border-radius: 8px;
        }

        .sidebar a:hover, .sidebar a.active {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            border-left: 4px solid var(--primary-neon);
            box-shadow: 0 0 15px rgba(13, 202, 240, 0.3);
        }

        .sidebar a i { margin-right: 10px; font-size: 1.2rem; }

        /* --- CONTENT AREA --- */
        .main-content {
            margin-left: 260px;
            padding: 30px;
            transition: all 0.3s;
        }

        /* --- GLASS CARD STYLE (UNTUK KONTEN) --- */
        .card {
            background: var(--glass-bg) !important;
            backdrop-filter: blur(8px);
            border: var(--glass-border);
            border-radius: 15px;
            box-shadow: var(--glass-shadow);
            color: white;
        }
        
        .card-header {
            background: rgba(255, 255, 255, 0.05) !important;
            border-bottom: var(--glass-border) !important;
            color: white !important;
        }

        /* TABLE STYLE OVERRIDE */
        .table { color: #eee !important; border-color: rgba(255,255,255,0.1); }
        .table thead th { 
            background: rgba(0,0,0,0.3) !important; 
            color: var(--primary-neon); 
            border-bottom: 2px solid rgba(255,255,255,0.1);
        }
        .table td, .table th { background: transparent !important; border-color: rgba(255,255,255,0.1); }
        .table-hover tbody tr:hover { background-color: rgba(255,255,255,0.05) !important; }

        /* INPUT & FORM OVERRIDE */
        .form-control, .form-select {
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
        }
        .form-control:focus, .form-select:focus {
            background: rgba(0, 0, 0, 0.5);
            color: white;
            border-color: var(--primary-neon);
            box-shadow: 0 0 10px rgba(13, 202, 240, 0.3);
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
            <h4 class="fw-bold text-uppercase" style="letter-spacing: 2px;">
                <span style="color: var(--primary-neon);">RENTAL</span>PS
            </h4>
            <div class="mt-3 d-flex align-items-center justify-content-center gap-2">
                <div class="rounded-circle bg-gradient p-1" style="background: linear-gradient(45deg, #0dcaf0, #d63384);">
                    <img src="https://ui-avatars.com/api/?name=<?= $_SESSION['nama'] ?>&background=000&color=fff" class="rounded-circle" width="40">
                </div>
                <div class="text-start lh-1">
                    <small class="d-block text-white-50" style="font-size: 0.7rem;">Logged in as</small>
                    <span class="fw-bold small"><?= explode(' ', $_SESSION['nama'])[0] ?></span>
                </div>
            </div>
        </div>
        
        <div class="mt-3">
            <a href="?page=home" class="<?= $page=='home'?'active':'' ?>"><i class="bi bi-grid-fill"></i> Dashboard</a>
            <a href="index.php" target="_blank"><i class="bi bi-globe"></i> Lihat Website</a>
            
            <small class="text-white-50 ms-4 mt-4 mb-2 d-block fw-bold" style="font-size: 0.75rem; letter-spacing: 1px;">TRANSAKSI</small>
            <a href="?page=pesanan" class="<?= $page=='pesanan'?'active':'' ?>"><i class="bi bi-bell-fill"></i> Pesanan Masuk</a>
            <a href="?page=transaksi" class="<?= $page=='transaksi'?'active':'' ?>"><i class="bi bi-controller"></i> Sedang Jalan</a>
            <a href="?page=riwayat" class="<?= $page=='riwayat'?'active':'' ?>"><i class="bi bi-clock-history"></i> Riwayat Selesai</a>
            
            <small class="text-white-50 ms-4 mt-4 mb-2 d-block fw-bold" style="font-size: 0.75rem; letter-spacing: 1px;">DATABASE</small>
            <a href="?page=stok" class="<?= $page=='stok'?'active':'' ?>"><i class="bi bi-box-seam-fill"></i> Data Stok</a>
            <a href="?page=tambah_produk" class="<?= $page=='tambah_produk'?'active':'' ?>"><i class="bi bi-plus-square-fill"></i> Tambah Produk</a>
        </div>
        
        <div class="mt-5 px-3">
            <a href="logout.php" class="btn btn-danger w-100 border-0 shadow-lg" style="background: linear-gradient(45deg, #ff357a, #fff172); color: #000; font-weight: bold;">
                <i class="bi bi-power me-2"></i> LOGOUT
            </a>
        </div>
    </div>

    <div class="main-content">
        <nav class="navbar navbar-dark d-md-none mb-4 rounded" style="background: rgba(255,255,255,0.1);">
            <div class="container-fluid">
                <button class="btn text-white" id="menu-toggle"><i class="bi bi-list fs-2"></i></button>
                <span class="text-white fw-bold">Admin Panel</span>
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
                default: echo "<div class='alert alert-danger bg-transparent text-white border-white'>Halaman tidak ditemukan</div>"; break;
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