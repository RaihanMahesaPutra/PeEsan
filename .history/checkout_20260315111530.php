<?php
include 'koneksi.php';

// 1. Cek Login User
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    echo "<script>alert('Silakan Login sebagai Penyewa terlebih dahulu!'); window.location='login.php';</script>";
    exit;
}

// 2. Ambil Data Barang
$id_barang = isset($_GET['id']) ? mysqli_real_escape_string($koneksi, $_GET['id']) : '';
$query = "SELECT * FROM products WHERE id_barang = '$id_barang'";
$result = mysqli_query($koneksi, $query);
$barang = mysqli_fetch_assoc($result);

if (!$barang) { 
    echo "<script>alert('Barang tidak valid!'); window.location='katalog.php';</script>";
    exit; 
}

// Cek Gambar Produk
$foto = "uploads/produk/" . $barang['gambar_produk'];
$ada_foto = (!empty($barang['gambar_produk']) && file_exists($foto));

// 3. Cek Ketersediaan Stok
$query_stok = "SELECT id_inventaris FROM inventories WHERE jenis_id = '$id_barang' AND status_ketersediaan = 'Tersedia' LIMIT 1";
$stok_result = mysqli_query($koneksi, $query_stok);
$unit_ready  = mysqli_fetch_assoc($stok_result);

$habis = false;
if (!$unit_ready) {
    $habis = true;
}

