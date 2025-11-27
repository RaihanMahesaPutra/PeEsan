<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Prototipe Rental PS</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .btn { padding: 10px; background: #28a745; color: white; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>

    <h2>Daftar Barang Rental</h2>
    <a href="tambah.php" class="btn">+ Tambah Barang</a>
    <br><br>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Platform</th>
                <th>Kategori</th>
                <th>Harga Sewa/Hari</th>
                <th>Kondisi</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Kita JOIN tabel products dengan platforms dan categories
            // Ingat: Laravel pakai nama tabel 'products', 'platforms', 'categories'
            $query = "SELECT products.*, platforms.nama_platform, categories.nama_kategori 
                      FROM products 
                      JOIN platforms ON products.platform_id = platforms.id_platform
                      JOIN categories ON products.kategori_id = categories.id_kategori
                      ORDER BY products.id_barang DESC";
            
            $result = mysqli_query($koneksi, $query);
            $no = 1;

            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>".$no++."</td>";
                    echo "<td>".$row['nama_jenisecho "<td><a href='detail.php?id=".$row['id_barang']."'><b>".$row['nama_jenis']."</b></a></td>";']."</td>";
                    echo "<td>".$row['nama_platform']."</td>";
                    echo "<td>".$row['nama_kategori']."</td>";
                    echo "<td>Rp ".number_format($row['harga_sewa_per_hari'])."</td>";
                    echo "<td>".$row['kondisi_default']."</td>";
                    echo "<td>".$row['status']."</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='7' style='text-align:center'>Belum ada data barang</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <div style="background:#eee; padding:10px; display:flex; justify-content:space-between; align-items:center;">
    <h1>Rental PS & Konsol</h1>
    <div>
        <?php if (isset($_SESSION['id_users'])): ?>
            <span>Halo, <b><?= $_SESSION['nama'] ?></b> (<?= $_SESSION['role'] ?>)</span>
            <?php if($_SESSION['role'] == 'admin'): ?>
                <a href="admin_dashboard.php" class="btn" style="background:blue;">Dashboard Admin</a>
            <?php else: ?>
                <a href="riwayat.php" class="btn" style="background:orange;">Riwayat Sewa</a>
            <?php endif; ?>
            <a href="logout.php" class="btn" style="background:red;">Logout</a>
        <?php else: ?>
            <a href="login.php" class="btn">Login</a>
            <a href="register.php" class="btn" style="background:blue;">Daftar</a>
        <?php endif; ?>
    </div>
</div>
<hr>
</body>
</html>