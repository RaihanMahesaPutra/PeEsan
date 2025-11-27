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

<?php
// Hapus Stok
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM inventories WHERE id_inventaris='$id'");
    echo "<script>alert('Unit berhasil dihapus'); window.location='?page=stok';</script>";
}
?>

<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0 text-primary"><i class="bi bi-box"></i> Manajemen Stok (Unit Fisik)</h5>
        <a href="?page=tambah_stok" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Unit Baru</a>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th width="5%">No</th>
                    <th>Jenis Barang</th>
                    <th>Nomor Seri (SN)</th>
                    <th>Kondisi Fisik</th>
                    <th>Status</th>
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
                        $bg_status = ($row['status_ketersediaan'] == 'Tersedia') ? 'bg-success' : 'bg-danger';
                        
                        echo "<tr>";
                        echo "<td>".$no++."</td>";
                        echo "<td>".$row['nama_jenis']."</td>";
                        echo "<td><span class='fw-bold font-monospace'>".$row['nomor_seri']."</span></td>";
                        echo "<td>".$row['kondisi']."</td>";
                        echo "<td><span class='badge $bg_status'>".$row['status_ketersediaan']."</span></td>";
                        echo "<td>
                                <a href='?page=stok&hapus=".$row['id_inventaris']."' 
                                   class='btn btn-outline-danger btn-sm' 
                                   onclick='return confirm(\"Hapus unit ini selamanya?\")'>
                                   <i class='bi bi-trash'></i>
                                </a>
                              </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' class='text-center text-muted'>Belum ada stok unit.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>