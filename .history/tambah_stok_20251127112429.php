<?php
include 'koneksi.php';

// Cek Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php"); exit;
}

if (isset($_POST['simpan'])) {
    $jenis_id = $_POST['jenis_id'];
    $sn       = $_POST['nomor_seri'];
    $kondisi  = $_POST['kondisi'];
    
    // Cek duplikat SN
    $cek = mysqli_query($koneksi, "SELECT * FROM inventories WHERE nomor_seri = '$sn'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Nomor Seri sudah ada! Ganti yang lain.');</script>";
    } else {
        $query = "INSERT INTO inventories (jenis_id, nomor_seri, kondisi, status_ketersediaan, created_at)
                  VALUES ('$jenis_id', '$sn', '$kondisi', 'Tersedia', NOW())";
        
        if (mysqli_query($koneksi, $query)) {
            echo "<script>alert('Unit berhasil ditambahkan!'); window.location='admin_stok.php';</script>";
        } else {
            echo "Error: " . mysqli_error($koneksi);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Stok Unit</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        form { max-width: 500px; padding: 20px; border: 1px solid #ddd; }
        input, select { width: 100%; padding: 10px; margin: 10px 0; box-sizing: border-box; }
        button { padding: 10px 20px; background: #28a745; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>

    <h3>Tambah Unit Baru</h3>
    <form method="POST">
        <label>Pilih Jenis Barang</label>
        <select name="jenis_id" required>
            <option value="">-- Pilih Produk --</option>
            <?php
            $prod = mysqli_query($koneksi, "SELECT * FROM products WHERE status='Aktif'");
            while($p = mysqli_fetch_assoc($prod)){
                echo "<option value='".$p['id_barang']."'>".$p['nama_jenis']." (Rp ".number_format($p['harga_sewa_per_hari']).")</option>";
            }
            ?>
        </select>

        <label>Nomor Seri (Serial Number / Kode Barang)</label>
        <input type="text" name="nomor_seri" required placeholder="Contoh: PS5-X-009">

        <label>Kondisi Fisik</label>
        <select name="kondisi">
            <option value="Sangat Baik">Sangat Baik</option>
            <option value="Baik">Baik</option>
            <option value="Lecet">Lecet</option>
        </select>

        <button type="submit" name="simpan">Simpan Stok</button>
        <a href="admin_stok.php" style="margin-left:10px;">Batal</a>
    </form>

</body>
</html>