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
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --bg-body: #f1f5f9;
            --accent: #2563eb;
        }

        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--bg-body); transition: all 0.3s ease; }
        
        /* Memberikan jarak atas yang pas agar tidak tertabrak navbar */
        .content-spacer { padding-top: 120px; padding-bottom: 80px; }

        /* HEADER STYLING */
        .section-header { margin-bottom: 40px; }
        .page-title { font-weight: 800; font-size: 2.5rem; letter-spacing: -1.5px; }

        /* TRANSACTION CARD OPTIMIZATION */
        .trx-card { 
            background: #ffffff; 
            border-radius: 28px; 
            border: 1px solid rgba(0,0,0,0.04); 
            padding: 32px; /* Margin dalam lebih lega */
            margin-bottom: 24px; /* Jarak antar kartu */
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .trx-card:hover { transform: scale(1.01); box-shadow: 0 20px 30px -10px rgba(0,0,0,0.05); }

        /* TABLE-LIKE LAYOUT ALIGNMENT */
        .info-group { display: flex; flex-direction: column; gap: 4px; }
        .info-label { font-size: 0.75rem; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em; }
        .info-value { font-size: 1rem; font-weight: 600; color: #1e293b; }

        /* IMAGE CONTAINER */
        .prod-img-container {
            width: 100px; height: 100px;
            border-radius: 20px;
            overflow: hidden;
            background: #f8fafc;
            border: 1px solid #f1f5f9;
        }
        .prod-img-container img { width: 100%; height: 100%; object-fit: cover; }

        /* STATUS BADGES */
        .status-badge {
            padding: 6px 14px;
            border-radius: 12px;
            font-size: 0.7rem;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .st-wait { background: #fffbeb; color: #b45309; }
        .st-active { background: #f0fdf4; color: #15803d; }
        .st-cancel { background: #fef2f2; color: #b91c1c; }

        /* ========================================================
           ULTRA DARK MODE - OPTIMASI MARGIN & KONTRAS
           ======================================================== */
        [data-bs-theme="dark"] body { background-color: #020617; }
        [data-bs-theme="dark"] .trx-card { 
            background-color: #0f172a; 
            border-color: #1e293b; 
        }
        [data-bs-theme="dark"] .info-value { color: #f1f5f9; }
        [data-bs-theme="dark"] .info-label { color: #64748b; } /* Tanggal tetap abu-abu tajam */
        [data-bs-theme="dark"] .prod-img-container { background: #1e293b; border-color: #334155; }
        [data-bs-theme="dark"] .st-wait { background: rgba(180, 83, 9, 0.15); color: #fbbf24; }
        [data-bs-theme="dark"] .st-active { background: rgba(21, 128, 61, 0.15); color: #4ade80; }
        [data-bs-theme="dark"] .page-title { color: #ffffff; }

        /* Responsive Fix for Mobile */
        @media (max-width: 768px) {
            .trx-card { padding: 20px; }
            .prod-img-container { width: 70px; height: 70px; }
            .page-title { font-size: 1.8rem; }
        }
    </style>
</head>
<body>

    <?php include 'navbar.php'; ?>

    <div class="container content-spacer">
        <!-- HEADER AREA -->
        <div class="section-header d-flex justify-content-between align-items-end">
            <div>
                <h1 class="page-title mb-1">Riwayat <span class="text-primary">Sewa</span></h1>
                <p class="text-secondary fw-medium mb-0">Kelola pesanan dan bukti pembayaran Anda.</p>
            </div>
            <a href="katalog.php" class="btn btn-outline-primary rounded-pill px-4 fw-bold d-none d-md-block">
                Tambah Pesanan
            </a>
        </div>

        <!-- LIST TRANSAKSI (Tabel Modern) -->
        <?php
        $q = "SELECT rentals.*, products.nama_jenis, products.gambar_produk 
              FROM rentals 
              JOIN inventories ON rentals.inventaris_id = inventories.id_inventaris
              JOIN products ON inventories.jenis_id = products.id_barang
              WHERE rentals.penyewa_id = '$id_user' ORDER BY rentals.id_transaksi DESC";
        $res = mysqli_query($koneksi, $q);

        if (mysqli_num_rows($res) > 0):
            while($row = mysqli_fetch_assoc($res)):
                // Status Logic
                $status = $row['status_transaksi'];
                $st_class = "st-wait"; $st_icon = "bi-clock-history";
                if($status == 'berjalan' || $status == 'selesai') { $st_class = "st-active"; $st_icon = "bi-check-circle"; }
                if($status == 'batal') { $st_class = "st-cancel"; $st_icon = "bi-x-circle"; }
        ?>
        <div class="trx-card shadow-sm">
            <div class="row align-items-center g-4">
                <!-- Thumbnail -->
                <div class="col-auto">
                    <div class="prod-img-container shadow-sm">
                        <img src="uploads/produk/<?= $row['gambar_produk'] ?>" alt="Console">
                    </div>
                </div>

                <!-- Detail Produk -->
                <div class="col-md-3">
                    <div class="status-badge <?= $st_class ?> mb-2">
                        <i class="bi <?= $st_icon ?>"></i> <?= str_replace('_', ' ', strtoupper($status)) ?>
                    </div>
                    <div class="info-group">
                        <span class="info-value fs-5"><?= $row['nama_jenis'] ?></span>
                        <span class="info-label text-primary">#TRX-<?= $row['id_transaksi'] ?></span>
                    </div>
                </div>

                <!-- Info Tanggal -->
                <div class="col-6 col-md-2">
                    <div class="info-group">
                        <span class="info-label">Periode</span>
                        <span class="info-value small"><?= date('d M', strtotime($row['tanggal_mulai'])) ?> - <?= date('d M Y', strtotime($row['tanggal_selesai'])) ?></span>
                    </div>
                </div>

                <!-- Info Harga -->
                <div class="col-6 col-md-2">
                    <div class="info-group">
                        <span class="info-label">Total Tagihan</span>
                        <span class="info-value text-dark fw-bold">Rp <?= number_format($row['total_harga']) ?></span>
                    </div>
                </div>

                <!-- Action Button -->
                <div class="col-md-2 ms-auto">
                    <?php if($status == 'menunggu_pembayaran'): ?>
                        <div class="d-grid gap-2">
                            <a href="bayar.php?id=<?= $row['id_transaksi'] ?>" class="btn btn-primary rounded-pill btn-sm fw-bold py-2 shadow-sm">Bayar Sekarang</a>
                            <button onclick="confirmBatal('<?= $row['id_transaksi'] ?>')" class="btn btn-link text-danger text-decoration-none small fw-bold">Batalkan</button>
                        </div>
                    <?php else: ?>
                        <a href="detail.php?id=<?= $row['inventaris_id'] ?>" class="btn btn-light rounded-pill w-100 btn-sm fw-bold border">Detail Unit</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endwhile; else: ?>
            <!-- Empty State -->
            <div class="trx-card text-center py-5">
                <i class="bi bi-inboxes text-muted opacity-25" style="font-size: 4rem;"></i>
                <h4 class="mt-3 fw-bold">Belum Ada Riwayat</h4>
                <p class="text-secondary">Anda belum melakukan penyewaan apapun.</p>
                <a href="katalog.php" class="btn btn-primary rounded-pill px-4 mt-2 fw-bold">Sewa Sekarang</a>
            </div>
        <?php endif; ?>
    </div>

    <?php include 'footer.php'; ?>

    <script>
        function confirmBatal(id) {
            Swal.fire({
                title: 'Batalkan Pesanan?',
                text: "Tindakan ini permanen, unit akan dilepas kembali ke stok.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#2563eb',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Batalkan',
                cancelButtonText: 'Kembali',
                customClass: { popup: 'rounded-4' }
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'riwayat.php?batal_id=' + id;
                }
            })
        }
    </script>
</body>
</html>