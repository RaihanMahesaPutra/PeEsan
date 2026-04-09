<?php
// --- LOGIKA KONFIRMASI PEMBAYARAN ---
if (isset($_GET['konfirmasi_id'])) {
    $id_transaksi = mysqli_real_escape_string($koneksi, $_GET['konfirmasi_id']);
    
    // Update status menjadi dikonfirmasi (siap diambil)
    $query = "UPDATE rentals SET status_transaksi = 'dikonfirmasi' WHERE id_transaksi = '$id_transaksi'";
    
    if (mysqli_query($koneksi, $query)) {
        echo "<script>
            Swal.fire({
                icon: 'success',
                title: 'Pembayaran Valid',
                text: 'Pesanan telah dikonfirmasi. Unit siap diserahkan ke pelanggan.',
                confirmButtonColor: '#2563eb'
            }).then(() => { window.location.href = '?page=pesanan'; });
        </script>";
    }
}

// --- LOGIKA TOLAK PEMBAYARAN ---
if (isset($_GET['tolak_id'])) {
    $id_transaksi = mysqli_real_escape_string($koneksi, $_GET['tolak_id']);
    $id_unit = $_GET['unit_id'];

    // Update status menjadi menunggu_pembayaran lagi atau batal (opsional)
    // Di sini kita buat kembali ke menunggu_pembayaran agar user bisa upload ulang
    $query = "UPDATE rentals SET status_transaksi = 'menunggu_pembayaran', bukti_pembayaran = NULL WHERE id_transaksi = '$id_transaksi'";
    
    if (mysqli_query($koneksi, $query)) {
        echo "<script>
            Swal.fire({
                icon: 'warning',
                title: 'Pembayaran Ditolak',
                text: 'Bukti pembayaran dihapus. User diminta upload ulang.',
                confirmButtonColor: '#dc3545'
            }).then(() => { window.location.href = '?page=pesanan'; });
        </script>";
    }
}
?>

<style>
    .order-card { border-radius: 20px; transition: 0.3s; }
    .img-bukti { 
        width: 100px; height: 100px; 
        object-fit: cover; border-radius: 12px; 
        cursor: pointer; transition: 0.3s;
        border: 2px solid #333;
    }
    .img-bukti:hover { transform: scale(1.05); border-color: #2563eb; }
    
    /* Warna Status Spesifik */
    .text-amount { font-family: 'monospace'; font-weight: 700; color: #22c55e; }
    
    /* Dark Mode Adjustment (Hitam Pekat) */
    [data-bs-theme="dark"] .order-card { background: #0a0a0a; border: 1px solid #222; }
    [data-bs-theme="dark"] .table thead th { background: #111 !important; color: #38bdf8 !important; }
    [data-bs-theme="dark"] .text-muted-custom { color: #aaaaaa !important; font-size: 0.8rem; }
</style>

<div class="mb-4">
    <h3 class="fw-bold text-dark">Pesanan Masuk</h3>
    <p class="text-muted">Validasi bukti transfer dari pelanggan untuk memulai penyewaan.</p>
</div>

<div class="card order-card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4 py-3 border-0">Pelanggan & Barang</th>
                        <th class="py-3 border-0">Total Bayar</th>
                        <th class="py-3 border-0">Bukti Transfer</th>
                        <th class="py-3 border-0 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $q = "SELECT rentals.*, users.nama, products.nama_jenis 
                          FROM rentals 
                          JOIN users ON rentals.penyewa_id = users.id_users 
                          JOIN inventories ON rentals.inventaris_id = inventories.id_inventaris
                          JOIN products ON inventories.jenis_id = products.id_barang
                          WHERE rentals.status_transaksi = 'menunggu_konfirmasi'
                          ORDER BY rentals.id_transaksi DESC";
                    
                    $res = mysqli_query($koneksi, $q);
                    
                    if(mysqli_num_rows($res) > 0) {
                        while($row = mysqli_fetch_assoc($res)):
                    ?>
                    <tr>
                        <td class="ps-4 py-4">
                            <div class="fw-bold text-dark mb-1"><?= $row['nama'] ?></div>
                            <div class="text-muted-custom"><?= $row['nama_jenis'] ?></div>
                            <small class="badge bg-secondary-subtle text-secondary mt-1">ID: #TRX-<?= $row['id_transaksi'] ?></small>
                        </td>
                        <td>
                            <div class="text-amount fs-5">Rp <?= number_format($row['total_harga']) ?></div>
                            <small class="text-muted-custom">Via <?= strtoupper($row['metode_pembayaran'] ?? 'Transfer') ?></small>
                        </td>
                        <td>
                            <?php if(!empty($row['bukti_pembayaran'])): ?>
                                <img src="uploads/bukti/<?= $row['bukti_pembayaran'] ?>" 
                                     class="img-bukti" 
                                     onclick="viewImage('uploads/bukti/<?= $row['bukti_pembayaran'] ?>')">
                            <?php else: ?>
                                <span class="text-danger small italic">Belum Upload</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center pe-4">
                            <div class="d-flex justify-content-center gap-2">
                                <button onclick="confirmAcc('<?= $row['id_transaksi'] ?>')" 
                                        class="btn btn-success btn-sm rounded-pill px-3 fw-bold">
                                    <i class="bi bi-check-lg"></i> Terima
                                </button>
                                <button onclick="confirmReject('<?= $row['id_transaksi'] ?>', '<?= $row['inventaris_id'] ?>')" 
                                        class="btn btn-outline-danger btn-sm rounded-pill px-3 fw-bold">
                                    <i class="bi bi-x-lg"></i> Tolak
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php 
                        endwhile; 
                    } else {
                        echo "<tr><td colspan='4' class='text-center py-5 text-muted'>Tidak ada pesanan yang menunggu konfirmasi.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
// Fungsi Lihat Gambar Besar
function viewImage(path) {
    Swal.fire({
        imageUrl: path,
        imageAlt: 'Bukti Pembayaran',
        showCloseButton: true,
        showConfirmButton: false,
        background: '#0a0a0a',
        color: '#fff'
    });
}

// Konfirmasi Terima
function confirmAcc(id) {
    Swal.fire({
        title: 'Konfirmasi Pembayaran?',
        text: "Pastikan saldo sudah masuk ke rekening Anda.",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#198754',
        confirmButtonText: 'Ya, Valid!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '?page=pesanan&konfirmasi_id=' + id;
        }
    });
}

// Konfirmasi Tolak
function confirmReject(id, unit) {
    Swal.fire({
        title: 'Tolak Pembayaran?',
        text: "Gunakan jika bukti transfer palsu atau tidak terbaca.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        confirmButtonText: 'Tolak & Hapus Bukti',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '?page=pesanan&tolak_id=' + id + '&unit_id=' + unit;
        }
    });
}
</script>