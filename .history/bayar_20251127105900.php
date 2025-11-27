<?php
include 'koneksi.php';

// Cek Login User
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header("Location: login.php");
    exit;
}

$id_transaksi = $_GET['id'];

// Ambil data transaksi untuk ditampilkan nominalnya
$query = "SELECT rentals.*, products.nama_jenis 
          FROM rentals 
          JOIN inventories ON rentals.inventaris_id = inventories.id_inventaris
          JOIN products ON inventories.jenis_id = products.id_barang
          WHERE id_transaksi = '$id_transaksi'";
$data = mysqli_fetch_assoc(mysqli_query($koneksi, $query));

if (!$data) { die("Data tidak ditemukan"); }

// PROSES UPLOAD BUKTI
if (isset($_POST['kirim_bukti'])) {
    $metode = $_POST['metode'];
    $jumlah = $data['total_harga'];
    $tgl    = date('Y-m-d H:i:s');
    
    // Upload File
    $nama_file = $_FILES['bukti']['name'];
    $tmp_file  = $_FILES['bukti']['tmp_name'];
    $lokasi    = "uploads/" . time() . "_" . $nama_file; // Tambah time() biar unik
    
    if (move_uploaded_file($tmp_file, $lokasi)) {
        // 1. Simpan ke tabel payments (Tambahkan pengecekan error)
        $sql_bayar = "INSERT INTO payments (transaksi_id, tipe_pembayaran, metode_pembayaran, jumlah_pembayaran, tanggal_pembayaran, status_pembayaran, bukti_pembayaran, created_at)
                      VALUES ('$id_transaksi', 'sewa', '$metode', '$jumlah', '$tgl', 'pending', '$lokasi', '$tgl')";
        
        if (!mysqli_query($koneksi, $sql_bayar)) {
            die("Error Simpan Payment: " . mysqli_error($koneksi));
        }

        // 2. Update status rentals (Tambahkan pengecekan error)
        $sql_update = "UPDATE rentals SET status_transaksi = 'menunggu_konfirmasi' WHERE id_transaksi = '$id_transaksi'";
        
        if (!mysqli_query($koneksi, $sql_update)) {
            die("Error Update Status: " . mysqli_error($koneksi));
        }

        echo "<script>alert('Bukti berhasil dikirim! Tunggu konfirmasi Admin.'); window.location='riwayat.php';</script>";
    } else {
        echo "<script>alert('Gagal upload gambar (move_uploaded_file error).');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pembayaran</title>
    <style>
        body { font-family: sans-serif; padding: 20px; background: #f4f4f4; }
        .container { max-width: 500px; margin: auto; background: white; padding: 20px; border-radius: 8px; }
        .rek-box { background: #e2e3e5; padding: 10px; border-radius: 5px; margin-bottom: 20px; text-align: center; }
        input, select { width: 100%; padding: 10px; margin: 10px 0; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #28a745; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>

<div class="container">
    <h2>Konfirmasi Pembayaran</h2>
    <p>Pesanan: <b><?= $data['nama_jenis'] ?></b></p>
    
    <div class="rek-box">
        Silakan Transfer sebesar:<br>
        <h1 style="margin:10px 0;">Rp <?= number_format($data['total_harga']) ?></h1>
        <hr>
        <b>BCA: 123-456-7890</b> (Admin Rental)<br>
        <b>DANA: 0812-3456-7890</b>
    </div>

    <form method="POST" enctype="multipart/form-data">
        <label>Metode Pembayaran</label>
        <select name="metode">
            <option value="Transfer Bank">Transfer Bank (BCA/Mandiri)</option>
            <option value="E-Wallet">E-Wallet (Dana/OVO)</option>
        </select>

        <label>Upload Bukti Transfer (Foto/Screenshot)</label>
        <input type="file" name="bukti" required accept="image/*">

        <button type="submit" name="kirim_bukti">📤 Kirim Bukti Pembayaran</button>
        <br><br>
        <a href="riwayat.php">Kembali</a>
    </form>
</div>

</body>
</html>