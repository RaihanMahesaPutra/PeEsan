<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "peesan"; // Nama database dari Laravel tadi

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Gagal terkoneksi: " . mysqli_connect_error());
}
?>