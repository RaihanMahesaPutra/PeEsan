<?php
// Hitung data untuk dashboard
$jml_pesanan = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM rentals WHERE status_transaksi='menunggu_konfirmasi'"));
$jml_sewa    = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM rentals WHERE status_transaksi='berjalan'"));
$jml_stok    = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM inventories WHERE status_ketersediaan='Tersedia'"));
?>

<div class="row">
    <div class="col-12 mb-4">
        <h2>Dashboard Ringkasan</h2>
        <p class="text-muted">Selamat datang kembali di panel admin.</p>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card bg-primary text-white h-100">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-cart"></i> Pesanan Baru</h5>
                <h1 class="display-4 fw-bold"><?= $jml_pesanan ?></h1>
                <p class="card-text">Menunggu konfirmasi pembayaran.</p>
                <a href="?page=pesanan" class="btn btn-light btn-sm text-primary">Lihat Detail</a>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card bg-success text-white h-100">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-controller"></i> Sedang Disewa</h5>
                <h1 class="display-4 fw-bold"><?= $jml_sewa ?></h1>
                <p class="card-text">Unit barang sedang di pelanggan.</p>
                <a href="?page=transaksi" class="btn btn-light btn-sm text-success">Lihat Detail</a>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card bg-warning text-dark h-100">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-box"></i> Stok Tersedia</h5>
                <h1 class="display-4 fw-bold"><?= $jml_stok ?></h1>
                <p class="card-text">Unit siap untuk disewakan.</p>
                <a href="?page=stok" class="btn btn-light btn-sm">Kelola Stok</a>
            </div>
        </div>
    </div>
</div>