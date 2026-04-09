<?php
include 'koneksi.php';

// 1. Cek Login User (Proteksi Halaman)
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header("Location: login.php");
    exit;
}

$id_transaksi = isset($_GET['id']) ? mysqli_real_escape_string($koneksi, $_GET['id']) : '';

// 2. Ambil data transaksi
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
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - PeEsan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { background-color: #fafafa; padding-top: 120px; font-family: 'Poppins', sans-serif; }
        .payment-card { background: #fff; border-radius: 20px; border: 1px solid #eee; overflow: hidden; }
        .preview-upload { width: 100%; height: 250px; background: #f8f9fa; border: 2px dashed #ddd; border-radius: 15px; display: flex; align-items: center; justify-content: center; overflow: hidden; }
        .preview-upload img { width: 100%; height: 100%; object-fit: contain; }
    </style>
</head>
<body>

    <?php include 'navbar.php'; ?>

    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="payment-card shadow-sm p-4">
                    <h4 class="fw-bold mb-4">Konfirmasi Pembayaran</h4>
                    
                    <div class="alert alert-info border-0 rounded-4 mb-4">
                        <small class="d-block mb-1">TOTAL TRANSFER:</small>
                        <h3 class="fw-bold mb-0">Rp <?= number_format($data['total_harga']) ?></h3>
                    </div>

                    <form action="" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id_transaksi" value="<?= $data['id_transaksi'] ?>">
                        <input type="hidden" name="jumlah_bayar" value="<?= $data['total_harga'] ?>">

                        <div class="mb-3">
                            <label class="form-label small fw-bold">METODE PEMBAYARAN</label>
                            <select name="metode" class="form-select shadow-none" required>
                                <option value="">Pilih Bank / E-Wallet</option>
                                <option value="BCA">BCA - 12345678 (A/N MA HESA)</option>
                                <option value="DANA">DANA - 0812345678 (A/N MA HESA)</option>
                                <option value="SHOPEEPAY">ShopeePay - 0812345678 (A/N MA HESA)</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold">UNGGAH BUKTI TRANSFER</label>
                            <div class="preview-upload mb-2" id="boxPreview">
                                <i class="bi bi-cloud-arrow-up display-4 text-muted" id="iconPreview"></i>
                                <img id="imgPreview" src="#" style="display:none;">
                            </div>
                            <input type="file" name="bukti" id="inputBukti" class="form-control" accept="image/*" required>
                        </div>

                        <button type="submit" name="kirim_pembayaran" class="btn btn-dark w-100 rounded-pill py-3 fw-bold shadow-sm">
                            Kirim Konfirmasi <i class="bi bi-send-fill ms-2"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php
    if (isset($_POST['kirim_pembayaran'])) {
        $id_trx  = $_POST['id_transaksi'];
        $jumlah  = $_POST['jumlah_bayar'];
        $metode  = $_POST['metode'];
        $tgl_now = date('Y-m-d H:i:s');

        // Logika Upload
        $nama_file = $_FILES['bukti']['name'];
        $tmp_file  = $_FILES['bukti']['tmp_name'];
        $ext       = pathinfo($nama_file, PATHINFO_EXTENSION);
        $nama_baru = "PAY_" . time() . "_" . $id_trx . "." . $ext;
        
        if (!is_dir('uploads/bukti')) { mkdir('uploads/bukti', 0777, true); }
        $lokasi = "uploads/bukti/" . $nama_baru;

        if (move_uploaded_file($tmp_file, $lokasi)) {
            // Gunakan Transaksi Database agar aman
            mysqli_begin_transaction($koneksi);
            try {
                // 1. Simpan ke tabel payments (Pastikan kolom sesuai database kamu)
                $q1 = "INSERT INTO payments (transaksi_id, metode_pembayaran, jumlah_pembayaran, status_pembayaran, bukti_pembayaran, created_at) 
                       VALUES ('$id_trx', '$metode', '$jumlah', 'pending', '$nama_baru', '$tgl_now')";
                mysqli_query($koneksi, $q1);

                // 2. Update status di tabel rentals
                $q2 = "UPDATE rentals SET status_transaksi = 'menunggu_konfirmasi' WHERE id_transaksi = '$id_trx'";
                mysqli_query($koneksi, $q2);

                mysqli_commit($koneksi);
                echo "<script>
                    Swal.fire({icon: 'success', title: 'Berhasil!', text: 'Bukti pembayaran terkirim, mohon tunggu verifikasi admin.', confirmButtonColor: '#000'}).then(() => { window.location='riwayat.php'; });
                </script>";
            } catch (Exception $e) {
                mysqli_rollback($koneksi);
                echo "<script>Swal.fire({icon: 'error', title: 'Error 500', text: 'Gagal memperbarui database.'});</script>";
            }
        } else {
            echo "<script>Swal.fire({icon: 'error', title: 'Gagal', text: 'File tidak bisa diupload ke server.'});</script>";
        }
    }
    ?>

    <script>
        // Script Preview Gambar
        const input = document.getElementById('inputBukti');
        const preview = document.getElementById('imgPreview');
        const icon = document.getElementById('iconPreview');

        input.onchange = evt => {
            const [file] = input.files;
            if (file) {
                preview.src = URL.createObjectURL(file);
                preview.style.display = 'block';
                icon.style.display = 'none';
            }
        }
    </script>
</body>
</html>