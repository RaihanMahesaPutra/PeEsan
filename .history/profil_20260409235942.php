<?php
include 'koneksi.php';

// Wajib Login
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header("Location: login.php"); exit;
}

$id_user = $_SESSION['id_users'];

// 1. LOGIKA UPDATE PROFIL
if (isset($_POST['update_profil'])) {
    $nama    = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $telepon = mysqli_real_escape_string($koneksi, $_POST['nomor_telepon']);
    $alamat  = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $foto_lama = $_POST['foto_lama'];

    $foto_baru = $_FILES['foto_profil']['name'];
    $tmp_foto  = $_FILES['foto_profil']['tmp_name'];
    $update_foto_sql = "";

    if ($foto_baru != '') {
        $ext = pathinfo($foto_baru, PATHINFO_EXTENSION);
        $nama_foto = "avatar_" . $id_user . "_" . time() . "." . $ext;
        if (!is_dir('uploads/profil')) { mkdir('uploads/profil', 0777, true); }
        $path = "uploads/profil/" . $nama_foto;

        if (move_uploaded_file($tmp_foto, $path)) {
            $update_foto_sql = ", foto_profil = '$nama_foto'";
            if ($foto_lama != '' && file_exists("uploads/profil/".$foto_lama)) {
                unlink("uploads/profil/".$foto_lama);
            }
        }
    }

    $query_update = "UPDATE users SET nama = '$nama', nomor_telepon = '$telepon', alamat = '$alamat' $update_foto_sql WHERE id_users = '$id_user'";
    
    if (mysqli_query($koneksi, $query_update)) {
        $_SESSION['nama'] = $nama;
        echo "<script>alert('Profil berhasil diperbarui!'); window.location='profil.php';</script>";
    }
}

// 2. LOGIKA GANTI PASSWORD
if (isset($_POST['update_password'])) {
    $pass_lama = $_POST['pass_lama'];
    $pass_baru = $_POST['pass_baru'];
    $konfirmasi = $_POST['konfirmasi_pass'];

    $cek_db = mysqli_query($koneksi, "SELECT password FROM users WHERE id_users = '$id_user'");
    $data_pass = mysqli_fetch_assoc($cek_db);

    // Validasi
    if (!password_verify($pass_lama, $data_pass['password'])) {
        echo "<script>alert('Password lama salah!');</script>";
    } elseif ($pass_baru !== $konfirmasi) {
        echo "<script>alert('Konfirmasi password tidak cocok!');</script>";
    } elseif (strlen($pass_baru) < 6) {
        echo "<script>alert('Password baru minimal 6 karakter!');</script>";
    } else {
        $hash_baru = password_hash($pass_baru, PASSWORD_DEFAULT);
        mysqli_query($koneksi, "UPDATE users SET password = '$hash_baru' WHERE id_users = '$id_user'");
        echo "<script>alert('Password berhasil diubah! Silakan login kembali.'); window.location='logout.php';</script>";
    }
}

// AMBIL DATA USER
$query = "SELECT * FROM users WHERE id_users = '$id_user'";
$user_data = mysqli_fetch_assoc(mysqli_query($koneksi, $query));

