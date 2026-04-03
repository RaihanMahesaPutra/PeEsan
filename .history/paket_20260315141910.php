<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>

<title>Paket Sewa - Rental PS</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="assets/css/style.css">

<style>

.paket-card{
transition:0.3s;
border-radius:18px;
}

.paket-card:hover{
transform:translateY(-6px);
box-shadow:0 15px 35px rgba(0,0,0,0.1);
}

.harga{
font-size:28px;
font-weight:700;
color:#6f42c1;
}

</style>

</head>


<body class="bg-light">

<?php include 'navbar.php'; ?>

<div class="container py-5 mt-5">

<div class="text-center mb-5">

<h2 class="fw-bold">
<i class="bi bi-controller text-primary"></i> Paket Sewa PlayStation
</h2>

<p class="text-muted">
Pilih paket sewa yang sesuai dengan kebutuhan bermain kamu
</p>

</div>

<div class="row g-4">


<!-- Paket 3 Jam -->
<div class="col-md-3">

<div class="card paket-card border-0 shadow-sm text-center p-4">

<h5 class="fw-bold mb-2">Paket Hemat</h5>

<p class="text-muted small">Durasi 3 Jam</p>

<div class="harga mb-3">
Rp30.000
</div>

<ul class="list-unstyled text-muted small mb-4">

<li>✔ 1 Unit PlayStation</li>

<li>✔ 2 Stick Controller</li>

<li>✔ Game Bebas</li>

</ul>

<a href="katalog.php" class="btn btn-primary rounded-pill w-100">
Sewa Sekarang
</a>

</div>

</div>


<!-- Paket 6 Jam -->
<div class="col-md-3">

<div class="card paket-card border-0 shadow-sm text-center p-4">

<h5 class="fw-bold mb-2">Paket Seru</h5>

<p class="text-muted small">Durasi 6 Jam</p>

<div class="harga mb-3">
Rp50.000
</div>

<ul class="list-unstyled text-muted small mb-4">

<li>✔ 1 Unit PlayStation</li>

<li>✔ 2 Stick Controller</li>

<li>✔ Game Bebas</li>

<li>✔ Gratis Instal Game</li>

</ul>

<a href="katalog.php" class="btn btn-primary rounded-pill w-100">
Sewa Sekarang
</a>

</div>

</div>


<!-- Paket 12 Jam -->
<div class="col-md-3">

<div class="card paket-card border-0 shadow-sm text-center p-4">

<h5 class="fw-bold mb-2">Paket Puas</h5>

<p class="text-muted small">Durasi 12 Jam</p>

<div class="harga mb-3">
Rp90.000
</div>

<ul class="list-unstyled text-muted small mb-4">

<li>✔ 1 Unit PlayStation</li>

<li>✔ 2 Stick Controller</li>

<li>✔ Game Bebas</li>

<li>✔ Gratis Instal Game</li>

<li>✔ Support 24 Jam</li>

</ul>

<a href="katalog.php" class="btn btn-primary rounded-pill w-100">
Sewa Sekarang
</a>

</div>

</div>


<!-- Paket 24 Jam -->
<div class="col-md-3">

<div class="card paket-card border-0 shadow-sm text-center p-4 border border-primary">

<span class="badge bg-primary mb-2">Paling Populer</span>

<h5 class="fw-bold mb-2">Paket Sultan</h5>

<p class="text-muted small">Durasi 24 Jam</p>

<div class="harga mb-3">
Rp150.000
</div>

<ul class="list-unstyled text-muted small mb-4">

<li>✔ 1 Unit PlayStation</li>

<li>✔ 2 Stick Controller</li>

<li>✔ Game Bebas</li>

<li>✔ Gratis Instal Game</li>

<li>✔ Support 24 Jam</li>

<li>✔ Bonus Game Baru</li>

</ul>

<a href="katalog.php" class="btn btn-dark rounded-pill w-100">
Sewa Sekarang
</a>

</div>

</div>

</div>

</div>


<?php include 'footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>