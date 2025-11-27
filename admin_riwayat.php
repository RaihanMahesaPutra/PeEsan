<?php
include 'koneksi.php';

// Cek Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php"); exit;
}
?>

<div class="card shadow-sm">
    <div class="card-header bg-secondary text-white">
        <h5 class="mb-0"><i class="bi bi-archive"></i> Riwayat Transaksi Selesai</h5>
    </div>
    <div class="card-body">
        <table class="table table-striped table-hover align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Penyewa</th>
                    <th>Barang & SN</th>
                    <th>Tgl Kembali</th>
                    <th>Total Harga</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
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
                        echo "<td>".$row['nama_jenis']." <br><small class='text-muted'>(".$row['nomor_seri'].")</small></td>";
                        echo "<td>".date('d/m/Y', strtotime($row['tanggal_pengembalian']))."</td>";
                        echo "<td>Rp ".number_format($row['total_harga'])."</td>";
                        
                        // Tampilkan info jika ada denda
                        $info_denda = "";
                        if($row['jumlah_denda'] > 0) {
                            $info_denda = "<br><span class='badge bg-danger'>Denda: Rp ".number_format($row['jumlah_denda'])."</span>";
                        }

                        echo "<td><span class='badge bg-dark'>Selesai</span>$info_denda</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' class='text-center text-muted'>Belum ada data.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>