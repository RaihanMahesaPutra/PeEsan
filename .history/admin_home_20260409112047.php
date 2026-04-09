<?php
// Mengambil statistik secara real-time dari database
$jml_pesanan = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM rentals WHERE status_transaksi='menunggu_konfirmasi'"));
$jml_sewa    = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM rentals WHERE status_transaksi='berjalan'"));
$jml_stok    = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM inventories WHERE status_ketersediaan='Tersedia'"));
$jml_user    = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM users WHERE role='user'"));
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold text-dark mb-0">Overview Dashboard</h3>
        <p class="text-muted mb-0">Pantau performa rental Srome Console hari ini.</p>
    </div>
    <div class="bg-white p-2 px-3 rounded-pill shadow-sm border d-none d-md-block">
        <i class="bi bi-calendar3 text-primary me-2"></i> 
        <span class="fw-bold text-secondary"><?= date('d F Y') ?></span>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-3">
        <div class="card h-100 border-0 shadow-sm rounded-4 border-start border-primary border-5">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="bg-primary bg-opacity-10 p-3 rounded-circle text-primary">
                        <i class="bi bi-wallet2 fs-3"></i>
                    </div>
                    <?php if($jml_pesanan > 0): ?>
                        <span class="badge bg-danger rounded-pill">Perlu Aksi</span>
                    <?php endif; ?>
                </div>
                <h6 class="text-muted mb-1 text-uppercase small fw-bold">Pesanan Baru</h6>
                <h2 class="fw-bold text-dark mb-0"><?= $jml_pesanan ?></h2>
                <hr class="my-3 opacity-10">
                <a href="?page=pesanan" class="text-decoration-none fw-bold text-primary small">
                    Cek Pembayaran <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card h-100 border-0 shadow-sm rounded-4 border-start border-info border-5">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="bg-info bg-opacity-10 p-3 rounded-circle text-info">
                        <i class="bi bi-controller fs-3"></i>
                    </div>
                </div>
                <h6 class="text-muted mb-1 text-uppercase small fw-bold">Sedang Disewa</h6>
                <h2 class="fw-bold text-dark mb-0"><?= $jml_sewa ?></h2>
                <hr class="my-3 opacity-10">
                <a href="?page=transaksi" class="text-decoration-none fw-bold text-info small">
                    Pantau Durasi <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card h-100 border-0 shadow-sm rounded-4 border-start border-success border-5">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="bg-success bg-opacity-10 p-3 rounded-circle text-success">
                        <i class="bi bi-box-seam fs-3"></i>
                    </div>
                </div>
                <h6 class="text-muted mb-1 text-uppercase small fw-bold">Stok Ready</h6>
                <h2 class="fw-bold text-dark mb-0"><?= $jml_stok ?></h2>
                <hr class="my-3 opacity-10">
                <a href="?page=stok" class="text-decoration-none fw-bold text-success small">
                    Kelola Inventaris <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card h-100 border-0 shadow-sm rounded-4 border-start border-warning border-5">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="bg-warning bg-opacity-10 p-3 rounded-circle text-warning">
                        <i class="bi bi-people fs-3"></i>
                    </div>
                </div>
                <h6 class="text-muted mb-1 text-uppercase small fw-bold">Pelanggan</h6>
                <h2 class="fw-bold text-dark mb-0"><?= $jml_user ?></h2>
                <hr class="my-3 opacity-10">
                <span class="text-muted small">User Terdaftar</span>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4 g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 pt-4 pb-0">
                <h5 class="fw-bold mb-0 text-dark">Aksi Cepat Admin</h5>
            </div>
            <div class="card-body p-4">
                <div class="d-grid d-md-flex gap-3">
                    <a href="?page=tambah_produk" class="btn btn-primary rounded-pill px-4 py-2 fw-bold">
                        <i class="bi bi-plus-circle me-2"></i> Master Produk Baru
                    </a>
                    <a href="?page=tambah_stok" class="btn btn-outline-dark rounded-pill px-4 py-2 fw-bold">
                        <i class="bi bi-qr-code-scan me-2"></i> Tambah Unit (SN)
                    </a>
                </div>
                <hr class="my-4 opacity-50">
                <div class="bg-light p-3 rounded-3 border">
                    <h6 class="fw-bold small mb-2"><i class="bi bi-info-circle-fill text-primary me-2"></i>Tips Manajemen:</h6>
                    <ul class="small text-muted mb-0 ps-3">
                        <li>Gunakan <b>Nomor Seri (SN)</b> yang unik untuk setiap unit fisik.</li>
                        <li>Pastikan status transaksi diubah ke <b>"Selesai"</b> saat barang kembali agar stok otomatis bertambah.</li>
                        <li>Cek bukti transfer secara teliti di menu <b>Pesanan Masuk</b> sebelum konfirmasi.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 bg-dark text-white overflow-hidden h-100">
            <div class="card-body p-4 position-relative z-2">
                <h5 class="fw-bold mb-3">Srome Console System</h5>
                <p class="small text-white-50 lh-lg">Sistem ini dirancang untuk memudahkan pelacakan unit fisik dan manajemen keuangan rental PlayStation secara transparan.</p>
                <div class="mt-4 pt-2">
                    <div class="d-flex justify-content-between small mb-1">
                        <span>Sistem Keamanan</span>
                        <span class="text-success">Aktif</span>
                    </div>
                    <div class="progress" style="height: 6px;">
                        <div class="progress-bar bg-success w-100" role="progressbar"></div>
                    </div>
                </div>
            </div>
            <i class="bi bi-shield-lock position-absolute end-0 bottom-0 opacity-10 m-n3" style="font-size: 10rem;"></i>
        </div>
    </div>
</div>

<style>
    /* Penyesuaian Dark Mode Global */
    [data-bs-theme="dark"] .bg-light { background-color: #1a1a1a !important; border-color: #333 !important; }
    [data-bs-theme="dark"] .card-header { background-color: transparent !important; }
</style>