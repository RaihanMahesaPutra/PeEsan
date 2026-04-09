<?php
include 'koneksi.php';

// 1. Cek Login User
if (session_status() == PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header("Location: login.php");
    exit;
}

// 2. Ambil Data Barang
$id_barang = isset($_GET['id']) ? mysqli_real_escape_string($koneksi, $_GET['id']) : '';
$query = "SELECT * FROM products WHERE id_barang = '$id_barang'";
$result = mysqli_query($koneksi, $query);
$barang = mysqli_fetch_assoc($result);

if (!$barang) { 
    header("Location: katalog.php");
    exit; 
}

$foto = "uploads/produk/" . $barang['gambar_produk'];
$ada_foto = (!empty($barang['gambar_produk']) && file_exists($foto));

// 3. Cek Ketersediaan Stok
$query_stok = "SELECT id_inventaris FROM inventories WHERE jenis_id = '$id_barang' AND status_ketersediaan = 'Tersedia' LIMIT 1";
$stok_result = mysqli_query($koneksi, $query_stok);
$unit_ready  = mysqli_fetch_assoc($stok_result);
$habis = !$unit_ready;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - <?= $barang['nama_jenis'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #fafafa; padding-top: 100px; transition: 0.3s; }
        .checkout-card { background: #fff; border-radius: 24px; border: 1px solid #eaeaea; box-shadow: 0 15px 35px rgba(0,0,0,0.03); overflow: hidden; }
        .summary-section { background: #f8f9fa; border-right: 1px solid #eaeaea; padding: 40px; }
        .form-section { padding: 40px; }
        .total-price { font-size: 2.2rem; font-weight: 800; letter-spacing: -1px; }
        .img-preview { border-radius: 16px; width: 100%; height: 200px; object-fit: cover; background: #fff; border: 1px solid #eee; display: flex; align-items: center; justify-content: center; }

        /* SweetAlert Dark Mode Sync */
        [data-bs-theme="dark"] .swal2-popup { background-color: #1e1e1e !important; color: #fff !important; }
        [data-bs-theme="dark"] .swal2-title, [data-bs-theme="dark"] .swal2-html-container { color: #fff !important; }
        [data-bs-theme="dark"] .summary-section { background: #161616 !important; border-color: #333 !important; }
        [data-bs-theme="dark"] .checkout-card { background: #1e1e1e !important; border-color: #333 !important; }
    </style>
</head>
<body>

    <?php include 'navbar.php'; ?>

    <div class="container py-5">
        <div class="mb-4 text-center">
            <h2 class="fw-bold text-dark">Checkout Pesanan.</h2>
        </div>

        <div class="checkout-card">
            <div class="row g-0">
                <div class="col-lg-5 summary-section">
                    <h5 class="fw-bold mb-4">Ringkasan Produk</h5>
                    <div class="img-preview mb-4 shadow-sm">
                        <?php if($ada_foto): ?>
                            <img src="<?= $foto ?>" class="w-100 h-100" style="object-fit: cover; border-radius: 16px;">
                        <?php else: ?>
                            <i class="bi bi-joystick text-muted opacity-25" style="font-size: 5rem;"></i>
                        <?php endif; ?>
                    </div>
                    <h4 class="fw-bold mb-2"><?= $barang['nama_jenis'] ?></h4>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Tarif / Hari</span>
                        <span class="fw-bold">Rp <?= number_format($barang['harga_sewa_per_hari']) ?></span>
                    </div>
                    <div class="mt-4 pt-3 border-top text-center">
                        <span class="text-muted d-block mb-1">Total Tagihan Estimasi</span>
                        <div class="total-price text-dark" id="tampilan_harga_kiri">Rp <?= number_format($barang['harga_sewa_per_hari']) ?></div>
                    </div>
                </div>

                <div class="col-lg-7 form-section">
                    <?php if($habis): ?>
                        <div class="text-center py-5">
                            <h3 class="fw-bold text-danger">Stok Kosong</h3>
                            <p class="text-muted">Maaf, unit sedang tidak tersedia saat ini.</p>
                            <a href="katalog.php" class="btn btn-dark rounded-pill px-4">Pilih Produk Lain</a>
                        </div>
                    <?php else: ?>
                        <form method="POST">
                            <h5 class="fw-bold mb-4 text-dark"><i class="bi bi-calendar-check text-primary me-2"></i> Detail Waktu Sewa</h5>
                            
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-muted">TGL MULAI SEWA</label>
                                    <input type="date" name="tanggal_mulai" id="tgl_mulai" class="form-control" required min="<?= date('Y-m-d') ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-muted">DURASI (HARI)</label>
                                    <input type="number" name="durasi" id="durasi" class="form-control" min="1" value="1" required>
                                </div>
                            </div>

                            <div class="p-3 bg-light rounded-4 border mb-4">
                                <small class="text-muted d-block mb-1">ESTIMASI PENGEMBALIAN</small>
                                <span id="tgl_kembali" class="fw-bold fs-5 text-dark">-</span>
                            </div>

                            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="fw-bold text-dark">Total Pembayaran</span>
                                    <span class="fs-4 fw-bold text-primary" id="total_kanan">Rp <?= number_format($barang['harga_sewa_per_hari']) ?></span>
                                </div>
                                <button type="submit" name="proses_checkout" class="btn btn-dark rounded-pill py-3 px-5 fw-bold w-100 shadow-sm">
                                    Konfirmasi & Bayar <i class="bi bi-arrow-right ms-2"></i>
                                </button>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <?php
    if (isset($_POST['proses_checkout'])) {
        if ($habis) {
            echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Stok Habis',
                    text: 'Maaf, stok baru saja diambil pengguna lain.',
                    confirmButtonColor: '#000'
                }).then(() => { window.location='katalog.php'; });
            </script>";
        } else {
            $id_user     = $_SESSION['id_users'];
            $id_unit     = $unit_ready['id_inventaris']; 
            $tgl_mulai   = $_POST['tanggal_mulai'];
            $durasi      = (int)$_POST['durasi'];
            $tgl_selesai = date('Y-m-d', strtotime($tgl_mulai . " + $durasi days"));
            $total_harga = $barang['harga_sewa_per_hari'] * $durasi;
            
            mysqli_begin_transaction($koneksi);
            try {
                $insert = "INSERT INTO rentals (penyewa_id, inventaris_id, tanggal_mulai, tanggal_selesai, total_harga, status_transaksi, created_at)
                           VALUES ('$id_user', '$id_unit', '$tgl_mulai', '$tgl_selesai', '$total_harga', 'menunggu_pembayaran', NOW())";
                mysqli_query($koneksi, $insert);

                $update_stok = "UPDATE inventories SET status_ketersediaan = 'Disewa' WHERE id_inventaris = '$id_unit'";
                mysqli_query($koneksi, $update_stok);

                mysqli_commit($koneksi);
                echo "<script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Pesanan Berhasil!',
                        text: 'Silakan lakukan pembayaran untuk mengonfirmasi.',
                        confirmButtonColor: '#000'
                    }).then(() => { window.location='riwayat.php'; });
                </script>";
            } catch (Exception $e) {
                mysqli_rollback($koneksi);
                echo "<script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: 'Terjadi kesalahan sistem.',
                        confirmButtonColor: '#000'
                    });
                </script>";
            }
        }
    }
    ?>

    <script>
        const inputTgl = document.getElementById('tgl_mulai');
        const inputDurasi = document.getElementById('durasi');
        const outputTgl = document.getElementById('tgl_kembali');
        const outputHargaKiri = document.getElementById('tampilan_harga_kiri');
        const outputHargaKanan = document.getElementById('total_kanan');
        const hargaPerHari = <?= $barang['harga_sewa_per_hari'] ?>;

        function hitung() {
            const tglVal = inputTgl.value;
            const durasiVal = parseInt(inputDurasi.value) || 0;
            if (tglVal && durasiVal > 0) {
                const date = new Date(tglVal);
                date.setDate(date.getDate() + durasiVal);
                const options = { year: 'numeric', month: 'short', day: 'numeric' };
                outputTgl.innerText = date.toLocaleDateString('id-ID', options);
                const total = hargaPerHari * durasiVal;
                const formatHarga = "Rp " + total.toLocaleString('id-ID');
                outputHargaKiri.innerText = formatHarga;
                outputHargaKanan.innerText = formatHarga;
            }
        }
        if (inputTgl) {
            inputTgl.addEventListener('change', hitung);
            inputDurasi.addEventListener('input', hitung);
        }
    </script>
</body>
</html>