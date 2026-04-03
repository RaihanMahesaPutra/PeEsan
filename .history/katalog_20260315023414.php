<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Konsol - Rental PS</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-light">

    <?php include 'navbar.php'; ?>

    <section class="bg-primary text-white py-5" style="background: linear-gradient(135deg, #2563eb, #1e3a8a);">
        <div class="container text-center">
            <h1 class="fw-bold display-5">Katalog Konsol & Game</h1>
            <p class="lead text-white-50">Pilih konsol favoritmu dan nikmati pengalaman bermain tanpa batas.</p>
        </div>
    </section>

    <div class="container py-5">
        <div class="card shadow-sm border-0 mb-5 p-4 rounded-4">
            <form method="GET" action="katalog.php" class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label fw-bold text-muted">Cari Konsol</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                        <input type="text" name="cari" class="form-control" placeholder="Cth: PS5, PS4 Pro..." value="<?= isset($_GET['cari']) ? $_GET['cari'] : '' ?>">
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold text-muted">Platform</label>
                    <select name="platform" class="form-select">
                        <option value="">Semua Platform</option>
                        <?php
                        $sql_p = mysqli_query($koneksi, "SELECT * FROM platforms");
                        while($p = mysqli_fetch_array($sql_p)){
                            $selected = (isset($_GET['platform']) && $_GET['platform'] == $p['id_platform']) ? 'selected' : '';
                            echo "<option value='{$p['id_platform']}' $selected>{$p['nama_platform']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100 fw-bold"><i class="bi bi-funnel"></i> Terapkan Filter</button>
                </div>
            </form>
        </div>

        <div class="row g-4">
            <?php
            // Logika Filter Query
            $kondisi_query = "WHERE products.status = 'Aktif'";
            
            if (isset($_GET['cari']) && $_GET['cari'] != '') {
                $cari = $_GET['cari'];
                $kondisi_query .= " AND products.nama_jenis LIKE '%$cari%'";
            }
            if (isset($_GET['platform']) && $_GET['platform'] != '') {
                $platform = $_GET['platform'];
                $kondisi_query .= " AND products.platform_id = '$platform'";
            }

            $query = "SELECT products.*, platforms.nama_platform 
                      FROM products 
                      JOIN platforms ON products.platform_id = platforms.id_platform 
                      $kondisi_query
                      ORDER BY products.id_barang DESC";
            
            $result = mysqli_query($koneksi, $query);

            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
            ?>
                    <div class="col-lg-3 col-md-6">
                        <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden product-card">
                            <div class="bg-secondary bg-opacity-10 d-flex justify-content-center align-items-center p-4" style="height: 200px;">
                                <i class="bi bi-controller display-1 text-primary opacity-50"></i>
                            </div>
                            <div class="card-body p-4">
                                <span class="badge bg-light text-primary border mb-2"><?= $row['nama_platform'] ?></span>
                                <h5 class="fw-bold mb-1"><?= $row['nama_jenis'] ?></h5>
                                <p class="text-muted small mb-3 text-truncate"><?= $row['deskripsi'] ?></p>
                                
                                <div class="d-flex justify-content-between align-items-end mt-4">
                                    <div>
                                        <small class="text-muted d-block">Harga Sewa</small>
                                        <span class="fs-5 fw-bold text-success">Rp <?= number_format($row['harga_sewa_per_hari']) ?></span><small>/hari</small>
                                    </div>
                                    <a href="detail.php?id=<?= $row['id_barang'] ?>" class="btn btn-primary btn-sm rounded-pill px-3">Detail</a>
                                </div>
                            </div>
                        </div>
                    </div>
            <?php
                }
            } else {
                echo "<div class='col-12 text-center py-5'>
                        <i class="bi bi-search display-1 text-muted mb-3"></i>
                        <h4 class='text-muted'>Konsol tidak ditemukan</h4>
                        <p>Coba gunakan kata kunci lain atau hapus filter.</p>
                        <a href='katalog.php' class='btn btn-outline-primary mt-2'>Tampilkan Semua</a>
                      </div>";
            }
            ?>
        </div>
    </div>

    <?php include 'footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>