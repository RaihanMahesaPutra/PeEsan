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

<style>
    /* CSS UNTUK FLOATING PILL NAVBAR */
    .nav-wrapper {
        position: fixed;
        top: 20px;
        left: 0;
        width: 100%;
        z-index: 9999;
        /* Biarkan klik tembus di area kosong antar kapsul */
        pointer-events: none; 
    }
    
    .nav-pill {
        background-color: #ffffff;
        border-radius: 50px;
        padding: 8px 10px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        border: 1px solid #f0f0f0;
        /* Aktifkan kembali klik pada area kapsul */
        pointer-events: auto; 
        display: flex;
        align-items: center;
    }

    /* Kapsul Kiri & Kanan paddingnya beda sedikit */
    .nav-pill-side { padding: 8px 20px; }

    /* Desain Link di Kapsul Tengah */
    .pill-link {
        color: #444;
        font-weight: 600;
        text-decoration: none;
        padding: 8px 20px;
        border-radius: 50px;
        transition: 0.3s ease;
        font-size: 0.9rem;
    }
    .pill-link:hover, .pill-link.active {
        background-color: #f4f4f4;
        color: #000;
    }

    /* Ikon Hitam Keren di Kiri */
    .brand-icon {
        background: #111;
        color: #fff;
        border-radius: 50%;
        width: 28px;
        height: 28px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 12px;
        font-size: 0.9rem;
    }

    /* Kustomisasi Dropdown Profil agar mengambang estetik */
    .dropdown-menu-premium {
        border: 1px solid #f0f0f0;
        border-radius: 20px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        padding: 12px;
        min-width: 220px;
        margin-top: 15px !important;
    }
    .dropdown-item-premium {
        padding: 10px 16px;
        border-radius: 12px;
        font-weight: 500;
        color: #444;
        transition: 0.2s;
        margin-bottom: 4px;
    }
    .dropdown-item-premium:hover { background-color: #f8f9fa; color: #000; }
    .dropdown-toggle::after { display: none !important; } /* Hilangkan panah dropdown bawaan */
</style>

<div class="nav-wrapper">
    <div class="container d-flex justify-content-between align-items-center">

        <a href="index.php" class="nav-pill nav-pill-side text-decoration-none text-dark fw-bold">
            <div class="brand-icon"><i class="bi bi-controller"></i></div>
            SROME <span class="text-muted ms-1 fw-normal d-none d-sm-inline">CONSOLE</span>
        </a>

        <div class="nav-pill d-none d-lg-flex gap-1">
            <a href="index.php" class="pill-link">Beranda</a>
            <a href="katalog.php" class="pill-link">Katalog</a>
            <a href="syarat.php" class="pill-link">Syarat & Aturan</a>
        </div>

        <div class="nav-pill nav-pill-side pe-2">
            
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'user'): ?>
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-decoration-none text-dark fw-bold dropdown-toggle pe-2" data-bs-toggle="dropdown">
                        <img src="<?= $foto_profil ?>" alt="Avatar" class="rounded-circle me-2" width="32" height="32" style="object-fit: cover;">
                        <span class="d-none d-md-inline" style="font-size: 0.9rem;"><?= explode(' ', $_SESSION['nama'])[0] ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-premium">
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

            <button class="btn btn-sm d-lg-none border-0 shadow-none ms-2 ps-3 border-start rounded-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu">
                <i class="bi bi-list fs-5 text-dark"></i>
            </button>

        </div>

    </div>
</div>

<div class="offcanvas offcanvas-end" tabindex="-1" id="mobileMenu" style="border-radius: 20px 0 0 20px; width: 300px;">
    <div class="offcanvas-header border-bottom p-4">
        <h5 class="offcanvas-title fw-bold"><i class="bi bi-controller me-2"></i> SROME</h5>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body p-4">
        <div class="d-flex flex-column gap-2">
            <small class="text-muted fw-bold mb-2">MENU NAVIGASI</small>
            <a href="index.php" class="pill-link text-dark" style="background: #f8f9fa;"><i class="bi bi-house me-3"></i> Beranda</a>
            <a href="katalog.php" class="pill-link text-dark" style="background: #f8f9fa;"><i class="bi bi-grid me-3"></i> Katalog</a>
            <a href="syarat.php" class="pill-link text-dark" style="background: #f8f9fa;"><i class="bi bi-shield-check me-3"></i> Syarat & Aturan</a>
        </div>
        
        <?php if (!isset($_SESSION['role'])): ?>
            <div class="mt-4 pt-4 border-top">
                <a href="login.php" class="btn btn-dark w-100 rounded-pill py-2 fw-bold">Masuk / Daftar Akun</a>
            </div>
        <?php endif; ?>
    </div>
</div>