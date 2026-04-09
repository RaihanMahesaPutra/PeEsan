<?php
include 'koneksi.php';
if (session_status() == PHP_SESSION_NONE) { session_start(); }

// Proteksi Admin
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
            --sidebar-width: 260px;
        }

        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #f8fafc; 
            color: #334155; 
            transition: 0.3s ease; 
        }

        /* --- SIDEBAR STYLE --- */
        .sidebar { 
            width: var(--sidebar-width); 
            height: 100vh; 
            position: fixed; 
            top: 0; left: 0; 
            background: #111111; 
            color: #ffffff; 
            z-index: 1000; 
            transition: all 0.3s ease; 
            display: flex; flex-direction: column; 
            border-right: 1px solid rgba(255,255,255,0.05);
        }
        
        .sidebar-header { padding: 30px 25px; border-bottom: 1px solid rgba(255,255,255,0.05); }
        .sidebar-menu { padding: 20px 15px; flex-grow: 1; overflow-y: auto; }
        .sidebar a { display: flex; align-items: center; padding: 12px 20px; color: rgba(255,255,255,0.6); text-decoration: none; border-radius: 12px; margin-bottom: 5px; font-weight: 500; transition: 0.2s; }
        .sidebar a:hover, .sidebar a.active { background: #2563eb; color: #ffffff; }
        .sidebar a i { margin-right: 12px; font-size: 1.2rem; }

        /* --- MAIN CONTENT --- */
        .main-content { margin-left: var(--sidebar-width); padding: 30px; min-height: 100vh; }
        .card { border: none; border-radius: 20px; background: #ffffff; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05); }

        /* ========================================================
           TOTAL BLACKOUT DARK MODE (SUPER HIGH CONTRAST)
           ======================================================== */
        [data-bs-theme="dark"] body { 
            background-color: #000000 !important; 
            color: #ffffff !important; 
        }
        
        [data-bs-theme="dark"] .sidebar { 
            background: #000000 !important; 
            border-right: 1px solid #222222; 
        }

        /* Kartu Jadi Hitam Sedikit Abu agar Terpisah dari Background */
        [data-bs-theme="dark"] .card { 
            background-color: #0a0a0a !important; 
            border: 1px solid #222222 !important; 
            box-shadow: none !important;
        }

        [data-bs-theme="dark"] .card-header { 
            background: transparent !important; 
            border-bottom: 1px solid #222222 !important; 
            color: #ffffff !important; 
        }

        /* Teks Jelas & Tajam (Putih Bersih) */
        [data-bs-theme="dark"] .text-dark, 
        [data-bs-theme="dark"] .fw-bold,
        [data-bs-theme="dark"] h1, [data-bs-theme="dark"] h2, [data-bs-theme="dark"] h3, 
        [data-bs-theme="dark"] h4, [data-bs-theme="dark"] h5, [data-bs-theme="dark"] h6 { 
            color: #ffffff !important; 
        }

        /* Teks Keterangan & Tanggal (Abu-abu Terang Tajam) */
        [data-bs-theme="dark"] .text-secondary,
        [data-bs-theme="dark"] .text-muted,
        [data-bs-theme="dark"] .info-label { 
            color: #aaaaaa !important; 
        }

        /* Form Input Hitam Total */
        [data-bs-theme="dark"] .form-control, 
        [data-bs-theme="dark"] .form-select { 
            background-color: #000000 !important; 
            border-color: #333333 !important; 
            color: #ffffff !important; 
        }
        [data-bs-theme="dark"] .form-control:focus {
            border-color: #2563eb !important;
            box-shadow: 0 0 0 0.25rem rgba(37, 99, 235, 0.25);
        }

        /* Tabel Hitam Kontras */
        [data-bs-theme="dark"] .table { color: #ffffff !important; }
        [data-bs-theme="dark"] .table thead th { 
            background-color: #111111 !important; 
            color: #38bdf8 !important; /* Header Biru Cerah */
            border-bottom: 2px solid #333333 !important;
        }
        [data-bs-theme="dark"] .table-hover tbody tr:hover {
            background-color: rgba(255,255,255,0.03) !important;
        }
        [data-bs-theme="dark"] td { border-bottom-color: #222222 !important; }

        /* SweetAlert Hitam */
        [data-bs-theme="dark"] .swal2-popup { 
            background-color: #0a0a0a !important; 
            color: #ffffff !important; 
            border: 1px solid #333333;
        }

        /* Scrollbar Hitam */
        [data-bs-theme="dark"] ::-webkit-scrollbar { width: 8px; }
        [data-bs-theme="dark"] ::-webkit-scrollbar-track { background: #000; }
        [data-bs-theme="dark"] ::-webkit-scrollbar-thumb { background: #333; border-radius: 10px; }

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
            <img src="assets/img/logo_PeEsanKotakBg.png" alt="Logo" style="width: 40px; height: 40px; object-fit: contain;">
            <div>
                <h5 class="mb-0 fw-bold">PeEsan</h5>
                <small style="font-size: 0.7rem; opacity: 0.6;">Administrator</small>
            </div>
        </div>

        <div class="sidebar-menu">
            <small class="text-uppercase fw-bold opacity-50 ms-3 mb-2 d-block" style="font-size: 0.65rem; letter-spacing: 1.5px;">Navigation</small>
            <a href="?page=home" class="<?= $page=='home'?'active':'' ?>"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a href="index.php" target="_blank"><i class="bi bi-globe-americas"></i> Public View</a>

            <small class="text-uppercase fw-bold opacity-50 ms-3 mt-4 mb-2 d-block" style="font-size: 0.65rem; letter-spacing: 1.5px;">Transaction</small>
            <a href="?page=pesanan" class="<?= $page=='pesanan'?'active':'' ?>"><i class="bi bi-inboxes-fill"></i> New Orders</a>
            <a href="?page=transaksi" class="<?= $page=='transaksi'?'active':'' ?>"><i class="bi bi-controller"></i> On Process</a>
            <a href="?page=riwayat" class="<?= $page=='riwayat'?'active':'' ?>"><i class="bi bi-check-all"></i> History</a>

            <small class="text-uppercase fw-bold opacity-50 ms-3 mt-4 mb-2 d-block" style="font-size: 0.65rem; letter-spacing: 1.5px;">Inventory</small>
            <a href="?page=stok" class="<?= $page=='stok'?'active':'' ?>"><i class="bi bi-box-fill"></i> Manage Stock</a>
            <a href="?page=produk" class="<?= $page=='produk'?'active':'' ?>"><i class="bi bi-collection-play-fill"></i> Master Produk</a>
            <a href="?page=tambah_produk" class="<?= $page=='tambah_produk'?'active':'' ?>"><i class="bi bi-plus-circle-fill"></i> Add Product</a>
            <div class="mt-auto pt-4 border-top border-white border-opacity-10">
                <a href="logout.php" class="text-danger">
                    <i class="bi bi-power"></i> Sign Out
                </a>
            </div>
        </div>
    </nav>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <button class="btn btn-white shadow-sm d-md-none rounded-pill" id="menu-toggle">
                <i class="bi bi-list fs-5"></i>
            </button>
            
            <div class="ms-auto">
                <button class="btn btn-white shadow-sm rounded-circle p-0 d-flex align-items-center justify-content-center" 
                        onclick="toggleAdminTheme()" 
                        style="width: 45px; height: 45px;">
                    <i class="bi bi-moon-stars-fill theme-icon fs-5"></i>
                </button>
            </div>
        </div>

        <div class="content-body">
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
                    case 'edit_stok': include 'edit_stok.php'; break;
                        case 'produk': include 'admin_produk.php'; break; // Tambahkan baris ini
                    default: echo "<div class='alert alert-warning'>Halaman tidak ditemukan.</div>"; break;
                }
            ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('menu-toggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
        });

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