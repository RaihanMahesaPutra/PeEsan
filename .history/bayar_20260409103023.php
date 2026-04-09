<?php
include 'koneksi.php';

// Cek Login User
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header("Location: login.php");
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
    header("Location: riwayat.php");
    exit; 
}

// Cek status, jangan biarkan user bayar 2 kali
if ($data['status_transaksi'] != 'menunggu_pembayaran') {
    header("Location: riwayat.php");
    exit;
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #fafafa; transition: 0.3s; }
        body > div.container:nth-of-type(1) { padding-top: 100px !important; }
        .payment-wrapper { max-width: 950px; margin: 0 auto; }
        .payment-card { background: #fff; border-radius: 20px; border: 1px solid #eaeaea; box-shadow: 0 15px 35px rgba(0,0,0,0.04); overflow: hidden; }
        .summary-section { background: #000; color: #fff; padding: 35px; position: relative; overflow: hidden; }
        .form-section { padding: 35px; }
        .btn-black { background: #000; color: #fff; padding: 12px 24px; border-radius: 50px; font-weight: 600; transition: 0.3s; border: none; width: 100%; display: flex; align-items: center; justify-content: center; }
        .btn-black:hover { background: #333; color: #fff; transform: translateY(-2px); box-shadow: 0 8px 15px rgba(0,0,0,0.1); }
        .bank-card { background: #f8f9fa; border: 1px solid #eaeaea; border-radius: 14px; padding: 15px; margin-bottom: 12px; display: flex; align-items: center; }
        .bank-logo { width: 45px; height: 45px; background: #fff; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 1rem; margin-right: 15px; border: 1px solid #ddd; }
        .form-control, .form-select { border-radius: 10px; padding: 10px 15px; border: 1px solid #ddd; background: #f8f9fa; }
        
        [data-bs-theme="dark"] .swal2-popup { background-color: #1e1e1e !important; color: #fff !important; }
        [data-bs-theme="dark"] .payment-card { border-color: #333 !important; }
        [data-bs-theme="dark"] .bank-card { background: #222 !important; border-color: #333 !important; color: #fff !important; }
        [data-bs-theme="dark"] .bank-logo { background: #333 !important; border-color: #444 !important; color: #fff !important; }
    </style>
</head>
<body>

    <?php include 'navbar.php'; ?>

    <div class="container py-4 mb-5 mt-5">
        <div class="payment-wrapper">
            <div class="mb-4 text-center text-lg-start">
                <h3 class="fw-bold mb-1 text-dark">Selesaikan Pembayaran</h3>
                <p class="text-muted small">Pesanan Anda sedang menunggu pelunasan.</p>
            </div>

            <div class="payment-card">
                <div class="row g-0">
                    <div class="col-lg-5 summary-section d-flex flex-column justify-content-between">
                        <div class="position-relative z-1">
                            <span class="badge bg-light text-dark rounded-pill px-3 py-2 mb-4 fw-bold shadow-sm">
                                ID: #TRX-<?= str_pad($data['id_transaksi'], 4, '0', STR_PAD_LEFT) ?>
                            </span>
                            <p class="text-white-50 mb-1 small text-uppercase">Total Tagihan</p>
                            <div class="fs-1 fw-bold text-white mb-4">Rp <?= number_format($data['total_harga']) ?></div>
                            
                            <div class="d-flex align-items-center mb-4 bg-white bg-opacity-10 p-3 rounded-4 border border-secondary border-opacity-25">
                                <div class="me-3 flex-shrink-0" style="width: 50px; height: 50px; border-radius: 10px; overflow: hidden; background: #fff;">
                                    <?php if($ada_foto): ?>
                                        <img src="<?= $foto ?>" class="w-100 h-100" style="object-fit: cover;">
                                    <?php else: ?>
                                        <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-light text-dark"><i class="bi bi-joystick fs-4"></i></div>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1 text-white"><?= $data['nama_jenis'] ?></h6>
                                    <small class="text-white-50"><?= date('d M', strtotime($data['tanggal_mulai'])) ?> - <?= date('d M Y', strtotime($data['tanggal_selesai'])) ?></small>
                                </div>
                            </div>
                        </div>

                        <div class="position-relative z-1 mt-3">
                            <p class="text-white-50 small mb-2 fw-medium">TRANSFER KE REKENING:</p>
                            <div class="bank-card bg-white text-dark p-2 rounded-3 mb-2">
                                <div class="bank-logo text-primary border-0 bg-light my-1 ms-1">BCA</div>
                                <div><h6 class="fw-bold mb-0">123-456-7890</h6><small class="text-muted">a.n Srome Console</small></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-7 form-section">
                        <h5 class="fw-bold mb-3 text-dark"><i class="bi bi-cloud-arrow-up text-primary me-2"></i> Konfirmasi Transfer</h5>
                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted">Metode yang Digunakan</label>
                                <select name="metode" class="form-select" required>
                                    <option value="">-- Pilih Bank / E-Wallet --</option>
                                    <option value="BCA">Bank BCA</option>
                                    <option value="OVO">OVO</option>
                                    <option value="GOPAY">GoPay</option>
                                </select>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold small text-muted">Upload Bukti</label>
                                <input type="file" name="bukti" class="form-control" required accept="image/*">
                            </div>
                            <div class="d-flex gap-2 mt-4">
                                <a href="riwayat.php" class="btn btn-outline-dark rounded-pill px-4 fw-bold">Nanti</a>
                                <button type="submit" name="kirim_bukti" class="btn-black flex-grow-1">Kirim Bukti</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php
    if (isset($_POST['kirim_bukti'])) {
        $metode = $_POST['metode'];
        $jumlah = $data['total_harga'];
        $tgl    = date('Y-m-d H:i:s');
        
        $nama_file = $_FILES['bukti']['name'];
        $tmp_file  = $_FILES['bukti']['tmp_name'];
        $ext       = pathinfo($nama_file, PATHINFO_EXTENSION);
        $nama_baru = "bukti_trx" . $id_transaksi . "_" . time() . "." . $ext;
        
        if (!is_dir('uploads/bukti')) { mkdir('uploads/bukti', 0777, true); }
        $lokasi = "uploads/bukti/" . $nama_baru; 
        
        if (move_uploaded_file($tmp_file, $lokasi)) {
            mysqli_begin_transaction($koneksi);
            try {
                mysqli_query($koneksi, "INSERT INTO payments (transaksi_id, tipe_pembayaran, metode_pembayaran, jumlah_pembayaran, tanggal_pembayaran, status_pembayaran, bukti_pembayaran, created_at)
                                        VALUES ('$id_transaksi', 'sewa', '$metode', '$jumlah', '$tgl', 'pending', '$lokasi', '$tgl')");
                mysqli_query($koneksi, "UPDATE rentals SET status_transaksi = 'menunggu_konfirmasi' WHERE id_transaksi = '$id_transaksi'");
                mysqli_commit($koneksi);
                
                echo "<script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Bukti Terkirim!',
                        text: 'Admin akan segera memverifikasi pembayaran Anda.',
                        confirmButtonColor: '#000'
                    }).then(() => { window.location='riwayat.php'; });
                </script>";
            } catch (Exception $e) {
                mysqli_rollback($koneksi);
                echo "<script>Swal.fire({icon: 'error', title: 'Gagal', text: 'Kesalahan database.'});</script>";
            }
        } else {
            echo "<script>Swal.fire({icon: 'error', title: 'Gagal', text: 'Gagal upload gambar.'});</script>";
        }
    }
    ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>