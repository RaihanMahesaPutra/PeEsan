<?php
// PROSES SIMPAN DATA
if (isset($_POST['simpan'])) {
    $jenis_id = $_POST['jenis_id'];
    $sn       = mysqli_real_escape_string($koneksi, $_POST['nomor_seri']);
    $kondisi  = $_POST['kondisi'];
    
    // Cek duplikat SN (Serial Number tidak boleh sama di database)
    $cek = mysqli_query($koneksi, "SELECT * FROM inventories WHERE nomor_seri = '$sn'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>
            Swal.fire({
                icon: 'warning',
                title: 'Nomor Seri Duplikat',
                text: 'SN $sn sudah terdaftar di sistem. Gunakan nomor lain.',
                confirmButtonColor: '#2563eb'
            });
        </script>";
    } else {
        $query = "INSERT INTO inventories (jenis_id, nomor_seri, kondisi, status_ketersediaan, created_at)
                  VALUES ('$jenis_id', '$sn', '$kondisi', 'Tersedia', NOW())";
        
        if (mysqli_query($koneksi, $query)) {
            echo "<script>
                Swal.fire({
                    icon: 'success',
                    title: 'Unit Berhasil Ditambah',
                    text: 'Unit dengan SN $sn sekarang tersedia untuk disewa.',
                    confirmButtonColor: '#2563eb'
                }).then(() => {
                    window.location.href = '?page=stok';
                });
            </script>";
        } else {
            echo "<script>Swal.fire({icon: 'error', title: 'Gagal', text: 'Gagal menyimpan ke inventaris.'});</script>";
        }
    }
}
?>

<style>
    .stok-container { max-width: 700px; margin: 0 auto; }
    .stok-card { 
        background: #fff; 
        border-radius: 20px; 
        border: 1px solid #edf2f7; 
        padding: 35px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.02);
    }
    [data-bs-theme="dark"] .stok-card { background: #1a1a1a; border-color: #2d2d2d; }
</style>

<div class="stok-container">
    <div class="mb-4 text-center">
        <h3 class="fw-bold mb-1">Registrasi Unit Fisik</h3>
        <p class="text-muted">Daftarkan unit berdasarkan nomor seri unik (Serial Number).</p>
    </div>

    <div class="stok-card">
        <form method="POST">
            <div class="mb-4">
                <label class="form-label fw-bold small text-muted text-uppercase">Pilih Model Produk</label>
                <select name="jenis_id" class="form-select form-select-lg" required>
                    <option value="">-- Pilih Master Produk --</option>
                    <?php
                    // Mengambil hanya produk yang berstatus Aktif
                    $prod = mysqli_query($koneksi, "SELECT * FROM products WHERE status='Aktif' ORDER BY nama_jenis ASC");
                    while($p = mysqli_fetch_assoc($prod)){
                        echo "<option value='".$p['id_barang']."'>".$p['nama_jenis']." (ID: ".$p['id_barang'].")</option>";
                    }
                    ?>
                </select>
                <div class="form-text mt-2">Pastikan Anda sudah membuat Master Produk terlebih dahulu.</div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold small text-muted text-uppercase">Nomor Seri (Serial Number)</label>
                <div class="input-group">
                    <span class="input-group-text bg-transparent"><i class="bi bi-qr-code"></i></span>
                    <input type="text" name="nomor_seri" class="form-control" required placeholder="Contoh: SN-PS5-2026-001">
                </div>
                <div class="form-text">Nomor seri ini digunakan untuk melacak unit fisik secara spesifik.</div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold small text-muted text-uppercase">Kondisi Fisik Saat Ini</label>
                <select name="kondisi" class="form-select">
                    <option value="Sangat Baik">Sangat Baik (Mulus)</option>
                    <option value="Baik">Baik (Normal)</option>
                    <option value="Lecet">Lecet Pemakaian</option>
                    <option value="Butuh Servis">Butuh Servis</option>
                </select>
            </div>

            <hr class="my-4">

            <div class="d-grid gap-2">
                <button type="submit" name="simpan" class="btn btn-primary btn-lg rounded-pill fw-bold shadow-sm">
                    <i class="bi bi-save-fill me-2"></i> Daftarkan Unit Baru
                </button>
                <a href="?page=stok" class="btn btn-link text-muted text-decoration-none small">Kembali ke Manajemen Stok</a>
            </div>
        </form>
    </div>
</div>