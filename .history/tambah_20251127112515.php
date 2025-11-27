<?php 
include 'koneksi.php'; 

// Cek Admin (KEAMANAN TAMBAHAN)
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    echo "<script>alert('Akses Ditolak!'); window.location='login.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Jenis Barang (Master Data)</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        form { max-width: 500px; border: 1px solid #ddd; padding: 20px; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 8px; margin-top: 5px; box-sizing: border-box;}
        button { margin-top: 20px; padding: 10px 20px; background: #007bff; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>

    <h3>Tambah Master Produk (Jenis Barang)</h3>
    <p>Form ini untuk membuat "Judul Barang" baru. Setelah ini, jangan lupa input Stok Fisik di menu "Kelola Stok".</p>
    
    <form action="proses_simpan.php" method="POST">
        <label>Nama Barang (Jenis):</label>
        <input type="text" name="nama_jenis" required placeholder="Contoh: Xbox Series X">

        <label>Platform:</label>
        <select name="platform_id" required>
            <option value="">-- Pilih Platform --</option>
            <?php
            $sql_p = mysqli_query($koneksi, "SELECT * FROM platforms");
            while($p = mysqli_fetch_array($sql_p)){
                echo "<option value='$p[id_platform]'>$p[nama_platform]</option>";
            }
            ?>
        </select>

        <label>Kategori:</label>
        <select name="kategori_id" required>
            <option value="">-- Pilih Kategori --</option>
            <?php
            $sql_k = mysqli_query($koneksi, "SELECT * FROM categories");
            while($k = mysqli_fetch_array($sql_k)){
                echo "<option value='$k[id_kategori]'>$k[nama_kategori]</option>";
            }
            ?>
        </select>

        <label>Harga Sewa per Hari (Rp):</label>
        <input type="number" name="harga" required>

        <label>Deskripsi Lengkap:</label>
        <textarea name="deskripsi" rows="4"></textarea>

        <label>Kondisi Default (Umum):</label>
        <select name="kondisi">
            <option value="Sangat Baik">Sangat Baik</option>
            <option value="Baik">Baik</option>
            <option value="Lecet">Lecet</option>
        </select>

        <label>Tanggal Masuk Katalog:</label>
        <input type="date" name="tanggal" value="<?php echo date('Y-m-d'); ?>">

        <button type="submit">Simpan Master Data</button>
        <a href="admin_dashboard.php" style="margin-left:10px">Kembali</a>
    </form>

</body>
</html>