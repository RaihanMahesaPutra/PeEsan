<?php 
include 'koneksi.php'; 

// Cek Admin (KEAMANAN TAMBAHAN)
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    echo "<script>alert('Akses Ditolak!'); window.location='login.php';</script>";
    exit;
}
?>