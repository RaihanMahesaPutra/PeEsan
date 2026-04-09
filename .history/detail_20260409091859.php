<?php
include 'koneksi.php';

if (session_status() == PHP_SESSION_NONE) { session_start(); }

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

$foto = "uploads/produk/" . $data['gambar_produk'];
$ada_foto = (!empty($data['gambar_produk']) && file_exists($foto));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $data['nama_jenis'] ?> - Srome</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #ffffff; color: #111; }
        
        /* Pembungkus Utama agar tidak memenuhi layar */
        .content-container { max-width: 1000px; margin: 0 auto; padding-top: 140px; padding-bottom: 80px; }
        
        /* Kotak Gambar Produk (Dikecilkan) */
        .img-display { background-color: #f9f9f9; border-radius: 24px; display: flex; align-items: center; justify-content: center; overflow: hidden; height: 450px; }
        .img-display img { width: 100%; height: 100%; object-fit: contain; padding: 30px; }
        
        /* Tipografi Ramping */
        .platform-badge { font-size: 0.75rem; letter-spacing: 1.5px; text-transform: uppercase; color: #888; font-weight: 700; margin-bottom: 8px; display: block; }
        .product-title { font-size: 2.8rem; font-weight: 800; letter-spacing: -1.5px; line-height: 1.1; margin-bottom: 20px; }
        .description { font-size: 0.95rem; color: #555; line-height: 1.7; }
        
        /* Grid Spek Minimalis */
        .spec-grid { display: flex; gap: 25px; margin: 30px 0; border-top: 1px solid #eee; border-bottom: 1px solid #eee; padding: 20px 0; }
        .spec-label { display: block; font-size: 0.7rem; color: #aaa; text-transform: uppercase; font-weight: 700; margin-bottom: 3px; }
        .spec-value { font-size: 0.9rem; font-weight: 600; color: #111; }
        
        /* Harga & Tombol */
        .price-text { font-size: 1.6rem; font-weight: 800; letter-spacing: -0.5px; }
        .btn-rent { background: #000; color: #fff; padding: 14px 35px; border-radius: 100px; font-weight: 700; text-decoration: none; transition: 0.3s; font-size: 0.9rem; }
        .btn-rent:hover { background: #333; transform: translateY(-3px); color: #fff; }
        
        [data-bs-theme="dark"] body { background-color: #000 !important; color: #fff !important; }
        [data-bs-theme="dark"] .img-display { background-color: #0a0a0a !important; }
        [data-bs-theme="dark"] .spec-grid { border-color: #1a1a1a; }
        [data-bs-theme="dark"] .spec-value { color: #fff; }
        [data-bs-theme="dark"] .btn-rent { background: #fff; color: #000; }

        @media (max-width: 992px) {
            .content-container { padding-left: 20px; padding-right: 20px; }
            .product-title { font-size: 2.2rem; }
        }
    </style>
</head>
<body>

    <?php include 'navbar.php'; ?>

    <div class="container content-container">
        <div class="row g-lg-5 justify-content-center">
            
            <div class="col-lg-5 col-md-6">
                <div class="img-display">
                    <?php if($ada_foto): ?>
                        <img src="<?= $foto ?>" alt="<?= $data['nama_jenis'] ?>">
                    <?php else: ?>
                        <i class="bi bi-joystick text-muted opacity-25" style="font-size: 6rem;"></i>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-6 col-md-6">
                <div class="ps-lg-3">
                    <span class="platform-badge"><?= $data['nama_platform'] ?></span>
                    <h1 class="product-title"><?= $data['nama_jenis'] ?>.</h1>
                    
                    <p class="description">
                        <?= nl2br($data['deskripsi']) ?>
                    </p>

                    <div class="spec-grid">
                        <div>
                            <span class="spec-label">Condition</span>
                            <span class="spec-value"><?= $data['kondisi_default'] ?></span>
                        </div>
                        <div>
                            <span class="spec-label">Category</span>
                            <span class="spec-value"><?= $data['nama_kategori'] ?></span>
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-between mt-4">
                        <div>
                            <span class="spec-label">Rental / Day</span>
                            <div class="price-text">Rp <?= number_format($data['harga_sewa_per_hari']) ?></div>
                        </div>
                        
                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'user'): ?>
                            <a href="checkout.php?id=<?= $data['id_barang'] ?>" class="btn-rent shadow-sm">Rent Now</a>
                        <?php else: ?>
                            <a href="login.php" class="btn-rent shadow-sm">Login</a>
                        <?php endif; ?>
                    </div>
                    
                    <div class="mt-5">
                        <a href="katalog.php" class="text-muted text-decoration-none small"><i class="bi bi-arrow-left me-2"></i> Back to Catalog</a>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <?php include 'footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>