<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Registrasi Pelanggan</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        form { max-width: 400px; margin: auto; border: 1px solid #ddd; padding: 20px; }
        input, textarea { width: 100%; padding: 8px; margin: 5px 0 15px 0; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #007bff; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>

    <h2 style="text-align:center;">Daftar Akun Baru</h2>
    
    <form method="POST">
        <label>Nama Lengkap</label>
        <input type="text" name="nama" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <label>Nomor Telepon (WA)</label>
        <input type="text" name="nomor_telepon" required>

        <label>Alamat Lengkap</label>
        <textarea name="alamat" required></textarea>

        <button type="submit" name="daftar">Daftar Sekarang</button>
        <p style="text-align:center;">Sudah punya akun? <a href="login.php">Login disini</a></p>
    </form>

    <?php
    if (isset($_POST['daftar'])) {
        $nama = $_POST['nama'];
        $email = $_POST['email'];
        // Enkripsi password agar aman
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $telepon = $_POST['nomor_telepon'];
        $alamat = $_POST['alamat'];
        
        // Default role = user, status = aktif
        $query = "INSERT INTO users (nama, email, password, nomor_telepon, alamat, role, status_akun, created_at) 
                  VALUES ('$nama', '$email', '$password', '$telepon', '$alamat', 'user', 'aktif', NOW())";

        if (mysqli_query($koneksi, $query)) {
            echo "<script>alert('Pendaftaran Berhasil! Silakan Login.'); window.location='login.php';</script>";
        } else {
            echo "<p style='color:red'>Gagal mendaftar: " . mysqli_error($koneksi) . "</p>";
        }
    }
    ?>
</body>
</html>