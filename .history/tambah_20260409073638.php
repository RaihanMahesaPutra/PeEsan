<?php 
include 'koneksi.php'; 

// Cek Admin (KEAMANAN TAMBAHAN)
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    echo "<script>alert('Akses Ditolak!'); window.location='login.php';</script>";
    exit;
}

// PROSES SIMPAN DATA
if (isset($_POST['simpan_produk'])) {
    $nama_jenis  = mysqli_real_escape_string($koneksi, $_POST['nama_jenis']);
    $platform_id = $_POST['platform_id'];
    $kategori_id = $_POST['kategori_id'];
    $harga       = $_POST['harga']; 
    $kondisi     = $_POST['kondisi']; 
    $status      = $_POST['status'];
    $deskripsi   = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    
    // Logika Upload Gambar
    $gambar_nama = "";
    if (isset($_FILES['gambar_produk']) && $_FILES['gambar_produk']['name'] != '') {
        $ext = pathinfo($_FILES['gambar_produk']['name'], PATHINFO_EXTENSION);
        $gambar_nama = "prod_" . time() . "." . $ext;
        
        if (!is_dir('uploads/produk')) { mkdir('uploads/produk', 0777, true); }
        
        $path = "uploads/produk/" . $gambar_nama;
        move_uploaded_file($_FILES['gambar_produk']['tmp_name'], $path);
    }

    $query = "INSERT INTO products (nama_jenis, platform_id, kategori_id, harga_sewa_per_hari, deskripsi, kondisi_default, status, gambar_produk) 
              VALUES ('$nama_jenis', '$platform_id', '$kategori_id', '$harga', '$deskripsi', '$kondisi', '$status', '$gambar_nama')";
    
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Produk Master berhasil ditambahkan!'); window.location='?page=stok';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan produk: ".mysqli_error($koneksi)."');</script>";
    }
}
?>

<div class="container-fluid mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-dark mb-0"><i class="bi bi-box-seam me-2"></i>Tambah Data Produk</h4>
        <a href="?page=stok" class="btn btn-outline-secondary btn-sm rounded-pill px-3">Kembali ke Stok</a>
    </div>

    <!-- MENGGUNAKAN JUSTIFY-CONTENT-CENTER UNTUK MERAPIKAN POSISI -->
    <div class="row justify-content-center gap-lg-4">
        
        <!-- KOLOM FORM DIPERKECIL (Dari col-lg-8 menjadi col-lg-7) -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    
                    <form method="POST" enctype="multipart/form-data">
                        
                        <h6 class="fw-bold text-primary mb-3">Informasi Dasar</h6>
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-muted">Nama Barang (Jenis) <span class="text-danger">*</span></label>
                            <!-- Ukuran form-control dikembalikan ke standar (tidak raksasa) -->
                            <input type="text" name="nama_jenis" class="form-control bg-light" required placeholder="Contoh: Xbox Series X">
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted">Platform <span class="text-danger">*</span></label>
                                <select name="platform_id" class="form-select bg-light" required>
                                    <option value="">-- Pilih Platform --</option>
                                    <?php
                                    $sql_p = mysqli_query($koneksi, "SELECT * FROM platforms");
                                    while($p = mysqli_fetch_array($sql_p)){
                                        echo "<option value='{$p['id_platform']}'>{$p['nama_platform']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted">Kategori <span class="text-danger">*</span></label>
                                <select name="kategori_id" class="form-select bg-light" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    <?php
                                    $sql_k = mysqli_query($koneksi, "SELECT * FROM categories");
                                    while($k = mysqli_fetch_array($sql_k)){
                                        echo "<option value='{$k['id_kategori']}'>{$k['nama_kategori']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted">Harga Sewa / Hari <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text border-0 bg-light">Rp</span>
                                    <input type="number" name="harga" class="form-control bg-light" placeholder="80000" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted">Kondisi Default <span class="text-danger">*</span></label>
                                <select name="kondisi" class="form-select bg-light">
                                    <option value="Sangat Baik">Sangat Baik</option>
                                    <option value="Baik">Baik</option>
                                    <option value="Lecet">Lecet</option>
                                </select>
                            </div>
                        </div>

                        <hr class="my-4 opacity-10 border-secondary">
                        <h6 class="fw-bold text-primary mb-3">Detail & Tampilan</h6>

                        <div class="mb-3">
                            <label class="form-label fw-bold small text-muted">Deskripsi Lengkap</label>
                            <textarea name="deskripsi" class="form-control bg-light" rows="3" placeholder="Cth: Kelengkapan fullset original."></textarea>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-7">
                                <label class="form-label fw-bold small text-muted">Foto Produk</label>
                                <input type="file" name="gambar_produk" class="form-control bg-light" accept="image/jpeg, image/png, image/jpg" required>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label fw-bold small text-muted">Status Tayang</label>
                                <select name="status" class="form-select bg-light border-primary text-primary fw-bold">
                                    <option value="Aktif">Aktif (Tampil)</option>
                                    <option value="Nonaktif">Sembunyi</option>
                                </select>
                            </div>
                        </div>

                        <!-- TOMBOL KECIL YANG DIRAPIKAN KE KANAN -->
                        <div class="mt-4 d-flex gap-2 justify-content-end">
                            <a href="?page=home" class="btn btn-outline-secondary py-2 px-4 rounded-pill fw-bold">Batal</a>
                            <button type="submit" name="simpan_produk" class="btn btn-dark py-2 px-4 rounded-pill fw-bold text-uppercase" style="letter-spacing: 0.5px;">
                                <i class="bi bi-save me-2"></i> Simpan Data
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
        
        <!-- KOLOM INFORMASI (Tips) -->
        <div class="col-lg-4 mt-4 mt-lg-0">
            <div class="card border-0 shadow-sm rounded-4 bg-primary bg-opacity-10 border-start border-primary border-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold text-primary mb-3"><i class="bi bi-lightbulb-fill me-2"></i>Alur Input Data</h6>
                    <ul class="text-muted small ps-3 lh-lg mb-0">
                        <li><b>Langkah 1:</b> Buat "Master Produk" di halaman ini (Contoh: "PS5").</li>
                        <li><b>Langkah 2:</b> Buka halaman <span class="badge bg-secondary">Tambah Unit Stok</span> untuk mendaftarkan Serial Number fisik barang satu per satu.</li>
                        <li>Hanya produk berstatus <b>Aktif</b> yang bisa dilihat pengunjung.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>