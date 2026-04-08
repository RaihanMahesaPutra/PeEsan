<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); }

// Logika untuk mengambil foto profil terbaru
$foto_profil = "https://ui-avatars.com/api/?name=" . urlencode($_SESSION['nama'] ?? 'User') . "&background=000000&color=ffffff";
if (isset($_SESSION['id_users'])) {
    $id_us = $_SESSION['id_users'];
    $cek_foto = mysqli_query($koneksi, "SELECT foto_profil FROM users WHERE id_users = '$id_us'");
    if ($cek_foto && mysqli_num_rows($cek_foto) > 0) {
        $dt_foto = mysqli_fetch_assoc($cek_foto);
        if (!empty($dt_foto['foto_profil']) && file_exists("uploads/profil/" . $dt_foto['foto_profil'])) {
            $foto_profil = "uploads/profil/" . $dt_foto['foto_profil'];
        }
    }
}
?>

<!-- SCRIPT ANTI KEDIP (FOUC): Berjalan cepat sebelum halaman dimuat -->
<script>
    (function() {
        const savedTheme = localStorage.getItem('srome_theme');
        const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        const themeToApply = savedTheme || (systemPrefersDark ? 'dark' : 'light');
        document.documentElement.setAttribute('data-bs-theme', themeToApply);
    })();
</script>

