<?php
// Hitung data untuk dashboard
$jml_pesanan = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM rentals WHERE status_transaksi='menunggu_konfirmasi'"));
$jml_sewa    = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM rentals WHERE status_transaksi='berjalan'"));
$jml_stok    = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM inventories WHERE status_ketersediaan='Tersedia'"));
?>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="fw-bold text-dark">Ringkasan Toko</h2>
        <p class="text-muted">Pantau aktivitas rental hari ini.</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card h-100 border-0 text-white overflow-hidden" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); box-shadow: 0 10px 20px rgba(118, 75, 162, 0.3);">
            <div class="card-body p-4 position-relative">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0 text-white-50 text-uppercase ls-1">Pesanan Baru</h6>
                    <div class="bg-white bg-opacity-25 rounded-circle p-2">
                        <i class="bi bi-bell-fill"></i>
                    </div>
                </div>
                <h1 class="display-4 fw-bold mb-0"><?= $jml_pesanan ?></h1>
                <small class="text-white-50">Perlu konfirmasi</small>
                <a href="?page=pesanan" class="stretched-link"></a>
            </div>
            <i class="bi bi-cart-fill position-absolute" style="font-size: 8rem; right: -20px; bottom: -30px; opacity: 0.1;"></i>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100 border-0 text-white overflow-hidden" style="background: linear-gradient(135deg, #2AF598 0%, #009EFD 100%); box-shadow: 0 10px 20px rgba(0, 158, 253, 0.3);">
            <div class="card-body p-4 position-relative">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0 text-white-50 text-uppercase ls-1">Sedang Disewa</h6>
                    <div class="bg-white bg-opacity-25 rounded-circle p-2">
                        <i class="bi bi-controller"></i>
                    </div>
                </div>
                <h1 class="display-4 fw-bold mb-0"><?= $jml_sewa ?></h1>
                <small class="text-white-50">Unit di pelanggan</small>
                <a href="?page=transaksi" class="stretched-link"></a>
            </div>
            <i class="bi bi-joystick position-absolute" style="font-size: 8rem; right: -20px; bottom: -30px; opacity: 0.1;"></i>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100 border-0 text-white overflow-hidden" style="background: linear-gradient(135deg, #FF9A9E 0%, #FECFEF 99%, #FECFEF 100%); background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%); box-shadow: 0 10px 20px rgba(255, 154, 158, 0.3);">
            <div class="card-body p-4 position-relative" style="background: linear-gradient(45deg, #ff6b6b, #ffb88c);">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0 text-white-50 text-uppercase ls-1">Stok Ready</h6>
                    <div class="bg-white bg-opacity-25 rounded-circle p-2">
                        <i class="bi bi-box-seam"></i>
                    </div>
                </div>
                <h1 class="display-4 fw-bold mb-0"><?= $jml_stok ?></h1>
                <small class="text-white-50">Siap disewakan</small>
                <a href="?page=stok" class="stretched-link"></a>
            </div>
            <i class="bi bi-boxes position-absolute" style="font-size: 8rem; right: -20px; bottom: -30px; opacity: 0.1;"></i>
        </div>
    </div>
</div>