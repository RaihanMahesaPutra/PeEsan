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

        /* --- SIDEBAR DENGAN FITUR SCROLL --- */
        .sidebar { 
            width: var(--sidebar-width); 
            height: 100vh; 
            position: fixed; 
            top: 0; left: 0; 
            background: #111; color: white; 
            z-index: 1000; transition: all 0.3s ease; 
            box-shadow: 4px 0 15px rgba(0,0,0,0.1); 
            display: flex;             /* FLEXBOX: Agar Header & Menu terpisah */
            flex-direction: column; 
        }
        
        .sidebar-header { 
            padding: 30px 25px; 
            border-bottom: 1px solid rgba(255,255,255,0.05); 
            flex-shrink: 0;            /* Mengunci header agar tidak ikut ter-scroll */
        }
        
        .sidebar-menu { 
            padding: 20px 15px 40px 15px; /* Padding bawah ekstra agar logout tidak mentok */
            flex-grow: 1;              /* Menu akan mengisi sisa ruang yang ada */
            overflow-y: auto;          /* MENGAKTIFKAN SCROLL JIKA MENU PANJANG */
        }

        /* Estetika Scrollbar Custom untuk Sidebar (Tipis & Elegan) */
        .sidebar-menu::-webkit-scrollbar { width: 4px; }
        .sidebar-menu::-webkit-scrollbar-track { background: transparent; }
        .sidebar-menu::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 10px; }
        .sidebar-menu::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,0.3); }

        .sidebar a { display: flex; align-items: center; padding: 12px 20px; color: rgba(255,255,255,0.6); text-decoration: none; border-radius: 10px; margin-bottom: 5px; font-weight: 500; transition: 0.2s; }
        .sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,0.1); color: white; transform: translateX(5px); }
        .sidebar a i { margin-right: 12px; font-size: 1.1rem; }

        /* --- MAIN CONTENT & CARDS --- */
        .main-content { margin-left: var(--sidebar-width); padding: 30px; min-height: 100vh; }
        .card { border: none; border-radius: 16px; background: white; box-shadow: 0 5px 20px rgba(0,0,0,0.02); transition: 0.3s; overflow: hidden; }
        .card-header { background: white; border-bottom: 1px solid #f0f0f0; padding: 20px; font-weight: 700; }
        
        .theme-btn-admin { width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 1px solid #ddd; background: #fff; color: #333; cursor: pointer; transition: 0.3s; }
        .theme-btn-admin:hover { background: #f0f0f0; }

        /* ========================================================
           PREMIUM TABLE OVERRIDES 
           ======================================================== */
        .table, .table-bordered { border: none !important; margin-bottom: 0 !important; }
        .table > :not(caption) > * > * {
            border-width: 0 0 1px 0 !important; 
            border-bottom-color: #f0f0f0 !important;
            padding: 16px 20px !important;
            vertical-align: middle !important;
            background-color: transparent !important;
            box-shadow: none !important;
        }
        
        .table thead th, .table-dark th, .table-light th {
            background-color: #f8f9fa !important;
            color: #6b7280 !important;
            font-weight: 600 !important;
            text-transform: uppercase !important;
            font-size: 0.75rem !important;
            letter-spacing: 0.5px !important;
            border-bottom: 2px solid #eaeaea !important;
            white-space: nowrap; 
        }

        .table tbody tr { transition: background-color 0.2s ease; }
        .table tbody tr:hover td { background-color: #fcfcfc !important; }
        .table tbody tr:last-child td { border-bottom: none !important; } 

        .custom-table-wrapper { width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; }
        .table { min-width: 800px; }


        /* ========================================================
           SISTEM DARK MODE GLOBAL (ADMIN)
           ======================================================== */
        [data-bs-theme="dark"] body { background-color: #0a0a0a !important; color: #f0f0f0 !important; }
        [data-bs-theme="dark"] .sidebar { background: #050505 !important; border-right: 1px solid #1a1a1a; }
        [data-bs-theme="dark"] .card, [data-bs-theme="dark"] .card-header { background-color: #121212 !important; border-color: #1f1f1f !important; }
        [data-bs-theme="dark"] .theme-btn-admin { background: #1a1a1a; border-color: #333; color: #fff; }
        [data-bs-theme="dark"] .text-dark, [data-bs-theme="dark"] .text-primary { color: #fff !important; }
        [data-bs-theme="dark"] .text-muted { color: #888 !important; }
        
        [data-bs-theme="dark"] .table > :not(caption) > * > * { border-bottom-color: #1f1f1f !important; color: #d1d5db !important; }
        [data-bs-theme="dark"] .table thead th, 
        [data-bs-theme="dark"] .table-dark th {
            background-color: #1a1a1a !important;
            color: #9ca3af !important;
            border-bottom-color: #2a2a2a !important;
        }
        [data-bs-theme="dark"] .table tbody tr:hover td { background-color: #181818 !important; }
        [data-bs-theme="dark"] .form-control, [data-bs-theme="dark"] .form-select { background-color: #1a1a1a !important; border-color: #333 !important; color: #fff !important; }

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
            <div class="bg-white text-dark rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                <i class="bi bi-controller fs-4"></i>
            </div>
            <div>
                <h5 class="mb-0 fw-bold">SROME</h5>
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

        // 2. Skrip Cerdas Pembungkus Tabel Otomatis (Untuk Mobile Responsive)
        document.addEventListener("DOMContentLoaded", function() {
            const tables = document.querySelectorAll('.main-content table');
            tables.forEach(table => {
                if (!table.parentElement.classList.contains('table-responsive') && !table.parentElement.classList.contains('custom-table-wrapper')) {
                    const wrapper = document.createElement('div');
                    wrapper.className = 'custom-table-wrapper';
                    table.parentNode.insertBefore(wrapper, table);
                    wrapper.appendChild(table);
                } else {
                    table.parentElement.classList.add('custom-table-wrapper');
                }
            });
        });

        // 3. Logika Dark Mode Admin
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
                if (theme === 'dark') {
                    icon.classList.add('bi-sun-fill', 'text-warning');
                } else {
                    icon.classList.add('bi-moon-stars-fill');
                }
            });
        }

        window.onload = function() {
            const savedTheme = document.documentElement.getAttribute('data-bs-theme') || 'light';
            updateAdminIcons(savedTheme);
        };
    </script>
</body>
</html>