<?php
include 'koneksi.php';

// Cek Admin (KEAMANAN TAMBAHAN)
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    echo "<script>window.location='login.php';</script>";
    exit;
}

// PROSES SIMPAN DATA
if (isset($_POST['tambah_produk'])) {
    $nama_jenis  = mysqli_real_escape_string($koneksi, $_POST['nama_jenis']);
    $platform_id = $_POST['platform_id'];
    $kategori_id = $_POST['kategori_id'];
    $harga       = $_POST['harga_sewa']; 
    $kondisi     = mysqli_real_escape_string($koneksi, $_POST['kondisi']); 
    $deskripsi   = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    
    // Logika Upload Gambar
    $foto      = $_FILES['gambar']['name'];
    $tmp       = $_FILES['gambar']['tmp_name'];
    $ext       = pathinfo($foto, PATHINFO_EXTENSION);
    $nama_baru = "prod_" . time() . "." . $ext;
    
    if (!is_dir('uploads/produk')) { mkdir('uploads/produk', 0777, true); }
    $path = "uploads/produk/" . $nama_baru;

    if (move_uploaded_file($tmp, $path)) {
        $query = "INSERT INTO products (nama_jenis, platform_id, kategori_id, harga_sewa_per_hari, kondisi_default, deskripsi, gambar_produk, status, created_at) 
                  VALUES ('$nama_jenis', '$platform_id', '$kategori_id', '$harga', '$kondisi', '$deskripsi', '$nama_baru', 'Aktif', NOW())";
        
        if (mysqli_query($koneksi, $query)) {
            echo "<script>
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Produk $nama_jenis telah ditambahkan.',
                    confirmButtonColor: '#2563eb'
                }).then(() => {
                    window.location.href = '?page=tambah_produk';
                });
            </script>";
        } else {
            echo "<script>Swal.fire({icon: 'error', title: 'Gagal', text: 'Error Database: " . mysqli_error($koneksi) . "'});</script>";
        }
    } else {
        echo "<script>Swal.fire({icon: 'error', title: 'Gagal', text: 'Gagal mengunggah gambar.'});</script>";
    }
}
?>

<style>
    .form-container { max-width: 1000px; margin: 0 auto; }
    .glass-card { 
        background: #fff; 
        border-radius: 20px; 
        border: 1px solid #edf2f7; 
        padding: 35px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.02);
    }
    .preview-box {
        width: 100%;
        height: 250px;
        border: 2px dashed #e2e8f0;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        background: #f8fafc;
        margin-bottom: 15px;
    }
    .preview-box img { width: 100%; height: 100%; object-fit: contain; }
    
    [data-bs-theme="dark"] .glass-card { background: #1a1a1a; border-color: #2d2d2d; }
    [data-bs-theme="dark"] .preview-box { background: #121212; border-color: #333; }
</style>

<div class="form-container">
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Tambah Master Produk</h3>
        <p class="text-muted small">Kelola platform dan kategori secara dinamis melalui database.</p>
    </div>

    <form method="POST" enctype="multipart/form-data">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="glass-card">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-bold small text-muted text-uppercase">Nama Produk</label>
                            <input type="text" name="nama_jenis" class="form-control" placeholder="Contoh: PlayStation 5 Slim" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted text-uppercase">Platform</label>
                            <select name="platform_id" class="form-select" required>
                                <option value="">-- Pilih Platform --</option>
                                <?php
                                $p_query = mysqli_query($koneksi, "SELECT * FROM platforms ORDER BY nama_platform ASC");
                                while($p = mysqli_fetch_assoc($p_query)) {
                                    echo "<option value='{$p['id_platform']}'>{$p['nama_platform']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted text-uppercase">Kategori</label>
                            <select name="kategori_id" class="form-select" required>
                                <option value="">-- Pilih Kategori --</option>
                                <?php
                                $k_query = mysqli_query($koneksi, "SELECT * FROM categories ORDER BY nama_kategori ASC");
                                while($k = mysqli_fetch_assoc($k_query)) {
                                    echo "<option value='{$k['id_kategori']}'>{$k['nama_kategori']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted text-uppercase">Harga Sewa / Hari</label>
                            <div class="input-group">
                                <span class="input-group-text bg-transparent">Rp</span>
                                <input type="number" name="harga_sewa" class="form-control" placeholder="0" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted text-uppercase">Kondisi Barang</label>
                            <input type="text" name="kondisi" class="form-control" placeholder="Contoh: Mulus / Segel" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small text-muted text-uppercase">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="4" placeholder="Spesifikasi atau kelengkapan..."></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="glass-card">
                    <label class="form-label fw-bold small text-muted text-uppercase">Foto Utama</label>
                    <div class="preview-box" id="imagePreview">
                        <div class="text-center p-3" id="placeholderText">
                            <i class="bi bi-image text-muted display-4"></i>
                            <p class="small text-muted mb-0">Klik tombol di bawah</p>
                        </div>
                    </div>
                    <input type="file" name="gambar" id="fileInput" class="form-control" accept="image/*" required onchange="previewImage()">
                    
                    <hr class="my-4">
                    
                    <button type="submit" name="tambah_produk" class="btn btn-primary w-100 py-3 rounded-pill fw-bold shadow-sm">
                        <i class="bi bi-cloud-arrow-up-fill me-2"></i> Simpan Master Produk
                    </button>
                    <a href="?page=home" class="btn btn-link w-100 text-muted text-decoration-none mt-2 small">Kembali</a>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
function previewImage() {
    const file = document.getElementById('fileInput').files[0];
    const preview = document.getElementById('imagePreview');
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `<img src="${e.target.result}" style="width: 100%; height: 100%; object-fit: contain;">`;
        }
        reader.readAsDataURL(file);
    }
}
</script>