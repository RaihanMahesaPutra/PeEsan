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

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Pesanan Masuk</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #343a40; color: white; }
        .btn-cek { background: #17a2b8; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; }
        .btn-terima { background: #28a745; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; }
    </style>
</head>
<body>

    <h2>📦 Pesanan Masuk (Perlu Konfirmasi)</h2>
    <a href="admin_dashboard.php">Kembali ke Dashboard</a>
    <hr>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Penyewa</th>
                <th>Barang</th>
                <th>Tanggal Sewa</th>
                <th>Bukti Bayar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Cari rental yang statusnya 'menunggu_konfirmasi'
            $query = "SELECT rentals.*, users.nama AS nama_penyewa, products.nama_jenis, payments.bukti_pembayaran, payments.metode_pembayaran
                      FROM rentals
                      JOIN users ON rentals.penyewa_id = users.id_users
                      JOIN inventories ON rentals.inventaris_id = inventories.id_inventaris
                      JOIN products ON inventories.jenis_id = products.id_barang
                      JOIN payments ON rentals.id_transaksi = payments.transaksi_id
                      WHERE rentals.status_transaksi = 'menunggu_konfirmasi'
                      ORDER BY rentals.updated_at DESC";
            
            $result = mysqli_query($koneksi, $query);
            $no = 1;

            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>".$no++."</td>";
                    echo "<td><b>".$row['nama_penyewa']."</b><br><small>Metode: ".$row['metode_pembayaran']."</small></td>";
                    echo "<td>".$row['nama_jenis']."</td>";
                    echo "<td>".date('d/m', strtotime($row['tanggal_mulai']))." - ".date('d/m', strtotime($row['tanggal_selesai']))."</td>";
                    
                    // Link lihat bukti
                    echo "<td><a href='".$row['bukti_pembayaran']."' target='_blank'>Lihat Foto</a></td>";
                    
                    // Tombol Aksi
                    echo "<td>
                            <a href='admin_pesanan.php?terima_id=".$row['id_transaksi']."' class='btn-terima' onclick='return confirm(\"Validasi pembayaran ini?\")'>✅ Validasi Lunas</a>
                          </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6' style='text-align:center'>Tidak ada pesanan baru.</td></tr>";
            }
            ?>
        </tbody>
    </table>

</body>
</html>