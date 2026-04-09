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

<!-- Script pencegah flash putih (Harus di atas) -->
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
    .nav-wrapper { 
        position: fixed; 
        top: 20px; 
        left: 0; 
        width: 100%; 
        z-index: 1050; 
        pointer-events: none; 
    }
    
    .nav-pill { 
        background-color: #ffffff; 
        border-radius: 50px; 
        padding: 8px 10px; 
        box-shadow: 0 4px 20px rgba(0,0,0,0.08); 
        border: 1px solid #f0f0f0; 
        display: flex; 
        align-items: center; 
        transition: all 0.3s ease;
        pointer-events: auto; 
    }

    .btn-mobile-toggle {
        border: none !important;
        background: transparent !important;
        padding-left: 15px !important;
        margin-left: 10px !important;
        border-left: 1px solid #eee !important;
        pointer-events: auto !important;
    }

    .pill-link { color: #444; font-weight: 600; text-decoration: none; padding: 8px 20px; border-radius: 50px; transition: 0.3s; font-size: 0.9rem; }
    .pill-link:hover, .pill-link.active { background-color: #f4f4f4; color: #000; }
    
    .brand-icon { background: #111; color: #fff; border-radius: 50%; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; margin-right: 12px; transition: 0.3s; }
    
    .theme-btn { width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; border-radius: 50%; background: #f8f9fa; border: 1px solid #eee; transition: 0.3s; cursor: pointer; color: #444; padding: 0; pointer-events: auto; }

    /* DARK MODE OVERRIDES */
    [data-bs-theme="dark"] .nav-pill { background-color: #1a1a1a !important; border-color: #2a2a2a !important; box-shadow: 0 4px 25px rgba(0,0,0,0.4); }
    [data-bs-theme="dark"] .pill-link { color: #aaa !important; }
    [data-bs-theme="dark"] .pill-link:hover, [data-bs-theme="dark"] .pill-link.active { background-color: #2a2a2a !important; color: #fff !important; }
    [data-bs-theme="dark"] .brand-icon { background: #fff !important; }
    [data-bs-theme="dark"] .theme-btn { background: #2a2a2a !important; border-color: #3a3a3a !important; color: #fff !important; }
    [data-bs-theme="dark"] .btn-mobile-toggle i { color: #fff !important; }
    [data-bs-theme="dark"] .btn-mobile-toggle { border-left-color: #333 !important; }
    [data-bs-theme="dark"] .offcanvas { background-color: #121212 !important; border-color: #2a2a2a !important; color: #fff !important; }
    [data-bs-theme="dark"] .text-dark { color: #fff !important; }
    [data-bs-theme="dark"] .dropdown-menu { background-color: #1a1a1a; border: 1px solid #333; }
    [data-bs-theme="dark"] .dropdown-item { color: #ccc; }
    [data-bs-theme="dark"] .dropdown-item:hover { background-color: #2a2a2a; color: #fff; }
</style>

<div class="nav-wrapper">
    <div class="container d-flex justify-content-between align-items-center">

        <!-- Logo Section -->
        <a href="index.php" class="nav-pill px-3 text-decoration-none text-dark fw-bold">
            <div class="brand-icon">
                <img src="assets/img/logo_PeEsanKotakBg1.png" alt="Logo" style="width: 25px; height: 25px; object-fit: contain;">
            </div>
            <span class="text-dark">PeEsan</span>
        </a>

        <!-- Desktop Menu -->
        <div class="nav-pill d-none d-lg-flex gap-1">
            <a href="index.php" class="pill-link <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">Beranda</a>
            <a href="katalog.php" class="pill-link <?= basename($_SERVER['PHP_SELF']) == 'katalog.php' ? 'active' : '' ?>">Katalog</a>
            <a href="syarat.php" class="pill-link <?= basename($_SERVER['PHP_SELF']) == 'syarat.php' ? 'active' : '' ?>">Syarat</a>
        </div>

        <!-- Right Side Icons -->
        <div class="nav-pill pe-2 d-flex align-items-center">
            <button class="theme-btn me-3 d-none d-lg-flex shadow-none" type="button" onclick="toggleSromeTheme()">
                <i class="bi bi-moon-stars-fill theme-icon"></i>
            </button>

            <?php if (isset($_SESSION['role'])): ?>
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-decoration-none text-dark fw-bold dropdown-toggle pe-2" data-bs-toggle="dropdown">
                        <img src="<?= $foto_profil ?>" alt="Avatar" class="rounded-circle me-2" width="32" height="32" style="object-fit: cover;">
                        <span class="d-none d-md-inline text-dark" style="font-size: 0.9rem;"><?= explode(' ', $_SESSION['nama'] ?? 'User')[0] ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-3 p-2 rounded-4">
                        <li><a class="dropdown-item rounded-3 py-2" href="profil.php">Profil</a></li>
                        <li><a class="dropdown-item rounded-3 py-2" href="<?= $_SESSION['role'] == 'user' ? 'riwayat.php' : 'admin_dashboard.php' ?>">Riwayat</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item rounded-3 py-2 text-danger" href="logout.php">Logout</a></li>
                    </ul>
                </div>
            <?php else: ?>
                <a href="login.php" class="text-decoration-none text-dark fw-bold pe-2"><i class="bi bi-person-circle fs-5"></i></a>
            <?php endif; ?>

            <button class="btn btn-sm d-lg-none shadow-none btn-mobile-toggle" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu">
                <i class="bi bi-list fs-4 text-dark"></i>
            </button>
        </div>
    </div>
</div>

<!-- Mobile Menu Offcanvas -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="mobileMenu" style="width: 280px; border-radius: 20px 0 0 20px; z-index: 1060;">
    <div class="offcanvas-header border-bottom">
        <h5 class="offcanvas-title fw-bold">MENU</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <div class="d-flex justify-content-between align-items-center mb-4 bg-body-tertiary p-3 rounded-4">
            <span class="small fw-bold">Mode Tampilan</span>
            <button class="theme-btn shadow-none" type="button" onclick="toggleSromeTheme()">
                <i class="bi bi-moon-stars-fill theme-icon"></i>
            </button>
        </div>
        <div class="nav flex-column gap-2">
            <a href="index.php" class="pill-link border">Beranda</a>
            <a href="katalog.php" class="pill-link border">Katalog</a>
            <a href="syarat.php" class="pill-link border">Syarat & FAQ</a>
        </div>
    </div>
</div>

<script>
    function toggleSromeTheme() {
        const htmlTag = document.documentElement;
        const currentTheme = htmlTag.getAttribute('data-bs-theme') || 'light';
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
        
        htmlTag.setAttribute('data-bs-theme', newTheme);
        localStorage.setItem('srome_theme', newTheme);
        updateSromeIcons(newTheme);
    }

    function updateSromeIcons(theme) {
        const icons = document.querySelectorAll('.theme-icon');
        icons.forEach(icon => {
            if (theme === 'dark') {
                icon.className = 'theme-icon bi bi-sun-fill text-warning';
            } else {
                icon.className = 'theme-icon bi bi-moon-stars-fill';
            }
        });
    }

    // Jalankan saat halaman siap
    document.addEventListener('DOMContentLoaded', () => {
        const currentTheme = document.documentElement.getAttribute('data-bs-theme') || 'light';
        updateSromeIcons(currentTheme);
    });
</script>