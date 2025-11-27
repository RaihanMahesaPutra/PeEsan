<?php
include 'koneksi.php';

// Cek Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php"); exit;
}

// Logic Verifikasi (Terima Pembayaran)
if (isset($_GET['terima_id'])) {
    $id_transaksi = $_GET['terima_id'];
    $id_admin     = $_SESSION['id_users'];
    $now          = date('Y-m-d H:i:s');

    // 1. Update Tabel Payments (Lunas & Verified By)
    $sql_pay = "UPDATE payments SET status_pembayaran = 'lunas', verified_by = '$id_admin', tanggal_verifikasi = '$now' 
                WHERE transaksi_id = '$id_transaksi'";
    mysqli_query($koneksi, $sql_pay);

    // 2. Update Tabel Rentals (Dikonfirmasi)
    $sql_rent = "UPDATE rentals SET status_transaksi = 'dikonfirmasi' WHERE id_transaksi = '$id_transaksi'";
    mysqli_query($koneksi, $sql_rent);

    echo "<script>alert('Pesanan Dikonfirmasi! Barang siap diambil.'); window.location='admin_pesanan.php';</script>";
}
?>