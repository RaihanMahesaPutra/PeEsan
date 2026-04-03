<?php
include 'koneksi.php';

// Cek Login User
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    echo "<script>alert('Silakan Login terlebih dahulu!'); window.location='login.php';</script>";
    exit;
}

$id_transaksi = isset($_GET['id']) ? mysqli_real_escape_string($koneksi, $_GET['id']) : '';

// Ambil data transaksi beserta gambar produknya
$query = "SELECT rentals.*, products.nama_jenis, products.gambar_produk 
          FROM rentals 
          JOIN inventories ON rentals.inventaris_id = inventories.id_inventaris
          JOIN products ON inventories.jenis_id = products.id_barang
          WHERE id_transaksi = '$id_transaksi' AND rentals.penyewa_id = '{$_SESSION['id_users']}'";
$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);

if (!$data) { 
    echo "<script>alert('Data transaksi tidak ditemukan atau bukan milik Anda!'); window.location='riwayat.php';</script>";
    exit; 
}

// Cek status, jangan biarkan user bayar 2 kali untuk pesanan yang sama
if ($data['status_transaksi'] != 'menunggu_pembayaran') {
    echo "<script>alert('Pesanan ini sudah dibayar atau dibatalkan.'); window.location='riwayat.php';</script>";
    exit;
}

// PROSES UPLOAD BUKTI
if (isset($_POST['kirim_bukti'])) {
    $metode = $_POST['metode'];
    $jumlah = $data['total_harga'];
    $tgl    = date('Y-m-d H:i:s');
    
    // Logika Upload File
    $nama_file = $_FILES['bukti']['name'];
    $tmp_file  = $_FILES['bukti']['tmp_name'];
    $ext       = pathinfo($nama_file, PATHINFO_EXTENSION);
    $nama_baru = "bukti_trx" . $id_transaksi . "_" . time() . "." . $ext;
    
    // Buat folder khusus bukti pembayaran jika belum ada
    if (!is_dir('uploads/bukti')) { mkdir('uploads/bukti', 0777, true); }
    $lokasi = "uploads/bukti/" . $nama_baru; 
    
    if (move_uploaded_file($tmp_file, $lokasi)) {
        // 1. Simpan ke tabel payments menggunakan Transaction
        mysqli_begin_transaction($koneksi);
        try {
            $sql_bayar = "INSERT INTO payments (transaksi_id, tipe_pembayaran, metode_pembayaran, jumlah_pembayaran, tanggal_pembayaran, status_pembayaran, bukti_pembayaran, created_at)
                          VALUES ('$id_transaksi', 'sewa', '$metode', '$jumlah', '$tgl', 'pending', '$lokasi', '$tgl')";
            mysqli_query($koneksi, $sql_bayar);

            // 2. Update status rentals
            $sql_update = "UPDATE rentals SET status_transaksi = 'menunggu_konfirmasi' WHERE id_transaksi = '$id_transaksi'";
            mysqli_query($koneksi, $sql_update);

            mysqli_commit($koneksi);
            echo "<script>alert('Pembayaran berhasil dikirim! Silakan tunggu konfirmasi Admin.'); window.location='riwayat.php';</script>";
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "<script>alert('Terjadi kesalahan pada sistem database.');</script>";
        }
    } else {
        echo "<script>alert('Gagal mengupload gambar bukti pembayaran.');</script>";
    }
}

