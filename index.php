<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PeEsan - Premium Rental Experience</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    
    <style>
        body > section:nth-of-type(1), 
        body > div.container:nth-of-type(1) { padding-top: 130px !important; }
        
        body { font-family: 'Poppins', sans-serif; background-color: #fafafa; }
        .hero-section { position: relative; padding: 120px 0 160px; overflow: hidden; background: #fff; }
        .hero-heading { font-size: 3.5rem; font-weight: 800; line-height: 1.1; margin-bottom: 20px; letter-spacing: -1px; }
        .hero-sub { font-size: 1.1rem; max-width: 500px; margin-bottom: 30px; }
        
        .btn-black { background: #000; color: #fff; padding: 12px 30px; border-radius: 50px; text-decoration: none; font-weight: 600; transition: 0.3s; border: 1px solid #000; display: inline-block; }
        .btn-black:hover { background: #333; color: #fff; transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        .btn-outline-black { background: transparent; color: #000; padding: 12px 30px; border-radius: 50px; text-decoration: none; font-weight: 600; transition: 0.3s; border: 2px solid #000; display: inline-block; }
        .btn-outline-black:hover { background: #000; color: #fff; }

        .search-card { background: #fff; border-radius: 24px; padding: 30px; box-shadow: 0 20px 40px rgba(0,0,0,0.06); margin-top: -80px; position: relative; z-index: 10; border: 1px solid #f0f0f0; }
        
        .product-card { background: #fff; border-radius: 20px; padding: 25px; border: 1px solid #eee; transition: 0.3s; display: flex; flex-direction: column; }
        .product-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,0.05); }
        .card-img-container { height: 160px; background: #f8f9fa; border-radius: 15px; display: flex; align-items: center; justify-content: center; position: relative; }
        
        .category-card { background: #fff; border-radius: 20px; padding: 20px; text-align: center; border: 1px solid #eee; transition: 0.3s; cursor: pointer; text-decoration: none; color: #000; display: block; }
        .category-card:hover { background: #000; color: #fff; transform: translateY(-5px); }
        .category-card:hover .cat-icon { color: #fff !important; }
        
        .promo-card { border-radius: 20px; padding: 30px; color: #fff; position: relative; overflow: hidden; border: none; }
        .promo-bg-1 { background: linear-gradient(135deg, #000000, #434343); }
        .promo-bg-2 { background: linear-gradient(135deg, #6f42c1, #0dcaf0); }

        .bubble { position: absolute; border-radius: 50%; background: linear-gradient(135deg, rgba(13,202,240,0.1), rgba(111,66,193,0.1)); filter: blur(40px); z-index: 1; }
        .bubble-1 { width: 400px; height: 400px; top: -100px; left: -100px; }
        .bubble-2 { width: 500px; height: 500px; bottom: -200px; right: -100px; }
        .content-z { position: relative; z-index: 2; }
        
       	/* Dark Mode Overrides untuk Index */
        [data-bs-theme="dark"] body { background-color: #0b0b0b; color: #e0e0e0; }
        [data-bs-theme="dark"] .hero-section { background: #0b0b0b; }
        [data-bs-theme="dark"] .hero-heading { color: #fff; }
        [data-bs-theme="dark"] .text-dark { color: #fff !important; }

        /* Card & Search Box */
        [data-bs-theme="dark"] .search-card,
        [data-bs-theme="dark"] .product-card,
        [data-bs-theme="dark"] .category-card,
        [data-bs-theme="dark"] .card.bg-light { 
            background-color: #161616 !important; 
            border-color: #2a2a2a !important; 
        }

        /* Category Card Text & Icon */
        [data-bs-theme="dark"] .category-card { color: #fff; }
        [data-bs-theme="dark"] .cat-icon { color: #fff !important; }

        /* Section Backgrounds */
        [data-bs-theme="dark"] section[style*="background: #fff"],
        [data-bs-theme="dark"] section[style*="background: #f8f9fa"],
        [data-bs-theme="dark"] .bg-white { 
            background-color: #0b0b0b !important; 
        }

        /* Tombol */
        [data-bs-theme="dark"] .btn-black { background: #fff; color: #000; border-color: #fff; }
        [data-bs-theme="dark"] .btn-black:hover { background: #ccc; }
        [data-bs-theme="dark"] .btn-outline-black { border-color: #fff; color: #fff; }
        /* Penyesuaian Badge Premium di Beranda */
        [data-bs-theme="dark"] .badge.bg-light.text-dark {
            background-color: rgba(255, 255, 255, 0.1) !important; /* Latar belakang transparan tipis */
            color: #f8f9fa !important; /* Warna teks putih cerah */
            border: 1px solid rgba(255, 255, 255, 0.2) !important; /* Border halus */
        }

        /* Opsional: Membuat ikon bintang tetap kuning emas */
        [data-bs-theme="dark"] .bi-star-fill.text-warning {
            color: #ffc107 !important; 
            filter: drop-shadow(0 0 5px rgba(255, 193, 7, 0.4));
        }
    </style>
</head>
<body>

    <?php include 'navbar.php'; ?>

    <section class="hero-section">
        <div class="bubble bubble-1"></div>
        <div class="bubble bubble-2"></div>
        <div class="container content-z"> 
            <div class="row align-items-center"> 
                <div class="col-lg-7"> 
                    <div class="badge bg-light text-dark border rounded-pill px-3 py-2 fw-medium mb-3"> 
                        <i class="bi bi-star-fill text-warning me-1"></i> Premium Console Rental 
                    </div> 
                    <h1 class="hero-heading">Professional <br> Rental Experience.</h1> 
                    <p class="hero-sub text-muted">High quality custom gaming experience for your needs. Sewa PlayStation terbaru dengan proses cepat, aman, dan terpercaya.</p> 
                    <div class="d-flex gap-3"> <a href="#katalog" class="btn-black">Get Started</a> </div> 
                </div>
                <div class="col-lg-5 text-center position-relative mt-5 mt-lg-0 d-none d-lg-block"> 
                    <i class="bi bi-controller text-dark" style="font-size: 16rem; opacity: 0.9; transform: rotate(-15deg); display: inline-block;"></i> 
                </div> 
            </div> 
        </div>
    </section>

    <section class="container">
        <div class="search-card">
            <form action="katalog.php" method="GET" class="row g-3 align-items-end">
                <div class="col-lg-4 col-md-6">
                    <label class="form-label fw-bold small text-uppercase text-muted">Cari Barang</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="bi bi-search"></i></span>
                        <input type="text" name="cari" class="form-control bg-light border-0" placeholder="Cth: PS5, Controller...">
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <label class="form-label fw-bold small text-uppercase text-muted">Kategori</label>
                    <select name="platform" class="form-select bg-light border-0">
                        <option value="">Semua Kategori</option>
                        <?php
                        $sql_p = mysqli_query($koneksi, "SELECT * FROM platforms");
                        while($p = mysqli_fetch_array($sql_p)) { echo "<option value='{$p['id_platform']}'>{$p['nama_platform']}</option>"; }
                        ?>
                    </select>
                </div>
                <div class="col-lg-3 col-md-8">
                    <label class="form-label fw-bold small text-uppercase text-muted">Filter Harga Maksimal</label>
                    <select name="harga_max" class="form-select bg-light border-0">
                        <option value="">Tanpa Batas</option>
                        <option value="100000">Di bawah Rp 100.000</option>
                        <option value="200000">Di bawah Rp 200.000</option>
                    </select>
                </div>
                <div class="col-lg-2 col-md-4">
                    <button type="submit" class="btn-black w-100 py-2"><i class="bi bi-funnel me-1"></i> Cari</button>
                </div>
            </form>
        </div>
    </section>

    <section class="py-5 mt-4">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold mb-0">Kategori Rental</h2>
                <p class="text-muted">Pilih sesuai kebutuhan gaming Anda.</p>
            </div>
            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-3">
                <div class="col">
                    <a href="katalog.php?cari=PlayStation" class="category-card shadow-sm">
                        <i class="bi bi-playstation fs-1 text-dark cat-icon d-block mb-2"></i>
                        <span class="fw-bold">PlayStation</span>
                    </a>
                </div>
                <div class="col">
                    <a href="katalog.php?cari=Controller" class="category-card shadow-sm">
                        <i class="bi bi-controller fs-1 text-dark cat-icon d-block mb-2"></i>
                        <span class="fw-bold">Controller</span>
                    </a>
                </div>
                <div class="col">
                    <a href="katalog.php?cari=Game" class="category-card shadow-sm">
                        <i class="bi bi-disc fs-1 text-dark cat-icon d-block mb-2"></i>
                        <span class="fw-bold">Game Fisik</span>
                    </a>
                </div>
                <div class="col">
                    <a href="katalog.php?cari=Paket" class="category-card shadow-sm">
                        <i class="bi bi-tv fs-1 text-dark cat-icon d-block mb-2"></i>
                        <span class="fw-bold">Paket + TV</span>
                    </a>
                </div>
                <div class="col">
                    <a href="katalog.php?cari=Aksesoris" class="category-card shadow-sm">
                        <i class="bi bi-headset fs-1 text-dark cat-icon d-block mb-2"></i>
                        <span class="fw-bold">Aksesoris</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5" id="katalog" style="background: #fff;">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <h2 class="fw-bold mb-0">Rekomendasi Populer.</h2>
                    <p class="text-muted mb-0">Konsol yang tersedia untuk Anda sewa.</p>
                </div>
                <a href="katalog.php" class="text-dark fw-bold text-decoration-none border-bottom border-dark pb-1 d-none d-md-block">Lihat Semua</a>
            </div>

            <div class="row g-4">
                <?php
                // Query yang disinkronkan dengan Admin: Munculkan produk meski stok unit fisik kosong
                $query = "SELECT products.*, platforms.nama_platform, 
                          SUM(CASE WHEN inventories.status_ketersediaan = 'Tersedia' THEN 1 ELSE 0 END) as total_ready
                          FROM products 
                          JOIN platforms ON products.platform_id = platforms.id_platform 
                          LEFT JOIN inventories ON products.id_barang = inventories.jenis_id
                          WHERE products.status = 'Aktif' 
                          GROUP BY products.id_barang
                          ORDER BY products.id_barang DESC LIMIT 4";

                $result = mysqli_query($koneksi, $query);

                if (mysqli_num_rows($result) > 0) {
                    while($row = mysqli_fetch_assoc($result)) {
                        $foto = "uploads/produk/" . $row['gambar_produk'];
                        $ada_foto = (!empty($row['gambar_produk']) && file_exists($foto));
                        $ready_unit = $row['total_ready'];
                        ?>
                        <div class="col-lg-3 col-md-6">
                            <div class="product-card h-100">
                                <div class="card-img-container mb-3 position-relative overflow-hidden" style="border-radius: 12px;">
                                    <?php if($ada_foto): ?>
                                        <img src="<?= $foto ?>" alt="<?= $row['nama_jenis'] ?>" class="w-100 h-100" style="object-fit: cover;">
                                    <?php else: ?>
                                        <i class="bi bi-joystick display-4 text-muted opacity-25"></i>
                                    <?php endif; ?>

                                    <?php if($ready_unit > 0): ?>
                                        <span class="position-absolute top-0 end-0 m-2 badge bg-success bg-opacity-10 text-success rounded-pill px-2">
                                            Ready: <?= $ready_unit ?> Unit
                                        </span>
                                    <?php else: ?>
                                        <span class="position-absolute top-0 end-0 m-2 badge bg-danger bg-opacity-10 text-danger rounded-pill px-2">
                                            Stok Habis
                                        </span>
                                    <?php endif; ?>
                                </div>

                                <span class="text-muted small fw-bold text-uppercase d-block mb-1"><?= $row['nama_platform'] ?></span>
                                <h5 class="fw-bold mb-3"><?= $row['nama_jenis'] ?></h5>

                                <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                    <div>
                                        <span class="fw-bold fs-6">Rp <?= number_format($row['harga_sewa_per_hari']) ?></span><small class="text-muted">/hari</small>
                                    </div>
                                    <a href="detail.php?id=<?= $row['id_barang'] ?>" class="btn-black btn-sm px-3 py-1">Detail</a>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo "<div class='col-12 text-center text-muted py-5'>Maaf, saat ini belum ada produk yang tersedia.</div>";
                }
                ?>
            </div>
            <div class="text-center mt-4 d-block d-md-none">
                <a href="katalog.php" class="btn-outline-black w-100">Lihat Semua Katalog</a>
            </div>
        </div>
    </section>


    <section class="py-5 bg-white">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Cara Menyewa</h2>
                <p class="text-muted">Proses mudah dan cepat dalam 4 langkah.</p>
            </div>
            <div class="row text-center position-relative">
                <div class="d-none d-lg-block position-absolute top-25 start-0 w-100 border-top border-2 border-dashed" style="z-index: 0; border-color: #eee !important; margin-top: 40px;"></div>
                
                <div class="col-lg-3 col-6 mb-4 position-relative z-index-1">
                    <div class="bg-dark text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3 shadow" style="width: 80px; height: 80px;">
                        <h3 class="mb-0 fw-bold">1</h3>
                    </div>
                    <h6 class="fw-bold">Pilih PlayStation</h6>
                    <p class="small text-muted px-2">Pilih konsol atau paket yang Anda inginkan di katalog.</p>
                </div>
                <div class="col-lg-3 col-6 mb-4 position-relative z-index-1">
                    <div class="bg-dark text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3 shadow" style="width: 80px; height: 80px;">
                        <h3 class="mb-0 fw-bold">2</h3>
                    </div>
                    <h6 class="fw-bold">Tentukan Tanggal</h6>
                    <p class="small text-muted px-2">Pilih tanggal mulai dan durasi penyewaan barang.</p>
                </div>
                <div class="col-lg-3 col-6 mb-4 position-relative z-index-1">
                    <div class="bg-dark text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3 shadow" style="width: 80px; height: 80px;">
                        <h3 class="mb-0 fw-bold">3</h3>
                    </div>
                    <h6 class="fw-bold">Pembayaran</h6>
                    <p class="small text-muted px-2">Transfer via Bank atau E-Wallet sesuai tagihan.</p>
                </div>
                <div class="col-lg-3 col-6 mb-4 position-relative z-index-1">
                    <div class="bg-dark text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3 shadow" style="width: 80px; height: 80px;">
                        <h3 class="mb-0 fw-bold">4</h3>
                    </div>
                    <h6 class="fw-bold">Siap Dimainkan</h6>
                    <p class="small text-muted px-2">Ambil barang di toko atau tunggu kurir kami mengantar.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5" style="background: #f8f9fa;">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Kenapa Sewa di Sini?</h2>
            </div>
            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-4 text-center">
                <div class="col">
                    <i class="bi bi-playstation display-4 text-primary mb-3 d-block"></i>
                    <h6 class="fw-bold">PlayStation Terbaru</h6>
                </div>
                <div class="col">
                    <i class="bi bi-phone-vibrate display-4 text-primary mb-3 d-block"></i>
                    <h6 class="fw-bold">Booking Online</h6>
                </div>
                <div class="col">
                    <i class="bi bi-tag display-4 text-primary mb-3 d-block"></i>
                    <h6 class="fw-bold">Harga Terjangkau</h6>
                </div>
                <div class="col">
                    <i class="bi bi-tools display-4 text-primary mb-3 d-block"></i>
                    <h6 class="fw-bold">Barang Terawat</h6>
                </div>
                <div class="col">
                    <i class="bi bi-truck display-4 text-primary mb-3 d-block"></i>
                    <h6 class="fw-bold">Antar Jemput</h6>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-white">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <h2 class="fw-bold mb-0">Kata Pelanggan.</h2>
                    <p class="text-muted mb-0">Ribuan gamers telah membuktikan pelayanan kami.</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm p-4 h-100 rounded-4 bg-light">
                        <div class="d-flex align-items-center mb-3">
                            <img src="https://ui-avatars.com/api/?name=Dimas&background=000&color=fff" class="rounded-circle me-3" width="50">
                            <div>
                                <h6 class="fw-bold mb-0">Dimas Anggara</h6>
                                <div class="text-warning small"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
                            </div>
                        </div>
                        <p class="text-muted fst-italic mb-0">"PS nya bersih banget, stiknya responsif gak ada yang drift. Proses sewa online lewat web cepet banget!"</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm p-4 h-100 rounded-4 bg-light">
                        <div class="d-flex align-items-center mb-3">
                            <img src="https://ui-avatars.com/api/?name=Rizky&background=000&color=fff" class="rounded-circle me-3" width="50">
                            <div>
                                <h6 class="fw-bold mb-0">Rizky Aditya</h6>
                                <div class="text-warning small"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i></div>
                            </div>
                        </div>
                        <p class="text-muted fst-italic mb-0">"Ambil paket PS4 + TV buat acara nginep bareng temen kos. Harga bersahabat banget buat kantong mahasiswa."</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm p-4 h-100 rounded-4 bg-light">
                        <div class="d-flex align-items-center mb-3">
                            <img src="https://ui-avatars.com/api/?name=Nadia&background=000&color=fff" class="rounded-circle me-3" width="50">
                            <div>
                                <h6 class="fw-bold mb-0">Nadia Safira</h6>
                                <div class="text-warning small"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
                            </div>
                        </div>
                        <p class="text-muted fst-italic mb-0">"Barang langsung diantar ke rumah tepat waktu. Adminnya ramah banget pas ditanya-tanya soal game. Recommended!"</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5" id="faq">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-5">
                <div>
                    <h2 class="fw-bold mb-0">Terms & FAQ.</h2>
                    <p class="text-muted">Important rules and frequently asked questions.</p>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="product-card h-100" style="background: #000; color: #fff;">
                        <h4 class="fw-bold mb-4 text-white"><i class="bi bi-shield-exclamation me-2"></i> Rental Rules</h4>
                        <ul class="list-unstyled mb-0 lh-lg" style="font-size: 0.95rem;">
                            <li class="mb-3 border-bottom border-secondary pb-2">
                                <i class="bi bi-check2-circle text-info me-2"></i> Wajib tahan 2 identitas asli (KTP/SIM/KTM) selama masa sewa.
                            </li>
                            <li class="mb-3 border-bottom border-secondary pb-2">
                                <i class="bi bi-check2-circle text-info me-2"></i> Nama pemesan wajib sama dengan identitas.
                            </li>
                            <li class="mb-3 border-bottom border-secondary pb-2">
                                <i class="bi bi-x-circle text-danger me-2"></i> Keterlambatan dikenakan denda seharga 1 hari sewa penuh.
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-x-circle text-danger me-2"></i> Kerusakan fisik (stik drift/segel rusak) wajib ganti rugi.
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item border-0 mb-3 product-card p-2">
                            <h2 class="accordion-header">
                                <button class="accordion-button bg-transparent fw-bold text-dark shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                    Apakah bisa diantar jemput ke rumah?
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-muted pt-0 border-top mt-2">
                                    Tentu bisa! Kami menyediakan layanan *Fast Delivery*. Biaya ongkos kirim akan disesuaikan dengan jarak dari lokasi toko kami.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item border-0 product-card p-2">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed bg-transparent fw-bold text-dark shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                    Bagaimana jika ingin memperpanjang masa sewa?
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-muted pt-0 border-top mt-2">
                                    Harap hubungi Admin via WhatsApp maksimal 6 jam sebelum waktu sewa habis.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 mb-5">
        <div class="container">
            <div class="card border-0 text-center text-white rounded-4 overflow-hidden shadow-lg p-5" style="background: #000;">
                <div class="position-relative z-2">
                    <h2 class="display-5 fw-bold mb-3">Siap Main PlayStation?</h2>
                    <p class="lead text-white-50 mb-4">Ribuan jam gameplay menanti Anda. Pesan sekarang sebelum kehabisan slot.</p>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="katalog.php" class="btn btn-outline-light fw-bold rounded-pill px-5 py-3">Sewa Sekarang</a>
                        <a href="syarat.php" class="btn btn-outline-light rounded-pill px-5 py-3">Baca Aturan</a>
                    </div>
                </div>
                <div class="position-absolute top-50 start-50 translate-middle w-100 h-100" style="background: radial-gradient(circle, rgba(111,66,193,0.3) 0%, transparent 70%); z-index: 1;"></div>
            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>