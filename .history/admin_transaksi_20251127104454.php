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

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Transaksi Berjalan</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        h3 { border-bottom: 2px solid #ddd; padding-bottom: 10px; margin-top: 30px; }
        table { border-collapse: collapse; width: 100%; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #343a40; color: white; }
        .btn { padding: 5px 10px; text-decoration: none; border-radius: 4px; color: white; font-size: 14px; }
        .btn-blue { background: #007bff; }
        .btn-green { background: #28a745; }
        .badge { padding: 3px 8px; border-radius: 4px; font-size: 12px; background: #eee; }
    </style>
</head>
<body>

    <h2>🔄 Kelola Transaksi (Serah Terima)</h2>
    <a href="admin_dashboard.php">Kembali ke Dashboard</a> | 
    <a href="admin_pesanan.php">Cek Pesanan Baru</a>

    <h3>1. Siap Diambil / Dikirim (Status: Dikonfirmasi)</h3>
    <table>
        <thead>
            <tr>
                <th>Penyewa</th>
                <th>Barang & Unit</th>
                <th>Jadwal Sewa</th>
                <th>Aksi Admin</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query_siap = "SELECT rentals.*, users.nama AS nama_penyewa, products.nama_jenis, inventories.nomor_seri 
                           FROM rentals
                           JOIN users ON rentals.penyewa_id = users.id_users
                           JOIN inventories ON rentals.inventaris_id = inventories.id_inventaris
                           JOIN products ON inventories.jenis_id = products.id_barang
                           WHERE rentals.status_transaksi = 'dikonfirmasi'";
            $res_siap = mysqli_query($koneksi, $query_siap);
            
            if (mysqli_num_rows($res_siap) > 0) {
                while($row = mysqli_fetch_assoc($res_siap)) {
                    echo "<tr>";
                    echo "<td>".$row['nama_penyewa']."</td>";
                    echo "<td>".$row['nama_jenis']."<br><span class='badge'>SN: ".$row['nomor_seri']."</span></td>";
                    echo "<td>".date('d M', strtotime($row['tanggal_mulai']))." - ".date('d M', strtotime($row['tanggal_selesai']))."</td>";
                    echo "<td>
                            <a href='admin_transaksi.php?mulai_id=".$row['id_transaksi']."&unit_id=".$row['inventaris_id']."' 
                            class='btn btn-blue' onclick='return confirm(\"Barang sudah diserahkan ke pelanggan?\")'>
                            📦 Serahkan Barang
                            </a>
                          </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='4'>Tidak ada antrian pengambilan barang.</td></tr>";
            }
            ?>
        </tbody>
    </table>


    <h3>2. Sedang Disewa (Status: Berjalan)</h3>
    <table>
        <thead>
            <tr>
                <th>Penyewa</th>
                <th>Barang & Unit</th>
                <th>Tanggal Kembali</th>
                <th>Status Waktu</th>
                <th>Aksi Admin</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query_jalan = "SELECT rentals.*, users.nama AS nama_penyewa, products.nama_jenis, inventories.nomor_seri 
                            FROM rentals
                            JOIN users ON rentals.penyewa_id = users.id_users
                            JOIN inventories ON rentals.inventaris_id = inventories.id_inventaris
                            JOIN products ON inventories.jenis_id = products.id_barang
                            WHERE rentals.status_transaksi = 'berjalan'";
            $res_jalan = mysqli_query($koneksi, $query_jalan);

            if (mysqli_num_rows($res_jalan) > 0) {
                while($row = mysqli_fetch_assoc($res_jalan)) {
                    // Hitung apakah terlambat
                    $tgl_jadwal = $row['tanggal_selesai'];
                    $tgl_skrg   = date('Y-m-d');
                    $status_waktu = ($tgl_skrg > $tgl_jadwal) ? "<b style='color:red'>TERLAMBAT!</b>" : "<span style='color:green'>Masih Aman</span>";

                    echo "<tr>";
                    echo "<td>".$row['nama_penyewa']."</td>";
                    echo "<td>".$row['nama_jenis']."<br><span class='badge'>SN: ".$row['nomor_seri']."</span></td>";
                    echo "<td>".date('d M Y', strtotime($tgl_jadwal))."</td>";
                    echo "<td>$status_waktu</td>";
                    echo "<td>
                            <a href='admin_transaksi.php?selesai_id=".$row['id_transaksi']."&unit_id=".$row['inventaris_id']."' 
                            class='btn btn-green' onclick='return confirm(\"Barang sudah kembali dan dicek aman?\")'>
                            ✅ Terima Kembali (Selesai)
                            </a>
                          </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5'>Tidak ada barang yang sedang disewa.</td></tr>";
            }
            ?>
        </tbody>
    </table>

</body>
</html>