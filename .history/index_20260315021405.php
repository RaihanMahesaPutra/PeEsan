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
                        <a href="#faq" class="btn btn-outline-secondary btn-lg rounded-pill px-4">Baca Aturan</a>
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

    <section class="py-5 bg-light" id="katalog">
        <div class="container">
            <div class="text-center mb-5">
                <h6 class="text-primary fw-bold text-uppercase">Katalog Lengkap</h6>
                <h2 class="fw-bold">Siap Main Apa Hari Ini?</h2>
            </div>

            <div class="card shadow-sm border-0 mb-5 p-3 rounded-4 bg-white">
                <form method="GET" action="index.php#katalog" class="row g-2 align-items-center">
                    <div class="col-md-6">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="bi bi-search"></i></span>
                            <input type="text" name="cari" class="form-control bg-light border-0" placeholder="Cari konsol... (Cth: PS5)" value="<?= isset($_GET['cari']) ? $_GET['cari'] : '' ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <select name="platform" class="form-select bg-light border-0">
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
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100 fw-bold">Filter</button>
                    </div>
                </form>
            </div>

            <div class="row g-4">
                <?php
                $kondisi_query = "WHERE products.status = 'Aktif'";
                if (isset($_GET['cari']) && $_GET['cari'] != '') {
                    $cari = $_GET['cari'];
                    $kondisi_query .= " AND products.nama_jenis LIKE '%$cari%'";
                }
                if (isset($_GET['platform']) && $_GET['platform'] != '') {
                    $platform = $_GET['platform'];
                    $kondisi_query .= " AND products.platform_id = '$platform'";
                }

                $query = "SELECT products.*, platforms.nama_platform 
                          FROM products 
                          JOIN platforms ON products.platform_id = platforms.id_platform 
                          $kondisi_query ORDER BY products.id_barang DESC";
                
                $result = mysqli_query($koneksi, $query);

                if (mysqli_num_rows($result) > 0) {
                    while($row = mysqli_fetch_assoc($result)) {
                        ?>
                        <div class="col-lg-3 col-md-6 mb-4">
                            <div class="product-card h-100 bg-white">
                                <div class="img-placeholder" style="height: 200px; border-bottom: none; border-bottom-left-radius:0; border-bottom-right-radius:0;">
                                    <div>
                                        <i class="bi bi-joystick fs-1 text-muted"></i><br>
                                        <?= $row['nama_platform'] ?>
                                    </div>
                                </div>
                                <div class="card-body p-4 border border-top-0 rounded-bottom" style="border-radius: 15px;">
                                    <span class="badge bg-light text-dark border mb-2"><?= $row['nama_platform'] ?></span>
                                    <h5 class="card-title fw-bold"><?= $row['nama_jenis'] ?></h5>
                                    <p class="text-muted small mb-3 text-truncate"><?= $row['deskripsi'] ?></p>
                                    
                                    <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                                        <div>
                                            <span class="text-primary fw-bold fs-5">Rp <?= number_format($row['harga_sewa_per_hari']) ?></span><span class="small text-muted">/hari</span>
                                        </div>
                                        <a href="detail.php?id=<?= $row['id_barang'] ?>" class="btn btn-gaming btn-sm px-3 py-2 rounded-pill">Sewa</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo "<div class='col-12 text-center py-5 text-muted'><i class='bi bi-search display-1'></i><p class='mt-3'>Konsol tidak ditemukan.</p></div>";
                }
                ?>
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
                    <div class="testi-card border-0">
                        <div class="d-flex align-items-center mb-3">
                            <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;"><i class="bi bi-person-fill fs-4"></i></div>
                            <div><h6 class="fw-bold mb-0">Budi Santoso</h6><small class="text-muted">Gamer PS5</small></div>
                        </div>
                        <p class="fst-italic text-muted">"Unitnya mulus banget, stik enak dipake. Pelayanan juga ramah pol."</p>
                        <div class="text-warning small"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="testi-card border-0">
                        <div class="d-flex align-items-center mb-3">
                            <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;"><i class="bi bi-person-fill fs-4"></i></div>
                            <div><h6 class="fw-bold mb-0">Siti Aminah</h6><small class="text-muted">Mahasiswa</small></div>
                        </div>
                        <p class="fst-italic text-muted">"Harga paling murah dibanding rental lain. Recommended banget buat weekend!"</p>
                        <div class="text-warning small"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="testi-card border-0">
                        <div class="d-flex align-items-center mb-3">
                            <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;"><i class="bi bi-person-fill fs-4"></i></div>
                            <div><h6 class="fw-bold mb-0">Rizky Ramadhan</h6><small class="text-muted">Karyawan</small></div>
                        </div>
                        <p class="fst-italic text-muted">"Proses sewa gampang, ga ribet. Pesan lewat web langsung diantar."</p>
                        <div class="text-warning small"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-white" id="faq">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="text-center mb-5">
                        <h2 class="fw-bold">Penting Untuk Dibaca</h2>
                        <p class="text-muted">Syarat penyewaan dan pertanyaan yang sering diajukan.</p>
                    </div>

                    <div class="row g-4 mb-5">
                        <div class="col-md-6">
                            <div class="card h-100 border-0 shadow-sm rounded-4 bg-light">
                                <div class="card-body p-4">
                                    <h5 class="fw-bold text-primary mb-3"><i class="bi bi-card-checklist me-2"></i>Persyaratan Wajib</h5>
                                    <ul class="text-muted small lh-lg mb-0 ps-3">
                                        <li>Menyerahkan 2 identitas asli (KTP + KK/SIM/KTM).</li>
                                        <li>Identitas ditahan sebagai jaminan selama masa sewa.</li>
                                        <li>Nama akun web harus sama dengan nama identitas.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card h-100 border-0 shadow-sm rounded-4 bg-light">
                                <div class="card-body p-4">
                                    <h5 class="fw-bold text-danger mb-3"><i class="bi bi-exclamation-triangle me-2"></i>Denda & Kerusakan</h5>
                                    <ul class="text-muted small lh-lg mb-0 ps-3">
                                        <li>Keterlambatan didenda seharga sewa 1 hari penuh.</li>
                                        <li>Segel rusak / stik jebol wajib ganti rugi perbaikan.</li>
                                        <li>Pencurian unit akan diproses ke Kepolisian setempat.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <h4 class="fw-bold text-center mb-4">Tanya Jawab (FAQ)</h4>
                    <div class="accordion shadow-sm rounded-4" id="faqAccordion">
                        <div class="accordion-item border-0 border-bottom">
                            <h2 class="accordion-header"><button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">Apakah bisa diantar jemput?</button></h2>
                            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-muted small">Tentu bisa! Layanan antar jemput tersedia dengan ongkir disesuaikan tarif ojol dari lokasi toko kami.</div>
                            </div>
                        </div>
                        <div class="accordion-item border-0">
                            <h2 class="accordion-header"><button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">Bagaimana cara perpanjang sewa?</button></h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-muted small">Hubungi admin WhatsApp maksimal 6 jam sebelum sewa berakhir. Jika unit tidak di-booking orang lain, Anda cukup transfer biaya tambahannya.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="container py-5">
        <div class="cta-section text-center p-5 position-relative shadow-lg rounded-4">
            <h2 class="fw-bold mb-3 text-white">Siap Main Hari Ini?</h2>
            <p class="mb-4 text-white-50">Jangan sampai kehabisan slot. Booking konsol favoritmu sekarang!</p>
            <a href="#katalog" class="btn btn-light rounded-pill px-5 fw-bold text-primary shadow">Sewa Sekarang</a>
        </div>
    </section>

    <?php include 'footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>