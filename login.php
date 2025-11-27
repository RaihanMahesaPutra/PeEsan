<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Sistem</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        form { max-width: 300px; margin: auto; border: 1px solid #ddd; padding: 20px; margin-top: 50px; }
        input { width: 100%; padding: 8px; margin: 10px 0; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #28a745; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>

    <form method="POST">
        <h3 style="text-align:center;">Login</h3>
        
        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit" name="login">Masuk</button>
        <p style="text-align:center;"><a href="register.php">Belum punya akun?</a></p>
        <p style="text-align:center;"><a href="index.php">Kembali ke Beranda</a></p>
    </form>

    <?php
    if (isset($_POST['login'])) {
        $email = $_POST['email'];
        $pass  = $_POST['password'];

        $query = "SELECT * FROM users WHERE email = '$email'";
        $result = mysqli_query($koneksi, $query);

        if (mysqli_num_rows($result) === 1) {
            $row = mysqli_fetch_assoc($result);
            
            // Cek Password
            if (password_verify($pass, $row['password'])) {
                // Set Session
                $_SESSION['id_users'] = $row['id_users'];
                $_SESSION['nama']     = $row['nama'];
                $_SESSION['role']     = $row['role'];

                // Update last_login
                mysqli_query($koneksi, "UPDATE users SET last_login = NOW() WHERE id_users = '$row[id_users]'");

                // Redirect sesuai Role
                if ($row['role'] == 'admin') {
                    echo "<script>alert('Halo Admin!'); window.location='admin_dashboard.php';</script>";
                } else {
                    echo "<script>alert('Login Berhasil!'); window.location='index.php';</script>";
                }
            } else {
                echo "<p style='color:red;text-align:center;'>Password salah!</p>";
            }
        } else {
            echo "<p style='color:red;text-align:center;'>Email tidak ditemukan!</p>";
        }
    }
    ?>
</body>
</html>