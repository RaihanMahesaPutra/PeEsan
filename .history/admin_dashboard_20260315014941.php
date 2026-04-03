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
    <title>Admin Dashboard - Pitch Black</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-black: #000000; /* Hitam Pekat */
            --card-dark: #121212; /* Abu-abu sangat gelap untuk Card */
            --border-dark: #2a2a2a;
            --text-main: #f8f9fa;
            --text-muted: #8b8b8b;
            --accent-blue: #0dcaf0; /* Neon Cyan */
            --accent-purple: #6f42c1;
            --sidebar-width: 260px;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-black);
            color: var(--text-main);
            overflow-x: hidden;
        }

        /* --- SIDEBAR PITCH BLACK --- */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0; left: 0;
            background-color: var(--bg-black);
            border-right: 1px solid var(--border-dark);
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .sidebar-header {
            padding: 30px 25px;
            border-bottom: 1px solid var(--border-dark);
        }

        .sidebar-menu { padding: 20px 15px; }

        .sidebar a {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: var(--text-muted);
            text-decoration: none;
            border-radius: 10px;
            margin-bottom: 5px;
            font-weight: 500;
            transition: 0.3s;
        }

        .sidebar a:hover, .sidebar a.active {
            background: rgba(13, 202, 240, 0.1);
            color: var(--accent-blue);
            font-weight: 600;
            border-left: 3px solid var(--accent-blue);
        }

        .sidebar a i { margin-right: 12px; font-size: 1.1rem; }

        /* --- MAIN CONTENT --- */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 30px;
            min-height: 100vh;
        }

        /* --- CARD STYLE (DARK MODE) --- */
        .card {
            border: 1px solid var(--border-dark);
            border-radius: 15px;
            background-color: var(--card-dark) !important;
            color: var(--text-main);
            box-shadow: 0 4px 20px rgba(0,0,0,0.5);
        }
        
        .card-header {
            background-color: rgba(255,255,255,0.02) !important;
            border-bottom: 1px solid var(--border-dark);
            padding: 20px;
            font-weight: 700;
            color: var(--text-main);
        }

        /* --- TABLE STYLE DARK --- */
        .table { color: var(--text-main); border-color: var(--border-dark); }
        .table thead th {
            background-color: #1a1a1a !important;
            color: var(--text-muted);
            font-weight: 600;
            border-bottom: 2px solid var(--border-dark) !important;
            padding: 15px;
        }
        .table tbody td { 
            padding: 15px; 
            vertical-align: middle; 
            background-color: transparent !important;
            color: #ccc !important;
        }
        .table-hover tbody tr:hover td { background-color: #1a1a1a !important; }

        /* --- FORM & INPUT DARK --- */
        .form-control, .form-select {
            background-color: #0a0a0a;
            border: 1px solid var(--border-dark);
            color: var(--text-main);
        }
        .form-control:focus, .form-select:focus {
            background-color: #111;
            color: white;
            border-color: var(--accent-blue);
            box-shadow: 0 0 0 0.25rem rgba(13, 202, 240, 0.25);
        }
        .form-control::placeholder { color: #555; }

        /* --- TEXT COLORS OVERRIDE --- */
        .text-dark { color: #ffffff !important; } /* Paksa tulisan gelap jadi putih */
        .text-muted { color: var(--text-muted) !important; }
        .bg-white { background-color: var(--card-dark) !important; }
        .bg-light { background-color: #1a1a1a !important; }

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
            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: rgba(13, 202, 240, 0.1); color: var(--accent-blue); border: 1px solid var(--accent-blue);">
                <i class="bi bi-controller fs-4"></i>
            </div>
            <div>
                <h5 class="mb-0 fw-bold ls-1 text-white">RENTAL<span style="color: var(--accent-blue);">PS</span></h5>
                <small style="font-size: 0.7rem; color: #666;">Admin Panel v2.0</small>
            </div>
        </div>

        <div class="sidebar-menu">
            <small class="text-uppercase fw-bold ms-3 mb-2 d-block" style="font-size: 0.7rem; color: #555;">Menu Utama</small>
            <a href="?page=home" class="<?= $page=='home'?'active':'' ?>"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a>
            <a href="index.php" target="_blank"><i class="bi bi-window-stack"></i> Lihat Website</a>

            <small class="text-uppercase fw-bold ms-3 mt-4 mb-2 d-block" style="font-size: 0.7rem; color: #555;">Transaksi</small>
            <a href="?page=pesanan" class="<?= $page=='pesanan'?'active':'' ?>"><i class="bi bi-wallet2"></i> Pesanan Masuk</a>
            <a href="?page=transaksi" class="<?= $page=='transaksi'?'active':'' ?>"><i class="bi bi-arrow-repeat"></i> Sedang Jalan</a>
            <a href="?page=riwayat" class="<?= $page=='riwayat'?'active':'' ?>"><i class="bi bi-clipboard-check"></i> Riwayat Selesai</a>

            <small class="text-uppercase fw-bold ms-3 mt-4 mb-2 d-block" style="font-size: 0.7rem; color: #555;">Database</small>
            <a href="?page=stok" class="<?= $page=='stok'?'active':'' ?>"><i class="bi bi-box-seam-fill"></i> Stok Unit</a>
            <a href="?page=tambah_produk" class="<?= $page=='tambah_produk'?'active':'' ?>"><i class="bi bi-plus-circle-fill"></i> Tambah Produk</a>
            
            <div class="mt-5 pt-4 border-top" style="border-color: var(--border-dark) !important;">
                <a href="logout.php" class="text-danger hover-danger" onclick="return confirm('Keluar dari admin?')">
                    <i class="bi bi-box-arrow-left"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="main-content">
        <div class="d-md-none d-flex justify-content-between align-items-center mb-4 p-3 rounded shadow-sm" style="background-color: var(--card-dark); border: 1px solid var(--border-dark);">
            <span class="fw-bold text-info">Admin Panel</span>
            <button class="btn btn-sm btn-outline-info" id="menu-toggle"><i class="bi bi-list fs-4"></i></button>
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
                default: echo "<div class='alert alert-warning bg-transparent border-warning text-warning'>Halaman tidak ditemukan.</div>"; break;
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