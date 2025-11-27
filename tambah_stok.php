<?php
if (isset($_POST['simpan'])) {
    $jenis_id = $_POST['jenis_id'];
    $sn       = $_POST['nomor_seri'];
    $kondisi  = $_POST['kondisi'];
    
    // Cek duplikat SN
    $cek = mysqli_query($koneksi, "SELECT * FROM inventories WHERE nomor_seri = '$sn'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Nomor Seri sudah ada!');</script>";
    } else {
        $query = "INSERT INTO inventories (jenis_id, nomor_seri, kondisi, status_ketersediaan, created_at)
                  VALUES ('$jenis_id', '$sn', '$kondisi', 'Tersedia', NOW())";
        
        if (mysqli_query($koneksi, $query)) {
            echo "<script>alert('Unit berhasil ditambahkan!'); window.location='?page=stok';</script>";
        } else {
            echo "<script>alert('Error: ".mysqli_error($koneksi)."');</script>";
        }
    }
}
?>

<div class="card shadow-sm" style="max-width: 600px; margin: auto;">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="bi bi-plus-lg"></i> Tambah Unit Stok</h5>
    </div>
    <div class="card-body">
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Pilih Jenis Barang</label>
                <select name="jenis_id" class="form-select" required>
                    <option value="">-- Pilih Produk --</option>
                    <?php
                    $prod = mysqli_query($koneksi, "SELECT * FROM products WHERE status='Aktif'");
                    while($p = mysqli_fetch_assoc($prod)){
                        echo "<option value='".$p['id_barang']."'>".$p['nama_jenis']." (Rp ".number_format($p['harga_sewa_per_hari']).")</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Nomor Seri (Serial Number)</label>
                <input type="text" name="nomor_seri" class="form-control" required placeholder="Contoh: PS5-X-009">
                <div class="form-text">Nomor ini harus unik dan ada di fisik barang.</div>
            </div>

            <div class="mb-3">
                <label class="form-label">Kondisi Fisik</label>
                <select name="kondisi" class="form-select">
                    <option value="Sangat Baik">Sangat Baik</option>
                    <option value="Baik">Baik</option>
                    <option value="Lecet">Lecet</option>
                </select>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" name="simpan" class="btn btn-success">Simpan Stok</button>
                <a href="?page=stok" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>