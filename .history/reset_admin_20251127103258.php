<?php
include 'koneksi.php';

// Kita buat hash baru untuk 'admin123'
$password_baru = password_hash('admin123', PASSWORD_DEFAULT);
$email_admin   = 'admin@rental.com';

// Update database
$query = "UPDATE users SET password = '$password_baru' WHERE email = '$email_admin'";

if (mysqli_query($koneksi, $query)) {
    echo "<h1>Sukses!</h1>";
    echo "Password untuk <b>$email_admin</b> berhasil diubah menjadi: <b>admin123</b><br>";
    echo "<a href='login.php'>Klik disini untuk Login</a>";
} else {
    echo "Gagal mengubah password: " . mysqli_error($koneksi);
}
?>