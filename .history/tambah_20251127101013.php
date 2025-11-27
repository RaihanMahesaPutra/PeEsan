<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Barang</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        form { max-width: 500px; }
        label { display: block; margin-top: 10px; }
        input, select, textarea { width: 100%; padding: 8px; margin-top: 5px; }
        button { margin-top: 20px; padding: 10px 20px; cursor: pointer; }
    </style>
</head>
<body>

    <h3>Tambah Barang Baru</h3>
    
    <form action="proses_simpan.php" method="POST">
        <label>Nama Barang (Jenis):</label>
        <input type="text" name="nama_jenis" required placeholder="Contoh: PS5 Disc Edition">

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

        <label>Harga Sewa per Hari:</label>
        <input type="number" name="harga" required>

        <label>Kondisi Default:</label>
        <select name="kondisi">
            <option value="Sangat Baik">Sangat Baik</option>
            <option value="Baik">Baik</option>
            <option value="Lecet">Lecet</option>
        </select>

        <label>Tanggal Masuk:</label>
        <input type="date" name="tanggal" value="<?php echo date('Y-m-d'); ?>">

        <button type="submit">Simpan Data</button>
        <a href="index.php" style="margin-left:10px">Kembali</a>
    </form>

</body>
</html>