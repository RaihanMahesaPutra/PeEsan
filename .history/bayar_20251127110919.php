<?php
include 'koneksi.php';

// Cek Login User
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header("Location: login.php");
    exit;
}

$id_transaksi = mysqli_real_escape_string($koneksi, $_GET['id']);

// Ambil data transaksi untuk ditampilkan nominalnya
$query = "SELECT rentals.*, products.nama_jenis 
          FROM rentals 
          JOIN inventories ON rentals.inventaris_id = inventories.id_inventaris
          JOIN products ON inventories.jenis_id = products.id_barang
          WHERE id_transaksi = '$id_transaksi'";
$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);

if (!$data) { 
    die("Data tidak ditemukan"); 
}

// PROSES UPLOAD BUKTI
if (isset($_POST['kirim_bukti'])) {
    $metode = mysqli_real_escape_string($koneksi, $_POST['metode']);
    $jumlah = $data['total_harga'];
    $tgl    = date('Y-m-d H:i:s');
    
    // Validasi file upload
    if (!isset($_FILES['bukti']) || $_FILES['bukti']['error'] != 0) {
        echo "<script>alert('File tidak valid atau gagal diupload.');</script>";
    } else {
        // Upload File
        $nama_file = $_FILES['bukti']['name'];
        $tmp_file  = $_FILES['bukti']['tmp_name'];
        $ext = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
        
        // Validasi extension
        $allowed = array('jpg', 'jpeg', 'png', 'gif');
        if (!in_array($ext, $allowed)) {
            echo "<script>alert('Format file harus JPG, PNG, atau GIF.');</script>";
        } else {
            $lokasi = "uploads/" . time() . "_" . basename($nama_file);
            
            if (move_uploaded_file($tmp_file, $lokasi)) {
                // Mulai Transaction
                mysqli_begin_transaction($koneksi);
                
                try {
                    // 1. Simpan ke tabel payments (TANPA created_at jika kolom tidak ada)
                    $sql_bayar = "INSERT INTO payments 
                                  (transaksi_id, tipe_pembayaran, metode_pembayaran, jumlah_pembayaran, 
                                   tanggal_pembayaran, status_pembayaran, bukti_pembayaran)
                                  VALUES 
                                  ('$id_transaksi', 'sewa', '$metode', '$jumlah', 
                                   '$tgl', 'pending', '$lokasi')";
                    
                    if (!mysqli_query($koneksi, $sql_bayar)) {
                        throw new Exception("Error Simpan Payment: " . mysqli_error($koneksi));
                    }

                    // 2. Update status rentals
                    $sql_update = "UPDATE rentals 
                                   SET status_transaksi = 'menunggu_konfirmasi', 
                                       updated_at = '$tgl' 
                                   WHERE id_transaksi = '$id_transaksi'";
                    
                    if (!mysqli_query($koneksi, $sql_update)) {
                        throw new Exception("Error Update Status: " . mysqli_error($koneksi));
                    }

                    // Commit jika semua berhasil
                    mysqli_commit($koneksi);
                    
                    echo "<script>
                            alert('Bukti berhasil dikirim! Tunggu konfirmasi Admin.'); 
                            window.location='riwayat.php';
                          </script>";
                    exit;
                    
                } catch (Exception $e) {
                    // Rollback jika ada error
                    mysqli_rollback($koneksi);
                    echo "<script>alert('Gagal menyimpan data: " . $e->getMessage() . "');</script>";
                }
            } else {
                echo "<script>alert('Gagal upload gambar. Periksa folder uploads/ dan permission-nya.');</script>";
            }
        }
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
        .alert { padding: 10px; background: #f8d7da; color: #721c24; border-radius: 5px; margin-bottom: 15px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Konfirmasi Pembayaran</h2>
    <p>Pesanan: <b><?= htmlspecialchars($data['nama_jenis']) ?></b></p>
    
    <div class="rek-box">
        Silakan Transfer sebesar:<br>
        <h1 style="margin:10px 0;">Rp <?= number_format($data['total_harga'], 0, ',', '.') ?></h1>
        <hr>
        <b>BCA: 123-456-7890</b> (Admin Rental)<br>
        <b>DANA: 0812-3456-7890</b>
    </div>

    <form method="POST" enctype="multipart/form-data">
        <label>Metode Pembayaran</label>
        <select name="metode" required>
            <option value="">-- Pilih Metode --</option>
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