// Cek Gambar Produk
$foto = "uploads/produk/" . $data['gambar_produk'];
$ada_foto = (!empty($data['gambar_produk']) && file_exists($foto));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - Srome Console</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #fafafa; }
        body > div.container:nth-of-type(1) { padding-top: 120px !important; }
        
        .payment-card { background: #fff; border-radius: 24px; border: 1px solid #eaeaea; box-shadow: 0 15px 35px rgba(0,0,0,0.03); overflow: hidden; }
        .summary-section { background: #000; color: #fff; padding: 40px; position: relative; overflow: hidden; }
        .form-section { padding: 40px; }
        
        .btn-black { background: #000; color: #fff; padding: 14px 30px; border-radius: 50px; font-weight: 600; transition: 0.3s; border: none; width: 100%; display: flex; align-items: center; justify-content: center; }
        .btn-black:hover { background: #333; color: #fff; transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        
        .bank-card { background: #f8f9fa; border: 1px solid #eaeaea; border-radius: 16px; padding: 20px; margin-bottom: 15px; display: flex; align-items: center; }
        .bank-logo { width: 50px; height: 50px; background: #fff; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 1.2rem; margin-right: 15px; border: 1px solid #ddd; }
        
        .form-control, .form-select { border-radius: 12px; padding: 12px 15px; border: 1px solid #ddd; background: #f8f9fa; }
        .form-control:focus, .form-select:focus { border-color: #000; box-shadow: 0 0 0 0.2rem rgba(0,0,0,0.05); background: #fff; }
        
        /* Dekorasi Background Hitam */
        .bg-pattern { position: absolute; right: -50px; bottom: -50px; opacity: 0.1; font-size: 15rem; transform: rotate(-15deg); }
    </style>
</head>
<body>

    <?php include 'navbar.php'; ?>

    <div class="container py-5 mb-5 mt-5">
        <div class="mb-4 text-center text-md-start">
            <h2 class="fw-bold mb-1">Penyelesaian Pembayaran.</h2>
            <p class="text-muted">Selesaikan pembayaran agar pesanan Anda segera kami siapkan.</p>
        </div>

        <div class="payment-card">
            <div class="row g-0">
                
                <div class="col-lg-5 summary-section d-flex flex-column justify-content-between">
                    <i class="bi bi-wallet2 bg-pattern"></i> <div class="position-relative z-1">
                        <span class="badge bg-light text-dark rounded-pill px-3 py-2 mb-4 fw-bold">ID Transaksi: #TRX-<?= str_pad($data['id_transaksi'], 4, '0', STR_PAD_LEFT) ?></span>
                        
                        <p class="text-white-50 mb-1 small text-uppercase letter-spacing-1">Total Pembayaran</p>
                        <h1 class="display-4 fw-bold text-white mb-4">Rp <?= number_format($data['total_harga']) ?></h1>
                        
                        <div class="d-flex align-items-center mb-5 bg-white bg-opacity-10 p-3 rounded-4 border border-secondary border-opacity-25">
                            <div class="me-3" style="width: 60px; height: 60px; border-radius: 12px; overflow: hidden; background: #fff;">
                                <?php if($ada_foto): ?>
                                    <img src="<?= $foto ?>" class="w-100 h-100" style="object-fit: cover;">
                                <?php else: ?>
                                    <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-light text-dark"><i class="bi bi-joystick fs-3"></i></div>
                                <?php endif; ?>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1 text-white"><?= $data['nama_jenis'] ?></h6>
                                <small class="text-white-50">Durasi: <?= date('d M Y', strtotime($data['tanggal_mulai'])) ?> - <?= date('d M Y', strtotime($data['tanggal_selesai'])) ?></small>
                            </div>
                        </div>
                    </div>

                    <div class="position-relative z-1">
                        <p class="text-white-50 small mb-3">TRANSFER KE REKENING BERIKUT:</p>
                        
                        <div class="d-flex align-items-center bg-white text-dark p-3 rounded-4 mb-3">
                            <div class="bank-logo text-primary border-0 bg-light">BCA</div>
                            <div>
                                <h5 class="fw-bold mb-0">123-456-7890</h5>
                                <small class="text-muted">a.n Srome Console Official</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-center bg-white text-dark p-3 rounded-4">
                            <div class="bank-logo text-warning border-0 bg-light">OVO</div>
                            <div>
                                <h5 class="fw-bold mb-0">0812-3456-7890</h5>
                                <small class="text-muted">a.n Srome Console</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7 form-section d-flex flex-column justify-content-center">
                    
                    <h4 class="fw-bold mb-4"><i class="bi bi-cloud-arrow-up text-primary me-2"></i> Konfirmasi Bukti Transfer</h4>
                    <p class="text-muted mb-4 pb-3 border-bottom border-2 border-dashed">
                        Pastikan Anda mentransfer sesuai dengan <b>Total Pembayaran</b> hingga tiga digit terakhir. Upload tangkapan layar (screenshot) atau foto struk asli.
                    </p>

                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-4">
                            <label class="form-label fw-bold small text-muted text-uppercase">Metode yang Digunakan <span class="text-danger">*</span></label>
                            <select name="metode" class="form-select form-select-lg" required>
                                <option value="">-- Pilih Bank / E-Wallet --</option>
                                <option value="BCA">Bank BCA</option>
                                <option value="OVO">OVO</option>
                                <option value="GOPAY">GoPay</option>
                                <option value="Bank Lainnya">Bank Lainnya</option>
                            </select>
                        </div>

                        <div class="mb-5">
                            <label class="form-label fw-bold small text-muted text-uppercase">Upload Bukti <span class="text-danger">*</span></label>
                            <div class="position-relative">
                                <input type="file" name="bukti" id="bukti" class="form-control form-control-lg" required accept="image/jpeg, image/png, image/jpg" style="padding-left: 45px;">
                                <i class="bi bi-image position-absolute text-muted fs-5" style="top: 10px; left: 15px;"></i>
                            </div>
                            <div class="form-text mt-2"><i class="bi bi-info-circle me-1"></i> Format diterima: JPG, PNG. Maksimal ukuran 2MB.</div>
                        </div>

                        <div class="d-flex gap-3 mt-4">
                            <a href="riwayat.php" class="btn btn-outline-dark rounded-pill px-4 py-3 fw-bold">Nanti Saja</a>
                            <button type="submit" name="kirim_bukti" class="btn-black flex-grow-1 py-3 fs-6">
                                Kirim Bukti Pembayaran <i class="bi bi-arrow-right-short fs-4 ms-1"></i>
                            </button>
                        </div>
                    </form>
                    
                </div>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>