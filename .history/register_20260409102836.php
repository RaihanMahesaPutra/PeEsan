<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Srome Console</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        (function() {
            const savedTheme = localStorage.getItem('srome_theme') || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
            document.documentElement.setAttribute('data-bs-theme', savedTheme);
        })();
    </script>

    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #fafafa; min-height: 100vh; display: flex; align-items: center; justify-content: center; transition: background-color 0.3s; padding: 40px 0; }
        .auth-card { background: #fff; border-radius: 24px; border: 1px solid #eaeaea; box-shadow: 0 20px 40px rgba(0,0,0,0.05); padding: 40px; width: 100%; max-width: 500px; }
        .form-control { border-radius: 12px; padding: 12px 15px; border: 1px solid #ddd; background: #f8f9fa; }
        .form-control:focus { border-color: #000; box-shadow: none; background: #fff; }
        .btn-black { background: #000; color: #fff; padding: 14px; border-radius: 50px; font-weight: 600; width: 100%; transition: 0.3s; border: none; }
        .btn-black:hover { background: #333; transform: translateY(-2px); box-shadow: 0 8px 15px rgba(0,0,0,0.1); }
        .theme-btn { position: fixed; top: 20px; right: 20px; width: 45px; height: 45px; border-radius: 50%; background: #fff; border: 1px solid #eaeaea; display: flex; align-items: center; justify-content: center; cursor: pointer; box-shadow: 0 4px 10px rgba(0,0,0,0.05); transition: 0.3s; z-index: 1000; }
        
        /* SweetAlert Dark Mode Sync */
        [data-bs-theme="dark"] .swal2-popup { background-color: #1e1e1e !important; color: #fff !important; }
        [data-bs-theme="dark"] .swal2-title, [data-bs-theme="dark"] .swal2-html-container { color: #fff !important; }

        [data-bs-theme="dark"] body { background-color: #121212; }
        [data-bs-theme="dark"] .auth-card { background-color: #1e1e1e; border-color: #333; }
        [data-bs-theme="dark"] .form-control { background-color: #2a2a2a; border-color: #444; color: #fff; }
        [data-bs-theme="dark"] .form-control:focus { border-color: #777; }
        [data-bs-theme="dark"] .btn-black { background-color: #fff; color: #000; }
        [data-bs-theme="dark"] .btn-black:hover { background-color: #ddd; }
        [data-bs-theme="dark"] .theme-btn { background-color: #2a2a2a; border-color: #444; color: #fff; }
        [data-bs-theme="dark"] .text-dark { color: #fff !important; }
        [data-bs-theme="dark"] .text-muted { color: #aaa !important; }
    </style>
</head>
<body>

    <button class="theme-btn btn-theme-toggle" type="button"><i class="bi bi-moon-stars-fill theme-icon"></i></button>

    <div class="auth-card text-center">
        <div class="bg-dark text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 60px; height: 60px; font-size: 1.5rem;">
            <i class="bi bi-person-plus-fill"></i>
        </div>
        <h3 class="fw-bold mb-1 text-dark">Join Srome</h3>
        <p class="text-muted small mb-4">Daftar sekarang untuk mulai menyewa.</p>
        
        <form method="POST" class="text-start">
            <div class="mb-3">
                <label class="form-label fw-bold small text-muted">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" placeholder="Masukkan nama Anda" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold small text-muted">Email</label>
                <input type="email" name="email" class="form-control" placeholder="nama@email.com" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold small text-muted">Nomor WhatsApp</label>
                <input type="text" name="nomor_telepon" class="form-control" placeholder="0812xxxx" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold small text-muted">Alamat</label>
                <textarea name="alamat" class="form-control" rows="2" placeholder="Alamat lengkap..." required></textarea>
            </div>
            <div class="mb-4">
                <label class="form-label fw-bold small text-muted">Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            <button type="submit" name="register" class="btn-black mb-3">Daftar Sekarang</button>
        </form>
        
        <p class="text-muted small mb-1">Sudah punya akun? <a href="login.php" class="text-dark fw-bold text-decoration-none">Masuk di sini</a></p>
    </div>

    <?php
    if (isset($_POST['register'])) {
        $nama    = mysqli_real_escape_string($koneksi, $_POST['nama']);
        $email   = mysqli_real_escape_string($koneksi, $_POST['email']);
        $phone   = mysqli_real_escape_string($koneksi, $_POST['nomor_telepon']);
        $alamat  = mysqli_real_escape_string($koneksi, $_POST['alamat']);
        $pass    = password_hash($_POST['password'], PASSWORD_DEFAULT);

        // Cek apakah email sudah ada
        $cek_email = mysqli_query($koneksi, "SELECT * FROM users WHERE email = '$email'");
        if (mysqli_num_rows($cek_email) > 0) {
            echo "<script>
                Swal.fire({
                    icon: 'warning',
                    title: 'Email Terdaftar',
                    text: 'Gunakan email lain atau silakan login.',
                    confirmButtonColor: '#000'
                });
            </script>";
        } else {
            $query = "INSERT INTO users (nama, email, password, nomor_telepon, alamat, role, created_at) 
                      VALUES ('$nama', '$email', '$pass', '$phone', '$alamat', 'user', NOW())";
            
            if (mysqli_query($koneksi, $query)) {
                echo "<script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Pendaftaran Berhasil',
                        text: 'Akun Anda sudah aktif, silakan login.',
                        showConfirmButton: true,
                        confirmButtonText: 'Ke Halaman Login',
                        confirmButtonColor: '#000'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = 'login.php';
                        }
                    });
                </script>";
            } else {
                echo "<script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: 'Terjadi kesalahan sistem, coba lagi nanti.',
                        confirmButtonColor: '#000'
                    });
                </script>";
            }
        }
    }
    ?>

    <script>
        const toggleBtn = document.querySelector('.btn-theme-toggle');
        const themeIcon = document.querySelector('.theme-icon');
        const htmlTag = document.documentElement;

        function updateIcon(theme) {
            if(theme === 'dark') {
                themeIcon.className = 'bi bi-sun-fill text-warning theme-icon';
            } else {
                themeIcon.className = 'bi bi-moon-stars-fill theme-icon';
            }
        }
        updateIcon(htmlTag.getAttribute('data-bs-theme'));

        toggleBtn.addEventListener('click', () => {
            const newTheme = htmlTag.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
            htmlTag.setAttribute('data-bs-theme', newTheme);
            localStorage.setItem('srome_theme', newTheme);
            updateIcon(newTheme);
        });
    </script>
</body>
</html>