// 4. Proses Simpan Pesanan
if (isset($_POST['sewa_sekarang'])) {
    if ($habis) {
        echo "<script>alert('Maaf, stok barang ini baru saja habis!'); window.location='index.php';</script>";
    } else {
        $id_user    = $_SESSION['id_users'];
        $id_unit    = $unit_ready['id_inventaris']; 
        
        $tgl_mulai  = $_POST['tanggal_mulai'];
        $durasi     = (int)$_POST['durasi'];
        $tgl_selesai = date('Y-m-d', strtotime($tgl_mulai . " + $durasi days"));
        $total_harga = $barang['harga_sewa_per_hari'] * $durasi;
        
        // --- MULAI TRANSAKSI DATABASE ---
        mysqli_begin_transaction($koneksi);

        try {
            // A. Insert ke tabel Rentals
            $insert = "INSERT INTO rentals (penyewa_id, inventaris_id, tanggal_mulai, tanggal_selesai, total_harga, status_transaksi, created_at)
                       VALUES ('$id_user', '$id_unit', '$tgl_mulai', '$tgl_selesai', '$total_harga', 'menunggu_pembayaran', NOW())";
            mysqli_query($koneksi, $insert);

            // B. UPDATE status Inventaris jadi 'Disewa'
            $update_stok = "UPDATE inventories SET status_ketersediaan = 'Disewa' WHERE id_inventaris = '$id_unit'";
            mysqli_query($koneksi, $update_stok);

            // Simpan perubahan
            mysqli_commit($koneksi);
            
            echo "<script>alert('Pesanan Berhasil! Stok telah diamankan untuk Anda.'); window.location='riwayat.php';</script>";

        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "<script>alert('Gagal memproses pesanan!');</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Srome Console</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #fafafa; }
        body > div.container:nth-of-type(1) { padding-top: 120px !important; }
        
        .checkout-card { background: #fff; border-radius: 24px; border: 1px solid #eaeaea; box-shadow: 0 15px 35px rgba(0,0,0,0.03); overflow: hidden; }
        .summary-section { background: #f8f9fa; border-right: 1px solid #eaeaea; padding: 40px; }
        .form-section { padding: 40px; }
        
        .btn-black { background: #000; color: #fff; padding: 14px 30px; border-radius: 50px; font-weight: 600; transition: 0.3s; border: none; width: 100%; }
        .btn-black:hover { background: #333; color: #fff; transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        .btn-black:disabled { background: #ccc; cursor: not-allowed; transform: none; box-shadow: none; }
        
        .img-preview { border-radius: 16px; width: 100%; height: 200px; object-fit: cover; background: #fff; border: 1px solid #eee; display: flex; align-items: center; justify-content: center; }
        .form-control { border-radius: 12px; padding: 12px 15px; border: 1px solid #ddd; background: #fff; }
        .form-control:focus { border-color: #000; box-shadow: 0 0 0 0.2rem rgba(0,0,0,0.05); }
        .total-price { font-size: 2.2rem; font-weight: 800; letter-spacing: -1px; }
    </style>
</head>
<body>

    <?php include 'navbar.php'; ?>

    <div class="container py-5 mt-5">
        
        <div class="mb-4">
            <h2 class="fw-bold mb-1">Checkout Pesanan.</h2>
            <p class="text-muted">Lengkapi detail penyewaan Anda di bawah ini.</p>
        </div>

        <div class="checkout-card">
            <div class="row g-0">
                
                <div class="col-lg-5 summary-section">
                    <h5 class="fw-bold mb-4">Ringkasan Produk</h5>
                    
                    <div class="img-preview mb-4 shadow-sm">
                        <?php if($ada_foto): ?>
                            <img src="<?= $foto ?>" alt="<?= $barang['nama_jenis'] ?>" class="w-100 h-100" style="object-fit: cover; border-radius: 16px;">
                        <?php else: ?>
                            <i class="bi bi-joystick text-muted opacity-25" style="font-size: 5rem;"></i>
                        <?php endif; ?>
                    </div>

                    <h4 class="fw-bold mb-2"><?= $barang['nama_jenis'] ?></h4>
                    <p class="text-muted small mb-4 pb-3 border-bottom border-2 border-dashed">
                        Pastikan barang yang Anda pilih sudah sesuai. Harga di bawah adalah tarif dasar per hari.
                    </p>

                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Tarif Sewa (Per Hari)</span>
                        <span class="fw-bold">Rp <?= number_format($barang['harga_sewa_per_hari']) ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Biaya Layanan</span>
                        <span class="fw-bold text-success">Gratis</span>
                    </div>
                    
                    <div class="mt-4 pt-3 border-top">
                        <span class="text-muted d-block mb-1">Total Tagihan Estimasi</span>
                        <div class="total-price text-dark" id="tampilan_harga_kiri">Rp <?= number_format($barang['harga_sewa_per_hari']) ?></div>
                    </div>
                </div>

                <div class="col-lg-7 form-section d-flex flex-column justify-content-center">
                    
                    <?php if($habis): ?>
                        <div class="text-center py-5">
                            <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-inline-flex p-4 mb-4">
                                <i class="bi bi-x-circle-fill" style="font-size: 3rem;"></i>
                            </div>
                            <h3 class="fw-bold text-dark">Stok Sedang Kosong</h3>
                            <p class="text-muted mb-4">Maaf, seluruh unit untuk <b><?= $barang['nama_jenis'] ?></b> sedang disewa oleh pelanggan lain.</p>
                            <a href="katalog.php" class="btn btn-dark rounded-pill px-5 py-3 fw-bold">Pilih Konsol Lain</a>
                        </div>
                    <?php else: ?>
                    
                        <h5 class="fw-bold mb-4"><i class="bi bi-calendar-check text-primary me-2"></i> Detail Waktu Sewa</h5>
                        
                        <form method="POST">
                            <div class="row g-4 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-muted text-uppercase">Tgl Mulai Sewa <span class="text-danger">*</span></label>
                                    <input type="date" name="tanggal_mulai" id="tgl_mulai" class="form-control form-control-lg" required min="<?= date('Y-m-d') ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-muted text-uppercase">Durasi Sewa (Hari) <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="number" name="durasi" id="durasi" class="form-control form-control-lg" min="1" value="1" required>
                                        <span class="input-group-text bg-white">Hari</span>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-5 p-4 bg-light rounded-4 border">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-2">Estimasi Pengembalian Unit</label>
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-clock-history fs-4 text-muted me-3"></i>
                                    <input type="text" id="tgl_kembali" class="form-control-plaintext fw-bold fs-5 text-dark p-0" readonly value="-">
                                </div>
                            </div>

                            <div class="alert alert-warning border-0 bg-warning bg-opacity-10 text-dark rounded-4 mb-4" style="font-size: 0.9rem;">
                                <i class="bi bi-info-circle-fill text-warning me-2"></i> Dengan menekan tombol di bawah, Anda menyetujui <a href="syarat.php" class="text-dark fw-bold">Syarat & Ketentuan</a> rental kami.
                            </div>

                            <button type="submit" name="sewa_sekarang" class="btn-black btn-lg">
                                <i class="bi bi-lock-fill me-2"></i> Konfirmasi & Booking Sekarang
                            </button>
                        </form>

                    <?php endif; ?>
                    
                </div>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>

    <script>
        // Logika Javascript untuk perhitungan Harga & Tanggal secara real-time
        const inputTgl = document.getElementById('tgl_mulai');
        const inputDurasi = document.getElementById('durasi');
        const outputTgl = document.getElementById('tgl_kembali');
        const outputHargaKiri = document.getElementById('tampilan_harga_kiri');
        
        const hargaPerHari = <?= $barang['harga_sewa_per_hari'] ?>;

        function hitung() {
            if (!inputTgl || !inputDurasi) return; // Mencegah error jika form tidak ada (saat stok habis)

            const tglVal = inputTgl.value;
            const durasiVal = parseInt(inputDurasi.value) || 0;
            
            if (tglVal && durasiVal > 0) {
                const date = new Date(tglVal);
                date.setDate(date.getDate() + durasiVal);
                
                const namaBulan = ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Ags", "Sep", "Okt", "Nov", "Des"];
                const yyyy = date.getFullYear();
                const mm = namaBulan[date.getMonth()];
                const dd = String(date.getDate()).padStart(2, '0');
                
                outputTgl.value = `${dd} ${mm} ${yyyy}`;
                
                const total = hargaPerHari * durasiVal;
                outputHargaKiri.innerText = "Rp " + total.toLocaleString('id-ID');
            } else {
                outputTgl.value = "-";
                outputHargaKiri.innerText = "Rp 0";
            }
        }
        
        if (inputTgl) {
            inputTgl.addEventListener('change', hitung);
            inputDurasi.addEventListener('input', hitung);
        }
    </script>
</body>
</html>