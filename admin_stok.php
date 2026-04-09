<?php
// Logic Hapus Unit
if (isset($_GET['hapus'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['hapus']);
    $cek_status = mysqli_query($koneksi, "SELECT status_ketersediaan FROM inventories WHERE id_inventaris='$id'");
    $data_status = mysqli_fetch_assoc($cek_status);

    if ($data_status['status_ketersediaan'] == 'Disewa') {
        echo "<script>Swal.fire({icon: 'error', title: 'Gagal', text: 'Unit sedang disewa!'});</script>";
    } else {
        mysqli_query($koneksi, "DELETE FROM inventories WHERE id_inventaris='$id'");
        echo "<script>Swal.fire({icon: 'success', title: 'Dihapus', text: 'Unit berhasil dihapus!'}).then(() => { window.location.href = '?page=stok'; });</script>";
    }
}

// Logic Update Unit (Proses simpan dari modal)
if (isset($_POST['update_stok'])) {
    $id_edit = $_POST['id_inventaris'];
    $sn_edit = mysqli_real_escape_string($koneksi, $_POST['nomor_seri']);
    $kon_edit = $_POST['kondisi'];
    $stat_edit = $_POST['status_ketersediaan'];

    $sql_update = "UPDATE inventories SET nomor_seri='$sn_edit', kondisi='$kon_edit', status_ketersediaan='$stat_edit' WHERE id_inventaris='$id_edit'";
    
    if (mysqli_query($koneksi, $sql_update)) {
        echo "<script>
            Swal.fire({icon: 'success', title: 'Berhasil', text: 'Data unit diperbarui!'})
            .then(() => { window.location.href = '?page=stok'; });
        </script>";
    }
}
?>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 text-dark fw-bold"><i class="bi bi-box-seam text-primary me-2"></i> Manajemen Stok Unit</h5>
        <a href="?page=tambah_stok" class="btn btn-primary rounded-pill px-4 fw-bold"><i class="bi bi-plus-lg"></i> Tambah Unit</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3 text-uppercase small fw-bold text-muted">No</th>
                        <th class="py-3 text-uppercase small fw-bold text-muted">Produk</th>
                        <th class="py-3 text-uppercase small fw-bold text-muted">Serial Number</th>
                        <th class="py-3 text-uppercase small fw-bold text-muted">Kondisi</th>
                        <th class="py-3 text-uppercase small fw-bold text-muted text-center">Status</th>
                        <th class="pe-4 py-3 text-uppercase small fw-bold text-muted text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT inventories.*, products.nama_jenis 
                              FROM inventories 
                              JOIN products ON inventories.jenis_id = products.id_barang 
                              ORDER BY products.nama_jenis ASC";
                    $result = mysqli_query($koneksi, $query);
                    $no = 1;
                    while($row = mysqli_fetch_assoc($result)) {
                        $badge = ($row['status_ketersediaan'] == 'Tersedia') ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger';
                        ?>
                        <tr>
                            <td class="ps-4 text-muted small"><?= $no++ ?></td>
                            <td class="fw-bold text-dark"><?= $row['nama_jenis'] ?></td>
                            <td><code class="text-primary fw-bold"><?= $row['nomor_seri'] ?></code></td>
                            <td><?= $row['kondisi'] ?></td>
                            <td class="text-center"><span class="badge rounded-pill <?= $badge ?> border px-3"><?= $row['status_ketersediaan'] ?></span></td>
                            <td class="pe-4 text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <button type="button" 
                                            class="btn btn-sm btn-outline-warning rounded-circle border-0"
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modalEdit"
                                            data-id="<?= $row['id_inventaris'] ?>"
                                            data-sn="<?= $row['nomor_seri'] ?>"
                                            data-kondisi="<?= $row['kondisi'] ?>"
                                            data-status="<?= $row['status_ketersediaan'] ?>"
                                            data-nama="<?= $row['nama_jenis'] ?>">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    
                                    <button onclick="confirmDelete('<?= $row['id_inventaris'] ?>', '<?= $row['nomor_seri'] ?>')" class="btn btn-sm btn-outline-danger rounded-circle border-0">
                                        <i class="bi bi-trash3-fill"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="fw-bold text-dark mt-2" id="modalTitle">Edit Unit</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST">
                <div class="modal-body p-4">
                    <input type="hidden" name="id_inventaris" id="edit_id">
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">MODEL PRODUK</label>
                        <input type="text" id="edit_nama" class="form-control bg-light" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted text-uppercase">Serial Number</label>
                        <input type="text" name="nomor_seri" id="edit_sn" class="form-control" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold text-muted">KONDISI</label>
                            <select name="kondisi" id="edit_kondisi" class="form-select">
                                <option value="Sangat Baik">Sangat Baik</option>
                                <option value="Baik">Baik</option>
                                <option value="Lecet">Lecet</option>
                                <option value="Rusak">Rusak</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold text-muted">STATUS</label>
                            <select name="status_ketersediaan" id="edit_status" class="form-select">
                                <option value="Tersedia">Tersedia</option>
                                <option value="Disewa">Disewa</option>
                                <option value="Maintenance">Maintenance</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0 p-4">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="update_stok" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Logic Hapus
function confirmDelete(id, sn) {
    Swal.fire({
        title: 'Hapus Unit?',
        text: "Unit " + sn + " akan dihapus permanen.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        confirmButtonText: 'Ya, Hapus!'
    }).then((result) => { if (result.isConfirmed) { window.location.href = '?page=stok&hapus=' + id; } });
}

// Logic Mengisi Data ke Modal Edit secara otomatis
const modalEdit = document.getElementById('modalEdit')
modalEdit.addEventListener('show.bs.modal', event => {
    const button = event.relatedTarget
    
    // Ambil data dari atribut data-*
    const id = button.getAttribute('data-id')
    const sn = button.getAttribute('data-sn')
    const kondisi = button.getAttribute('data-kondisi')
    const status = button.getAttribute('data-status')
    const nama = button.getAttribute('data-nama')

    // Isi input di dalam modal
    document.getElementById('edit_id').value = id
    document.getElementById('edit_sn').value = sn
    document.getElementById('edit_kondisi').value = kondisi
    document.getElementById('edit_status').value = status
    document.getElementById('edit_nama').value = nama
    document.getElementById('modalTitle').innerText = "Edit " + nama
})
</script>

<style>
    /* Sinkronisasi Dark Mode untuk Modal */
    [data-bs-theme="dark"] .modal-content { background-color: #1a1a1a; color: #fff; border: 1px solid #333; }
    [data-bs-theme="dark"] .modal-header .btn-close { filter: invert(1) grayscale(100%) brightness(200%); }
    [data-bs-theme="dark"] .modal-body input, [data-bs-theme="dark"] .modal-body select { background-color: #121212; border-color: #333; color: #fff; }
    [data-bs-theme="dark"] .modal-body .bg-light { background-color: #222 !important; color: #888 !important; }
</style>