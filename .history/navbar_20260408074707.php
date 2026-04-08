<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); }
include 'koneksi.php';

// Ambil Foto Profil
$foto_profil = "https://ui-avatars.com/api/?name=" . urlencode($_SESSION['nama'] ?? 'User') . "&background=000000&color=ffffff";
if (isset($_SESSION['id_users'])) {
    $id_user = $_SESSION['id_users'];
    $q = mysqli_query($koneksi,"SELECT foto_profil FROM users WHERE id_users='$id_user'");
    if($q && mysqli_num_rows($q)>0){
        $d = mysqli_fetch_assoc($q);
        if(!empty($d['foto_profil']) && file_exists("uploads/profil/".$d['foto_profil'])){
            $foto_profil = "uploads/profil/".$d['foto_profil'];
        }
    }
}
?>

<script>
    (function() {
        const savedTheme = localStorage.getItem('srome_theme');
        const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        const themeToApply = savedTheme || (systemPrefersDark ? 'dark' : 'light');
        document.documentElement.setAttribute('data-bs-theme', themeToApply);
    })();
</script>

<style>
    /* CSS DASAR NAVBAR PILL */
    .nav-wrapper { position: fixed; top: 20px; left: 0; width: 100%; z-index: 9999; pointer-events: none; }
    .nav-pill { background-color: #ffffff; border-radius: 50px; padding: 8px 10px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); border: 1px solid #f0f0f0; pointer-events: auto; display: flex; align-items: center; transition: background 0.3s, border 0.3s; }
    .nav-pill-side { padding: 8px 20px; }
    .pill-link { color: #444; font-weight: 600; text-decoration: none; padding: 8px 20px; border-radius: 50px; transition: 0.3s; font-size: 0.9rem; }
    .pill-link:hover, .pill-link.active { background-color: #f4f4f4; color: #000; }
    .brand-icon { background: #111; color: #fff; border-radius: 50%; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; margin-right: 12px; }
    .theme-btn { width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; border-radius: 50%; background: #f8f9fa; border: 1px solid #eee; transition: 0.3s; cursor: pointer; color: #444; padding: 0; }
    .theme-btn:hover { background: #eaeaea; transform: rotate(15deg); }

    /* ========================================================
       CORE DARK MODE OVERRIDES (Memaksa semua elemen berubah)
       ======================================================== */
    [data-bs-theme="dark"] body { background-color: #0f0f0f !important; color: #f0f0f0 !important; }
    
    /* Navbar Dark */
    [data-bs-theme="dark"] .nav-pill { background-color: #1a1a1a; border-color: #2a2a2a; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
    [data-bs-theme="dark"] .pill-link { color: #aaa !important; }
    [data-bs-theme="dark"] .pill-link:hover, [data-bs-theme="dark"] .pill-link.active { background-color: #2a2a2a; color: #fff !important; }
    [data-bs-theme="dark"] .brand-icon { background: #fff; color: #000; }
    [data-bs-theme="dark"] .theme-btn { background: #2a2a2a; border-color: #3a3a3a; color: #fff; }

    /* Cards & Containers */
    [data-bs-theme="dark"] .card, 
    [data-bs-theme="dark"] .product-card, 
    [data-bs-theme="dark"] .checkout-card, 
    [data-bs-theme="dark"] .history-card, 
    [data-bs-theme="dark"] .payment-card, 
    [data-bs-theme="dark"] .search-card,
    [data-bs-theme="dark"] .paket-card:not(.paket-premium),
    [data-bs-theme="dark"] .detail-card { 
        background-color: #161616 !important; 
        border-color: #2a2a2a !important; 
        box-shadow: 0 10px 30px rgba(0,0,0,0.2) !important;
    }

    /* Memaksa elemen bg-light dan bg-white menjadi gelap */
    [data-bs-theme="dark"] .bg-light, 
    [data-bs-theme="dark"] .bg-white, 
    [data-bs-theme="dark"] .summary-section,
    [data-bs-theme="dark"] .modal-content { 
        background-color: #1e1e1e !important; 
        color: #f0f0f0 !important; 
    }

    /* Form & Inputs */
    [data-bs-theme="dark"] .form-control, 
    [data-bs-theme="dark"] .form-select,
    [data-bs-theme="dark"] .input-group-text { 
        background-color: #252525 !important; 
        border-color: #333 !important; 
        color: #fff !important; 
    }
    [data-bs-theme="dark"] .form-control:focus { border-color: #555 !important; }

    /* Tables */
    [data-bs-theme="dark"] .table { color: #f0f0f0 !important; border-color: #2a2a2a !important; }
    [data-bs-theme="dark"] .table-light, [data-bs-theme="dark"] thead { background-color: #222 !important; color: #fff !important; }

    /* Text Helpers */
    [data-bs-theme="dark"] .text-dark { color: #ffffff !important; }
    [data-bs-theme="dark"] .text-muted { color: #888 !important; }
    [data-bs-theme="dark"] .border, [data-bs-theme="dark"] .border-top, [data-bs-theme="dark"] .border-bottom { border-color: #2a2a2a !important; }

    /* Accordion & Breadcrumb */
    [data-bs-theme="dark"] .accordion-item { background: transparent; border-color: #2a2a2a; }
    [data-bs-theme="dark"] .accordion-button { background: #1a1a1a; color: #fff; }
    [data-bs-theme="dark"] .accordion-button:not(.collapsed) { background: #252525; color: #0dcaf0; }
    [data-bs-theme="dark"] .breadcrumb-item a { color: #888 !important; }
</style>

<div class="nav-wrapper">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="index.php" class="nav-pill nav-pill-side text-decoration-none text-dark fw-bold">
            <div class="brand-icon"><i class="bi bi-controller"></i></div>
            SROME <span class="text-muted ms-1 fw-normal d-none d-sm-inline">CONSOLE</span>
        </a>

        <div class="nav-pill d-none d-lg-flex gap-1">
            <a href="index.php" class="pill-link <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">Beranda</a>
            <a href="katalog.php" class="pill-link <?= basename($_SERVER['PHP_SELF']) == 'katalog.php' ? 'active' : '' ?>">Katalog</a>
            <a href="paket.php" class="pill-link <?= basename($_SERVER['PHP_SELF']) == 'paket.php' ? 'active' : '' ?>">Paket</a>
            <a href="syarat.php" class="pill-link <?= basename($_SERVER['PHP_SELF']) == 'syarat.php' ? 'active' : '' ?>">Syarat</a>
        </div>

        <div class="nav-pill nav-pill-side pe-2 d-flex align-items-center">
            <button class="theme-btn me-3 d-none d-lg-flex shadow-none btn-theme-toggle" type="button">
                <i class="bi bi-moon-stars-fill theme-icon"></i>
            </button>

            <?php if (isset($_SESSION['role'])): ?>
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-decoration-none text-dark fw-bold dropdown-toggle pe-2" data-bs-toggle="dropdown">
                        <img src="<?= $foto_profil ?>" alt="Avatar" class="rounded-circle me-2" width="32" height="32" style="object-fit: cover;">
                        <span class="d-none d-md-inline" style="font-size: 0.9rem;"><?= explode(' ', $_SESSION['nama'] ?? 'User')[0] ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-3 p-2" style="border-radius: 15px; min-width: 200px;">
                        <li><a class="dropdown-item rounded-3 py-2" href="profil.php"><i class="bi bi-person me-2"></i> Profil</a></li>
                        <?php if($_SESSION['role'] == 'user'): ?>
                            <li><a class="dropdown-item rounded-3 py-2" href="riwayat.php"><i class="bi bi-bag me-2"></i> Pesanan</a></li>
                        <?php else: ?>
                            <li><a class="dropdown-item rounded-3 py-2" href="admin_dashboard.php"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a></li>
                        <?php endif; ?>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item rounded-3 py-2 text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i> Logout</a></li>
                    </ul>
                </div>
            <?php else: ?>
                <a href="login.php" class="text-decoration-none text-dark fw-bold pe-2 d-flex align-items-center">
                    <i class="bi bi-person-circle fs-5 me-2"></i> <span class="d-none d-md-inline">Masuk</span>
                </a>
            <?php endif; ?>

            <button class="btn btn-sm d-lg-none border-0 shadow-none ms-2 ps-3 border-start rounded-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu">
                <i class="bi bi-list fs-4 text-dark"></i>
            </button>
        </div>
    </div>
</div>

<div class="offcanvas offcanvas-end" tabindex="-1" id="mobileMenu" style="width: 280px; border-radius: 20px 0 0 20px;">
    <div class="offcanvas-header border-bottom">
        <h5 class="offcanvas-title fw-bold">MENU</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <div class="d-flex justify-content-between align-items-center mb-4 bg-light p-3 rounded-4">
            <span class="small fw-bold">Mode Tampilan</span>
            <button class="theme-btn btn-theme-toggle shadow-none" type="button">
                <i class="bi bi-moon-stars-fill theme-icon"></i>
            </button>
        </div>
        <div class="nav flex-column gap-2">
            <a href="index.php" class="pill-link bg-light">Beranda</a>
            <a href="katalog.php" class="pill-link bg-light">Katalog</a>
            <a href="paket.php" class="pill-link bg-light">Paket Sewa</a>
            <a href="syarat.php" class="pill-link bg-light">Syarat & FAQ</a>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const toggleBtns = document.querySelectorAll('.btn-theme-toggle');
        const themeIcons = document.querySelectorAll('.theme-icon');
        const htmlTag = document.documentElement;

        function updateIcon(theme) {
            themeIcons.forEach(icon => {
                if(theme === 'dark') {
                    icon.classList.replace('bi-moon-stars-fill', 'bi-sun-fill');
                    icon.classList.add('text-warning');
                } else {
                    icon.classList.replace('bi-sun-fill', 'bi-moon-stars-fill');
                    icon.classList.remove('text-warning');
                }
            });
        }

        updateIcon(htmlTag.getAttribute('data-bs-theme'));

        toggleBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const newTheme = htmlTag.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
                htmlTag.setAttribute('data-bs-theme', newTheme);
                localStorage.setItem('srome_theme', newTheme);
                updateIcon(newTheme);
            });
        });
    });
</script><?php
if (session_status() == PHP_SESSION_NONE) { session_start(); }
include 'koneksi.php';

/* =========================
AMBIL FOTO PROFIL USER
========================= */
$foto_profil = "https://ui-avatars.com/api/?name=" . urlencode($_SESSION['nama'] ?? 'User') . "&background=000000&color=ffffff";
if (isset($_SESSION['id_users'])) {
    $id_user = $_SESSION['id_users'];
    $q = mysqli_query($koneksi,"SELECT foto_profil FROM users WHERE id_users='$id_user'");
    if($q && mysqli_num_rows($q)>0){
        $d = mysqli_fetch_assoc($q);
        if(!empty($d['foto_profil']) && file_exists("uploads/profil/".$d['foto_profil'])){
            $foto_profil = "uploads/profil/".$d['foto_profil'];
        }
    }
}
?>

<script>
    (function() {
        const savedTheme = localStorage.getItem('srome_theme');
        const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        const themeToApply = savedTheme || (systemPrefersDark ? 'dark' : 'light');
        document.documentElement.setAttribute('data-bs-theme', themeToApply);
    })();
</script>

<style>
    /* CSS FLOATING PILL NAVBAR */
    .nav-wrapper { position: fixed; top: 20px; left: 0; width: 100%; z-index: 9999; pointer-events: none; }
    .nav-pill { background-color: #ffffff; border-radius: 50px; padding: 8px 10px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); border: 1px solid #f0f0f0; pointer-events: auto; display: flex; align-items: center; transition: 0.3s; }
    .nav-pill-side { padding: 8px 20px; }
    .pill-link { color: #444; font-weight: 600; text-decoration: none; padding: 8px 20px; border-radius: 50px; transition: 0.3s ease; font-size: 0.9rem; }
    .pill-link:hover, .pill-link.active { background-color: #f4f4f4; color: #000; }
    .brand-icon { background: #111; color: #fff; border-radius: 50%; width: 28px; height: 28px; display: flex; align-items: center; justify-content: center; margin-right: 12px; font-size: 0.9rem; transition: 0.3s; }
    
    .dropdown-menu-premium { border: 1px solid #f0f0f0; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); padding: 12px; min-width: 220px; margin-top: 15px !important; }
    .dropdown-item-premium { padding: 10px 16px; border-radius: 12px; font-weight: 500; color: #444; transition: 0.2s; margin-bottom: 4px; }
    .dropdown-item-premium:hover { background-color: #f8f9fa; color: #000; }
    .dropdown-toggle::after { display: none !important; } 
    
    .theme-btn { width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; border-radius: 50%; background: #f8f9fa; border: 1px solid #eee; transition: 0.3s; cursor: pointer; color: #444; padding: 0; }
    .theme-btn:hover { background: #eaeaea; transform: rotate(15deg); }

    /* ========================================================
       SUPER DARK MODE OVERRIDES (Membobol CSS Hardcode)
       ======================================================== */
    [data-bs-theme="dark"] body { background-color: #0f0f0f !important; color: #f0f0f0 !important; }
    
    /* 1. PERBAIKAN BACKGROUND BERANDA (HERO & INLINE STYLE) */
    [data-bs-theme="dark"] .hero-section,
    [data-bs-theme="dark"] section[style*="#fff"],
    [data-bs-theme="dark"] section[style*="#f8f9fa"],
    [data-bs-theme="dark"] section[style*="background: #fff"],
    [data-bs-theme="dark"] section[style*="background-color: #fff"] {
        background-color: #0f0f0f !important;
    }

    /* 2. NAVBAR DARK */
    [data-bs-theme="dark"] .nav-pill { background-color: #1a1a1a !important; border-color: #2a2a2a !important; box-shadow: 0 10px 30px rgba(0,0,0,0.5) !important; }
    [data-bs-theme="dark"] .pill-link { color: #aaa !important; }
    [data-bs-theme="dark"] .pill-link:hover, [data-bs-theme="dark"] .pill-link.active { background-color: #2a2a2a !important; color: #fff !important; }
    [data-bs-theme="dark"] .brand-icon { background: #fff !important; color: #000 !important; }
    [data-bs-theme="dark"] .theme-btn { background: #2a2a2a !important; border-color: #3a3a3a !important; color: #fff !important; }
    
    /* 3. PERBAIKAN TOMBOL (BUTTONS) */
    [data-bs-theme="dark"] .btn-black { background-color: #ffffff !important; color: #000000 !important; border-color: #ffffff !important; }
    [data-bs-theme="dark"] .btn-black:hover { background-color: #cccccc !important; }
    [data-bs-theme="dark"] .btn-outline-black { border-color: #ffffff !important; color: #ffffff !important; }
    [data-bs-theme="dark"] .btn-outline-black:hover { background-color: #ffffff !important; color: #000000 !important; }

    /* 4. WARNA KARTU & KOTAK */
    [data-bs-theme="dark"] .product-card, [data-bs-theme="dark"] .checkout-card, 
    [data-bs-theme="dark"] .paket-card:not(.paket-premium), [data-bs-theme="dark"] .detail-card, 
    [data-bs-theme="dark"] .history-card, [data-bs-theme="dark"] .payment-card, 
    [data-bs-theme="dark"] .search-card, [data-bs-theme="dark"] .card, [data-bs-theme="dark"] .step-card { 
        background-color: #161616 !important; border-color: #2a2a2a !important; box-shadow: 0 10px 30px rgba(0,0,0,0.2) !important;
    }
    
    /* 5. BACKGROUND UTILITIES (Bg-Light / Bg-White) */
    [data-bs-theme="dark"] .bg-light, [data-bs-theme="dark"] .bg-white,
    [data-bs-theme="dark"] .summary-section, [data-bs-theme="dark"] .modal-content,
    [data-bs-theme="dark"] .form-control, [data-bs-theme="dark"] .form-select, [data-bs-theme="dark"] .input-group-text,
    [data-bs-theme="dark"] .spec-item, [data-bs-theme="dark"] .category-card { 
        background-color: #222 !important; border-color: #333 !important; color: #fff !important; 
    }
    [data-bs-theme="dark"] .form-control:focus { border-color: #555 !important; }
    
    /* 6. TEXT & TABLES */
    [data-bs-theme="dark"] .text-dark { color: #ffffff !important; }
    [data-bs-theme="dark"] .text-muted { color: #aaaaaa !important; }
    [data-bs-theme="dark"] .border, [data-bs-theme="dark"] .border-top, [data-bs-theme="dark"] .border-bottom, [data-bs-theme="dark"] .border-end { border-color: #2a2a2a !important; }
    
    [data-bs-theme="dark"] .dropdown-menu-premium { background-color: #1e1e1e !important; border-color: #333 !important; }
    [data-bs-theme="dark"] .offcanvas { background-color: #121212 !important; border-color: #2a2a2a !important; color: #fff !important; }
</style>

<div class="nav-wrapper">
    <div class="container d-flex justify-content-between align-items-center">

        <a href="index.php" class="nav-pill nav-pill-side text-decoration-none text-dark fw-bold">
            <div class="brand-icon"><i class="bi bi-controller"></i></div>
            SROME <span class="text-muted ms-1 fw-normal d-none d-sm-inline">CONSOLE</span>
        </a>

        <div class="nav-pill d-none d-lg-flex gap-1">
            <a href="index.php" class="pill-link <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">Beranda</a>
            <a href="katalog.php" class="pill-link <?= basename($_SERVER['PHP_SELF']) == 'katalog.php' ? 'active' : '' ?>">Katalog</a>
            <a href="paket.php" class="pill-link <?= basename($_SERVER['PHP_SELF']) == 'paket.php' ? 'active' : '' ?>">Paket</a>
            <a href="syarat.php" class="pill-link <?= basename($_SERVER['PHP_SELF']) == 'syarat.php' ? 'active' : '' ?>">Syarat</a>
        </div>

        <div class="nav-pill nav-pill-side pe-2 d-flex align-items-center">
            
            <button class="theme-btn me-3 d-none d-lg-flex shadow-none btn-theme-toggle" type="button">
                <i class="bi bi-moon-stars-fill theme-icon"></i>
            </button>

            <?php if (isset($_SESSION['role'])): ?>
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-decoration-none text-dark fw-bold dropdown-toggle pe-2" data-bs-toggle="dropdown">
                        <img src="<?= $foto_profil ?>" alt="Avatar" class="rounded-circle me-2" width="32" height="32" style="object-fit: cover;">
                        <span class="d-none d-md-inline" style="font-size: 0.9rem;"><?= explode(' ', $_SESSION['nama'] ?? 'User')[0] ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-premium shadow-lg">
                        <li class="px-3 py-2 mb-2">
                            <small class="text-muted d-block" style="font-size: 0.75rem;">Login sebagai</small>
                            <span class="fw-bold text-dark"><?= $_SESSION['nama'] ?></span>
                        </li>
                        <li><hr class="dropdown-divider opacity-10"></li>
                        <li><a class="dropdown-item dropdown-item-premium" href="profil.php"><i class="bi bi-person-circle text-primary me-2"></i> Profil Saya</a></li>
                        <?php if($_SESSION['role'] == 'user'): ?>
                            <li><a class="dropdown-item dropdown-item-premium" href="riwayat.php"><i class="bi bi-bag-check text-success me-2"></i> Pesanan Saya</a></li>
                        <?php else: ?>
                            <li><a class="dropdown-item dropdown-item-premium" href="admin_dashboard.php"><i class="bi bi-speedometer2 text-success me-2"></i> Dashboard</a></li>
                        <?php endif; ?>
                        <li><hr class="dropdown-divider opacity-10"></li>
                        <li><a class="dropdown-item dropdown-item-premium text-danger" href="logout.php" onclick="return confirm('Yakin ingin keluar?')"><i class="bi bi-box-arrow-right me-2"></i> Logout</a></li>
                    </ul>
                </div>
            <?php else: ?>
                <a href="login.php" class="text-decoration-none text-dark fw-bold pe-2 d-flex align-items-center">
                    <i class="bi bi-person-circle fs-5 me-2"></i> <span class="d-none d-md-inline">Masuk</span>
                </a>
            <?php endif; ?>

            <button class="btn btn-sm d-lg-none border-0 shadow-none ms-2 ps-3 border-start border-secondary border-opacity-25 rounded-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu">
                <i class="bi bi-list fs-5 text-dark"></i>
            </button>
        </div>
    </div>
</div>

<div class="offcanvas offcanvas-end shadow-lg" tabindex="-1" id="mobileMenu" style="border-radius: 20px 0 0 20px; width: 300px;">
    <div class="offcanvas-header border-bottom border-secondary border-opacity-10 p-4">
        <h5 class="offcanvas-title fw-bold text-dark"><i class="bi bi-controller me-2"></i> SROME</h5>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body p-4 d-flex flex-column">
        <div class="d-flex justify-content-between align-items-center mb-4 bg-light p-3 rounded-4">
            <span class="fw-bold text-dark small">Tampilan Layar</span>
            <button class="theme-btn btn-theme-toggle shadow-none" type="button">
                <i class="bi bi-moon-stars-fill theme-icon"></i>
            </button>
        </div>

        <div class="d-flex flex-column gap-2 mb-auto">
            <small class="text-muted fw-bold mb-2">MENU NAVIGASI</small>
            <a href="index.php" class="pill-link text-dark bg-light"><i class="bi bi-house me-3"></i> Beranda</a>
            <a href="katalog.php" class="pill-link text-dark bg-light"><i class="bi bi-grid me-3"></i> Katalog</a>
            <a href="paket.php" class="pill-link text-dark bg-light"><i class="bi bi-box me-3"></i> Paket Sewa</a>
            <a href="syarat.php" class="pill-link text-dark bg-light"><i class="bi bi-shield-check me-3"></i> Syarat & Aturan</a>
        </div>
        
        <?php if (!isset($_SESSION['role'])): ?>
            <div class="mt-4 pt-4 border-top border-secondary border-opacity-10">
                <a href="login.php" class="btn btn-dark w-100 rounded-pill py-3 fw-bold text-center">Masuk / Daftar Akun</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- LOGIKA JAVASCRIPT UNTUK TOGGLE DARK MODE (VERSI ANTI GAGAL) -->
<script>
    // 1. Teknik Event Delegation: Menangkap klik kapan pun tombol ditekan
    document.addEventListener('click', function(e) {
        // Cari apakah elemen yang diklik adalah tombol dengan class 'btn-theme-toggle'
        const themeBtn = e.target.closest('.btn-theme-toggle');
        
        // Jika yang diklik BUKAN tombol tema, abaikan dan hentikan proses
        if (!themeBtn) return; 

        e.preventDefault(); // Mencegah reload halaman
        
        const htmlTag = document.documentElement;
        const activeTheme = htmlTag.getAttribute('data-bs-theme') || 'light';
        const newTheme = activeTheme === 'dark' ? 'light' : 'dark';
        
        // Simpan tema baru ke HTML dan LocalStorage (Memori Browser)
        htmlTag.setAttribute('data-bs-theme', newTheme);
        localStorage.setItem('srome_theme', newTheme);
        
        // Ubah semua ikon Matahari & Bulan di layar
        document.querySelectorAll('.theme-icon').forEach(icon => {
            if (newTheme === 'dark') {
                icon.classList.remove('bi-moon-stars-fill');
                icon.classList.add('bi-sun-fill', 'text-warning'); // Ubah ke Matahari
            } else {
                icon.classList.remove('bi-sun-fill', 'text-warning');
                icon.classList.add('bi-moon-stars-fill'); // Ubah ke Bulan
            }
        });
    });

    // 2. Sinkronisasi Ikon saat halaman pertama kali dibuka
    window.addEventListener('DOMContentLoaded', () => {
        const currentTheme = document.documentElement.getAttribute('data-bs-theme') || 'light';
        document.querySelectorAll('.theme-icon').forEach(icon => {
            if (currentTheme === 'dark') {
                icon.classList.remove('bi-moon-stars-fill');
                icon.classList.add('bi-sun-fill', 'text-warning');
            } else {
                icon.classList.remove('bi-sun-fill', 'text-warning');
                icon.classList.add('bi-moon-stars-fill');
            }
        });
    });
</script>