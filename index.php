<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rental PS & Konsol Game</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        .hero-section { background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1592840496694-26d035b52b48?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80'); background-size: cover; background-position: center; color: white; padding: 100px 0; text-align: center; }
        .card-img-top { height: 200px; object-fit: cover; background-color: #eee; display: flex; align-items: center; justify-content: center; font-size: 50px; color: #ccc; }
    </style>
</head>
<body class="bg-light">

    <?php include 'navbar.php'; ?>

    <div class="hero-section">
        <div class="container">
            <h1 class="display-4 fw-bold">Sewa Konsol Game Murah</h1>
            <p class="lead">Mainkan game favoritmu tanpa harus beli mahal. PS5, Switch, Xbox tersedia!</p>
            <a href="#katalog" class="btn btn-primary btn-lg mt-3">Mulai Sewa Sekarang</a>
        </div>
    </div>

    <div class="container py-5" id="katalog">
        <h3 class="text-center mb-4 fw-bold">Daftar Konsol Tersedia</h3>
        
        <div class="row">
            <?php
            $query = "SELECT products.*, platforms.nama_platform, categories.nama_kategori 
                      FROM products 
                      JOIN platforms ON products.platform_id = platforms.id_platform
                      JOIN categories ON products.kategori_id = categories.id_kategori
                      ORDER BY products.id_barang DESC";
            $result = mysqli_query($koneksi, $query);

            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    ?>
                    <div class="col-md-4 col-sm-6 mb-4">
                        <div class="card h-100 shadow-sm border-0">
                            <div class="card-img-top">
                                <i class="bi bi-controller"></i>
                            </div>
                            
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <h5 class="card-title fw-bold"><?= $row['nama_jenis'] ?></h5>
                                    <span class="badge bg-secondary"><?= $row['nama_platform'] ?></span>
                                </div>
                                <p class="card-text text-muted small"><?= substr($row['deskripsi'], 0, 80) ?>...</p>
                                <h5 class="text-primary fw-bold">Rp <?= number_format($row['harga_sewa_per_hari']) ?> <small class="text-muted fs-6">/hari</small></h5>
                            </div>
                            <div class="card-footer bg-white border-top-0 pb-3">
                                <a href="detail.php?id=<?= $row['id_barang'] ?>" class="btn btn-outline-primary w-100">Lihat Detail & Sewa</a>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo "<div class='col-12 text-center text-muted'>Belum ada barang yang disewakan.</div>";
            }
            ?>
        </div>
    </div>

    <footer class="bg-dark text-white text-center py-3 mt-5">
        <p class="mb-0">&copy; <?= date('Y') ?> Rental PS & Konsol. All Rights Reserved.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>