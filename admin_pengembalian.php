<?php
// Pastikan ada ID yang dikirim
if (!isset($_GET['id'])) {
    echo "<div class='alert alert-danger'>ID Transaksi tidak ditemukan.</div>";
    exit;
}

$id_transaksi = $_GET['id'];

// 1. Ambil Data Transaksi
// Kita perlu data: Tanggal Selesai (Jadwal), Harga Sewa, Nama Barang, Nama Penyewa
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
$tgl_kembali_aktual = date('Y-m-d'); // Hari ini

// Hitung selisih hari
$date1 = date_create($tgl_jadwal);
$date2 = date_create($tgl_kembali_aktual);
$diff  = date_diff($date1, $date2);
$selisih = $diff->format("%r%a"); // %r akan memberi tanda (+) atau (-)

$hari_telat = 0;
$denda_telat = 0;

// Jika selisih positif, berarti terlambat
if ($selisih > 0) {
    $hari_telat  = $selisih;
    $denda_telat = $hari_telat * $data['harga_sewa_per_hari']; 
}

// 3. PROSES SIMPAN (Saat tombol ditekan)
if (isset($_POST['simpan_pengembalian'])) {
    $denda_lain   = $_POST['denda_kerusakan']; // Inputan manual admin
    $keterangan   = $_POST['alasan_denda'];
    
    // Total Denda (Telat + Rusak)
    $total_denda  = $denda_telat + $denda_lain;
    
    // Status Denda (Jika ada denda > 0, dianggap lunas saat itu juga karena bayar di tempat)
    $status_denda = ($total_denda > 0) ? 'lunas' : 'tidak_ada';

    // A. Update Database Rentals (Tutup Transaksi)
    $sql_update_rental = "UPDATE rentals SET 
            tanggal_pengembalian = '$tgl_kembali_aktual',
            status_transaksi = 'selesai',
            hari_terlambat = '$hari_telat',
            jumlah_denda = '$total_denda',
            alasan_denda = '$keterangan',
            status_denda = '$status_denda'
            WHERE id_transaksi = '$id_transaksi'";
    
    if (mysqli_query($koneksi, $sql_update_rental)) {
        // B. Update Stok Jadi 'Tersedia' Lagi
        $id_unit = $data['inventaris_id'];
        mysqli_query($koneksi, "UPDATE inventories SET status_ketersediaan = 'Tersedia' WHERE id_inventaris = '$id_unit'");

        // Redirect ke halaman Transaksi Berjalan
        echo "<script>alert('Pengembalian Berhasil! Transaksi Ditutup.'); window.location='?page=transaksi';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan: ".mysqli_error($koneksi)."');</script>";
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-success text-white py-3">
                <h5 class="mb-0 fw-bold"><i class="bi bi-clipboard-check"></i> Form Pengembalian Barang</h5>
                <small>Pastikan cek kondisi fisik barang sebelum klik selesai.</small>
            </div>
            
            <div class="card-body p-4">
                
                <div class="alert alert-light border shadow-sm mb-4">
                    <div class="row">
                        <div class="col-md-6">
                            <small class="text-muted">Penyewa</small><br>
                            <span class="fw-bold fs-5"><?= $data['penyewa'] ?></span>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <small class="text-muted">Barang Sewaan</small><br>
                            <span class="fw-bold fs-5"><?= $data['nama_jenis'] ?></span>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-6">
                            <small class="text-muted">Jadwal Kembali</small><br>
                            <b><?= date('d M Y', strtotime($tgl_jadwal)) ?></b>
                        </div>
                        <div class="col-6 text-end">
                            <small class="text-muted">Dikembalikan Tanggal</small><br>
                            <span class="badge bg-primary fs-6"><?= date('d M Y', strtotime($tgl_kembali_aktual)) ?> (Hari Ini)</span>
                        </div>
                    </div>
                </div>

                <form method="POST">
                    
                    <div class="mb-4 p-3 rounded <?php echo ($hari_telat > 0) ? 'bg-warning bg-opacity-25 border border-warning' : 'bg-success bg-opacity-10 border border-success'; ?>">
                        <label class="form-label fw-bold">Status Keterlambatan (Hitung Otomatis)</label>
                        
                        <?php if ($hari_telat > 0): ?>
                            <div class="d-flex align-items-center text-danger">
                                <i class="bi bi-exclamation-triangle-fill fs-3 me-3"></i>
                                <div>
                                    <h5 class="mb-0 fw-bold">Terlambat <?= $hari_telat ?> Hari</h5>
                                    <span>Denda Waktu: Rp <?= number_format($denda_telat) ?></span>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="d-flex align-items-center text-success">
                                <i class="bi bi-check-circle-fill fs-3 me-3"></i>
                                <div>
                                    <h5 class="mb-0 fw-bold">Tepat Waktu</h5>
                                    <span>Tidak ada denda keterlambatan.</span>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Biaya Kerusakan / Denda Lain (Rp)</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="denda_kerusakan" class="form-control" value="0" min="0" required>
                        </div>
                        <div class="form-text">Isi nominal jika ada kerusakan fisik (misal: stik rusak, kabel hilang). Isi 0 jika aman.</div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Catatan / Alasan Denda</label>
                        <textarea name="alasan_denda" class="form-control" rows="2" placeholder="Contoh: Telat 1 hari + Kabel HDMI Hilang"></textarea>
                    </div>

                    <div class="alert alert-secondary small">
                        <i class="bi bi-info-circle"></i> Dengan mengklik tombol di bawah, status barang akan kembali menjadi <b>"Tersedia"</b> di katalog, dan transaksi dianggap <b>Selesai</b>.
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" name="simpan_pengembalian" class="btn btn-success btn-lg shadow" onclick="return confirm('Apakah barang sudah diterima kembali dan pembayaran denda (jika ada) sudah lunas?')">
                            <i class="bi bi-check-circle"></i> Terima Barang & Selesai
                        </button>
                        <a href="?page=transaksi" class="btn btn-outline-secondary">Batal / Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>