<?php
include 'koneksi.php';

// 1. Cek Login User
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    echo "<script>alert('Silakan Login sebagai Penyewa terlebih dahulu!'); window.location='login.php';</script>";
    exit;
}

// 2. Ambil Data Barang
$id_barang = $_GET['id'];
$query = "SELECT * FROM products WHERE id_barang = '$id_barang'";
$result = mysqli_query($koneksi, $query);
$barang = mysqli_fetch_assoc($result);

if (!$barang) { die("Barang tidak valid."); }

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
        $durasi     = $_POST['durasi'];
        $tgl_selesai = date('Y-m-d', strtotime($tgl_mulai . " + $durasi days"));
        $total_harga = $barang['harga_sewa_per_hari'] * $durasi;
        
        // --- MULAI TRANSAKSI DATABASE (PENTING) ---
        // Kita gunakan Transaction biar aman
        mysqli_begin_transaction($koneksi);

        try {
            // A. Insert ke tabel Rentals
            $insert = "INSERT INTO rentals (penyewa_id, inventaris_id, tanggal_mulai, tanggal_selesai, total_harga, status_transaksi, created_at)
                       VALUES ('$id_user', '$id_unit', '$tgl_mulai', '$tgl_selesai', '$total_harga', 'menunggu_pembayaran', NOW())";
            mysqli_query($koneksi, $insert);

            // B. UPDATE status Inventaris jadi 'Disewa' (Booking) SEKARANG JUGA
            // Ini kuncinya agar tidak double booking
            $update_stok = "UPDATE inventories SET status_ketersediaan = 'Disewa' WHERE id_inventaris = '$id_unit'";
            mysqli_query($koneksi, $update_stok);

            // Jika semua lancar, simpan perubahan
            mysqli_commit($koneksi);
            
            echo "<script>alert('Pesanan Berhasil! Stok telah diamankan untuk Anda.'); window.location='riwayat.php';</script>";

        } catch (Exception $e) {
            // Jika error, batalkan semua
            mysqli_rollback($koneksi);
            echo "Gagal memproses pesanan: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Checkout Sewa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <?php include 'navbar.php'; ?>

    <div class="container py-5 mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Form Checkout Sewa</h4>
                    </div>
                    <div class="card-body p-4">
                        
                        <div class="alert alert-info d-flex align-items-center">
                            <div class="me-3 fs-1">🎮</div>
                            <div>
                                <h5 class="mb-0"><?= $barang['nama_jenis'] ?></h5>
                                <p class="mb-0">Harga: Rp <?= number_format($barang['harga_sewa_per_hari']) ?> / hari</p>
                            </div>
                        </div>

                        <?php if(isset($habis) && $habis): ?>
                            <div class="alert alert-danger fw-bold">MAAF, STOK BARANG INI SEDANG HABIS (FULL BOOKED)</div>
                            <a href="index.php" class="btn btn-secondary">Cari Barang Lain</a>
                        <?php else: ?>
                        
                        <form method="POST">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Tanggal Mulai Sewa</label>
                                    <input type="date" name="tanggal_mulai" id="tgl_mulai" class="form-control" required min="<?= date('Y-m-d') ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Durasi Sewa (Hari)</label>
                                    <input type="number" name="durasi" id="durasi" class="form-control" min="1" value="1" required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Tanggal Kembali (Estimasi)</label>
                                <input type="text" id="tgl_kembali" class="form-control bg-light" readonly>
                            </div>

                            <div class="d-flex justify-content-between align-items-center border-top pt-3">
                                <div>
                                    <small class="text-muted">Total Tagihan:</small>
                                    <h2 class="fw-bold text-success" id="tampilan_harga">Rp 0</h2>
                                </div>
                                <button type="submit" name="sewa_sekarang" class="btn btn-success btn-lg px-5">Konfirmasi & Sewa</button>
                            </div>
                        </form>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // ... (Script Javascript hitung harga TETAP SAMA seperti sebelumnya) ...
        const inputTgl = document.getElementById('tgl_mulai');
        const inputDurasi = document.getElementById('durasi');
        const outputTgl = document.getElementById('tgl_kembali');
        const outputHarga = document.getElementById('tampilan_harga');
        const hargaPerHari = <?= $barang['harga_sewa_per_hari'] ?>;

        function hitung() {
            const tglVal = inputTgl.value;
            const durasiVal = parseInt(inputDurasi.value) || 0;
            if (tglVal && durasiVal > 0) {
                const date = new Date(tglVal);
                date.setDate(date.getDate() + durasiVal);
                const yyyy = date.getFullYear();
                const mm = String(date.getMonth() + 1).padStart(2, '0');
                const dd = String(date.getDate()).padStart(2, '0');
                outputTgl.value = `${dd}-${mm}-${yyyy}`;
                const total = hargaPerHari * durasiVal;
                outputHarga.innerText = "Rp " + total.toLocaleString('id-ID');
            } else {
                outputTgl.value = "-";
                outputHarga.innerText = "Rp 0";
            }
        }
        inputTgl.addEventListener('change', hitung);
        inputDurasi.addEventListener('input', hitung);
    </script>
</body>
</html>