<?php
// --- LOGIC 1: SERAH TERIMA BARANG (MULAI SEWA) ---
if (isset($_GET['mulai_id'])) {
    $id_transaksi = $_GET['mulai_id'];
    $id_unit      = $_GET['unit_id'];

    mysqli_query($koneksi, "UPDATE rentals SET status_transaksi = 'berjalan' WHERE id_transaksi = '$id_transaksi'");
    mysqli_query($koneksi, "UPDATE inventories SET status_ketersediaan = 'Disewa' WHERE id_inventaris = '$id_unit'");

    echo "<script>alert('Barang diserahkan! Waktu sewa dimulai.'); window.location='?page=transaksi';</script>";
}
?>

<div class="row">
    <div class="col-12 mb-4">
        <div class="card shadow-sm border-primary">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-box-seam"></i> 1. Siap Diambil / Dikirim</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Penyewa</th>
                            <th>Barang & SN</th>
                            <th>Jadwal Sewa</th>
                            <th>Aksi</th>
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
                                echo "<td>".$row['nama_jenis']."<br><span class='badge bg-warning text-dark'>SN: ".$row['nomor_seri']."</span></td>";
                                echo "<td>".date('d M', strtotime($row['tanggal_mulai']))." - ".date('d M', strtotime($row['tanggal_selesai']))."</td>";
                                echo "<td>
                                        <a href='?page=transaksi&mulai_id=".$row['id_transaksi']."&unit_id=".$row['inventaris_id']."' 
                                        class='btn btn-primary btn-sm' onclick='return confirm(\"Barang sudah diserahkan?\")'>
                                        📦 Serahkan Barang
                                        </a>
                                      </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4' class='text-center text-muted'>Tidak ada antrian pengambilan.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card shadow-sm border-success">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="bi bi-clock-history"></i> 2. Sedang Disewa (Di Pelanggan)</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Penyewa</th>
                            <th>Barang & SN</th>
                            <th>Jadwal Kembali</th>
                            <th>Status Waktu</th>
                            <th>Aksi</th>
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
                                $tgl_jadwal = $row['tanggal_selesai'];
                                $tgl_skrg   = date('Y-m-d');
                                $status_waktu = ($tgl_skrg > $tgl_jadwal) ? "<span class='badge bg-danger'>TERLAMBAT!</span>" : "<span class='badge bg-success'>Aman</span>";

                                echo "<tr>";
                                echo "<td>".$row['nama_penyewa']."</td>";
                                echo "<td>".$row['nama_jenis']."<br><span class='badge bg-secondary'>SN: ".$row['nomor_seri']."</span></td>";
                                echo "<td>".date('d M Y', strtotime($tgl_jadwal))."</td>";
                                echo "<td>$status_waktu</td>";
                                echo "<td>
                                        <a href='?page=pengembalian&id=".$row['id_transaksi']."' 
                                        class='btn btn-success btn-sm'>
                                        📋 Proses Kembali
                                        </a>
                                      </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5' class='text-center text-muted'>Tidak ada barang disewa.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>