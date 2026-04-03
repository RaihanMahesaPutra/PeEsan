<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Srome Console - Premium Rental</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h1 class="hero-heading">Professional <br> Rental Experience,</h1>
                    <p class="hero-sub">High quality custom gaming experience for your needs.</p>
                    <div class="pill-container">
                        <div class="service-pill"><i class="bi bi-laptop me-2"></i> PS5 Digital</div>
                        <div class="service-pill"><i class="bi bi-phone me-2"></i> VR Motion</div>
                    </div>
                    <a href="#katalog" class="btn-black">Get Started.</a>
                </div>
                <div class="col-lg-5 text-center">
                    <div class="visual-wrapper">
                        <i class="bi bi-controller display-1 text-dark"></i>
                        <div class="podium-base"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5" id="katalog">
        <div class="container">
            <h2 class="fw-bold mb-5">Available Consoles.</h2>
            <div class="row g-4">
                <?php
                $query = "SELECT products.*, platforms.nama_platform 
                          FROM products JOIN platforms ON products.platform_id = platforms.id_platform 
                          WHERE products.status = 'Aktif' ORDER BY id_barang DESC";
                $result = mysqli_query($koneksi, $query);
                while($row = mysqli_fetch_assoc($result)) : ?>
                    <div class="col-lg-4">
                        <div class="product-card">
                            <div class="card-img-container mb-4">
                                <i class="bi bi-joystick fs-1 text-muted"></i>
                            </div>
                            <span class="text-muted small fw-bold text-uppercase"><?= $row['nama_platform'] ?></span>
                            <h4 class="fw-bold mt-1"><?= $row['nama_jenis'] ?></h4>
                            <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                                <div>
                                    <span class="d-block text-muted small">Daily Rate</span>
                                    <span class="fw-bold">Rp <?= number_format($row['harga_sewa_per_hari']) ?></span>
                                </div>
                                <a href="detail.php?id=<?= $row['id_barang'] ?>" class="btn-black btn-sm px-4">Details</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>