<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Srome Console - Premium Rental Experience</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
    
    <style>
        /* CSS Tambahan khusus halaman ini agar rapi jika di style.css belum ada */
        body { font-family: 'Poppins', sans-serif; background-color: #fafafa; }
        .hero-section { position: relative; padding: 100px 0; overflow: hidden; background: #fff; }
        .hero-heading { font-size: 4rem; font-weight: 800; line-height: 1.1; margin-bottom: 20px; letter-spacing: -1px; }
        .hero-sub { font-size: 1.2rem; max-width: 500px; margin-bottom: 30px; }
        .btn-black { background: #000; color: #fff; padding: 12px 30px; border-radius: 50px; text-decoration: none; font-weight: 600; transition: 0.3s; display: inline-block; }
        .btn-black:hover { background: #333; color: #fff; transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        .product-card { background: #fff; border-radius: 20px; padding: 25px; border: 1px solid #eee; transition: 0.3s; }
        .product-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,0.05); }
        .card-img-container { height: 150px; background: #f8f9fa; border-radius: 15px; display: flex; align-items: center; justify-content: center; }
        /* Bubble Animation */
        .bubble { position: absolute; border-radius: 50%; background: linear-gradient(135deg, rgba(13,202,240,0.1), rgba(111,66,193,0.1)); filter: blur(30px); z-index: 1; }
        .bubble-1 { width: 300px; height: 300px; top: -100px; left: -100px; }
        .bubble-2 { width: 400px; height: 400px; bottom: -150px; right: -100px; }
        .container { position: relative; z-index: 2; }
        /* Jarak aman Navbar Premium tanpa memotong background/gelembung */
        body > section:nth-of-type(1), 
        body > div.container:nth-of-type(1) {
            padding-top: 130px !important; 
        }
    </style>
</head>
<body>

    <?php include 'navbar.php'; ?>

    <section class="hero-section">
        <div class="bubble bubble-1"></div>
        <div class="bubble bubble-2"></div>

        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h1 class="hero-heading">
                        Professional <br> Rental Experience.
                    </h1>
                    <p class="hero-sub text-muted">High quality custom gaming experience for your needs. Trusted by thousands of gamers.</p>
                    
                    <div class="d-flex gap-2 mb-4">
                        <div class="badge bg-white text-dark border rounded-pill px-3 py-2 fw-medium" style="font-size: 0.85rem;">
                            <i class="bi bi-shield-check me-1"></i> Official Warranty
                        </div>
                        <div class="badge bg-white text-dark border rounded-pill px-3 py-2 fw-medium" style="font-size: 0.85rem;">
                            <i class="bi bi-truck me-1"></i> Fast Delivery
                        </div>
                    </div>

                    <a href="#katalog" class="btn-black">Get Started.</a>
                </div>
                
                <div class="col-lg-5 text-center position-relative mt-5 mt-lg-0">
                    <i class="bi bi-controller text-dark" style="font-size: 14rem; opacity: 0.9; position: relative; z-index: 2; display: inline-block; transform: rotate(-10deg);"></i>
                    <div style="width: 250px; height: 25px; background: rgba(0,0,0,0.05); border-radius: 50%; margin: -30px auto 0; filter: blur(8px);"></div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5" id="katalog" style="background: #fafafa;">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-5">
                <div>
                    <h2 class="fw-bold mb-0">Discover Consoles.</h2>
                    <p class="text-muted">Explore our curated high-end hardware.</p>
                </div>
                <a href="katalog.php" class="text-dark fw-bold text-decoration-none border-bottom border-dark pb-1">View All</a>
            </div>

            <div class="row g-4">
                <?php
                $query = "SELECT products.*, platforms.nama_platform 
                          FROM products 
                          JOIN platforms ON products.platform_id = platforms.id_platform 
                          WHERE products.status = 'Aktif'
                          ORDER BY id_barang DESC LIMIT 3";
                $result = mysqli_query($koneksi, $query);

                if (mysqli_num_rows($result) > 0) {
                    while($row = mysqli_fetch_assoc($result)) {
                        ?>
                        <div class="col-lg-4 col-md-6">
                            <div class="product-card h-100">
                                <div class="card-img-container mb-4">
                                    <i class="bi bi-joystick display-3 text-muted opacity-25"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-muted small fw-bold text-uppercase"><?= $row['nama_platform'] ?></span>
                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 fw-bold">Ready</span>
                                </div>
                                <h4 class="fw-bold mb-3"><?= $row['nama_jenis'] ?></h4>
                                <div class="d-flex justify-content-between align-items-center mt-auto pt-3 border-top">
                                    <div>
                                        <span class="d-block text-muted small">Daily Rate</span>
                                        <span class="fw-bold fs-5">Rp <?= number_format($row['harga_sewa_per_hari']) ?></span>
                                    </div>
                                    <a href="detail.php?id=<?= $row['id_barang'] ?>" class="btn-black btn-sm px-4 py-2">Details</a>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo "<div class='col-12 text-center text-muted'>Belum ada data konsol.</div>";
                }
                ?>
            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>