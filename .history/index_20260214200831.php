<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rental PS4 & PS5 - Main Sepuasnya!</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <?php include 'navbar.php'; ?>

    <section class="hero-section d-flex align-items-center">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <span class="badge bg-light text-primary mb-3 px-3 py-2 rounded-pill border fw-bold">🚀 Rental Console #1</span>
                    <h1 class="display-4 hero-title mb-3">Game Console Rental</h1>
                    <p class="lead text-secondary mb-4">Sewa PS4 & PS5 berkualitas dengan harga terjangkau. Unit terawat, stik responsif, siap antar jemput.</p>
                    <div class="d-flex gap-2">
                        <a href="#katalog" class="btn btn-gaming btn-lg">Sewa Sekarang</a>
                        <a href="#katalog" class="btn btn-outline-secondary btn-lg rounded-pill px-4">Lihat Harga</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="img-placeholder" style="height: 400px; width: 100%;">
                        <div>
                            <i class="bi bi-controller fs-1"></i><br>
                            [AREA GAMBAR HERO]<br>
                            (Stik PS Melayang)
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-white">
        <div class="container">
            <div class="row g-4 text-center">
                <div class="col-md-3 col-6">
                    <div class="p-3">
                        <div class="icon-box"><i class="bi bi-shield-check"></i></div>
                        <h6 class="fw-bold">Kualitas Terbaik</h6>
                        <p class="small text-muted">Unit original & terawat</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="p-3">
                        <div class="icon-box"><i class="bi bi-tag"></i></div>
                        <h6 class="fw-bold">Harga Terjangkau</h6>
                        <p class="small text-muted">Ramah di kantong pelajar</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="p-3">
                        <div class="icon-box"><i class="bi bi-geo-alt"></i></div>
                        <h6 class="fw-bold">Siap Antar</h6>
                        <p class="small text-muted">Layanan delivery cepat</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="p-3">
                        <div class="icon-box"><i class="bi bi-whatsapp"></i></div>
                        <h6 class="fw-bold">Fast Response</h6>
                        <p class="small text-muted">Admin siap 24 jam</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5" id="katalog">
        <div class="container">
            <div class="text-center mb-5">
                <h6 class="text-primary fw-bold text-uppercase">Pilihan Konsol</h6>
                <h2 class="fw-bold">Siap Main Apa Hari Ini?</h2>
            </div>

            <div class="row">
                <?php
                // Query ambil 3 barang terbaru (Pastikan tabel products ada isinya)
                $query = "SELECT products.*, platforms.nama_platform 
                          FROM products 
                          JOIN platforms ON products.platform_id = platforms.id_platform 
                          WHERE products.status = 'Aktif'
                          ORDER BY id_barang DESC LIMIT 3";
                $result = mysqli_query($koneksi, $query);

                if (mysqli_num_rows($result) > 0) {
                    while($row = mysqli_fetch_assoc($result)) {
                        ?>
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="product-card h-100">
                                <div class="img-placeholder" style="height: 220px;">
                                    <div>
                                        <i class="bi bi-joystick fs-1 text-muted"></i><br>
                                        [FOTO PRODUK]<br>
                                        <?= $row['nama_platform'] ?>
                                    </div>
                                </div>
                                
                                <div class="card-body p-4">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge bg-light text-dark border"><?= $row['nama_platform'] ?></span>
                                        <small class="text-success fw-bold"><i class="bi bi-check-circle-fill"></i> Tersedia</small>
                                    </div>
                                    <h5 class="card-title fw-bold"><?= $row['nama_jenis'] ?></h5>
                                    <p class="text-muted small mb-3 text-truncate"><?= $row['deskripsi'] ?></p>
                                    
                                    <hr class="my-3 text-muted opacity-25">
                                    
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <span class="text-muted small d-block">Harga Sewa</span>
                                            <span class="text-primary fw-bold fs-5">Rp <?= number_format($row['harga_sewa_per_hari']) ?></span><span class="small text-muted">/hari</span>
                                        </div>
                                        <a href="detail.php?id=<?= $row['id_barang'] ?>" class="btn btn-primary rounded-pill btn-sm px-4">Sewa</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo "<div class='col-12 text-center py-5 text-muted bg-light rounded'>⚠️ Belum ada data konsol di database.</div>";
                }
                ?>
            </div>
            
            <div class="text-center mt-4">
                <a href="#" class="btn btn-outline-dark rounded-pill px-5 py-2">Lihat Semua Konsol</a>
            </div>
        </div>
    </section>

    <section class="py-5 bg-white">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Cara Sewa Mudah</h2>
            </div>
            <div class="row text-center">
                <div class="col-6 col-lg-3 mb-4">
                    <div class="display-4 text-primary mb-2"><i class="bi bi-search"></i></div>
                    <h6 class="fw-bold">1. Pilih Konsol</h6>
                </div>
                <div class="col-6 col-lg-3 mb-4">
                    <div class="display-4 text-primary mb-2"><i class="bi bi-calendar-check"></i></div>
                    <h6 class="fw-bold">2. Tentukan Tanggal</h6>
                </div>
                <div class="col-6 col-lg-3 mb-4">
                    <div class="display-4 text-primary mb-2"><i class="bi bi-wallet2"></i></div>
                    <h6 class="fw-bold">3. Pembayaran</h6>
                </div>
                <div class="col-6 col-lg-3 mb-4">
                    <div class="display-4 text-primary mb-2"><i class="bi bi-controller"></i></div>
                    <h6 class="fw-bold">4. Mainkan!</h6>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="fw-bold text-center mb-5">Kata Mereka 👋</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="testi-card">
                        <div class="d-flex align-items-center mb-3">
                            <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                <i class="bi bi-person-fill fs-4"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0">Budi Santoso</h6>
                                <small class="text-muted">Gamer PS5</small>
                            </div>
                        </div>
                        <p class="fst-italic text-muted">"Unitnya mulus banget, stik enak dipake. Pelayanan juga ramah pol."</p>
                        <div class="text-warning small"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="testi-card">
                        <div class="d-flex align-items-center mb-3">
                            <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                <i class="bi bi-person-fill fs-4"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0">Siti Aminah</h6>
                                <small class="text-muted">Mahasiswa</small>
                            </div>
                        </div>
                        <p class="fst-italic text-muted">"Harga paling murah dibanding rental lain. Recommended banget buat weekend!"</p>
                        <div class="text-warning small"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="testi-card">
                        <div class="d-flex align-items-center mb-3">
                            <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                <i class="bi bi-person-fill fs-4"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0">Rizky Ramadhan</h6>
                                <small class="text-muted">Karyawan</small>
                            </div>
                        </div>
                        <p class="fst-italic text-muted">"Proses sewa gampang, ga ribet. Pesan lewat web langsung diantar."</p>
                        <div class="text-warning small"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="container py-5">
        <div class="cta-section text-center p-5 position-relative">
            <h2 class="fw-bold mb-3">Siap Main Hari Ini?</h2>
            <p class="mb-4 text-white-50">Jangan sampai kehabisan slot. Booking konsol favoritmu sekarang!</p>
            <a href="#katalog" class="btn btn-light rounded-pill px-5 fw-bold text-primary shadow">Sewa Sekarang</a>
        </div>
    </section>

    <footer class="bg-dark text-white py-5 mt-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <h5 class="fw-bold mb-3"><i class="bi bi-controller"></i> RentalPS</h5>
                    <p class="text-white-50 small">Platform penyewaan konsol game terpercaya dengan unit terlengkap dan harga bersahabat.</p>
                </div>
                <div class="col-md-4">
                    <h6 class="fw-bold mb-3">Kontak</h6>
                    <ul class="list-unstyled text-white-50 small">
                        <li class="mb-2"><i class="bi bi-whatsapp me-2"></i> 0812-3456-7890</li>
                        <li class="mb-2"><i class="bi bi-envelope me-2"></i> admin@rentalps.com</li>
                        <li class="mb-2"><i class="bi bi-geo-alt me-2"></i> Jl. Pemuda No. 1, Semarang</li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6 class="fw-bold mb-3">Sosial Media</h6>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-white"><i class="bi bi-instagram fs-5"></i></a>
                        <a href="#" class="text-white"><i class="bi bi-facebook fs-5"></i></a>
                        <a href="#" class="text-white"><i class="bi bi-twitter fs-5"></i></a>
                    </div>
                </div>
            </div>
            <hr class="border-secondary my-4">
            <div class="text-center small text-white-50">
                &copy; <?= date('Y') ?> Rental PS Project. Created by You.
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>