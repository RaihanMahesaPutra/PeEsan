<?php
// Logic Verifikasi (Terima Pembayaran)
if (isset($_GET['terima_id'])) {
    $id_transaksi = $_GET['terima_id'];
    $id_admin     = $_SESSION['id_users'];
    $now          = date('Y-m-d H:i:s');

    // 1. Update Tabel Payments
    $sql_pay = "UPDATE payments SET status_pembayaran = 'lunas', verified_by = '$id_admin', tanggal_verifikasi = '$now' 
                WHERE transaksi_id = '$id_transaksi'";
    
    if (mysqli_query($koneksi, $sql_pay)) {
        // 2. Update Tabel Rentals
        $sql_rent = "UPDATE rentals SET status_transaksi = 'dikonfirmasi' WHERE id_transaksi = '$id_transaksi'";
        mysqli_query($koneksi, $sql_rent);
        
        // Redirect menggunakan script JS agar halaman refresh dengan benar di dalam dashboard
        echo "<script>alert('Pesanan Dikonfirmasi! Barang siap diambil.'); window.location='?page=pesanan';</script>";
    } else {
        echo "<script>alert('Gagal memproses: ".mysqli_error($koneksi)."');</script>";
    }
}
?>

<div class="card shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 text-primary fw-bold"><i class="bi bi-cart-check"></i> Pesanan Masuk</h5>
        <small class="text-muted">Daftar pesanan yang menunggu konfirmasi pembayaran.</small>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th width="5%">No</th>
                        <th>Penyewa</th>
                        <th>Barang Sewaan</th>
                        <th>Jadwal & Status</th>
                        <th>Bukti Bayar</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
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
                            echo "<td class='text-center'>".$no++."</td>";
                            echo "<td>
                                    <div class='fw-bold'>".$row['nama_penyewa']."</div>
                                    <small class='text-muted'>Metode: ".$row['metode_pembayaran']."</small>
                                  </td>";
                            echo "<td>".$row['nama_jenis']."</td>";
                            echo "<td>
                                    <div class='badge bg-info text-dark mb-1'>Menunggu Konfirmasi</div><br>
                                    <small>".date('d/m', strtotime($row['tanggal_mulai']))." - ".date('d/m', strtotime($row['tanggal_selesai']))."</small>
                                  </td>";
                            
                            // Link Bukti
                            echo "<td class='text-center'>
                                    <a href='".$row['bukti_pembayaran']."' target='_blank' class='btn btn-sm btn-outline-primary'>
                                        <i class='bi bi-image'></i> Lihat Foto
                                    </a>
                                  </td>";
                            
                            // Tombol Aksi (Linknya disesuaikan dengan format ?page=)
                            echo "<td class='text-center'>
                                    <a href='?page=pesanan&terima_id=".$row['id_transaksi']."' 
                                       class='btn btn-success btn-sm w-100' 
                                       onclick='return confirm(\"Pastikan uang sudah masuk mutasi rekening. Validasi sekarang?\")'>
                                       <i class='bi bi-check-lg'></i> Terima
                                    </a>
                                  </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' class='text-center py-4 text-muted'>
                                <i class='bi bi-check-circle display-4'></i><br>
                                Tidak ada pesanan baru yang perlu konfirmasi.
                              </td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>