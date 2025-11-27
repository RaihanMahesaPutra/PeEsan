<?php
include 'koneksi.php';

// Cek Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php"); exit;
}

// --- LOGIC 1: SERAH TERIMA BARANG (MULAI SEWA) ---
if (isset($_GET['mulai_id'])) {
    $id_transaksi = $_GET['mulai_id'];
    $id_unit      = $_GET['unit_id'];

    // 1. Ubah status Sewa jadi 'berjalan'
    mysqli_query($koneksi, "UPDATE rentals SET status_transaksi = 'berjalan' WHERE id_transaksi = '$id_transaksi'");

    // 2. Ubah status Unit jadi 'Disewa' (Agar tidak muncul di pencarian stok)
    mysqli_query($koneksi, "UPDATE inventories SET status_ketersediaan = 'Disewa' WHERE id_inventaris = '$id_unit'");

    echo "<script>alert('Barang diserahkan! Waktu sewa dimulai.'); window.location='admin_transaksi.php';</script>";
}

// --- LOGIC 2: PENGEMBALIAN BARANG (SELESAI) ---
if (isset($_GET['selesai_id'])) {
    $id_transaksi = $_GET['selesai_id'];
    $id_unit      = $_GET['unit_id'];
    $tgl_kembali  = date('Y-m-d'); // Hari ini

    // 1. Ubah status Sewa jadi 'selesai' dan catat tanggal pengembalian
    mysqli_query($koneksi, "UPDATE rentals SET status_transaksi = 'selesai', tanggal_pengembalian = '$tgl_kembali' WHERE id_transaksi = '$id_transaksi'");

    // 2. Ubah status Unit jadi 'Tersedia' lagi
    mysqli_query($koneksi, "UPDATE inventories SET status_ketersediaan = 'Tersedia' WHERE id_inventaris = '$id_unit'");

    echo "<script>alert('Barang diterima kembali. Transaksi Selesai!'); window.location='admin_transaksi.php';</script>";
}
?>