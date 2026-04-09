<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paket Sewa - Srome Console</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #fafafa; }
        body > div.container:nth-of-type(1) { padding-top: 130px !important; }

        .paket-card { background: #fff; border-radius: 24px; border: 1px solid #eaeaea; transition: 0.4s; padding: 40px 20px; position: relative; overflow: hidden; }
        .paket-card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(0,0,0,0.06); border-color: #ddd; }

        /* Premium Sultan Card */
        .paket-premium { background: #000 !important; color: #fff !important; border: 1px solid #222 !important; box-shadow: 0 20px 40px rgba(0,0,0,0.15); }
        .paket-premium:hover { transform: translateY(-10px); box-shadow: 0 25px 50px rgba(0,0,0,0.25); border-color: #444 !important; }

        .harga { font-size: 2.5rem; font-weight: 800; letter-spacing: -1.5px; margin: 15px 0; color: #000; }
        .paket-premium .harga { color: #fff; }
        
        .list-fitur li { margin-bottom: 12px; display: flex; align-items: center; font-size: 0.95rem; justify-content: start; }
        .list-fitur i { margin-right: 12px; font-size: 1.2rem; }

        .btn-black { background: #000; color: #fff; padding: 12px 24px; border-radius: 50px; font-weight: 600; transition: 0.3s; display: block; width: 100%; border: 1px solid #000; text-decoration: none;}
        .btn-black:hover { background: #333; color: #fff; }
        
        .btn-white { background: #fff !important; color: #000 !important; padding: 12px 24px; border-radius: 50px; font-weight: 600; transition: 0.3s; display: block; width: 100%; border: none; text-decoration: none;}
        .btn-white:hover { background: #f0f0f0 !important; }
        
        .badge-populer { position: absolute; top: 0; left: 50%; transform: translateX(-50%); background: #fff !important; color: #000 !important; padding: 6px 20px; font-size: 0.75rem; font-weight: 700; border-bottom-left-radius: 12px; border-bottom-right-radius: 12px; }

        /* Khusus Dark Mode Paket Sultan */
        [data-bs-theme="dark"] .paket-premium { box-shadow: 0 0 30px rgba(255, 255, 255, 0.05); }
        [data-bs-theme="dark"] .paket-premium:hover { box-shadow: 0 0 40px rgba(255, 255, 255, 0.1); }
    </style>
</head>

<body>

    <?php include 'navbar.php'; ?>

    <div class="container py-4 mb-5">

        <div class="text-center mb-5 pb-3 mt-5">
            <span class="badge bg-secondary bg-opacity-10 text-muted rounded-pill px-3 py-2 mb-3 fw-medium">Pricing Plan</span>
            <h2 class="fw-bold display-5 mb-2 text-dark">Paket Sewa Konsol.</h2>
            <p class="text-muted fs-5">Pilih paket durasi yang paling cocok untuk gaya bermain Anda.</p>
        </div>

        <div class="row g-4 justify-content-center">

            <div class="col-lg-3 col-md-6">
                <div class="paket-card text-center h-100 d-flex flex-column">
                    <h5 class="fw-bold mb-1 text-dark">Paket Hemat</h5>
                    <p class="text-muted small">Durasi 3 Jam</p>
                    <div class="harga text-dark">Rp 30k</div>
                    <hr class="opacity-10 my-4 border-secondary">
                    
                    <ul class="list-unstyled list-fitur text-muted mb-4 flex-grow-1 mx-auto" style="width: fit-content;">
                        <li><i class="bi bi-check-circle-fill text-dark"></i> <span class="text-start">1 Unit PlayStation</span></li>
                        <li><i class="bi bi-check-circle-fill text-dark"></i> <span class="text-start">2 Stick Controller</span></li>
                        <li><i class="bi bi-check-circle-fill text-dark"></i> <span class="text-start">Game Bebas Pilih</span></li>
                    </ul>
                    <a href="katalog.php" class="btn-black mt-auto">Pilih Paket</a>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="paket-card text-center h-100 d-flex flex-column">
                    <h5 class="fw-bold mb-1 text-dark">Paket Seru</h5>
                    <p class="text-muted small">Durasi 6 Jam</p>
                    <div class="harga text-dark">Rp 50k</div>
                    <hr class="opacity-10 my-4 border-secondary">
                    
                    <ul class="list-unstyled list-fitur text-muted mb-4 flex-grow-1 mx-auto" style="width: fit-content;">
                        <li><i class="bi bi-check-circle-fill text-dark"></i> <span class="text-start">1 Unit PlayStation</span></li>
                        <li><i class="bi bi-check-circle-fill text-dark"></i> <span class="text-start">2 Stick Controller</span></li>
                        <li><i class="bi bi-check-circle-fill text-dark"></i> <span class="text-start">Game Bebas Pilih</span></li>
                        <li><i class="bi bi-check-circle-fill text-dark"></i> <span class="text-start">Gratis Instal Game</span></li>
                    </ul>
                    <a href="katalog.php" class="btn-black mt-auto">Pilih Paket</a>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="paket-card text-center h-100 d-flex flex-column">
                    <h5 class="fw-bold mb-1 text-dark">Paket Puas</h5>
                    <p class="text-muted small">Durasi 12 Jam</p>
                    <div class="harga text-dark">Rp 90k</div>
                    <hr class="opacity-10 my-4 border-secondary">
                    
                    <ul class="list-unstyled list-fitur text-muted mb-4 flex-grow-1 mx-auto" style="width: fit-content;">
                        <li><i class="bi bi-check-circle-fill text-dark"></i> <span class="text-start">1 Unit PlayStation</span></li>
                        <li><i class="bi bi-check-circle-fill text-dark"></i> <span class="text-start">2 Stick Controller</span></li>
                        <li><i class="bi bi-check-circle-fill text-dark"></i> <span class="text-start">Game Bebas Pilih</span></li>
                        <li><i class="bi bi-check-circle-fill text-dark"></i> <span class="text-start">Gratis Instal Game</span></li>
                        <li><i class="bi bi-check-circle-fill text-dark"></i> <span class="text-start">Support 24 Jam</span></li>
                    </ul>
                    <a href="katalog.php" class="btn-black mt-auto">Pilih Paket</a>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="paket-card paket-premium text-center h-100 d-flex flex-column">
                    <div class="badge-populer text-uppercase shadow-sm">Most Popular</div>
                    <h5 class="fw-bold mb-1 mt-3">Paket Sultan</h5>
                    <p class="text-white-50 small">Durasi 24 Jam</p>
                    <div class="harga">Rp 150k</div>
                    <hr class="opacity-25 my-4 border-light">
                    
                    <ul class="list-unstyled list-fitur text-white-50 mb-4 flex-grow-1 mx-auto" style="width: fit-content;">
                        <li><i class="bi bi-check-circle-fill text-success"></i> <span class="text-start text-white">1 Unit PlayStation</span></li>
                        <li><i class="bi bi-check-circle-fill text-success"></i> <span class="text-start text-white">2 Stick Controller</span></li>
                        <li><i class="bi bi-check-circle-fill text-success"></i> <span class="text-start text-white">Game Bebas</span></li>
                        <li><i class="bi bi-check-circle-fill text-success"></i> <span class="text-start text-white">Gratis Instal</span></li>
                        <li><i class="bi bi-check-circle-fill text-success"></i> <span class="text-start fw-bold text-white">Bonus Game Baru</span></li>
                    </ul>
                    <a href="katalog.php" class="btn-white mt-auto">Sewa Sekarang</a>
                </div>
            </div>

        </div>
    </div>

    <?php include 'footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>