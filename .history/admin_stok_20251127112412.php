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

<!DOCTYPE html>
<html>
<head>
    <title>Kelola Stok Unit</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #343a40; color: white; }
        .btn { padding: 8px 15px; background: #007bff; color: white; text-decoration: none; border-radius: 4px; }
        .btn-del { background: #dc3545; font-size: 12px; padding: 5px 10px; }
    </style>
</head>
<body>

    <h2>📦 Manajemen Stok (Unit Fisik)</h2>
    <a href="admin_dashboard.php">Kembali ke Dashboard</a> | 
    <a href="tambah_stok.php" class="btn">+ Tambah Unit Baru</a>
    <hr>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Jenis Barang</th>
                <th>Nomor Seri (SN)</th>
                <th>Kondisi Fisik</th>
                <th>Status Saat Ini</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT inventories.*, products.nama_jenis 
                      FROM inventories 
                      JOIN products ON inventories.jenis_id = products.id_barang 
                      ORDER BY products.nama_jenis ASC, inventories.nomor_seri ASC";
            $result = mysqli_query($koneksi, $query);
            $no = 1;

            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    $warna = ($row['status_ketersediaan'] == 'Tersedia') ? 'green' : 'red';
                    
                    echo "<tr>";
                    echo "<td>".$no++."</td>";
                    echo "<td>".$row['nama_jenis']."</td>";
                    echo "<td><b>".$row['nomor_seri']."</b></td>";
                    echo "<td>".$row['kondisi']."</td>";
                    echo "<td style='color:$warna; font-weight:bold;'>".$row['status_ketersediaan']."</td>";
                    echo "<td>
                            <a href='admin_stok.php?hapus=".$row['id_inventaris']."' class='btn-del' onclick='return confirm(\"Hapus unit ini?\")'>Hapus</a>
                          </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6'>Belum ada stok unit.</td></tr>";
            }
            ?>
        </tbody>
    </table>

</body>
</html>