<?php
include 'koneksi.php';

// Ambil data dari form
$nama       = $_POST['nama_jenis'];
$platform   = $_POST['platform_id'];
$kategori   = $_POST['kategori_id'];
$harga      = $_POST['harga'];
$kondisi    = $_POST['kondisi'];
$tanggal    = $_POST['tanggal'];

// Timestamp untuk created_at (format Laravel)
$now = date('Y-m-d H:i:s');

// Query Insert
$query = "INSERT INTO products (platform_id, kategori_id, nama_jenis, harga_sewa_per_hari, kondisi_default, tanggal_masuk, status, created_at, updated_at) 
          VALUES ('$platform', '$kategori', '$nama', '$harga', '$kondisi', '$tanggal', 'Aktif', '$now', '$now')";

if (mysqli_query($koneksi, $query)) {
    // Jika berhasil, balik ke index
    header("Location: index.php");
} else {
    echo "Gagal menyimpan: " . mysqli_error($koneksi);
}
?>