<?php
include 'koneksi.php';
$id_barang = $_GET['id'];
$query = "SELECT products.*, platforms.nama_platform, categories.nama_kategori 
          FROM products 
          JOIN platforms ON products.platform_id = platforms.id_platform
          JOIN categories ON products.kategori_id = categories.id_kategori
          WHERE products.id_barang = '$id_barang'";
$data = mysqli_fetch_assoc(mysqli_query($koneksi, $query));
if (!$data) { die("Barang tidak ditemukan!"); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Sewa <?= $data['nama_jenis'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">

    <?php include 'navbar.php'; ?>

    <div class="container py-5">
        <div class="card shadow border-0">
            <div class="card-body p-0">
                <div class="row g-0">
                    <div class="col-md-6 bg-secondary d-flex align-items-center justify-content-center text-white" style="min-height: 400px;">
                        <div class="text-center">
                            <i class="bi bi-joystick" style="font-size: 8rem;"></i>
                            <p>Foto Produk</p>
                        </div>
                    </div>
                    
                    <div class="col-md-6 p-5">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active"><?= $data['nama_jenis'] ?></li>
                            </ol>
                        </nav>

                        <h2 class="fw-bold mb-2"><?= $data['nama_jenis'] ?></h2>
                        <div class="mb-3">
                            <span class="badge bg-dark"><?= $data['nama_platform'] ?></span>
                            <span class="badge bg-secondary"><?= $data['nama_kategori'] ?></span>
                        </div>
                        
                        <h3 class="text-primary fw-bold mb-4">Rp <?= number_format($data['harga_sewa_per_hari']) ?> <span class="fs-6 text-muted">/ hari</span></h3>
                        
                        <h5>Deskripsi</h5>
                        <p class="text-muted"><?= nl2br($data['deskripsi']) ?></p>
                        
                        <hr>
                        <div class="d-flex justify-content-between mb-4">
                            <span>Kondisi Fisik: <b><?= $data['kondisi_default'] ?></b></span>
                            <span>Status: 
                                <?php if($data['status'] == 'Aktif') echo "<span class='text-success fw-bold'>Tersedia</span>"; 
                                else echo "<span class='text-danger fw-bold'>Tidak Tersedia</span>"; ?>
                            </span>
                        </div>

                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'user'): ?>
                            <a href="checkout.php?id=<?= $data['id_barang'] ?>" class="btn btn-primary btn-lg w-100 shadow-sm">
                                <i class="bi bi-calendar-check"></i> Lanjut Sewa Barang
                            </a>
                        <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                             <div class="alert alert-warning">Admin tidak bisa menyewa barang.</div>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-secondary btn-lg w-100">Login untuk Menyewa</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>