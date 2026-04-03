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
</head>
<body>

    <?php include 'navbar.php'; ?>

    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h1 class="hero-heading">
                        Professional <br> Rental Experience,
                    </h1>
                    <p class="hero-sub">High quality custom gaming experience for your needs. Trusted by thousands of gamers.</p>
                    
                    <div class="d-flex gap-2 mb-5">
                        <div class="badge bg-white text-dark border rounded-pill px-3 py-2 fw-medium">
                            <i class="bi bi-shield-check me-1"></i> Official Warranty
                        </div>
                        <div class="badge bg-white text-dark border rounded-pill px-3 py-2 fw-medium">
                            <i class="bi bi-truck me-1"></i> Fast Delivery
                        </div>
                    </div>

                    <a href="#katalog" class="btn-black">Get Started.</a>
                </div>
                
                <div class="col-lg-5 text-center d-none d-lg-block">
                    <div class="position-relative">
                        <i class="bi bi-controller text-dark" style="font-size: 14rem; opacity: 0.9;"></i>
                        <div style="width: 300px; height: 30px; background: #F4F4F5; border-radius: 50%; margin: -40px auto 0; filter: blur(8px);"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5" id="katalog">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-5">
                <div>
                    <h2 class="fw-bold mb-0">Discover Consoles.</h2>
                    <p class="text-muted">Explore our curated high-end hardware.</p>
                </div>
                <a href="#" class="text-dark fw-bold text-decoration-none">View All <i class="bi bi-arrow-right ms-1"></i></a>
            </div>

            <div class="row g-4">
                <?php
                // Ambil data konsol dari database
                $query = "SELECT products.*, platforms.nama_platform 
                          FROM products 
                          JOIN platforms ON products.platform_id = platforms.id_platform 
                          WHERE products.status = 'Aktif'
                          ORDER BY id_barang DESC LIMIT 3";
                $result = mysqli_query($koneksi, $query);

                if (mysqli_num_rows($result) > 0) {
                    while($row = mysqli_fetch_assoc($result)) {
                        ?>
                        <div class="col-lg-4">
                            <div class="product-card">
                                <div class="card-img-container">
                                    <i class="bi bi-joystick display-4 text-muted"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-muted small fw-bold text-uppercase"><?= $row['nama_platform'] ?></span>
                                    <span class="badge bg-success-subtle text-success rounded-pill px-3 fw-bold">Ready</span>
                                </div>
                                <h4 class="fw-bold mb-3"><?= $row['nama_jenis'] ?></h4>
                                
                                <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                                    <div>
                                        <span class="d-block text-muted small">Daily Rate</span>
                                        <span class="fw-bold fs-5">Rp <?= number_format($row['harga_sewa_per_hari']) ?></span>
                                    </div>
                                    <a href="detail.php?id=<?= $row['id_barang'] ?>" class="btn-black btn-sm px-4">Details</a>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo "<div class='col-12 text-center py-5 text-muted'>Belum ada unit yang tersedia.</div>";
                }
                ?>
            </div>
        </div>
    </section>

    <section class="py-5 bg-soft" id="cara-sewa">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h2 class="fw-bold">How to Rent,</h2>
                <p class="text-muted">Seamless process for your gaming satisfaction.</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="step-card text-center text-md-start">
                        <span class="step-number">01 / SELECT</span>
                        <div class="step-icon"><i class="bi bi-search"></i></div>
                        <h5 class="fw-bold">Pilih Unit</h5>
                        <p class="text-muted small mb-0">Temukan konsol favorit Anda melalui katalog yang tersedia.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="step-card text-center text-md-start">
                        <span class="step-number">02 / RESERVE</span>
                        <div class="step-icon"><i class="bi bi-calendar-check"></i></div>
                        <h5 class="fw-bold">Booking</h5>
                        <p class="text-muted small mb-0">Tentukan durasi sewa dan sistem akan mengamankan stok.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="step-card text-center text-md-start">
                        <span class="step-number">03 / VERIFY</span>
                        <div class="step-icon"><i class="bi bi-shield-lock"></i></div>
                        <h5 class="fw-bold">Payment</h5>
                        <p class="text-muted small mb-0">Lakukan pembayaran aman dan konfirmasi melalui sistem.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="step-card text-center text-md-start">
                        <span class="step-number">04 / DELIVERY</span>
                        <div class="step-icon"><i class="bi bi-box-seam"></i></div>
                        <h5 class="fw-bold">Receive</h5>
                        <p class="text-muted small mb-0">Unit kami kirimkan dan Anda siap untuk mulai bermain.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="py-5 bg-white border-top">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <h4 class="fw-bold mb-0">Srome<span class="text-muted fw-light">Console</span></h4>
                </div>
                <div class="col-md-6 text-center text-md-end mt-3 mt-md-0">
                    <p class="text-muted small mb-0">&copy; <?= date('Y') ?> Srome. Developed for premium experience.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>