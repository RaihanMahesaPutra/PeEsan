<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); }
?>
<nav class="navbar navbar-expand-lg navbar-light navbar-glass sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold d-flex align-items-center" href="index.php" style="color: #6f42c1;">
        <i class="bi bi-controller fs-3 me-2"></i> 
        <span>RENTAL<span style="color: #0dcaf0;">PS</span></span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item"><a class="nav-link active" href="index.php">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="#katalog">Daftar Konsol</a></li>
        <li class="nav-item">
            <a class="nav-link <?= (basename($_SERVER['PHP_SELF']) == 'cara_sewa.php') ? 'active' : '' ?>" href="cara_sewa.php">Cara Sewa</a>
        </li>        
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'user'): ?>
            <li class="nav-item dropdown ms-3">
                <a class="nav-link dropdown-toggle btn btn-sm btn-outline-primary px-3 rounded-pill" href="#" role="button" data-bs-toggle="dropdown">
                    Halo, <?= explode(' ', $_SESSION['nama'])[0] ?>
                </a>
                <ul class="dropdown-menu dropdown-menu-end border-0 shadow">
                    <li><a class="dropdown-item" href="riwayat.php">Riwayat Sewa</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
                </ul>
            </li>
        <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
            <li class="nav-item"><a class="nav-link fw-bold text-primary" href="admin_dashboard.php">Dashboard Admin</a></li>
        <?php else: ?>
            <li class="nav-item ms-3">
                <a class="btn btn-gaming btn-sm px-4" href="login.php">Masuk / Daftar</a>
            </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>