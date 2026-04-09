<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Syarat & Ketentuan - Srome Console</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #fafafa; }
        .hero-terms { background-color: #000; padding: 160px 0 100px; text-align: center; color: white; border-bottom: 2px solid #222; }
        
        .accordion-button { font-weight: 600; padding: 20px; font-size: 1.05rem; }
        .accordion-button:focus { box-shadow: none; }
        .accordion-item { border-radius: 16px !important; overflow: hidden; margin-bottom: 15px; border: 1px solid #eaeaea; box-shadow: 0 5px 15px rgba(0,0,0,0.02); }
        .accordion-body { padding: 20px; line-height: 1.8; font-size: 0.95rem; }
        
        /* Dark Mode Specific Overrides */
        [data-bs-theme="dark"] .hero-terms { background-color: #0a0a0a; border-bottom: 1px solid #222; }
        [data-bs-theme="dark"] .accordion-item { border-color: #2a2a2a; background-color: #1a1a1a; }
        [data-bs-theme="dark"] .accordion-button { background-color: #1a1a1a; color: #fff; }
        [data-bs-theme="dark"] .accordion-button:not(.collapsed) { background-color: #222; color: #fff; }
        [data-bs-theme="dark"] .accordion-body { color: #ccc; }
        
        /* Dark Mode Overrides untuk Syarat */
        [data-bs-theme="dark"] body { background-color: #0b0b0b; }
        [data-bs-theme="dark"] .hero-terms { background-color: #050505; }
        [data-bs-theme="dark"] .text-dark { color: #fff !important; }

        [data-bs-theme="dark"] .accordion-item { 
            background-color: #161616; 
            border-color: #2a2a2a; 
        }

        [data-bs-theme="dark"] .accordion-button { 
            background-color: #161616; 
            color: #fff !important; 
        }

        [data-bs-theme="dark"] .accordion-button:not(.collapsed) {
            background-color: #1f1f1f;
        }

        [data-bs-theme="dark"] .accordion-body { color: #aaa !important; }
    </style>
</head>
<body>

    <?php include 'navbar.php'; ?>

    <section class="hero-terms">
        <div class="container">
            <h1 class="fw-bold display-4 mb-3">Terms & Conditions.</h1>
            <p class="lead text-white-50 mx-auto" style="max-width: 600px;">Harap baca dan pahami panduan berikut demi kenyamanan dan keamanan transaksi penyewaan bersama Srome Console.</p>
        </div>
    </section>

    <div class="container py-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                
                <h4 class="fw-bold mb-4 mt-4 text-dark"><i class="bi bi-shield-check text-success me-2"></i> Aturan Identitas & Jaminan</h4>
                <div class="accordion" id="faqAccordion1">
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#aturan1">
                                Identitas Apa yang Harus Diserahkan?
                            </button>
                        </h2>
                        <div id="aturan1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion1">
                            <div class="accordion-body text-muted">
                                Penyewa wajib menjaminkan <b>2 (dua) Identitas Fisik Asli</b> yang masih berlaku. Pilihan identitas yang diterima adalah: KTP (Wajib), SIM, Kartu Mahasiswa (KTM), Paspor, atau Kartu Keluarga (KK) asli. Nama penyewa yang melakukan order di website harus sama dengan nama yang tertera di KTP.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#aturan2">
                                Apakah Aman Menitipkan KTP di Sini?
                            </button>
                        </h2>
                        <div id="aturan2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion1">
                            <div class="accordion-body text-muted">
                                Sangat aman. Identitas Anda akan kami simpan di dalam brankas khusus bersegel selama masa penyewaan. Kami tidak akan pernah menyalahgunakan data identitas Anda untuk pinjaman online atau kepentingan pihak ketiga.
                            </div>
                        </div>
                    </div>
                </div>

                <h4 class="fw-bold mb-4 mt-5 text-dark"><i class="bi bi-exclamation-triangle text-warning me-2"></i> Denda & Kerusakan</h4>
                <div class="accordion" id="faqAccordion2">
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#denda1">
                                Bagaimana Jika Terlambat Mengembalikan Unit?
                            </button>
                        </h2>
                        <div id="denda1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion2">
                            <div class="accordion-body text-muted">
                                Kami memberikan toleransi waktu keterlambatan hingga <b>1 Jam</b>. Jika lewat dari batas tersebut tanpa konfirmasi, penyewa akan dikenakan denda sebesar <b>1 Hari Harga Sewa Full</b> dari konsol yang disewa.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#denda2">
                                Apa Sanksi Jika Stik atau Konsol Rusak?
                            </button>
                        </h2>
                        <div id="denda2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion2">
                            <div class="accordion-body text-muted">
                                Semua unit telah kami cek sebelum diserahkan. Segala bentuk kerusakan fisik seperti stik pecah, tombol tidak berfungsi (drift), segel konsol rusak, atau kabel putus selama masa sewa menjadi <b>tanggung jawab penuh penyewa</b>. Penyewa wajib mengganti biaya perbaikan servis resmi atau mengganti unit jika terjadi kerusakan fatal.
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>