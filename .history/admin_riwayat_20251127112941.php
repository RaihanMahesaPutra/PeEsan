<?php
include 'koneksi.php';

// Cek Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php"); exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Transaksi Selesai</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #343a40; color: white; }
        .badge { padding: 5px 10px; border-radius: 4px; background: #28a745; color: white; font-size: 12px; }
    </style>
</head>
<body>

    <h2>✅ Riwayat Transaksi Selesai</h2>
    <a href="admin_dashboard.php">Kembali ke Dashboard</a>
    <hr>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Penyewa</th>
                <th>Barang & SN</th>
                <th>Tanggal Sewa</th>
                <th>Tanggal Kembali</th>
                <th>Total Harga</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Ambil data rentals yang statusnya 'selesai'
            $query = "SELECT rentals.*, users.nama AS nama_penyewa, products.nama_jenis, inventories.nomor_seri 
                      FROM rentals
                      JOIN users ON rentals.penyewa_id = users.id_users
                      JOIN inventories ON rentals.inventaris_id = inventories.id_inventaris
                      JOIN products ON inventories.jenis_id = products.id_barang
                      WHERE rentals.status_transaksi = 'selesai'
                      ORDER BY rentals.id_transaksi DESC";
            
            $result = mysqli_query($koneksi, $query);
            $no = 1;

            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>".$no++."</td>";
                    echo "<td>".$row['nama_penyewa']."</td>";
                    echo "<td>".$row['nama_jenis']." <br><small>(".$row['nomor_seri'].")</small></td>";
                    echo "<td>".date('d/m/Y', strtotime($row['tanggal_mulai']))."</td>";
                    echo "<td>".date('d/m/Y', strtotime($row['tanggal_pengembalian']))."</td>";
                    echo "<td>Rp ".number_format($row['total_harga'])."</td>";
                    echo "<td><span class='badge'>Selesai</span></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='7' style='text-align:center'>Belum ada transaksi selesai.</td></tr>";
            }
            ?>
        </tbody>
    </table>

</body>
</html>