<style>
    /* CSS UNTUK FLOATING PILL NAVBAR */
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
    
    .theme-btn { width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; border-radius: 50%; background: #f8f9fa; border: 1px solid #eee; transition: 0.3s; cursor: pointer; color: #444; }
    .theme-btn:hover { background: #eaeaea; }

    /* ========================================================
       DARK MODE CSS (Otomatis Aktif jika tema Gelap terpilih) 
       ======================================================== */
    [data-bs-theme="dark"] body { background-color: #121212 !important; color: #f0f0f0; }
    [data-bs-theme="dark"] .nav-pill { background-color: #1e1e1e; border-color: #2a2a2a; box-shadow: 0 4px 20px rgba(0,0,0,0.5); }
    [data-bs-theme="dark"] .pill-link, [data-bs-theme="dark"] .text-dark { color: #eaeaea !important; }
    [data-bs-theme="dark"] .pill-link:hover { background-color: #2a2a2a; color: #fff !important; }
    [data-bs-theme="dark"] .brand-icon { background: #fff; color: #000; }
    
    /* Tombol & Komponen di Dark Mode */
    [data-bs-theme="dark"] .theme-btn { background: #2a2a2a; border-color: #333; color: #fff; }
    [data-bs-theme="dark"] .theme-btn:hover { background: #333; }
    [data-bs-theme="dark"] .btn-black { background-color: #f0f0f0; color: #000; border-color: #f0f0f0; }
    [data-bs-theme="dark"] .btn-black:hover { background-color: #ccc; }
    [data-bs-theme="dark"] .btn-outline-black { border-color: #fff; color: #fff; }
    [data-bs-theme="dark"] .btn-outline-black:hover { background-color: #fff; color: #000; }
    
    /* Card Premium Dark */
    [data-bs-theme="dark"] .product-card, [data-bs-theme="dark"] .checkout-card, 
    [data-bs-theme="dark"] .paket-card:not(.paket-premium), [data-bs-theme="dark"] .detail-card, 
    [data-bs-theme="dark"] .history-card, [data-bs-theme="dark"] .payment-card, [data-bs-theme="dark"] .search-card { 
        background-color: #181818 !important; border-color: #2a2a2a !important; 
    }
    
    /* Background Input & Box di Dark Mode */
    [data-bs-theme="dark"] .card-img-container, [data-bs-theme="dark"] .bg-light, [data-bs-theme="dark"] .bg-white,
    [data-bs-theme="dark"] .form-control, [data-bs-theme="dark"] .form-select, [data-bs-theme="dark"] .form-control-plaintext,
    [data-bs-theme="dark"] .spec-item, [data-bs-theme="dark"] .bank-card, [data-bs-theme="dark"] .img-box,
    [data-bs-theme="dark"] .empty-state, [data-bs-theme="dark"] .category-card { 
        background-color: #222 !important; border-color: #333 !important; color: #fff !important; 
    }
    
    [data-bs-theme="dark"] .text-muted { color: #a0a0a0 !important; }
    
    /* Mobile Menu & Dropdown Dark Mode */
    [data-bs-theme="dark"] .offcanvas { background-color: #121212; border-color: #2a2a2a; color: #fff; }
    [data-bs-theme="dark"] .offcanvas .btn-close { filter: invert(1) grayscale(100%) brightness(200%); }
    [data-bs-theme="dark"] .dropdown-menu-premium { background-color: #1e1e1e; border-color: #333; }
    [data-bs-theme="dark"] .dropdown-item-premium { color: #ccc; }
    [data-bs-theme="dark"] .dropdown-item-premium:hover { background-color: #333; color: #fff; }
    [data-bs-theme="dark"] .border, [data-bs-theme="dark"] .border-top, [data-bs-theme="dark"] .border-bottom { border-color: #2a2a2a !important; }
</style>

<div class="nav-wrapper">
    <div class="container d-flex justify-content-between align-items-center">

        <!-- Kapsul 1: Logo -->
        <a href="index.php" class="nav-pill nav-pill-side text-decoration-none text-dark fw-bold">
            <div class="brand-icon"><i class="bi bi-controller"></i></div>
            SROME <span class="text-muted ms-1 fw-normal d-none d-sm-inline">CONSOLE</span>
        </a>

        <!-- Kapsul 2: Menu Utama (Sembunyi di Mobile) -->
        <div class="nav-pill d-none d-lg-flex gap-1">
            <a href="index.php" class="pill-link">Beranda</a>
            <a href="katalog.php" class="pill-link">Katalog</a>
            <a href="paket.php" class="pill-link">Paket</a>
            <a href="syarat.php" class="pill-link">Syarat & Aturan</a>
        </div>

        <!-- Kapsul 3: Aksi Kanan -->
        <div class="nav-pill nav-pill-side pe-2 d-flex align-items-center">
            
            <!-- Tombol Dark Mode (Desktop) -->
            <button class="theme-btn me-3 d-none d-lg-flex shadow-none btn-theme-toggle" type="button" aria-label="Toggle theme">
                <i class="bi bi-moon-stars-fill theme-icon"></i>
            </button>

            <!-- Menu Profil / Login -->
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

            <!-- Tombol Hamburger (Mobile) -->
            <button class="btn btn-sm d-lg-none border-0 shadow-none ms-2 ps-3 border-start border-secondary border-opacity-25 rounded-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu">
                <i class="bi bi-list fs-5 text-dark"></i>
            </button>

        </div>

    </div>
</div>

<!-- Laci Menu Mobile (Offcanvas) -->
<div class="offcanvas offcanvas-end shadow-lg" tabindex="-1" id="mobileMenu" style="border-radius: 20px 0 0 20px; width: 300px;">
    <div class="offcanvas-header border-bottom border-secondary border-opacity-10 p-4">
        <h5 class="offcanvas-title fw-bold text-dark"><i class="bi bi-controller me-2"></i> SROME</h5>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="offcanvas" aria-label="Close"></button>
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
                <a href="login.php" class="btn-black w-100 rounded-pill py-3 fw-bold text-center">Masuk / Daftar Akun</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- LOGIKA JAVASCRIPT UNTUK TOGGLE DARK MODE -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const toggleBtns = document.querySelectorAll('.btn-theme-toggle');
        const themeIcons = document.querySelectorAll('.theme-icon');
        const htmlTag = document.documentElement;

        // Fungsi memperbarui Icon Matahari/Bulan
        function updateIcon(theme) {
            themeIcons.forEach(icon => {
                if(theme === 'dark') {
                    icon.classList.remove('bi-moon-stars-fill');
                    icon.classList.add('bi-sun-fill');
                    icon.classList.add('text-warning'); // Matahari kuning
                } else {
                    icon.classList.remove('bi-sun-fill', 'text-warning');
                    icon.classList.add('bi-moon-stars-fill'); // Bulan gelap
                }
            });
        }

        // Terapkan tema saat halaman pertama dimuat
        const currentTheme = htmlTag.getAttribute('data-bs-theme');
        updateIcon(currentTheme);

        // Jika tombol ditekan
        toggleBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const activeTheme = htmlTag.getAttribute('data-bs-theme');
                const newTheme = activeTheme === 'dark' ? 'light' : 'dark';
                
                htmlTag.setAttribute('data-bs-theme', newTheme);
                localStorage.setItem('srome_theme', newTheme); // Simpan di browser
                updateIcon(newTheme);
            });
        });

        // Deteksi jika pengaturan HP/Laptop diubah dari pengaturan sistem
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', e => {
            if (!localStorage.getItem('srome_theme')) { // Hanya ikuti sistem jika user belum menekan tombol manual
                const newTheme = e.matches ? 'dark' : 'light';
                htmlTag.setAttribute('data-bs-theme', newTheme);
                updateIcon(newTheme);
            }
        });
    });
</script>