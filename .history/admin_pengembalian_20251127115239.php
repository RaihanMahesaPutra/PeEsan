<?php
include 'koneksi.php';

// Cek Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php"); exit;
}

$id_transaksi = $_GET['id'];

// 1. Ambil Data Transaksi
$query = "SELECT rentals.*, products.nama_jenis, products.harga_sewa_per_hari, users.nama AS penyewa 
          FROM rentals 
          JOIN inventories ON rentals.inventaris_id = inventories.id_inventaris
          JOIN products ON inventories.jenis_id = products.id_barang
          JOIN users ON rentals.penyewa_id = users.id_users
          WHERE id_transaksi = '$id_transaksi'";
$data = mysqli_fetch_assoc(mysqli_query($koneksi, $query));

// 2. Hitung Keterlambatan Otomatis
$tgl_jadwal = $data['tanggal_selesai'];
$tgl_kembali_aktual = date('Y-m-d'); // Hari ini

// Hitung selisih hari
$date1 = date_create($tgl_jadwal);
$date2 = date_create($tgl_kembali_aktual);
$diff  = date_diff($date1, $date2);
$selisih = $diff->format("%r%a"); // %r untuk +/- (negatif berarti belum telat)

$hari_telat = 0;
$denda_telat = 0;

if ($selisih > 0) {
    $hari_telat = $selisih;
    // Rumus: Denda telat = Hari telat * Harga sewa per hari
    $denda_telat = $hari_telat * $data['harga_sewa_per_hari']; 
}

// 3. PROSES SIMPAN (Saat tombol ditekan)
if (isset($_POST['simpan_pengembalian'])) {
    $denda_lain   = $_POST['denda_kerusakan']; // Inputan manual admin
    $keterangan   = $_POST['alasan_denda'];
    
    // Total Denda
    $total_denda  = $denda_telat + $denda_lain;
    
    // Status Denda
    $status_denda = ($total_denda > 0) ? 'lunas' : 'tidak_ada'; // Asumsi user bayar tunai di tempat

    // Update Database Rentals
    $sql = "UPDATE rentals SET 
            tanggal_pengembalian = '$tgl_kembali_aktual',
            status_transaksi = 'selesai',
            hari_terlambat = '$hari_telat',
            jumlah_denda = '$total_denda',
            alasan_denda = '$keterangan',
            status_denda = '$status_denda'
            WHERE id_transaksi = '$id_transaksi'";
    
    mysqli_query($koneksi, $sql);

    // Update Stok Jadi Tersedia Lagi
    $id_unit = $data['inventaris_id'];
    mysqli_query($koneksi, "UPDATE inventories SET status_ketersediaan = 'Tersedia' WHERE id_inventaris = '$id_unit'");

    echo "<script>alert('Pengembalian Berhasil! Transaksi Ditutup.'); window.location='admin_transaksi.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Proses Pengembalian & Denda</title>
    <style>
        body { font-family: sans-serif; padding: 20px; background: #eee; }
        .container { max-width: 600px; margin: auto; background: white; padding: 20px; border-radius: 8px; }
        .info { background: #f8f9fa; padding: 15px; border-left: 5px solid #007bff; margin-bottom: 20px; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input, textarea { width: 100%; padding: 10px; margin-top: 5px; box-sizing: border-box; }
        .harga { font-size: 20px; color: red; font-weight: bold; }
        button { width: 100%; padding: 15px; background: #28a745; color: white; border: none; font-size: 16px; margin-top: 20px; cursor: pointer; }
    </style>
</head>
<body>

<div class="container">
    <h2>📋 Form Pengembalian Barang</h2>
    <p>Cek kondisi barang sebelum menutup transaksi.</p>
    
    <div class="info">
        <b>Penyewa:</b> <?= $data['penyewa'] ?><br>
        <b>Barang:</b> <?= $data['nama_jenis'] ?><br>
        <b>Jadwal Kembali:</b> <?= date('d-m-Y', strtotime($tgl_jadwal)) ?><br>
        <b>Tanggal Hari Ini:</b> <?= date('d-m-Y', strtotime($tgl_kembali_aktual)) ?>
    </div>

    <form method="POST">
        
        <div style="background: #fff3cd; padding: 10px; border: 1px solid #ffeeba;">
            <label>Keterlambatan (Otomatis):</label>
            <?php if ($hari_telat > 0): ?>
                <span style="color:red; font-weight:bold;">Terlambat <?= $hari_telat ?> Hari</span>
                <p>Denda Telat: Rp <?= number_format($denda_telat) ?></p>
            <?php else: ?>
                <span style="color:green; font-weight:bold;">Tepat Waktu (Tidak ada denda telat)</span>
            <?php endif; ?>
        </div>

        <label>Biaya Kerusakan / Denda Lain (Rp):</label>
        <input type="number" name="denda_kerusakan" value="0" min="0" required placeholder="Isi 0 jika barang aman">
        <small>Isi nominal jika ada stik rusak, kabel hilang, atau lecet parah.</small>

        <label>Keterangan / Alasan Denda:</label>
        <textarea name="alasan_denda" placeholder="Contoh: Telat 2 hari + Kabel HDMI Hilang"></textarea>

        <hr>
        <p><i>Pastikan User sudah membayar Total Denda (jika ada) sebelum klik tombol di bawah.</i></p>

        <button type="submit" name="simpan_pengembalian" onclick="return confirm('Apakah barang sudah diterima dan denda sudah dibayar?')">
            ✅ Terima Barang & Selesaikan
        </button>
        <br><br>
        <center><a href="admin_transaksi.php">Batal</a></center>
    </form>
</div>

</body>
</html>