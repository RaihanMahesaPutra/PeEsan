<?php
include 'koneksi.php';
if (session_status() == PHP_SESSION_NONE) { session_start(); }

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
    <title>Admin Dashboard - Srome Console</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        (function() {
            const savedTheme = localStorage.getItem('srome_theme') || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
            document.documentElement.setAttribute('data-bs-theme', savedTheme);
        })();
    </script>

    <style>
        :root {
            --primary-blue: #2563eb; 
            --dark-blue: #1e3a8a;
            --light-bg: #f3f4f6; 
            --sidebar-width: 260px;
        }

        body { font-family: 'Inter', sans-serif; background-color: var(--light-bg); color: #333; transition: 0.3s; }

        /* SweetAlert Dark Mode Sync */
        [data-bs-theme="dark"] .swal2-popup { background-color: #1a1a1a !important; color: #fff !important; border: 1px solid #333; }
        [data-bs-theme="dark"] .swal2-title, [data-bs-theme="dark"] .swal2-html-container { color: #fff !important; }

        .sidebar { 
            width: var(--sidebar-width); 
            height: 100vh; 
            position: fixed; 
            top: 0; left: 0; 
            background: #111; color: white; 
            z-index: 1000; transition: all 0.3s ease; 
            box-shadow: 4px 0 15px rgba(0,0,0,0.1); 
            display: flex;             
            flex-direction: column; 
        }
        
        .sidebar-header { padding: 30px 25px; border-bottom: 1px solid rgba(255,255,255,0.05); flex-shrink: 0; }
        .sidebar-menu { padding: 20px 15px 40px 15px; flex-grow: 1; overflow-y: auto; }

        .sidebar-menu::-webkit-scrollbar { width: 4px; }
        .sidebar-menu::-webkit-scrollbar-track { background: transparent; }
        .sidebar-menu::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 10px; }

        .sidebar a { display: flex; align-items: center; padding: 12px 20px; color: rgba(255,255,255,0.6); text-decoration: none; border-radius: 10px; margin-bottom: 5px; font-weight: 500; transition: 0.2s; }
        .sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,0.1); color: white; transform: translateX(5px); }
        .sidebar a i { margin-right: 12px; font-size: 1.1rem; }

        .main-content { margin-left: var(--sidebar-width); padding: 30px; min-height: 100vh; }
        .card { border: none; border-radius: 16px; background: white; box-shadow: 0 5px 20px rgba(0,0,0,0.02); transition: 0.3s; overflow: hidden; }
        .card-header { background: white; border-bottom: 1px solid #f0f0f0; padding: 20px; font-weight: 700; }
        
        .theme-btn-admin { width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 1px solid #ddd; background: #fff; color: #333; cursor: pointer; transition: 0.3s; }

        [data-bs-theme="dark"] body { background-color: #0a0a0a !important; color: #f0f0f0 !important; }
        [data-bs-theme="dark"] .sidebar { background: #050505 !important; border-right: 1px solid #1a1a1a; }
        [data-bs-theme="dark"] .card, [data-bs-theme="dark"] .card-header { background-color: #121212 !important; border-color: #1f1f1f !important; }
        [data-bs-theme="dark"] .theme-btn-admin { background: #1a1a1a; border-color: #333; color: #fff; }

        @media (max-width: 768px) {
            .sidebar { margin-left: -260px; }
            .sidebar.active { margin-left: 0; }
            .main-content { margin-left: 0; padding: 15px; }
        }
    </style>
</head>
<body>

    <nav class="sidebar" id="sidebar">
        <div class="sidebar-header d-flex align-items-center gap-3">
            <div class="brand-icon">
                <img src="assets/img/logo_PeEsanKotakBg.png" alt="Logo" style="width: 40px; height: 40px; object-fit: contain;">
            </div>
            <div>
                <h5 class="mb-0 fw-bold">PeEsan</h5>
                <small style="font-size: 0.7rem; opacity: 0.7;">Admin Panel</small>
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
                <a href="logout.php" class="text-danger bg-white bg-opacity-10" onclick="return confirm('Keluar dari admin?')">
                    <i class="bi bi-box-arrow-left"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4 bg-transparent p-2 rounded">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-sm border bg-white d-md-none shadow-sm" id="menu-toggle" style="width: 40px; height: 40px;">
                    <i class="bi bi-list fs-4 text-dark"></i>
                </button>
            </div>
            
            <button class="theme-btn-admin shadow-sm" type="button" onclick="toggleAdminTheme()">
                <i class="bi bi-moon-stars-fill theme-icon"></i>
            </button>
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
        // 1. Toggle Sidebar Mobile
        document.getElementById('menu-toggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
        });

        // 2. Logika Dark Mode Admin
        function toggleAdminTheme() {
            const htmlTag = document.documentElement;
            const currentTheme = htmlTag.getAttribute('data-bs-theme') || 'light';
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            htmlTag.setAttribute('data-bs-theme', newTheme);
            localStorage.setItem('srome_theme', newTheme);
            updateAdminIcons(newTheme);
        }

        function updateAdminIcons(theme) {
            const icons = document.querySelectorAll('.theme-icon');
            icons.forEach(icon => {
                icon.className = 'theme-icon bi'; 
                if (theme === 'dark') { icon.classList.add('bi-sun-fill', 'text-warning'); } 
                else { icon.classList.add('bi-moon-stars-fill'); }
            });
        }

        window.onload = function() {
            const savedTheme = document.documentElement.getAttribute('data-bs-theme') || 'light';
            updateAdminIcons(savedTheme);
        };
    </script>
</body>
</html>