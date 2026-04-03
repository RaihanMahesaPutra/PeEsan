<?php
// Hitung data untuk dashboard
$jml_pesanan = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM rentals WHERE status_transaksi='menunggu_konfirmasi'"));
$jml_sewa    = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM rentals WHERE status_transaksi='berjalan'"));
$jml_stok    = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM inventories WHERE status_ketersediaan='Tersedia'"));
?>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="fw-bold">Dashboard Overview</h2>
        <p class="text-white-50">Selamat datang kembali, Master Admin.</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card h-100 border-0 overflow-hidden position-relative" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <div class="card-body p-4 position-relative z-2">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="card-title mb-0 text-white-50">Pesanan Baru</h5>
                    <span class="badge bg-white text-primary rounded-pill"><i class="bi bi-bell-fill"></i> New</span>
                </div>
                <h1 class="display-4 fw-bold mb-0"><?= $jml_pesanan ?></h1>
                <small class="text-white-50">Menunggu konfirmasi pembayaran</small>
                <div class="mt-4">
                    <a href="?page=pesanan" class="btn btn-sm btn-light text-primary fw-bold rounded-pill px-3 shadow">Cek Sekarang <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
            <i class="bi bi-cart-fill position-absolute" style="font-size: 8rem; right: -20px; bottom: -20px; opacity: 0.15; transform: rotate(-15deg);"></i>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100 border-0 overflow-hidden position-relative" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
            <div class="card-body p-4 position-relative z-2">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="card-title mb-0 text-white-50">Sedang Disewa</h5>
                    <span class="badge bg-white text-success rounded-pill"><i class="bi bi-controller"></i> Active</span>
                </div>
                <h1 class="display-4 fw-bold mb-0"><?= $jml_sewa ?></h1>
                <small class="text-white-50">Unit berada di tangan pelanggan</small>
                <div class="mt-4">
                    <a href="?page=transaksi" class="btn btn-sm btn-light text-success fw-bold rounded-pill px-3 shadow">Lihat Detail <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
            <i class="bi bi-joystick position-absolute" style="font-size: 8rem; right: -20px; bottom: -20px; opacity: 0.15; transform: rotate(-15deg);"></i>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100 border-0 overflow-hidden position-relative" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
            <div class="card-body p-4 position-relative z-2">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="card-title mb-0 text-white-50">Stok Ready</h5>
                    <span class="badge bg-white text-danger rounded-pill"><i class="bi bi-box-seam-fill"></i> Ready</span>
                </div>
                <h1 class="display-4 fw-bold mb-0"><?= $jml_stok ?></h1>
                <small class="text-white-50">Unit siap untuk disewakan</small>
                <div class="mt-4">
                    <a href="?page=stok" class="btn btn-sm btn-light text-danger fw-bold rounded-pill px-3 shadow">Kelola Stok <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
            <i class="bi bi-boxes position-absolute" style="font-size: 8rem; right: -20px; bottom: -20px; opacity: 0.15; transform: rotate(-15deg);"></i>
        </div>
    </div>
</div>