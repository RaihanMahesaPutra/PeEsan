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
    <title><?= $data['nama_jenis'] ?> - Srome Rental</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-white">
    <?php include 'navbar.php'; ?>

    <div class="container py-5 mt-5">
        <div class="detail-card">
            <div class="row g-0">
                <div class="col-md-6 detail-img-box">
                    <div class="text-center">
                        <i class="bi bi-joystick text-dark" style="font-size: 10rem;"></i>
                        <p class="text-muted mt-3 fw-medium">Official Hardware Unit</p>
                    </div>
                </div>

                <div class="col-md-6 p-5 d-flex flex-column justify-content-center">
                    <nav aria-label="breadcrumb" class="mb-4">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="index.php" class="text-muted text-decoration-none">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page"><?= $data['nama_jenis'] ?></li>
                        </ol>
                    </nav>

                    <span class="badge bg-dark rounded-pill px-3 py-2 mb-3 align-self-start"><?= $data['nama_platform'] ?></span>
                    <h1 class="display-5 fw-bold mb-2"><?= $data['nama_jenis'] ?></h1>
                    <p class="text-muted mb-4"><?= nl2br($data['deskripsi']) ?></p>

                    <div class="row g-3 mb-5">
                        <div class="col-6">
                            <div class="spec-item text-center">
                                <span class="d-block text-muted small">Condition</span>
                                <?= $data['kondisi_default'] ?>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="spec-item text-center">
                                <span class="d-block text-muted small">Category</span>
                                <?= $data['nama_kategori'] ?>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-between pt-4 border-top">
                        <div>
                            <span class="text-muted d-block small">Rental Price / Day</span>
                            <span class="price-tag">Rp <?= number_format($data['harga_sewa_per_hari']) ?></span>
                        </div>
                        
                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'user'): ?>
                            <a href="checkout.php?id=<?= $data['id_barang'] ?>" class="btn-black btn-lg">Rent Now.</a>
                        <?php else: ?>
                            <a href="login.php" class="btn-black btn-lg">Login to Rent</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>