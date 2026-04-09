<?php
include 'koneksi.php';

// Cek Login
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id_users'];

// --- LOGIKA PEMBATALAN ---
if (isset($_GET['batal_id'])) {
    $id_transaksi = mysqli_real_escape_string($koneksi, $_GET['batal_id']);
    $cek_query = "SELECT * FROM rentals WHERE id_transaksi = '$id_transaksi' AND penyewa_id = '$id_user'";
    $data_transaksi = mysqli_fetch_assoc(mysqli_query($koneksi, $cek_query));

    if ($data_transaksi && $data_transaksi['status_transaksi'] == 'menunggu_pembayaran') {
        $id_unit = $data_transaksi['inventaris_id'];
        mysqli_query($koneksi, "UPDATE rentals SET status_transaksi = 'batal' WHERE id_transaksi = '$id_transaksi'");
        mysqli_query($koneksi, "UPDATE inventories SET status_ketersediaan = 'Tersedia' WHERE id_inventaris = '$id_unit'");

        echo "<script>
            Swal.fire({
                icon: 'success',
                title: 'Pesanan Dibatalkan',
                text: 'Unit telah dikembalikan ke stok.',
                confirmButtonColor: '#000'
            }).then(() => { window.location.href = 'riwayat.php'; });
        </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - Srome Console</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #fafafa; transition: 0.3s; }
        
        /* Penting: Content Spacer agar tidak tertutup navbar */
        .content-spacer { 
            padding-top: 140px; 
            padding-bottom: 80px; 
            position: relative; 
            z-index: 1; /* Di bawah navbar */
        }

        .trx-card { 
            background: #fff; 
            border-radius: 20px; 
            border: 1px solid #eee; 
            padding: 25px; 
            margin-bottom: 20px; 
            transition: 0.3s; 
        }
        .trx-card:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(0,0,0,0.05); }

        .status-badge { 
            padding: 6px 15px; 
            border-radius: 50px; 
            font-size: 0.75rem; 
            font-weight: 700; 
            text-transform: uppercase; 
        }
        
        /* Status Colors */
        .bg-pending { background: #fff3cd; color: #856404; }
        .bg-berjalan { background: #cce5ff; color: #004085; }
        .bg-selesai { background: #d4edda; color: #155724; }
        .bg-batal { background: #f8d7da; color: #721c24; }

        .prod-img { width: 80px; height: 80px; object-fit: cover; border-radius: 12px; }
        
        /* Dark Mode Support */
        [data-bs-theme="dark"] .trx-card { background: #1a1a1a; border-color: #333; }
        [data-bs-theme="dark"] body { background-color: #000; }
    </style>
</head>
<body>

    <?php include 'navbar.php'; ?>

    <div class="container content-spacer">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="fw-bold mb-0">Riwayat Sewa.</h2>
                <p class="text-muted mb-0">Pantau status penyewaan konsol Anda.</p>
            </div>
        </div>

        <?php
        // Query Join untuk mendapatkan Nama Barang dan Gambar
        $q = "SELECT rentals.*, products.nama_jenis, products.gambar_produk, products.id_barang 
              FROM rentals 
              JOIN inventories ON rentals.inventaris_id = inventories.id_inventaris
              JOIN products ON inventories.jenis_id = products.id_barang
              WHERE rentals.penyewa_id = '$id_user' 
              ORDER BY rentals.id_transaksi DESC";
              
        $res = mysqli_query($koneksi, $q);

        if (mysqli_num_rows($res) > 0):
            while($row = mysqli_fetch_assoc($res)):
                $status = $row['status_transaksi'];
                $class_status = "bg-" . explode('_', $status)[0]; // Mengambil kata pertama status
        ?>
        <div class="trx-card">
            <div class="row align-items-center g-3">
                <div class="col-auto">
                    <img src="uploads/produk/<?= $row['gambar_produk'] ?>" class="prod-img shadow-sm">
                </div>
                <div class="col-md-3">
                    <div class="small text-muted mb-1">#TRX-<?= $row['id_transaksi'] ?></div>
                    <h6 class="fw-bold mb-0"><?= $row['nama_jenis'] ?></h6>
                </div>
                <div class="col-6 col-md-2">
                    <div class="small text-muted mb-1">Total Bayar</div>
                    <div class="fw-bold">Rp <?= number_format($row['total_harga']) ?></div>
                </div>
                <div class="col-6 col-md-2 text-md-center">
                    <div class="small text-muted mb-1">Status</div>
                    <span class="status-badge <?= $class_status ?>">
                        <?= str_replace('_', ' ', $status) ?>
                    </span>
                </div>
                <div class="col-md-3 text-md-end">
                    <?php if($status == 'menunggu_pembayaran'): ?>
                        <a href="bayar.php?id=<?= $row['id_transaksi'] ?>" class="btn btn-dark btn-sm rounded-pill px-4">Bayar</a>
                        <button onclick="confirmBatal('<?= $row['id_transaksi'] ?>')" class="btn btn-outline-danger btn-sm rounded-pill border-0"><i class="bi bi-trash"></i></button>
                    <?php else: ?>
                        <a href="detail.php?id=<?= $row['id_barang'] ?>" class="btn btn-light btn-sm rounded-pill px-4 border">Detail Produk</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endwhile; else: ?>
            <div class="trx-card text-center py-5">
                <i class="bi bi-inboxes text-muted opacity-25" style="font-size: 4rem;"></i>
                <h4 class="mt-3 fw-bold">Belum Ada Riwayat</h4>
                <p class="text-secondary">Anda belum melakukan penyewaan apapun.</p>
                <a href="katalog.php" class="btn btn-primary rounded-pill px-4 mt-2 fw-bold shadow-sm">Sewa Sekarang</a>
            </div>
        <?php endif; ?>
    </div>

    <?php include 'footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function confirmBatal(id) {
            Swal.fire({
                title: 'Batalkan Pesanan?',
                text: "Unit akan dilepas kembali ke stok ketersediaan.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#000',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Batalkan',
                cancelButtonText: 'Kembali'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'riwayat.php?batal_id=' + id;
                }
            })
        }
    </script>
</body>
</html>