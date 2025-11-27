<?php 
include 'koneksi.php'; 

// Cek Admin (KEAMANAN TAMBAHAN)
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    echo "<script>alert('Akses Ditolak!'); window.location='login.php';</script>";
    exit;
}
?>

<div class="card shadow-sm" style="max-width: 800px; margin: auto;">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="bi bi-plus-circle"></i> Tambah Master Produk</h5>
    </div>
    <div class="card-body">
        <form action="proses_simpan.php" method="POST">
            <div class="mb-3">
                <label class="form-label">Nama Barang (Jenis)</label>
                <input type="text" name="nama_jenis" class="form-control" required placeholder="Contoh: Xbox Series X">
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Platform</label>
                    <select name="platform_id" class="form-select" required>
                        <option value="">-- Pilih Platform --</option>
                        <?php
                        $sql_p = mysqli_query($koneksi, "SELECT * FROM platforms");
                        while($p = mysqli_fetch_array($sql_p)){
                            echo "<option value='$p[id_platform]'>$p[nama_platform]</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori_id" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php
                        $sql_k = mysqli_query($koneksi, "SELECT * FROM categories");
                        while($k = mysqli_fetch_array($sql_k)){
                            echo "<option value='$k[id_kategori]'>$k[nama_kategori]</option>";
                        }
                        ?>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Harga Sewa per Hari (Rp)</label>
                <input type="number" name="harga" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi Lengkap</label>
                <textarea name="deskripsi" class="form-control" rows="3"></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Kondisi Default</label>
                <select name="kondisi" class="form-select">
                    <option value="Sangat Baik">Sangat Baik</option>
                    <option value="Baik">Baik</option>
                    <option value="Lecet">Lecet</option>
                </select>
            </div>

            <input type="hidden" name="tanggal" value="<?php echo date('Y-m-d'); ?>">

            <div class="d-flex justify-content-between">
                <a href="?page=home" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Simpan Master Data</button>
            </div>
        </form>
    </div>
</div>