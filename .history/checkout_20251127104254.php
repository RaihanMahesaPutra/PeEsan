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

// 3. Cek Ketersediaan Stok (Cari 1 unit yang statusnya Tersedia)
// Kita pilih 1 unit secara acak yang sedang nganggur untuk ditempel ke transaksi ini
$query_stok = "SELECT id_inventaris FROM inventories WHERE jenis_id = '$id_barang' AND status_ketersediaan = 'Tersedia' LIMIT 1";
$stok_result = mysqli_query($koneksi, $query_stok);
$unit_ready  = mysqli_fetch_assoc($stok_result);

// Jika habis, tolak akses
$habis = false;
if (!$unit_ready) {
    $habis = true;
}

// 4. Proses Simpan Pesanan (Saat tombol diklik)
if (isset($_POST['sewa_sekarang'])) {
    if ($habis) {
        echo "<script>alert('Maaf, stok barang ini sedang habis disewa semua.');</script>";
    } else {
        $id_user    = $_SESSION['id_users'];
        $id_unit    = $unit_ready['id_inventaris']; // Pakai unit yang kita temukan tadi
        
        $tgl_mulai  = $_POST['tanggal_mulai'];
        $durasi     = $_POST['durasi'];
        
        // Hitung Tanggal Selesai (PHP side untuk keamanan)
        $tgl_selesai = date('Y-m-d', strtotime($tgl_mulai . " + $durasi days"));
        
        // Hitung Total Harga
        $total_harga = $barang['harga_sewa_per_hari'] * $durasi;
        
        // Masukkan ke Database Rentals
        // status_transaksi = 'menunggu_pembayaran'
        $insert = "INSERT INTO rentals (penyewa_id, inventaris_id, tanggal_mulai, tanggal_selesai, total_harga, status_transaksi, created_at)
                   VALUES ('$id_user', '$id_unit', '$tgl_mulai', '$tgl_selesai', '$total_harga', 'menunggu_pembayaran', NOW())";
        
        if (mysqli_query($koneksi, $insert)) {
            echo "<script>alert('Pesanan Berhasil Dibuat! Silakan lakukan pembayaran.'); window.location='riwayat.php';</script>";
        } else {
            echo "Error: " . mysqli_error($koneksi);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout - <?= $barang['nama_jenis'] ?></title>
    <style>
        body { font-family: sans-serif; background: #f4f4f4; padding: 20px; }
        .container { max-width: 600px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .info-box { background: #e9ecef; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        input { width: 100%; padding: 10px; margin: 5px 0 15px 0; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        label { font-weight: bold; font-size: 14px; }
        .total-box { text-align: right; font-size: 24px; font-weight: bold; color: #28a745; margin-top: 10px; }
        button { width: 100%; padding: 15px; background: #007bff; color: white; border: none; font-size: 18px; border-radius: 5px; cursor: pointer; }
        button:disabled { background: #ccc; cursor: not-allowed; }
    </style>
</head>
<body>

<div class="container">
    <h2>Form Sewa Barang</h2>
    
    <div class="info-box">
        <h3><?= $barang['nama_jenis'] ?></h3>
        <p>Harga: Rp <?= number_format($barang['harga_sewa_per_hari']) ?> / hari</p>
        <?php if($habis): ?>
            <p style="color:red; font-weight:bold;">MAAF, STOK SEDANG HABIS (DISEWA SEMUA)</p>
        <?php else: ?>
            <p style="color:green;">✓ Stok Tersedia</p>
        <?php endif; ?>
    </div>

    <form method="POST">
        <label>Tanggal Mulai Sewa</label>
        <input type="date" name="tanggal_mulai" id="tgl_mulai" required min="<?= date('Y-m-d') ?>">

        <label>Berapa Hari?</label>
        <input type="number" name="durasi" id="durasi" min="1" value="1" required>

        <label>Tanggal Kembali (Otomatis)</label>
        <input type="text" id="tgl_kembali" readonly style="background:#eee;">

        <div class="total-box">
            Total: <span id="tampilan_harga">Rp 0</span>
        </div>
        <br>

        <?php if($habis): ?>
            <button type="button" disabled>Stok Habis</button>
        <?php else: ?>
            <button type="submit" name="sewa_sekarang">✅ Konfirmasi & Sewa</button>
        <?php endif; ?>
    </form>
    
    <br>
    <a href="detail.php?id=<?= $id_barang ?>">Batal</a>
</div>

<script>
    // Ambil elemen
    const inputTgl = document.getElementById('tgl_mulai');
    const inputDurasi = document.getElementById('durasi');
    const outputTgl = document.getElementById('tgl_kembali');
    const outputHarga = document.getElementById('tampilan_harga');
    
    // Harga dari PHP
    const hargaPerHari = <?= $barang['harga_sewa_per_hari'] ?>;

    function hitung() {
        const tglVal = inputTgl.value;
        const durasiVal = parseInt(inputDurasi.value) || 0;

        if (tglVal && durasiVal > 0) {
            // 1. Hitung Tanggal Kembali
            const date = new Date(tglVal);
            date.setDate(date.getDate() + durasiVal);
            
            // Format ke Indonesia (dd-mm-yyyy)
            const yyyy = date.getFullYear();
            const mm = String(date.getMonth() + 1).padStart(2, '0');
            const dd = String(date.getDate()).padStart(2, '0');
            outputTgl.value = `${dd}-${mm}-${yyyy}`;

            // 2. Hitung Harga
            const total = hargaPerHari * durasiVal;
            // Format Rupiah
            outputHarga.innerText = "Rp " + total.toLocaleString('id-ID');
        } else {
            outputTgl.value = "-";
            outputHarga.innerText = "Rp 0";
        }
    }

    // Pasang Event Listener (Jalankan fungsi saat user mengetik)
    inputTgl.addEventListener('change', hitung);
    inputDurasi.addEventListener('input', hitung);
</script>

</body>
</html>