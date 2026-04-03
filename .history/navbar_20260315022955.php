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
    /* DESAIN NAVBAR PROFESIONAL */
    .navbar-premium {
        background-color: #ffffff;
        box-shadow: 0 4px 20px rgba(0,0,0,0.03);
        padding: 12px 0;
        transition: all 0.3s ease;
    }
    .navbar-premium .nav-link {
        font-weight: 500;
        color: #555 !important;
        padding: 8px 16px !important;
        margin: 0 4px;
        transition: 0.3s;
        border-radius: 8px;
    }
    .navbar-premium .nav-link:hover {
        color: #000 !important;
        background-color: #f8f9fa;
    }
    
    /* DESAIN AVATAR & DROPDOWN */
    .avatar-btn {
        border: 1px solid #eaeaea;
        padding: 4px 16px 4px 4px !important;
        border-radius: 50px !important;
        background: #fff;
        transition: 0.2s;
    }
    .avatar-btn:hover {
        background: #f8f9fa;
        border-color: #ddd;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }
    .dropdown-menu-premium {
        border: 1px solid #f0f0f0;
        border-radius: 16px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.08);
        padding: 12px;
        min-width: 250px;
        margin-top: 15px !important;
    }
    .dropdown-item-premium {
        padding: 10px 16px;
        border-radius: 10px;
        font-weight: 500;
        color: #444;
        transition: 0.2s;
        display: flex;
        align-items: center;
        margin-bottom: 4px;
    }
    .dropdown-item-premium i {
        font-size: 1.1rem;
        margin-right: 12px;
    }
    .dropdown-item-premium:hover {
        background-color: #f4f6f8;
        color: #000;
    }
    .dropdown-item-premium.danger-hover:hover {
        background-color: #fff0f0;
        color: #dc3545;
    }
</style>

<nav class="navbar navbar-expand-lg navbar-premium sticky-top" style="z-index: 9999;">
  <div class="container">
    <a class="navbar-brand fw-bold d-flex align-items-center" href="index.php" style="color: #000; letter-spacing: -0.5px;">
        <i class="bi bi-controller fs-3 me-2"></i> 
        <span>SROME<span style="color: #888;">CONSOLE</span></span>
    </a>
    
    <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <i class="bi bi-list fs-1 text-dark"></i>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php#katalog">Katalog</a></li>
        <li class="nav-item"><a class="nav-link" href="syarat.php">Syarat & Aturan</a></li>
        
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'user'): ?>
            <li class="nav-item dropdown ms-lg-3 mt-3 mt-lg-0">
                <a class="nav-link dropdown-toggle d-flex align-items-center avatar-btn" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="<?= $foto_profil ?>" alt="Avatar" class="rounded-circle" width="35" height="35" style="object-fit: cover;">
                    <span class="ms-2 me-1 fw-bold text-dark" style="font-size: 0.9rem;">
                        <?= explode(' ', $_SESSION['nama'])[0] ?>
                    </span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-premium">
                    <li class="px-3 py-2 mb-2">
                        <small class="text-muted d-block" style="font-size: 0.75rem;">Login sebagai</small>
                        <span class="fw-bold text-dark"><?= $_SESSION['nama'] ?></span>
                    </li>
                    <li><hr class="dropdown-divider opacity-10"></li>
                    <li>
                        <a class="dropdown-item dropdown-item-premium" href="profil.php">
                            <i class="bi bi-person-circle text-primary"></i> Profil Saya
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item dropdown-item-premium" href="riwayat.php">
                            <i class="bi bi-bag-check text-success"></i> Pesanan Saya
                        </a>
                    </li>
                    <li><hr class="dropdown-divider opacity-10"></li>
                    <li>
                        <a class="dropdown-item dropdown-item-premium danger-hover text-danger" href="logout.php" onclick="return confirm('Yakin ingin keluar dari akun ini?')">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </a>
                    </li>
                </ul>
            </li>

        <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
            <li class="nav-item ms-lg-3 mt-3 mt-lg-0">
                <a class="btn btn-dark fw-bold rounded-pill px-4" href="admin_dashboard.php">
                    <i class="bi bi-speedometer2 me-2"></i>Dashboard Admin
                </a>
            </li>

        <?php else: ?>
            <li class="nav-item ms-lg-3 mt-3 mt-lg-0">
                <a class="btn btn-dark fw-bold rounded-pill px-4 py-2" href="login.php">Masuk / Daftar</a>
            </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>