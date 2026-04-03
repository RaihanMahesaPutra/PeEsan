<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cara Sewa - Srome Console</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-white">

    <?php include 'navbar.php'; ?>

    <section class="py-5 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <h1 class="hero-heading">How to Rent,</h1>
                    <p class="hero-sub">Simple steps to get your favorite console delivered to your doorstep.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="pb-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="step-card">
                        <span class="step-number">Step 01</span>
                        <div class="step-icon"><i class="bi bi-search"></i></div>
                        <h4 class="fw-bold">Pilih Unit</h4>
                        <p class="text-muted small">Telusuri katalog kami dan pilih konsol favorit Anda yang tersedia.</p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="step-card">
                        <span class="step-number">Step 02</span>
                        <div class="step-icon"><i class="bi bi-calendar-event"></i></div>
                        <h4 class="fw-bold">Booking</h4>
                        <p class="text-muted small">Tentukan tanggal mulai dan durasi sewa. Sistem kami akan mengamankan stok untuk Anda.</p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="step-card">
                        <span class="step-number">Step 03</span>
                        <div class="step-icon"><i class="bi bi-credit-card-2-back"></i></div>
                        <h4 class="fw-bold">Payment</h4>
                        <p class="text-muted small">Lakukan pembayaran melalui transfer bank atau E-wallet dan upload buktinya.</p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="step-card">
                        <span class="step-number">Step 04</span>
                        <div class="step-icon"><i class="bi bi-controller"></i></div>
                        <h4 class="fw-bold">Play!</h4>
                        <p class="text-muted small">Admin akan memverifikasi dan barang siap Anda ambil atau kami kirimkan.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 border-top mt-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6 text-center">
                    <h2 class="fw-bold mb-4">Ready to play?</h2>
                    <p class="text-muted mb-5">Join our community of gamers and enjoy the best console experience today.</p>
                    <a href="index.php#katalog" class="btn-black">Browse Consoles.</a>
                </div>
            </div>
        </div>
    </section>

    <footer class="py-5 border-top bg-white mt-5">
        <div class="container text-center">
            <p class="text-muted small">&copy; <?= date('Y') ?> Srome. Minimalist Management System.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>