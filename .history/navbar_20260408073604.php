<?php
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
    
    /* TOMBOL TEMA (MATAHARI/BULAN) */
    .theme-btn { width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; border-radius: 50%; background: #f8f9fa; border: 1px solid #eee; transition: 0.3s; cursor: pointer; color: #444; padding: 0; }
    .theme-btn:hover { background: #eaeaea; transform: rotate(15deg); }

    /* ========================================================
       SISTEM DARK MODE (OTOMATIS)
       ======================================================== */
    [data-bs-theme="dark"] body { background-color: #121212 !important; color: #f0f0f0; }
    [data-bs-theme="dark"] .nav-pill { background-color: #1e1e1e; border-color: #2a2a2a; box-shadow: 0 4px 20px rgba(0,0,0,0.5); }
    [data-bs-theme="dark"] .pill-link, [data-bs-theme="dark"] .text-dark { color: #eaeaea !important; }
    [data-bs-theme="dark"] .pill-link:hover { background-color: #2a2a2a; color: #fff !important; }
    [data-bs-theme="dark"] .brand-icon { background: #fff; color: #000; }
    [data-bs-theme="dark"] .theme-btn { background: #2a2a2a; border-color: #333; color: #fff; }
    
    /* Warna Kartu di Dark Mode */
    [data-bs-theme="dark"] .product-card, [data-bs-theme="dark"] .checkout-card, 
    [data-bs-theme="dark"] .paket-card:not(.paket-premium), [data-bs-theme="dark"] .detail-card, 
    [data-bs-theme="dark"] .history-card, [data-bs-theme="dark"] .payment-card, 
    [data-bs-theme="dark"] .search-card, [data-bs-theme="dark"] .card { 
        background-color: #181818 !important; border-color: #2a2a2a !important; 
    }
    
    [data-bs-theme="dark"] .bg-light, [data-bs-theme="dark"] .bg-white,
    [data-bs-theme="dark"] .form-control, [data-bs-theme="dark"] .form-select,
    [data-bs-theme="dark"] .spec-item, [data-bs-theme="dark"] .category-card { 
        background-color: #222 !important; border-color: #333 !important; color: #fff !important; 
    }
    
    [data-bs-theme="dark"] .dropdown-menu-premium { background-color: #1e1e1e; border-color: #333; }
    [data-bs-theme="dark"] .offcanvas { background-color: #121212; border-color: #2a2a2a; color: #fff; }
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

            <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'user'): ?>
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-decoration-none text-dark fw-bold dropdown-toggle pe-2" data-bs-toggle="dropdown">
                        <img src="<?= $foto_profil ?>" alt="Avatar" class="rounded-circle me-2" width="32" height="32" style="object-fit: cover;">
                        <span class="d-none d-md-inline" style="font-size: 0.9rem;"><?= explode(' ', $_SESSION['nama'])[0] ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-premium shadow-lg">
                        <li class="px-3 py-2 mb-2">
                            <small class="text-muted d-block" style="font-size: 0.75rem;">Login sebagai</small>
                            <span class="fw-bold text-dark"><?= $_SESSION['nama'] ?></span>
                        </li>
                        <li><hr class="dropdown-divider opacity-10"></li>
                        <li><a class="dropdown-item dropdown-item-premium" href="profil.php"><i class="bi bi-person-circle text-primary me-2"></i> Profil Saya</a></li>
                        <li><a class="dropdown-item dropdown-item-premium" href="riwayat.php"><i class="bi bi-bag-check text-success me-2"></i> Pesanan Saya</a></li>
                        <li><hr class="dropdown-divider opacity-10"></li>
                        <li><a class="dropdown-item dropdown-item-premium text-danger" href="logout.php" onclick="return confirm('Yakin ingin keluar?')"><i class="bi bi-box-arrow-right me-2"></i> Logout</a></li>
                    </ul>
                </div>

            <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                <a class="text-decoration-none text-dark fw-bold pe-2 d-flex align-items-center" href="admin_dashboard.php">
                    <i class="bi bi-speedometer2 me-2"></i> <span class="d-none d-md-inline">Dashboard</span>
                </a>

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

        // Jalankan update icon pertama kali
        updateIcon(htmlTag.getAttribute('data-bs-theme'));

        toggleBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const activeTheme = htmlTag.getAttribute('data-bs-theme');
                const newTheme = activeTheme === 'dark' ? 'light' : 'dark';
                
                htmlTag.setAttribute('data-bs-theme', newTheme);
                localStorage.setItem('srome_theme', newTheme);
                updateIcon(newTheme);
            });
        });

        // Deteksi Perubahan Sistem (Otomatis)
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', e => {
            if (!localStorage.getItem('srome_theme')) {
                const newTheme = e.matches ? 'dark' : 'light';
                htmlTag.setAttribute('data-bs-theme', newTheme);
                updateIcon(newTheme);
            }
        });
    });
</script>