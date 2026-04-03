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
        mysqli_begin_transaction($koneksi);
        try {
            $sql_bayar = "INSERT INTO payments (transaksi_id, tipe_pembayaran, metode_pembayaran, jumlah_pembayaran, tanggal_pembayaran, status_pembayaran, bukti_pembayaran, created_at)
                          VALUES ('$id_transaksi', 'sewa', '$metode', '$jumlah', '$tgl', 'pending', '$lokasi', '$tgl')";
            mysqli_query($koneksi, $sql_bayar);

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
        body > div.container:nth-of-type(1) { padding-top: 100px !important; }
        
        /* Pembatasan lebar maksimal agar tidak raksasa di desktop */
        .payment-wrapper { max-width: 950px; margin: 0 auto; }
        
        .payment-card { background: #fff; border-radius: 20px; border: 1px solid #eaeaea; box-shadow: 0 15px 35px rgba(0,0,0,0.04); overflow: hidden; }
        
        .summary-section { background: #000; color: #fff; padding: 35px; position: relative; overflow: hidden; }
        .form-section { padding: 35px; }
        
        .btn-black { background: #000; color: #fff; padding: 12px 24px; border-radius: 50px; font-weight: 600; transition: 0.3s; border: none; width: 100%; display: flex; align-items: center; justify-content: center; }
        .btn-black:hover { background: #333; color: #fff; transform: translateY(-2px); box-shadow: 0 8px 15px rgba(0,0,0,0.1); }
        
        .bank-card { background: #f8f9fa; border: 1px solid #eaeaea; border-radius: 14px; padding: 15px; margin-bottom: 12px; display: flex; align-items: center; }
        .bank-logo { width: 45px; height: 45px; background: #fff; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 1rem; margin-right: 15px; border: 1px solid #ddd; }
        
        .form-control, .form-select { border-radius: 10px; padding: 10px 15px; border: 1px solid #ddd; background: #f8f9fa; }
        .form-control:focus, .form-select:focus { border-color: #000; box-shadow: 0 0 0 0.2rem rgba(0,0,0,0.05); background: #fff; }
        
        .bg-pattern { position: absolute; right: -30px; bottom: -30px; opacity: 0.08; font-size: 12rem; transform: rotate(-15deg); }
        .price-text { font-size: 2.2rem; font-weight: 800; letter-spacing: -1px; }

        /* OPTIMASI TAMPILAN MOBILE */
        @media (max-width: 991px) {
            .summary-section { padding: 25px 20px; }
            .form-section { padding: 25px 20px; }
            .bg-pattern { font-size: 8rem; right: -10px; bottom: -10px; }
            .price-text { font-size: 1.8rem; }
        }
    </style>
</head>
<body>

    <?php include 'navbar.php'; ?>

    <div class="container py-4 mb-5 mt-50px">
        <div class="payment-wrapper">
            
            <div class="mb-4 text-center text-lg-start">
                <h3 class="fw-bold mb-1">Selesaikan Pembayaran</h3>
                <p class="text-muted small">Pesanan Anda sedang menunggu pelunasan.</p>
            </div>

            <div class="payment-card">
                <div class="row g-0">
                    
                    <div class="col-lg-5 summary-section d-flex flex-column justify-content-between">
                        <i class="bi bi-wallet2 bg-pattern"></i> 
                        
                        <div class="position-relative z-1">
                            <span class="badge bg-light text-dark rounded-pill px-3 py-2 mb-4 fw-bold shadow-sm" style="font-size: 0.8rem;">
                                ID: #TRX-<?= str_pad($data['id_transaksi'], 4, '0', STR_PAD_LEFT) ?>
                            </span>
                            
                            <p class="text-white-50 mb-1 small text-uppercase" style="letter-spacing: 1px;">Total Tagihan</p>
                            <div class="price-text text-white mb-4">Rp <?= number_format($data['total_harga']) ?></div>
                            
                            <div class="d-flex align-items-center mb-4 bg-white bg-opacity-10 p-3 rounded-4 border border-secondary border-opacity-25">
                                <div class="me-3 flex-shrink-0" style="width: 50px; height: 50px; border-radius: 10px; overflow: hidden; background: #fff;">
                                    <?php if($ada_foto): ?>
                                        <img src="<?= $foto ?>" class="w-100 h-100" style="object-fit: cover;">
                                    <?php else: ?>
                                        <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-light text-dark"><i class="bi bi-joystick fs-4"></i></div>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1 text-white" style="font-size: 0.95rem;"><?= $data['nama_jenis'] ?></h6>
                                    <small class="text-white-50" style="font-size: 0.75rem;"><?= date('d M', strtotime($data['tanggal_mulai'])) ?> - <?= date('d M Y', strtotime($data['tanggal_selesai'])) ?></small>
                                </div>
                            </div>
                        </div>

                        <div class="position-relative z-1 mt-3">
                            <p class="text-white-50 small mb-2 fw-medium" style="font-size: 0.75rem;">TRANSFER KE REKENING BERIKUT:</p>
                            
                            <div class="bank-card bg-white text-dark p-2 rounded-3 mb-2">
                                <div class="bank-logo text-primary border-0 bg-light my-1 ms-1">BCA</div>
                                <div>
                                    <h6 class="fw-bold mb-0">123-456-7890</h6>
                                    <small class="text-muted" style="font-size: 0.75rem;">a.n Srome Console</small>
                                </div>
                            </div>
                            
                            <div class="bank-card bg-white text-dark p-2 rounded-3">
                                <div class="bank-logo text-warning border-0 bg-light my-1 ms-1">OVO</div>
                                <div>
                                    <h6 class="fw-bold mb-0">0812-3456-7890</h6>
                                    <small class="text-muted" style="font-size: 0.75rem;">a.n Srome Console</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-7 form-section d-flex flex-column justify-content-center">
                        
                        <h5 class="fw-bold mb-3"><i class="bi bi-cloud-arrow-up text-primary me-2"></i> Konfirmasi Transfer</h5>
                        <p class="text-muted small mb-4 pb-3 border-bottom border-dashed">
                            Pastikan mentransfer sesuai <b>Total Tagihan</b>. Upload foto struk asli atau *screenshot* m-banking Anda.
                        </p>

                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted">Metode yang Digunakan <span class="text-danger">*</span></label>
                                <select name="metode" class="form-select" required>
                                    <option value="">-- Pilih Bank / E-Wallet --</option>
                                    <option value="BCA">Bank BCA</option>
                                    <option value="OVO">OVO</option>
                                    <option value="GOPAY">GoPay</option>
                                    <option value="Bank Lainnya">Bank Lainnya</option>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold small text-muted">Upload Bukti <span class="text-danger">*</span></label>
                                <div class="position-relative">
                                    <input type="file" name="bukti" class="form-control" required accept="image/jpeg, image/png, image/jpg" style="padding-left: 40px;">
                                    <i class="bi bi-image position-absolute text-muted" style="top: 10px; left: 12px;"></i>
                                </div>
                                <div class="form-text mt-1" style="font-size: 0.75rem;"><i class="bi bi-info-circle me-1"></i> JPG/PNG. Maks 2MB.</div>
                            </div>

                            <div class="d-flex gap-2 mt-4 pt-2">
                                <a href="riwayat.php" class="btn btn-outline-dark rounded-pill px-4 fw-bold">Nanti</a>
                                <button type="submit" name="kirim_bukti" class="btn-black flex-grow-1">
                                    Kirim Bukti <i class="bi bi-arrow-right-short fs-5 ms-1"></i>
                                </button>
                            </div>
                        </form>
                        
                    </div>
                </div>
            </div>
            
        </div>
    </div>

    <?php include 'footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>