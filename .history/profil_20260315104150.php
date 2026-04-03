<?php
include 'koneksi.php';

// Wajib Login
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header("Location: login.php"); exit;
}

$id_user = $_SESSION['id_users'];

// LOGIKA UPDATE PROFIL & FOTO
if (isset($_POST['update_profil'])) {
    $nama    = $_POST['nama'];
    $telepon = $_POST['nomor_telepon'];
    $alamat  = $_POST['alamat'];
    $foto_lama = $_POST['foto_lama'];

    // Cek jika ada upload foto baru
    $foto_baru = $_FILES['foto_profil']['name'];
    $tmp_foto  = $_FILES['foto_profil']['tmp_name'];

    $update_foto_sql = "";

    if ($foto_baru != '') {
        $ext = pathinfo($foto_baru, PATHINFO_EXTENSION);
        $nama_foto = "avatar_" . $id_user . "_" . time() . "." . $ext;
        
        // Buat folder jika belum ada
        if (!is_dir('uploads/profil')) { mkdir('uploads/profil', 0777, true); }
        
        $path = "uploads/profil/" . $nama_foto;

        if (move_uploaded_file($tmp_foto, $path)) {
            $update_foto_sql = ", foto_profil = '$nama_foto'";
            
            // Hapus foto lama di folder
            if ($foto_lama != '' && file_exists("uploads/profil/".$foto_lama)) {
                unlink("uploads/profil/".$foto_lama);
            }
        }
    }

    $query_update = "UPDATE users SET nama = '$nama', nomor_telepon = '$telepon', alamat = '$alamat' $update_foto_sql WHERE id_users = '$id_user'";
    
    if (mysqli_query($koneksi, $query_update)) {
        $_SESSION['nama'] = $nama; // Update nama di session
        echo "<script>alert('Profil berhasil diperbarui!'); window.location='profil.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui profil!');</script>";
    }
}

// LOGIKA UPDATE PASSWORD
if (isset($_POST['update_password'])) {
    $pass_lama = $_POST['pass_lama'];
    $pass_baru = password_hash($_POST['pass_baru'], PASSWORD_DEFAULT);

    $cek_pass = mysqli_query($koneksi, "SELECT password FROM users WHERE id_users = '$id_user'");
    $data_pass = mysqli_fetch_assoc($cek_pass);

    if (password_verify($pass_lama, $data_pass['password'])) {
        mysqli_query($koneksi, "UPDATE users SET password = '$pass_baru' WHERE id_users = '$id_user'");
        echo "<script>alert('Password berhasil diubah! Silakan login kembali.'); window.location='logout.php';</script>";
    } else {
        echo "<script>alert('Password lama salah!');</script>";
    }
}

// AMBIL DATA USER
$query = "SELECT * FROM users WHERE id_users = '$id_user'";
$user_data = mysqli_fetch_assoc(mysqli_query($koneksi, $query));

// Tentukan Foto Tampil
$foto_tampil = "https://ui-avatars.com/api/?name=" . urlencode($user_data['nama']) . "&background=random";
if (!empty($user_data['foto_profil']) && file_exists("uploads/profil/" . $user_data['foto_profil'])) {
    $foto_tampil = "uploads/profil/" . $user_data['foto_profil'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Profil Saya - Rental PS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-light">

    <?php include 'navbar.php'; ?>

    <div class="container py-5 mt-5">
        <h3 class="fw-bold mb-4"><i class="bi bi-person-circle text-primary"></i> Pengaturan Akun</h3>
        
        <div class="row g-4">
            <div class="col-md-7">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                        <h5 class="fw-bold">Data Pribadi</h5>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" enctype="multipart/form-data">
                            
                            <div class="text-center mb-4">
                                <img src="<?= $foto_tampil ?>" class="rounded-circle shadow mb-3" width="120" height="120" style="object-fit: cover; border: 3px solid #6f42c1;">
                                <input type="hidden" name="foto_lama" value="<?= $user_data['foto_profil'] ?>">
                                <input type="file" name="foto_profil" class="form-control form-control-sm mx-auto w-50" accept="image/jpeg, image/png, image/jpg">
                                <small class="text-muted d-block mt-1">Biarkan kosong jika tidak ingin mengubah foto</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label text-muted small">Email (Tidak bisa diubah)</label>
                                <input type="email" class="form-control bg-light" value="<?= $user_data['email'] ?>" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control" value="<?= $user_data['nama'] ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nomor WhatsApp</label>
                                <input type="text" name="nomor_telepon" class="form-control" value="<?= $user_data['nomor_telepon'] ?>" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold">Alamat Lengkap</label>
                                <textarea name="alamat" class="form-control" rows="3" required><?= $user_data['alamat'] ?></textarea>
                            </div>
                            <button type="submit" name="update_profil" class="btn btn-primary px-4 rounded-pill w-100">Simpan Perubahan</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-5">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                        <h5 class="fw-bold text-danger"><i class="bi bi-shield-lock"></i> Keamanan</h5>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Password Lama</label>
                                <input type="password" name="pass_lama" class="form-control" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold">Password Baru</label>
                                <input type="password" name="pass_baru" class="form-control" required>
                            </div>
                            <button type="submit" name="update_password" class="btn btn-outline-danger w-100 rounded-pill" onclick="return confirm('Yakin ingin mengganti password?')">Ubah Password</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>