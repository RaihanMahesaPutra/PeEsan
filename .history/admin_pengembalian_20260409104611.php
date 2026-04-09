<?php
// Pastikan ada ID yang dikirim
if (!isset($_GET['id'])) {
    echo "<div class='alert alert-danger'>ID Transaksi tidak ditemukan.</div>";
    exit;
}

$id_transaksi = $_GET['id'];

// 1. Ambil Data Transaksi
$query = "SELECT rentals.*, products.nama_jenis, products.harga_sewa_per_hari, users.nama AS penyewa 
          FROM rentals 
          JOIN inventories ON rentals.inventaris_id = inventories.id_inventaris
          JOIN products ON inventories.jenis_id = products.id_barang
          JOIN users ON rentals.penyewa_id = users.id_users
          WHERE id_transaksi = '$id_transaksi'";

$result = mysqli_query($koneksi, $query);
$data   = mysqli_fetch_assoc($result);

if (!$data) {
    echo "<div class='alert alert-danger'>Data transaksi tidak ditemukan.</div>";
    exit;
}

// 2. Hitung Keterlambatan Otomatis
$tgl_jadwal         = $data['tanggal_selesai'];
$tgl_kembali_aktual = date('Y-m-d'); 

$date1 = date_create($tgl_jadwal);
$date2 = date_create($tgl_kembali_aktual);
$diff  = date_diff($date1, $date2);
$selisih = $diff->format("%r%a"); 

$hari_telat = 0;
$denda_telat = 0;

if ($selisih > 0) {
    $hari_telat  = $selisih;
    $denda_telat = $hari_telat * $data['harga_sewa_per_hari']; 
}

// 3. PROSES SIMPAN (Dipicu SweetAlert)
if (isset($_POST['simpan_pengembalian'])) {
    $denda_lain   = $_POST['denda_kerusakan']; 
    $keterangan   = mysqli_real_escape_string($koneksi, $_POST['alasan_denda']);
    $total_denda  = $denda_telat + $denda_lain;
    $status_denda = ($total_denda > 0) ? 'lunas' : 'tidak_ada';

    $sql_update_rental = "UPDATE rentals SET 
            tanggal_pengembalian = '$tgl_kembali_aktual',
            status_transaksi = 'selesai',
            hari_terlambat = '$hari_telat',
            jumlah_denda = '$total_denda',
            alasan_denda = '$keterangan',
            status_denda = '$status_denda'
            WHERE id_transaksi = '$id_transaksi'";
    
    if (mysqli_query($koneksi, $sql_update_rental)) {
        $id_unit = $data['inventaris_id'];
        mysqli_query($koneksi, "UPDATE inventories SET status_ketersediaan = 'Tersedia' WHERE id_inventaris = '$id_unit'");

        echo "<script>
            Swal.fire({
                icon: 'success',
                title: 'Proses Berhasil!',
                text: 'Unit telah tersedia kembali di katalog.',
                confirmButtonColor: '#10b981'
            }).then(() => {
                window.location.href = '?page=transaksi';
            });
        </script>";
    } else {
        echo "<script>Swal.fire({icon: 'error', title: 'Gagal', text: 'Gagal sinkronisasi database.'});</script>";
    }
}
?>

