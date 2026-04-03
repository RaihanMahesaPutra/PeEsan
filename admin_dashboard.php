<?php
include 'koneksi.php';

// Cek Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php"); exit;
}

$page = isset($_GET['page']) ? $_GET['page'] : 'home';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Modern Blue</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-blue: #2563eb; /* Biru Modern (Tailwind Blue) */
            --dark-blue: #1e3a8a;
            --light-bg: #f3f4f6; /* Abu kebiruan sangat muda */
            --sidebar-width: 260px;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--light-bg);
            color: #333;
        }

        /* --- SIDEBAR MODERN BLUE --- */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0; left: 0;
            /* Gradient Biru Profesional */
            background: linear-gradient(180deg, var(--dark-blue) 0%, var(--primary-blue) 100%);
            color: white;
            z-index: 1000;
            transition: all 0.3s ease;
            box-shadow: 4px 0 15px rgba(0,0,0,0.1);
        }

        .sidebar-header {
            padding: 30px 25px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-menu { padding: 20px 15px; }

        .sidebar a {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            border-radius: 10px;
            margin-bottom: 5px;
            font-weight: 500;
            transition: 0.2s;
        }

        .sidebar a:hover, .sidebar a.active {
            background: rgba(255,255,255,0.2);
            color: white;
            font-weight: 600;
            transform: translateX(5px);
        }

        .sidebar a i { margin-right: 12px; font-size: 1.1rem; }

        /* --- MAIN CONTENT --- */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 30px;
            min-height: 100vh;
        }

        /* --- CARD STYLE (CLEAN WHITE) --- */
        .card {
            border: none;
            border-radius: 15px;
            background: white;
            box-shadow: 0 5px 20px rgba(0,0,0,0.03); /* Bayangan sangat halus */
            transition: transform 0.2s;
        }
        
        .card-header {
            background: white;
            border-bottom: 2px solid #f0f0f0;
            padding: 20px;
            font-weight: 700;
            color: var(--dark-blue);
        }

        /* --- TABLE STYLE --- */
        .table thead th {
            background-color: #eef2ff; /* Biru sangat muda */
            color: var(--primary-blue);
            font-weight: 600;
            border: none;
            padding: 15px;
        }
        .table tbody td { padding: 15px; vertical-align: middle; }

        /* --- BUTTONS --- */
        .btn-primary {
            background-color: var(--primary-blue);
            border: none;
            padding: 8px 20px;
            border-radius: 8px;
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

    <nav class="sidebar" id="sidebar">
        <div class="sidebar-header d-flex align-items-center gap-3">
            <div class="bg-white text-primary rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                <i class="bi bi-joystick fs-4"></i>
            </div>
            <div>
                <h5 class="mb-0 fw-bold ls-1">RENTAL<span class="fw-light">PS</span></h5>
                <small style="font-size: 0.7rem; opacity: 0.7;">Admin Panel v2.0</small>
            </div>
        </div>

        <div class="sidebar-menu">
            <small class="text-uppercase fw-bold text-white-50 ms-3 mb-2 d-block" style="font-size: 0.7rem;">Menu Utama</small>
            <a href="?page=home" class="<?= $page=='home'?'active':'' ?>"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a>
            <a href="index.php" target="_blank"><i class="bi bi-window-stack"></i> Lihat Website</a>

            <small class="text-uppercase fw-bold text-white-50 ms-3 mt-4 mb-2 d-block" style="font-size: 0.7rem;">Transaksi</small>
            <a href="?page=pesanan" class="<?= $page=='pesanan'?'active':'' ?>"><i class="bi bi-wallet2"></i> Pesanan Masuk</a>
            <a href="?page=transaksi" class="<?= $page=='transaksi'?'active':'' ?>"><i class="bi bi-arrow-repeat"></i> Sedang Jalan</a>
            <a href="?page=riwayat" class="<?= $page=='riwayat'?'active':'' ?>"><i class="bi bi-clipboard-check"></i> Riwayat Selesai</a>

            <small class="text-uppercase fw-bold text-white-50 ms-3 mt-4 mb-2 d-block" style="font-size: 0.7rem;">Database</small>
            <a href="?page=stok" class="<?= $page=='stok'?'active':'' ?>"><i class="bi bi-box-seam-fill"></i> Stok Unit</a>
            <a href="?page=tambah_produk" class="<?= $page=='tambah_produk'?'active':'' ?>"><i class="bi bi-plus-circle-fill"></i> Tambah Produk</a>
            
            <div class="mt-5 pt-4 border-top border-white border-opacity-10">
                <a href="logout.php" class="text-danger bg-white bg-opacity-10 hover-danger" onclick="return confirm('Keluar dari admin?')">
                    <i class="bi bi-box-arrow-left"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="main-content">
        <div class="d-md-none d-flex justify-content-between align-items-center mb-4 bg-white p-3 rounded shadow-sm">
            <span class="fw-bold text-primary">Admin Panel</span>
            <button class="btn btn-sm btn-outline-primary" id="menu-toggle"><i class="bi bi-list fs-4"></i></button>
        </div>

        <?php
            switch ($page) {
                case 'home': include 'admin_home.php'; break;
                case 'pesanan': include 'admin_pesanan.php'; break;
                case 'transaksi': include 'admin_transaksi.php'; break;
                case 'riwayat': include 'admin_riwayat.php'; break;
                case 'stok': include 'admin_stok.php'; break;
                case 'tambah_produk': include 'tambah.php'; break;
                case 'tambah_stok': include 'tambah_stok.php'; break;
                case 'pengembalian': include 'admin_pengembalian.php'; break;
                default: echo "<div class='alert alert-warning'>Halaman tidak ditemukan.</div>"; break;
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