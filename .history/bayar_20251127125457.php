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
<html lang="id">
<head>
    <title>Pembayaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <?php include 'navbar.php'; ?>
    
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-success text-white text-center">
                        <h4 class="mb-0">Konfirmasi Pembayaran</h4>
                    </div>
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <p class="mb-1">Total yang harus dibayar:</p>
                            <h2 class="fw-bold text-success">Rp <?= number_format($data['total_harga']) ?></h2>
                            <small class="text-muted">Pesanan: <?= $data['nama_jenis'] ?></small>
                        </div>

                        <div class="alert alert-warning text-center">
                            <strong>BCA: 123-456-7890</strong><br>
                            a.n. Admin Rental PS
                        </div>

                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Metode Pembayaran</label>
                                <select name="metode" class="form-select">
                                    <option value="Transfer Bank">Transfer Bank (BCA/Mandiri/BRI)</option>
                                    <option value="E-Wallet">E-Wallet (Dana/OVO/GoPay)</option>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold">Bukti Transfer</label>
                                <input type="file" name="bukti" class="form-control" required accept="image/*">
                                <div class="form-text">Format: JPG, PNG. Maks 2MB.</div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" name="kirim_bukti" class="btn btn-success">📤 Kirim Bukti</button>
                                <a href="riwayat.php" class="btn btn-outline-secondary">Kembali</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>