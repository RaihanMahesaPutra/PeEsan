<?php
// Cek dulu: Jika belum ada session, baru kita start. 
// Jika sudah ada, lewati.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
<?php
// Cek dulu: Jika belum ada session, baru kita start. 
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// GANTI BAGIAN INI DENGAN DATA DARI INFINITYFREE
$host = "sql100.infinityfree.com"; 
$user = "if0_41607270";
$pass = "ISI_DENGAN_PASSWORD_ANDA"; // Masukkan password yang tadi Anda lihat dengan tombol mata
$db   = "if0_41607270_peesan"; 

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Gagal terkoneksi: " . mysqli_connect_error());
}
?>
$host = "localhost";
$user = "root";
$pass = "";
$db   = "peesan"; 

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Gagal terkoneksi: " . mysqli_connect_error());
}
?>