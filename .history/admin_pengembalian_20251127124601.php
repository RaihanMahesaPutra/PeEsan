<?php
$id_transaksi = $_GET['id'];

// 1. Ambil Data
$query = "SELECT rentals.*, products.nama_jenis, products.harga_sewa_per_hari, users.nama AS penyewa 
          FROM rentals 
          JOIN inventories ON rentals.inventaris_id = inventories.id_inventaris
          JOIN products ON inventories.jenis_id = products.id_barang
          JOIN users ON rentals.penyewa_id = users.id_users
          WHERE id_transaksi = '$id_transaksi'";
$data = mysqli_fetch_assoc(mysqli_query($koneksi, $query));

// 2. Hitung Telat
$tgl_jadwal = $data['tanggal_selesai'];
$tgl_kembali_aktual = date('Y-m-d'); 
$date1 = date_create($tgl_jadwal);
$date2 = date_create($tgl_kembali_aktual);
$diff  = date_diff($date1, $date2);
$selisih = $diff->format("%r%a");

$hari_telat = 0; $denda_telat = 0;
if ($selisih > 0) {
    $hari_telat = $selisih;
    $denda_telat = $hari_telat * $data['harga_sewa_per_hari']; 
}

// 3. PROSES SIMPAN
if (isset($_POST['simpan_pengembalian'])) {
    $denda_lain   = $_POST['denda_kerusakan'];
    $keterangan   = $_POST['alasan_denda'];
    $total_denda  = $denda_telat + $denda_lain;
    $status_denda = ($total_denda > 0) ? 'lunas' : 'tidak_ada';

    $sql = "UPDATE rentals SET 
            tanggal_pengembalian = '$tgl_kembali_aktual',
            status_transaksi = 'selesai',
            hari_terlambat = '$hari_telat',
            jumlah_denda = '$total_denda',
            alasan_denda = '$keterangan',
            status_denda = '$status_denda'
            WHERE id_transaksi = '$id_transaksi'";
    mysqli_query($koneksi, $sql);

    $id_unit = $data['inventaris_id'];
    mysqli_query($koneksi, "UPDATE inventories SET status_ketersediaan = 'Tersedia' WHERE id_inventaris = '$id_unit'");

    echo "<script>alert('Transaksi Ditutup.'); window.location='?page=transaksi';</script>";
}
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="bi bi-clipboard-check"></i> Form Pengembalian Barang</h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <div class="row">
                        <div class="col-md-6">
                            <b>Penyewa:</b> <?= $data['penyewa'] ?><br>
                            <b>Barang:</b> <?= $data['nama_jenis'] ?>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <b>Jadwal Kembali:</b> <?= date('d-m-Y', strtotime($tgl_jadwal)) ?><br>
                            <b>Hari Ini:</b> <?= date('d-m-Y', strtotime($tgl_kembali_aktual)) ?>
                        </div>
                    </div>
                </div>

                <form method="POST">
                    <div class="mb-4 p-3 border rounded <?php echo ($hari_telat > 0) ? 'bg-warning bg-opacity-10 border-warning' : 'bg-light'; ?>">
                        <label class="form-label fw-bold">Keterlambatan (Otomatis):</label>
                        <?php if ($hari_telat > 0): ?>
                            <h4 class="text-danger">Terlambat <?= $hari_telat ?> Hari</h4>
                            <p class="mb-0">Denda Telat: <b>Rp <?= number_format($denda_telat) ?></b></p>
                        <?php else: ?>
                            <h5 class="text-success mb-0"><i class="bi bi-check-circle"></i> Tepat Waktu</h5>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Denda Kerusakan / Lainnya (Rp)</label>
                        <input type="number" name="denda_kerusakan" class="form-control" value="0" min="0" required>
                        <div class="form-text">Isi nominal jika ada kerusakan fisik. Isi 0 jika aman.</div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Catatan / Alasan Denda</label>
                        <textarea name="alasan_denda" class="form-control" rows="2" placeholder="Contoh: Kabel HDMI Hilang"></textarea>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" name="simpan_pengembalian" class="btn btn-success btn-lg" onclick="return confirm('Sudah terima barang dan uang denda?')">
                            <i class="bi bi-check-lg"></i> Terima Barang & Selesai
                        </button>
                        <a href="?page=transaksi" class="btn btn-light">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>