<style>
    /* Custom Styling untuk Form Pengembalian */
    .return-container { max-width: 900px; margin: 0 auto; }
    .info-card { 
        background: #ffffff; 
        border-radius: 20px; 
        border: 1px solid #edf2f7; 
        padding: 30px;
        margin-bottom: 25px;
        transition: 0.3s;
    }
    .label-mini { font-size: 0.7rem; font-weight: 700; text-transform: uppercase; color: #a0aec0; letter-spacing: 1px; }
    .val-text { font-size: 1.1rem; font-weight: 600; color: #2d3748; }
    
    .status-box {
        border-radius: 15px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 25px;
    }
    .status-on-time { background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.2); color: #059669; }
    .status-late { background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.2); color: #dc2626; }

    .btn-finish {
        background: #10b981;
        color: white;
        border: none;
        padding: 15px 30px;
        border-radius: 12px;
        font-weight: 700;
        transition: 0.3s;
        box-shadow: 0 10px 15px -3px rgba(16, 185, 129, 0.3);
    }
    .btn-finish:hover { background: #059669; transform: translateY(-2px); color: white; }

    /* DARK MODE COMPATIBILITY */
    [data-bs-theme="dark"] .info-card { background: #1a1a1a; border-color: #2d2d2d; }
    [data-bs-theme="dark"] .val-text { color: #f7fafc; }
    [data-bs-theme="dark"] .status-on-time { background: rgba(16, 185, 129, 0.05); color: #34d399; }
    [data-bs-theme="dark"] .status-late { background: rgba(239, 68, 68, 0.05); color: #f87171; }
    [data-bs-theme="dark"] .form-control { background: #121212; border-color: #2d2d2d; color: white; }
</style>

<div class="return-container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Proses Pengembalian</h3>
            <p class="text-muted">ID Transaksi: #TRX-<?= str_pad($data['id_transaksi'], 4, '0', STR_PAD_LEFT) ?></p>
        </div>
        <a href="?page=transaksi" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Batal</a>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="info-card shadow-sm">
                <div class="row g-4">
                    <div class="col-md-3 col-6">
                        <span class="label-mini">Penyewa</span>
                        <div class="val-text"><?= $data['penyewa'] ?></div>
                    </div>
                    <div class="col-md-3 col-6">
                        <span class="label-mini">Unit Konsol</span>
                        <div class="val-text"><?= $data['nama_jenis'] ?></div>
                    </div>
                    <div class="col-md-3 col-6">
                        <span class="label-mini">Jadwal Kembali</span>
                        <div class="val-text"><?= date('d M Y', strtotime($tgl_jadwal)) ?></div>
                    </div>
                    <div class="col-md-3 col-6">
                        <span class="label-mini">Tanggal Hari Ini</span>
                        <div class="val-text text-primary"><?= date('d M Y') ?></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-12">
            <div class="info-card shadow-sm">
                <form method="POST" id="formReturn">
                    
                    <div class="status-box <?= ($hari_telat > 0) ? 'status-late' : 'status-on-time' ?>">
                        <div class="fs-1">
                            <i class="bi <?= ($hari_telat > 0) ? 'bi-exclamation-octagon' : 'bi-check2-all' ?>"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1"><?= ($hari_telat > 0) ? 'Keterlambatan Terdeteksi' : 'Kembali Tepat Waktu' ?></h5>
                            <?php if ($hari_telat > 0): ?>
                                <span>Terlambat <?= $hari_telat ?> hari. Denda otomatis: <b>Rp <?= number_format($denda_telat) ?></b></span>
                            <?php else: ?>
                                <span>Luar biasa! Tidak ada denda keterlambatan untuk transaksi ini.</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="label-mini mb-2 d-block">Biaya Kerusakan / Denda Tambahan</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-transparent border-end-0">Rp</span>
                                    <input type="number" name="denda_kerusakan" class="form-control border-start-0 ps-0" value="0" min="0" required>
                                </div>
                                <small class="text-muted">Isi 0 jika kondisi unit aman.</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="label-mini mb-2 d-block">Catatan Kondisi Unit</label>
                                <textarea name="alasan_denda" class="form-control" rows="1" placeholder="Misal: Kondisi mulus, lengkap."></textarea>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4 opacity-50">

                    <div class="d-flex align-items-center justify-content-between">
                        <div class="text-muted small">
                            <i class="bi bi-info-circle me-1"></i> Data akan diarsipkan ke riwayat transaksi.
                        </div>
                        <button type="button" class="btn-finish" onclick="confirmFinish()">
                            Selesaikan Pengembalian <i class="bi bi-arrow-right ms-2"></i>
                        </button>
                    </div>

                    <input type="submit" name="simpan_pengembalian" id="btnSubmit" style="display:none;">
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function confirmFinish() {
    Swal.fire({
        title: 'Tutup Transaksi?',
        text: "Pastikan unit fisik sudah diterima dan denda telah dilunasi di tempat.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#10b981',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Selesaikan!',
        cancelButtonText: 'Batal',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('btnSubmit').click();
        }
    });
}
</script>