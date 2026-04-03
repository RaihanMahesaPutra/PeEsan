<?php
include 'koneksi.php';

// 1. Kita siapkan password baru: "admin123"
// Fungsi ini akan mengubah "admin123" menjadi kode acak (Hash) yang dimengerti sistem loginmu
$password_baru_enkripsi = password_hash('admin123', PASSWORD_DEFAULT);

// 2. Kita paksa update semua akun yang role-nya 'admin'
$query = "UPDATE users SET password = '$password_baru_enkripsi' WHERE role = 'admin'";

if (mysqli_query($koneksi, $query)) {
    echo "<h1>SUKSES!</h1>";
    echo "Password Admin telah direset menjadi: <b>admin123</b><br>";
    echo "Silakan <a href='login.php'>Login Disini</a>";
} else {
    echo "Gagal: " . mysqli_error($koneksi);
}
?>