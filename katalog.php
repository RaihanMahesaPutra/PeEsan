<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Lengkap - Srome Console</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #fafafa; transition: background-color 0.3s; }
        body > section:nth-of-type(1), 
        body > div.container:nth-of-type(1) { padding-top: 130px !important; }
        
        .page-header { background: #fff; padding: 60px 0; border-bottom: 1px solid #eaeaea; transition: 0.3s; }
        .page-title { font-size: 3rem; font-weight: 800; letter-spacing: -1px; }
        
        .product-card { background: #fff; border-radius: 20px; padding: 25px; border: 1px solid #eee; transition: 0.3s; display: flex; flex-direction: column; }
        .product-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,0.05); }
        .card-img-container { height: 180px; background: #f8f9fa; border-radius: 15px; display: flex; align-items: center; justify-content: center; transition: 0.3s; }
        
        .search-box { background: #fff; border-radius: 16px; border: 1px solid #eee; box-shadow: 0 10px 30px rgba(0,0,0,0.02); }
        .btn-black { background: #000; color: #fff; padding: 10px 24px; border-radius: 50px; text-decoration: none; font-weight: 600; transition: 0.3s; border: 1px solid #000; }
        .btn-black:hover { background: #333; color: #fff; transform: translateY(-2px); box-shadow: 0 8px 15px rgba(0,0,0,0.1); }
        
        /* Dukungan Dark Mode Khusus Halaman Ini */
        [data-bs-theme="dark"] .page-header { background-color: #161616; border-color: #2a2a2a; }
        /* Dark Mode Overrides untuk Katalog */
        [data-bs-theme="dark"] body { background-color: #0b0b0b; }
        [data-bs-theme="dark"] .page-header { background-color: #111 !important; border-color: #222; }
        [data-bs-theme="dark"] .page-title { color: #fff !important; }

        [data-bs-theme="dark"] .search-box { 
            background-color: #161616; 
            border-color: #2a2a2a; 
        }

        [data-bs-theme="dark"] .product-card { 
            background-color: #161616; 
            border-color: #2a2a2a; 
        }

        [data-bs-theme="dark"] .card-img-container { background-color: #222; }
        [data-bs-theme="dark"] .text-dark { color: #fff !important; }

        /* Input Fields */
        [data-bs-theme="dark"] .form-control, 
        [data-bs-theme="dark"] .form-select {
            background-color: #1f1f1f;
            border-color: #333;
            color: #fff;
        }
    </style>
</head>
<body>

    <?php include 'navbar.php'; ?>

    <section class="page-header text-center">
        <div class="container">
            <h1 class="page-title text-dark mb-3">Full Catalog.</h1>
            <p class="text-muted fs-5">Temukan konsol dan aksesoris terbaik untuk pengalaman gaming maksimal.</p>
        </div>
    </section>

    <div class="container py-5 mb-5">
        
        <div class="search-box p-4 mb-5">
            <form method="GET" action="katalog.php" class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label fw-bold small text-muted text-uppercase mb-2">Pencarian</label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="cari" class="form-control border-start-0 ps-0" placeholder="Cari nama konsol..." value="<?= isset($_GET['cari']) ? htmlspecialchars($_GET['cari']) : '' ?>">
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold small text-muted text-uppercase mb-2">Platform</label>
                    <select name="platform" class="form-select">
                        <option value="">Semua Platform</option>
                        <?php
                        $sql_p = mysqli_query($koneksi, "SELECT * FROM platforms");
                        while($p = mysqli_fetch_array($sql_p)){
                            $selected = (isset($_GET['platform']) && $_GET['platform'] == $p['id_platform']) ? 'selected' : '';
                            echo "<option value='{$p['id_platform']}' $selected>{$p['nama_platform']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn-black w-100"><i class="bi bi-sliders me-2"></i> Terapkan</button>
                </div>
            </form>
        </div>

        <div class="row g-4">
            <?php
            // Membangun kondisi query
            $kondisi_query = "WHERE products.status = 'Aktif'";
            
            if (isset($_GET['cari']) && trim($_GET['cari']) != '') {
                $cari = mysqli_real_escape_string($koneksi, $_GET['cari']);
                $kondisi_query .= " AND products.nama_jenis LIKE '%$cari%'";
            }
            if (isset($_GET['platform']) && trim($_GET['platform']) != '') {
                $platform = mysqli_real_escape_string($koneksi, $_GET['platform']);
                $kondisi_query .= " AND products.platform_id = '$platform'";
            }

            // QUERY DIPERBAIKI: Menggunakan LEFT JOIN ke inventories untuk cek stok real-time
            $query = "SELECT products.*, platforms.nama_platform,
                      SUM(CASE WHEN inventories.status_ketersediaan = 'Tersedia' THEN 1 ELSE 0 END) as total_ready
                      FROM products 
                      JOIN platforms ON products.platform_id = platforms.id_platform 
                      LEFT JOIN inventories ON products.id_barang = inventories.jenis_id
                      $kondisi_query
                      GROUP BY products.id_barang
                      ORDER BY products.id_barang DESC";
            
            $result = mysqli_query($koneksi, $query);

            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    $foto = "uploads/produk/" . $row['gambar_produk'];
                    $ada_foto = (!empty($row['gambar_produk']) && file_exists($foto));
                    $ready_unit = $row['total_ready']; // Mendapatkan jumlah unit tersedia
            ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="product-card h-100">
                            
                            <div class="card-img-container mb-4 position-relative overflow-hidden" style="border-radius: 12px;">
                                <?php if($ada_foto): ?>
                                    <img src="<?= $foto ?>" alt="<?= $row['nama_jenis'] ?>" class="w-100 h-100" style="object-fit: cover;">
                                <?php else: ?>
                                    <i class="bi bi-joystick display-3 text-muted opacity-25"></i>
                                <?php endif; ?>
                                
                                <!-- BADGE STOK DINAMIS -->
                                <?php if($ready_unit > 0): ?>
                                    <span class="position-absolute top-0 end-0 m-3 badge bg-white text-dark border shadow-sm rounded-pill px-3 py-2 fw-bold" style="font-size: 0.75rem;">
                                        <i class="bi bi-check2-circle text-success me-1"></i> Ready: <?= $ready_unit ?> Unit
                                    </span>
                                <?php else: ?>
                                    <span class="position-absolute top-0 end-0 m-3 badge bg-danger text-white border shadow-sm rounded-pill px-3 py-2 fw-bold" style="font-size: 0.75rem;">
                                        <i class="bi bi-x-circle me-1"></i> Stok Habis
                                    </span>
                                <?php endif; ?>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted small fw-bold text-uppercase" style="letter-spacing: 1px;"><?= $row['nama_platform'] ?></span>
                            </div>
                            
                            <h4 class="fw-bold mb-3 text-dark"><?= $row['nama_jenis'] ?></h4>
                            <p class="text-muted small mb-4" style="line-height: 1.6; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                <?= $row['deskripsi'] ?>
                            </p>
                            
                            <div class="d-flex justify-content-between align-items-center mt-auto pt-3 border-top">
                                <div>
                                    <span class="d-block text-muted small">Daily Rate</span>
                                    <span class="fw-bold fs-5 text-dark">Rp <?= number_format($row['harga_sewa_per_hari']) ?></span>
                                </div>

                                <!-- TOMBOL DINAMIS: Redirect jika stok kosong -->
                                <?php if($ready_unit > 0): ?>
                                    <a href="detail.php?id=<?= $row['id_barang'] ?>" class="btn-black btn-sm px-4 py-2">Details</a>
                                <?php else: ?>
                                    <a href="index.php#katalog" class="btn btn-outline-secondary btn-sm px-3 py-2 rounded-pill fw-bold" style="font-size: 0.8rem;">Cek Lainnya</a>
                                <?php endif; ?>

                            </div>
                        </div>
                    </div>
            <?php
                }
            } else {
                echo "
                <div class='col-12'>
                    <div class='text-center py-5 bg-white rounded-4 border' style='border-style: dashed !important;'>
                        <i class='bi bi-search display-1 text-muted opacity-25 mb-3'></i>
                        <h4 class='fw-bold text-dark'>Konsol tidak ditemukan</h4>
                        <p class='text-muted'>Pencarian Anda tidak membuahkan hasil. Coba kata kunci yang lain.</p>
                        <a href='katalog.php' class='btn-black rounded-pill px-4 mt-3'>Tampilkan Semua</a>
                    </div>
                </div>";
            }
            ?>
        </div>
    </div>

    <?php include 'footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>