$foto_tampil = "https://ui-avatars.com/api/?name=" . urlencode($user_data['nama']) . "&background=00d4ff&color=fff";
if (!empty($user_data['foto_profil']) && file_exists("uploads/profil/" . $user_data['foto_profil'])) {
    $foto_tampil = "uploads/profil/" . $user_data['foto_profil'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - PeEsan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; color: #1e293b; transition: 0.3s; }
        [data-bs-theme="dark"] body { background-color: #020617; color: #f1f5f9; }

        .content-spacer { padding-top: 100px; padding-bottom: 50px; }

        /* Card Style */
        .profile-card {
            background: #ffffff;
            border-radius: 24px;
            border: 1px solid rgba(0,0,0,0.05);
            padding: 24px;
            margin-bottom: 20px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }
        [data-bs-theme="dark"] .profile-card { background: #0f172a; border-color: #1e293b; }

        /* Avatar Container */
        .avatar-wrapper { position: relative; width: 110px; height: 110px; margin: 0 auto 15px; }
        .avatar-img { width: 100%; height: 100%; object-fit: cover; border-radius: 30px; border: 4px solid #fff; box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        .btn-edit-avatar { position: absolute; bottom: -5px; right: -5px; background: #000; color: #fff; width: 35px; height: 35px; border-radius: 12px; display: flex; align-items: center; justify-content: center; border: 3px solid #f8fafc; cursor: pointer; }

        /* Form Styling */
        .form-label { font-size: 0.7rem; font-weight: 800; text-transform: uppercase; color: #94a3b8; margin-left: 2px; }
        .form-control { border-radius: 14px; padding: 12px 16px; border: 1px solid #e2e8f0; background: #f8fafc; font-size: 0.95rem; }
        [data-bs-theme="dark"] .form-control { background: #1e293b; border-color: #334155; color: #fff; }
        
        .btn-save { background: #000; color: #fff; border-radius: 16px; padding: 14px; font-weight: 700; width: 100%; border: none; margin-top: 10px; }
        [data-bs-theme="dark"] .btn-save { background: #fff; color: #000; }

        /* Accordion Security */
        .accordion-item { border: none; background: transparent; }
        .accordion-button { border-radius: 16px !important; font-weight: 700; font-size: 0.9rem; color: #ef4444; background: rgba(239, 68, 68, 0.05); }
        .accordion-button:not(.collapsed) { background: rgba(239, 68, 68, 0.1); color: #b91c1c; box-shadow: none; }
    </style>
</head>
<body>

    <?php include 'navbar.php'; ?>

    <div class="container content-spacer">
        <form method="POST" enctype="multipart/form-data">
            <!-- HEADER INFO -->
            <div class="profile-card text-center">
                <div class="avatar-wrapper">
                    <img src="<?= $foto_tampil ?>" class="avatar-img" id="previewImg">
                    <label for="foto_profil" class="btn-edit-avatar"><i class="bi bi-camera-fill"></i></label>
                    <input type="file" name="foto_profil" id="foto_profil" hidden accept="image/*" onchange="previewImage(this)">
                </div>
                <input type="hidden" name="foto_lama" value="<?= $user_data['foto_profil'] ?>">
                <h5 class="fw-bold mb-0"><?= $user_data['nama'] ?></h5>
                <p class="text-muted small"><?= $user_data['email'] ?></p>
            </div>

            <!-- DATA PRIBADI -->
            <div class="profile-card">
                <h6 class="fw-bold mb-4"><i class="bi bi-person-fill me-2"></i> Informasi Dasar</h6>
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" value="<?= $user_data['nama'] ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nomor WhatsApp</label>
                    <input type="text" name="nomor_telepon" class="form-control" value="<?= $user_data['nomor_telepon'] ?>" required>
                </div>
                <div class="mb-4">
                    <label class="form-label">Alamat Lengkap</label>
                    <textarea name="alamat" class="form-control" rows="3" required><?= $user_data['alamat'] ?></textarea>
                </div>
                <button type="submit" name="update_profil" class="btn-save">Update Profil</button>
            </div>
        </form>

        <!-- FITUR GANTI PASSWORD (ACCORDION) -->
        <div class="accordion mb-4" id="accSecurity">
            <div class="accordion-item profile-card p-0 overflow-hidden">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#colSecurity">
                        <i class="bi bi-shield-lock-fill me-2"></i> Pengaturan Keamanan
                    </button>
                </h2>
                <div id="colSecurity" class="accordion-collapse collapse" data-bs-parent="#accSecurity">
                    <div class="accordion-body px-4 pb-4">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Password Saat Ini</label>
                                <input type="password" name="pass_lama" class="form-control" placeholder="••••••••" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password Baru</label>
                                <input type="password" name="pass_baru" class="form-control" placeholder="Minimal 6 karakter" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Konfirmasi Password Baru</label>
                                <input type="password" name="konfirmasi_pass" class="form-control" placeholder="Ulangi password baru" required>
                            </div>
                            <button type="submit" name="update_password" class="btn btn-danger w-100 rounded-pill fw-bold py-3">
                                Ganti Password
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="px-2 text-center">
            <a href="logout.php" class="text-danger fw-bold text-decoration-none small" onclick="return confirm('Keluar?')">
                <i class="bi bi-box-arrow-right me-1"></i> Log Out
            </a>
        </div>
    </div>

    <script>
        function previewImage(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('previewImg').src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>