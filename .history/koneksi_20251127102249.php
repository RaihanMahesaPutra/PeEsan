<?php
session_start(); // Wajib ada di baris paling atas

$host = "localhost";
$user = "root";
$pass = "";
$db   = "peesan"; 

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Gagal terkoneksi: " . mysqli_connect_error());
}
?>