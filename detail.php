<?php
include 'koneksi.php';

// Pastikan session sudah berjalan untuk mengecek login user
if (session_status() == PHP_SESSION_NONE) { session_start(); }

// Keamanan: Cegah SQL Injection dari URL
$id_barang = isset($_GET['id']) ? mysqli_real_escape_string($koneksi, $_GET['id']) : 0;

$query = "SELECT products.*, platforms.nama_platform, categories.nama_kategori 
          FROM products 
          JOIN platforms ON products.platform_id = platforms.id_platform
          JOIN categories ON products.kategori_id = categories.id_kategori
          WHERE products.id_barang = '$id_barang'";
          
$data = mysqli_fetch_assoc(mysqli_query($koneksi, $query));

if (!$data) { 
    echo "<script>alert('Barang tidak ditemukan!'); window.location='katalog.php';</script>";
    exit; 
}

// LOGIKA CEK GAMBAR PRODUK
$foto = "uploads/produk/" . $data['gambar_produk'];
$ada_foto = (!empty($data['gambar_produk']) && file_exists($foto));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $data['nama_jenis'] ?> - Srome Console</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #fafafa; }
        
        /* Jarak aman Navbar Premium */
        body > div.container:nth-of-type(1) { padding-top: 120px !important; }
        
        .btn-black { background: #000; color: #fff; padding: 12px 30px; border-radius: 50px; text-decoration: none; font-weight: 600; transition: 0.3s; border: 1px solid #000; display: inline-block; }
        .btn-black:hover { background: #333; color: #fff; transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        
        .detail-card { background: #fff; border-radius: 24px; border: 1px solid #eee; overflow: hidden; box-shadow: 0 20px 40px rgba(0,0,0,0.03); }
        .detail-img-box { background: #f8f9fa; display: flex; align-items: center; justify-content: center; min-height: 500px; position: relative; }
        .spec-item { padding: 15px; background: #f8f9fa; border-radius: 12px; font-weight: 600; border: 1px solid #eaeaea; }
        .price-tag { font-size: 1.8rem; font-weight: 800; color: #000; }
    </style>
</head>
<body class="bg-light">

    <?php include 'navbar.php'; ?>

    <div class="container py-5">
        <div class="detail-card">
            <div class="row g-0">
                
                <div class="col-md-6 detail-img-box">
                    <?php if($ada_foto): ?>
                        <img src="<?= $foto ?>" alt="<?= $data['nama_jenis'] ?>" class="w-100 h-100" style="object-fit: cover; position: absolute; top:0; left:0;">
                    <?php else: ?>
                        <div class="text-center">
                            <i class="bi bi-joystick text-muted opacity-25" style="font-size: 10rem;"></i>
                            <p class="text-muted mt-3 fw-medium">No Image Available</p>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="col-md-6 p-5 d-flex flex-column justify-content-center">
                    <nav aria-label="breadcrumb" class="mb-4">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="index.php" class="text-muted text-decoration-none">Home</a></li>
                            <li class="breadcrumb-item"><a href="katalog.php" class="text-muted text-decoration-none">Katalog</a></li>
                            <li class="breadcrumb-item active fw-bold text-dark" aria-current="page"><?= $data['nama_jenis'] ?></li>
                        </ol>
                    </nav>

                    <span class="badge bg-dark rounded-pill px-3 py-2 mb-3 align-self-start fw-normal"><i class="bi bi-tag me-1"></i> <?= $data['nama_platform'] ?></span>
                    
                    <h1 class="display-5 fw-bold mb-3"><?= $data['nama_jenis'] ?></h1>
                    <p class="text-muted mb-5 lh-lg" style="font-size: 1.05rem;"><?= nl2br($data['deskripsi']) ?></p>

                    <div class="row g-3 mb-5">
                        <div class="col-6">
                            <div class="spec-item text-center">
                                <span class="d-block text-muted small fw-normal mb-1">Condition</span>
                                <span class="text-dark"><?= $data['kondisi_default'] ?></span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="spec-item text-center">
                                <span class="d-block text-muted small fw-normal mb-1">Category</span>
                                <span class="text-dark"><?= $data['nama_kategori'] ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-between pt-4 border-top">
                        <div>
                            <span class="text-muted d-block small mb-1">Rental Price / Day</span>
                            <span class="price-tag">Rp <?= number_format($data['harga_sewa_per_hari']) ?></span>
                        </div>
                        
                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'user'): ?>
                            <a href="checkout.php?id=<?= $data['id_barang'] ?>" class="btn-black btn-lg px-4"><i class="bi bi-bag-check me-2"></i> Rent Now.</a>
                        <?php else: ?>
                            <a href="login.php" class="btn-black btn-lg px-4"><i class="bi bi-person me-2"></i> Login to Rent</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>