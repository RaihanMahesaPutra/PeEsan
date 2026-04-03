<?php
$jml_pesanan = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM rentals WHERE status_transaksi='menunggu_konfirmasi'"));
$jml_sewa    = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM rentals WHERE status_transaksi='berjalan'"));
$jml_stok    = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM inventories WHERE status_ketersediaan='Tersedia'"));
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold text-dark mb-0">Dashboard</h3>
        <p class="text-muted mb-0">Overview statistik rental hari ini.</p>
    </div>
    <div class="bg-white p-2 px-3 rounded-pill shadow-sm border">
        <i class="bi bi-calendar3 text-primary me-2"></i> 
        <span class="fw-bold text-secondary"><?= date('d F Y') ?></span>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card h-100 border-start border-4 border-primary">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="bg-primary bg-opacity-10 p-3 rounded-circle text-primary">
                        <i class="bi bi-wallet2 fs-3"></i>
                    </div>
                    <?php if($jml_pesanan > 0): ?>
                        <span class="badge bg-danger rounded-pill">Perlu Aksi</span>
                    <?php else: ?>
                        <span class="badge bg-success rounded-pill">Aman</span>
                    <?php endif; ?>
                </div>
                <h5 class="text-muted mb-1">Pesanan Baru</h5>
                <h2 class="fw-bold text-dark mb-0"><?= $jml_pesanan ?></h2>
                <hr class="my-3 opacity-10">
                <a href="?page=pesanan" class="text-decoration-none fw-bold text-primary small">
                    Lihat Pembayaran <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100 border-start border-4 border-info">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="bg-info bg-opacity-10 p-3 rounded-circle text-info">
                        <i class="bi bi-joystick fs-3"></i>
                    </div>
                </div>
                <h5 class="text-muted mb-1">Sedang Disewa</h5>
                <h2 class="fw-bold text-dark mb-0"><?= $jml_sewa ?></h2>
                <hr class="my-3 opacity-10">
                <a href="?page=transaksi" class="text-decoration-none fw-bold text-info small">
                    Pantau Durasi <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100 border-start border-4 border-success">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="bg-success bg-opacity-10 p-3 rounded-circle text-success">
                        <i class="bi bi-box-seam fs-3"></i>
                    </div>
                </div>
                <h5 class="text-muted mb-1">Stok Tersedia</h5>
                <h2 class="fw-bold text-dark mb-0"><?= $jml_stok ?></h2>
                <hr class="my-3 opacity-10">
                <a href="?page=stok" class="text-decoration-none fw-bold text-success small">
                    Kelola Unit <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-white border-0 pt-4 pb-0">
                <h5 class="fw-bold mb-0">Aksi Cepat</h5>
            </div>
            <div class="card-body p-4">
                <div class="d-flex gap-3">
                    <a href="?page=tambah_stok" class="btn btn-outline-primary px-4 py-2">
                        <i class="bi bi-plus-lg me-2"></i> Tambah Stok Unit
                    </a>
                    <a href="?page=tambah_produk" class="btn btn-outline-dark px-4 py-2">
                        <i class="bi bi-folder-plus me-2"></i> Produk Baru
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>