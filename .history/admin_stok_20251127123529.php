<?php
include 'koneksi.php';

// Cek Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php"); exit;
}

// Hapus Stok
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM inventories WHERE id_inventaris='$id'");
    echo "<script>alert('Unit berhasil dihapus'); window.location='admin_stok.php';</script>";
}
?>