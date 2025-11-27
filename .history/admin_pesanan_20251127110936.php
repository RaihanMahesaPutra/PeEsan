<?php
include 'koneksi.php';

// Cek Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php"); 
    exit;
}

// Logic Verifikasi (Terima Pembayaran)
if (isset($_GET['terima_id'])) {
    $id_transaksi = mysqli_real_escape_string($koneksi, $_GET['terima_id']);
    $id_admin     = $_SESSION['id_users'];
    $now          = date('Y-m-d H:i:s');

    mysqli_begin_transaction($koneksi);
    
    try {
        // 1. Update Tabel Payments (Lunas & Verified By)
        $sql_pay = "UPDATE payments 
                    SET status_pembayaran = 'lunas', 
                        verified_by = '$id_admin', 
                        tanggal_verifikasi = '$now' 
                    WHERE transaksi_id = '$id_transaksi'";
        
        if (!mysqli_query($koneksi, $sql_pay)) {
            throw new Exception("Error update payments: " . mysqli_error($koneksi));
        }

        // 2. Update Tabel Rentals (Dikonfirmasi)
        $sql_rent = "UPDATE rentals 
                     SET status_transaksi = 'dikonfirmasi', 
                         updated_at = '$now' 
                     WHERE id_transaksi = '$id_transaksi'";
        
        if (!mysqli_query($koneksi, $sql_rent)) {
            throw new Exception("Error update rentals: " . mysqli_error($koneksi));
        }

        mysqli_commit($koneksi);
        echo "<script>alert('Pesanan Dikonfirmasi! Barang siap diambil.'); window.location='admin_pesanan.php';</script>";
        
    } catch (Exception $e) {
        mysqli_rollback($koneksi);
        echo "<script>alert('Error: " . $e->getMessage() . "'); window.location='admin_pesanan.php';</script>";
    }
    exit;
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
        .btn-terima { background: #28a745; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; display: inline-block; }
        .btn-terima:hover { background: #218838; }
        .alert { padding: 10px; background: #d4edda; border: 1px solid #c3e6cb; border-radius: 5px; margin-bottom: 15px; }
    </style>
</head>
<body>

    <h2>📦 Pesanan Masuk (Perlu Konfirmasi)</h2>
    <a href="admin_dashboard.php">Kembali ke Dashboard</a>
    <hr>

    <?php
    // Debug: Tampilkan jumlah data di setiap tabel
    $count_rentals = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM rentals WHERE status_transaksi = 'menunggu_konfirmasi'"));
    $count_payments = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM payments WHERE status_pembayaran = 'pending'"));
    
    echo "<div class='alert'>";
    echo "Debug Info: <br>";
    echo "- Rentals menunggu konfirmasi: <b>$count_rentals</b><br>";
    echo "- Payments pending: <b>$count_payments</b>";
    echo "</div>";
    ?>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Penyewa</th>
                <th>Barang</th>
                <th>Tanggal Sewa</th>
                <th>Total Bayar</th>
                <th>Bukti Bayar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Query dengan LEFT JOIN untuk menghindari kehilangan data jika payments belum ada
            $query = "SELECT 
                        rentals.id_transaksi,
                        rentals.tanggal_mulai,
                        rentals.tanggal_selesai,
                        rentals.total_harga,
                        rentals.status_transaksi,
                        users.nama AS nama_penyewa,
                        products.nama_jenis,
                        payments.bukti_pembayaran,
                        payments.metode_pembayaran,
                        payments.status_pembayaran
                      FROM rentals
                      JOIN users ON rentals.penyewa_id = users.id_users
                      JOIN inventories ON rentals.inventaris_id = inventories.id_inventaris
                      JOIN products ON inventories.jenis_id = products.id_barang
                      LEFT JOIN payments ON rentals.id_transaksi = payments.transaksi_id
                      WHERE rentals.status_transaksi = 'menunggu_konfirmasi'
                      ORDER BY rentals.updated_at DESC";
            
            $result = mysqli_query($koneksi, $query);
            
            if (!$result) {
                echo "<tr><td colspan='7' style='color:red'>Error Query: " . mysqli_error($koneksi) . "</td></tr>";
            } else if (mysqli_num_rows($result) > 0) {
                $no = 1;
                while($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>".$no++."</td>";
                    echo "<td><b>".htmlspecialchars($row['nama_penyewa'])."</b><br>";
                    echo "<small>Metode: ".($row['metode_pembayaran'] ?? 'Belum Upload')."</small></td>";
                    echo "<td>".htmlspecialchars($row['nama_jenis'])."</td>";
                    echo "<td>".date('d/m/Y', strtotime($row['tanggal_mulai']))." s/d ".date('d/m/Y', strtotime($row['tanggal_selesai']))."</td>";
                    echo "<td><b>Rp ".number_format($row['total_harga'], 0, ',', '.')."</b></td>";
                    
                    // Link lihat bukti
                    if ($row['bukti_pembayaran']) {
                        echo "<td><a href='".$row['bukti_pembayaran']."' target='_blank'>📷 Lihat Foto</a></td>";
                    } else {
                        echo "<td><span style='color:red'>Belum Upload</span></td>";
                    }
                    
                    // Tombol Aksi
                    echo "<td>";
                    if ($row['bukti_pembayaran']) {
                        echo "<a href='admin_pesanan.php?terima_id=".$row['id_transaksi']."' 
                                class='btn-terima' 
                                onclick='return confirm(\"Validasi pembayaran ini?\")'>
                                ✅ Validasi Lunas
                              </a>";
                    } else {
                        echo "<span style='color:gray'>Menunggu bukti...</span>";
                    }
                    echo "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='7' style='text-align:center'>Tidak ada pesanan baru.</td></tr>";
            }
            ?>
        </tbody>
    </table>

</body>
</html>