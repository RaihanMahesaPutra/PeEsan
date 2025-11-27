<?php
include 'koneksi.php';

// Cek Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php"); exit;
}

if (isset($_POST['simpan'])) {
    $jenis_id = $_POST['jenis_id'];
    $sn       = $_POST['nomor_seri'];
    $kondisi  = $_POST['kondisi'];
    
    // Cek duplikat SN
    $cek = mysqli_query($koneksi, "SELECT * FROM inventories WHERE nomor_seri = '$sn'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Nomor Seri sudah ada! Ganti yang lain.');</script>";
    } else {
        $query = "INSERT INTO inventories (jenis_id, nomor_seri, kondisi, status_ketersediaan, created_at)
                  VALUES ('$jenis_id', '$sn', '$kondisi', 'Tersedia', NOW())";
        
        if (mysqli_query($koneksi, $query)) {
            echo "<script>alert('Unit berhasil ditambahkan!'); window.location='admin_stok.php';</script>";
        } else {
            echo "Error: " . mysqli_error($koneksi);
        }
    }
}
?>