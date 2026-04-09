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
    
    /* TOMBOL THEME */
    .theme-btn { width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; border-radius: 50%; background: #f8f9fa; border: 1px solid #eee; transition: 0.3s; cursor: pointer; color: #444; padding: 0; }
    .theme-btn:hover { background: #eaeaea; transform: rotate(15deg); }

    /* ========================================================
       SUPER DARK MODE OVERRIDES
       ======================================================== */
    [data-bs-theme="dark"] body { background-color: #0f0f0f !important; color: #f0f0f0 !important; }
    
    [data-bs-theme="dark"] .hero-section,
    [data-bs-theme="dark"] section[style*="#fff"],
    [data-bs-theme="dark"] section[style*="#f8f9fa"],
    [data-bs-theme="dark"] section[style*="background: #fff"],
    [data-bs-theme="dark"] section[style*="background-color: #fff"] {
        background-color: #0f0f0f !important;
    }

    [data-bs-theme="dark"] .nav-pill { background-color: #1a1a1a !important; border-color: #2a2a2a !important; box-shadow: 0 10px 30px rgba(0,0,0,0.5) !important; }
    [data-bs-theme="dark"] .pill-link { color: #aaa !important; }
    [data-bs-theme="dark"] .pill-link:hover, [data-bs-theme="dark"] .pill-link.active { background-color: #2a2a2a !important; color: #fff !important; }
    [data-bs-theme="dark"] .brand-icon { background: #fff !important; color: #000 !important; }
    [data-bs-theme="dark"] .theme-btn { background: #2a2a2a !important; border-color: #3a3a3a !important; color: #fff !important; }
    
    [data-bs-theme="dark"] .btn-black { background-color: #ffffff !important; color: #000000 !important; border-color: #ffffff !important; }
    [data-bs-theme="dark"] .btn-black:hover { background-color: #cccccc !important; }
    [data-bs-theme="dark"] .btn-outline-black { border-color: #ffffff !important; color: #ffffff !important; }
    [data-bs-theme="dark"] .btn-outline-black:hover { background-color: #ffffff !important; color: #000000 !important; }

    [data-bs-theme="dark"] .product-card, [data-bs-theme="dark"] .checkout-card, 
    [data-bs-theme="dark"] .paket-card:not(.paket-premium), [data-bs-theme="dark"] .detail-card, 
    [data-bs-theme="dark"] .history-card, [data-bs-theme="dark"] .payment-card, 
    [data-bs-theme="dark"] .search-card, [data-bs-theme="dark"] .card, [data-bs-theme="dark"] .step-card { 
        background-color: #161616 !important; border-color: #2a2a2a !important; box-shadow: 0 10px 30px rgba(0,0,0,0.2) !important;
    }
    
    [data-bs-theme="dark"] .bg-light, [data-bs-theme="dark"] .bg-white,
    [data-bs-theme="dark"] .summary-section, [data-bs-theme="dark"] .modal-content,
    [data-bs-theme="dark"] .form-control, [data-bs-theme="dark"] .form-select, [data-bs-theme="dark"] .input-group-text,
    [data-bs-theme="dark"] .spec-item, [data-bs-theme="dark"] .category-card { 
        background-color: #222 !important; border-color: #333 !important; color: #fff !important; 
    }
    [data-bs-theme="dark"] .form-control:focus { border-color: #555 !important; }
    
    [data-bs-theme="dark"] .text-dark { color: #ffffff !important; }
    [data-bs-theme="dark"] .text-muted { color: #aaaaaa !important; }
    [data-bs-theme="dark"] .border, [data-bs-theme="dark"] .border-top, [data-bs-theme="dark"] .border-bottom, [data-bs-theme="dark"] .border-end { border-color: #2a2a2a !important; }
    
    [data-bs-theme="dark"] .dropdown-menu { background-color: #1e1e1e !important; border-color: #333 !important; }
    [data-bs-theme="dark"] .dropdown-item { color: #ccc !important; }
    [data-bs-theme="dark"] .dropdown-item:hover { background-color: #333 !important; color: #fff !important; }
    [data-bs-theme="dark"] .offcanvas { background-color: #121212 !important; border-color: #2a2a2a !important; color: #fff !important; }
</style>

<div class="nav-wrapper">
    <div class="container d-flex justify-content-between align-items-center">

        <a href="index.php" class="nav-pill nav-pill-side text-decoration-none text-dark fw-bold">
            <div class="brand-icon">
                <img src="assets/img/logo_PeEsanKotakBg1.png" alt="Logo PeEsan" style="width: 30px; height: 30px; object-fit: contain;">
            </div>
            PeEsan 
        </a>

        <div class="nav-pill d-none d-lg-flex gap-1">
            <a href="index.php" class="pill-link <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">Beranda</a>
            <a href="katalog.php" class="pill-link <?= basename($_SERVER['PHP_SELF']) == 'katalog.php' ? 'active' : '' ?>">Katalog</a>
            <a href="paket.php" class="pill-link <?= basename($_SERVER['PHP_SELF']) == 'paket.php' ? 'active' : '' ?>">Paket</a>
            <a href="syarat.php" class="pill-link <?= basename($_SERVER['PHP_SELF']) == 'syarat.php' ? 'active' : '' ?>">Syarat</a>
        </div>

        <div class="nav-pill nav-pill-side pe-2 d-flex align-items-center">
            
            <button class="theme-btn me-3 d-none d-lg-flex shadow-none" type="button" onclick="toggleSromeTheme()">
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
            <button class="theme-btn shadow-none" type="button" onclick="toggleSromeTheme()">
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
    // 1. Fungsi Utama Mengganti Tema
    function toggleSromeTheme() {
        const htmlTag = document.documentElement;
        const currentTheme = htmlTag.getAttribute('data-bs-theme') || 'light';
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';

        // Terapkan ke HTML dan Simpan di Memori Browser
        htmlTag.setAttribute('data-bs-theme', newTheme);
        localStorage.setItem('srome_theme', newTheme);

        // Ubah Ikon
        updateSromeIcons(newTheme);
        
        // Cek di Console (Tekan F12 di browser)
        console.log("SUKSES: Tema diubah menjadi " + newTheme);
    }

    // 2. Fungsi Mengganti Ikon Matahari / Bulan
    function updateSromeIcons(theme) {
        const icons = document.querySelectorAll('.theme-icon');
        icons.forEach(icon => {
            // Hapus semua class ikon sebelumnya
            icon.className = 'theme-icon bi'; 
            
            if (theme === 'dark') {
                icon.classList.add('bi-sun-fill', 'text-warning');
            } else {
                icon.classList.add('bi-moon-stars-fill');
            }
        });
    }

    // 3. Menyesuaikan Ikon saat Halaman Pertama Dimuat
    window.onload = function() {
        const savedTheme = document.documentElement.getAttribute('data-bs-theme') || 'light';
        updateSromeIcons(savedTheme);
    };
</script>