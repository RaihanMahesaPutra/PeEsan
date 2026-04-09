<?php
// --- LOGIC 1: SERAH TERIMA BARANG (MULAI SEWA) ---
if (isset($_GET['mulai_id'])) {
    $id_transaksi = $_GET['mulai_id'];
    $id_unit      = $_GET['unit_id'];

    $q1 = mysqli_query($koneksi, "UPDATE rentals SET status_transaksi = 'berjalan' WHERE id_transaksi = '$id_transaksi'");
    $q2 = mysqli_query($koneksi, "UPDATE inventories SET status_ketersediaan = 'Disewa' WHERE id_inventaris = '$id_unit'");

    if ($q1 && $q2) {
        echo "<script>
            Swal.fire({
                icon: 'success',
                title: 'Barang Diserahkan',
                text: 'Status transaksi sekarang Berjalan. Waktu sewa dimulai!',
                confirmButtonColor: '#2563eb'
            }).then(() => {
                window.location.href = '?page=transaksi';
            });
        </script>";
    } else {
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: 'Terjadi kesalahan sistem saat memperbarui status.',
                confirmButtonColor: '#2563eb'
            });
        </script>";
    }
}
?>

<div class="row">
    <div class="col-12 mb-4">
        <div class="card shadow-sm border-0" style="border-left: 5px solid #0d6efd !important;">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 text-primary fw-bold"><i class="bi bi-box-seam"></i> 1. Siap Diambil / Dikirim</h5>
                <small class="text-muted">Klik serahkan jika barang sudah ditangan penyewa.</small>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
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
                                    ?>
                                    <tr>
                                        <td><div class="fw-bold text-dark"><?= $row['nama_penyewa'] ?></div></td>
                                        <td>
                                            <span class="text-dark"><?= $row['nama_jenis'] ?></span><br>
                                            <span class='badge bg-warning text-dark' style="font-family: monospace;">SN: <?= $row['nomor_seri'] ?></span>
                                        </td>
                                        <td class="text-muted"><?= date('d M', strtotime($row['tanggal_mulai'])) ?> - <?= date('d M', strtotime($row['tanggal_selesai'])) ?></td>
                                        <td>
                                            <button class='btn btn-primary btn-sm rounded-pill px-3' 
                                                    onclick="konfirmasiMulai('<?= $row['id_transaksi'] ?>', '<?= $row['inventaris_id'] ?>')">
                                                📦 Serahkan Barang
                                            </button>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo "<tr><td colspan='4' class='text-center py-4 text-muted'>Tidak ada antrian pengambilan.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card shadow-sm border-0" style="border-left: 5px solid #198754 !important;">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 text-success fw-bold"><i class="bi bi-clock-history"></i> 2. Sedang Disewa (Di Pelanggan)</h5>
                <small class="text-muted">Pantau durasi sewa yang sedang berlangsung.</small>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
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
                                    ?>
                                    <tr>
                                        <td><div class="fw-bold text-dark"><?= $row['nama_penyewa'] ?></div></td>
                                        <td>
                                            <span class="text-dark"><?= $row['nama_jenis'] ?></span><br>
                                            <span class='badge bg-secondary text-white' style="font-family: monospace;">SN: <?= $row['nomor_seri'] ?></span>
                                        </td>
                                        <td class="text-muted"><?= date('d M Y', strtotime($tgl_jadwal)) ?></td>
                                        <td><?= $status_waktu ?></td>
                                        <td>
                                            <a href='?page=pengembalian&id=<?= $row['id_transaksi'] ?>' 
                                               class='btn btn-success btn-sm rounded-pill px-3'>
                                                📋 Proses Kembali
                                            </a>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo "<tr><td colspan='5' class='text-center py-4 text-muted'>Tidak ada barang yang sedang disewa.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function konfirmasiMulai(trx_id, unit_id) {
    Swal.fire({
        title: 'Serahkan Barang?',
        text: "Pastikan unit sudah dicek dan siap digunakan oleh penyewa.",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#0d6efd',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Serahkan!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '?page=transaksi&mulai_id=' + trx_id + '&unit_id=' + unit_id;
        }
    })
}
</script>