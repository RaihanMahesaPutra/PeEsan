<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); }

// Logika untuk mengambil foto profil terbaru
$foto_profil = "https://ui-avatars.com/api/?name=" . urlencode($_SESSION['nama'] ?? 'User') . "&background=random";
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
<nav class="navbar navbar-expand-lg navbar-light navbar-glass sticky-top" style="z-index: 9999; background: rgba(255,255,255,0.9); backdrop-filter: blur(10px);">
  <div class="container">
    <a class="navbar-brand fw-bold d-flex align-items-center" href="index.php" style="color: #000;">
        <i class="bi bi-controller fs-3 me-2"></i> 
        <span>SROME<span style="color: #666;">CONSOLE</span></span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item"><a class="nav-link text-dark fw-medium" href="index.php">Beranda</a></li>
        <li class="nav-item"><a class="nav-link text-dark fw-medium" href="index.php#katalog">Katalog</a></li>
        <li class="nav-item"><a class="nav-link text-dark fw-medium" href="syarat.php">Syarat & Aturan</a></li>
        
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'user'): ?>
            <li class="nav-item dropdown ms-3">
                <a class="nav-link dropdown-toggle d-flex align-items-center p-0" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="border: 2px solid transparent; transition: 0.3s;" onmouseover="this.style.borderColor='#000'; this.style.borderRadius='50px';" onmouseout="this.style.borderColor='transparent';">
                    <img src="<?= $foto_profil ?>" alt="Avatar" class="rounded-circle shadow-sm" width="40" height="40" style="object-fit: cover; border: 2px solid #fff;">
                    <span class="ms-2 d-none d-lg-inline fw-bold text-dark"><?= explode(' ', $_SESSION['nama'])[0] ?></span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-3 rounded-4 p-2">
                    <li>
                        <div class="px-3 py-2">
                            <small class="text-muted d-block">Login sebagai:</small>
                            <span class="fw-bold"><?= $_SESSION['nama'] ?></span>
                        </div>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item py-2 rounded" href="profil.php"><i class="bi bi-person-circle me-2 text-primary"></i>Profil Saya</a></li>
                    <li><a class="dropdown-item py-2 rounded" href="riwayat.php"><i class="bi bi-bag-check me-2 text-info"></i>Pesanan Saya</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item py-2 rounded text-danger" href="logout.php" onclick="return confirm('Yakin ingin keluar?')"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                </ul>
            </li>
        <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
            <li class="nav-item"><a class="nav-link fw-bold text-primary ms-3" href="admin_dashboard.php">Dashboard Admin</a></li>
        <?php else: ?>
            <li class="nav-item ms-3">
                <a class="btn btn-dark btn-sm px-4 rounded-pill" href="login.php">Masuk / Daftar</a>
            </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>