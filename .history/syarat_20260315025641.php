<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Syarat & Ketentuan - Rental PS</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<style>
    body {
            margin-top: 40px !important; 
        }
</style>
<body class="bg-light">

    <?php include 'navbar.php'; ?>

    <section class="bg-dark text-white py-5 mt- 5 text-center">
        <div class="container">
            <h1 class="fw-bold display-5">Syarat & Ketentuan</h1>
            <p class="lead text-white-50">Mohon baca dengan teliti sebelum melakukan penyewaan.</p>
        </div>
    </section>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                
                <div class="card border-0 shadow-sm rounded-4 mb-5">
                    <div class="card-body p-5">
                        <h4 class="fw-bold text-primary border-bottom pb-2 mb-4"><i class="bi bi-file-earmark-text"></i> Persyaratan Dokumen</h4>
                        <ul class="list-group list-group-flush mb-4 text-muted">
                            <li class="list-group-item bg-transparent"><i class="bi bi-check-circle-fill text-success me-2"></i> Penyewa wajib menyerahkan <b>2 identitas asli</b> yang masih berlaku (E-KTP + SIM / Kartu Keluarga / Kartu Mahasiswa).</li>
                            <li class="list-group-item bg-transparent"><i class="bi bi-check-circle-fill text-success me-2"></i> Identitas akan ditahan sebagai jaminan selama masa penyewaan berlangsung.</li>
                            <li class="list-group-item bg-transparent"><i class="bi bi-check-circle-fill text-success me-2"></i> Nama pemesan di website harus sama dengan nama di kartu identitas.</li>
                            <li class="list-group-item bg-transparent"><i class="bi bi-check-circle-fill text-success me-2"></i> Penyewa bersedia di foto saat serah terima unit barang.</li>
                        </ul>

                        <h4 class="fw-bold text-danger border-bottom pb-2 mb-4 mt-5"><i class="bi bi-exclamation-triangle"></i> Aturan Denda & Kerusakan</h4>
                        <ul class="list-group list-group-flush text-muted">
                            <li class="list-group-item bg-transparent"><i class="bi bi-x-circle-fill text-danger me-2"></i> Keterlambatan pengembalian unit akan dikenakan denda seharga sewa per-hari dari konsol tersebut.</li>
                            <li class="list-group-item bg-transparent"><i class="bi bi-x-circle-fill text-danger me-2"></i> Kerusakan segel pada mesin PS akan dikenakan denda Rp 500.000.</li>
                            <li class="list-group-item bg-transparent"><i class="bi bi-x-circle-fill text-danger me-2"></i> Stik rusak (Analog drift, tombol jebol, dll) akibat kelalaian penyewa wajib ganti rugi biaya perbaikan atau ganti stik baru sesuai harga pasar.</li>
                            <li class="list-group-item bg-transparent"><i class="bi bi-x-circle-fill text-danger me-2"></i> Segala bentuk tindakan pencurian atau penggelapan unit akan langsung kami proses ke pihak <b>Kepolisian</b>.</li>
                        </ul>
                    </div>
                </div>

                <h3 class="fw-bold text-center mb-4">Pertanyaan Umum (FAQ)</h3>
                <div class="accordion shadow-sm rounded-4 overflow-hidden" id="faqAccordion">
                    
                    <div class="accordion-item border-0 border-bottom">
                        <h2 class="accordion-header">
                            <button class="accordion-button fw-bold text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                Apakah konsol bisa diantar jemput ke rumah?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted">
                                Tentu bisa! Kami menyediakan layanan antar jemput dengan biaya tambahan sesuai jarak (ongkir dihitung berdasarkan tarif ojek online). Pastikan alamat yang Anda masukkan benar saat checkout.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item border-0 border-bottom">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                Apakah game sudah terinstall di dalam PS?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted">
                                Ya, semua konsol kami sudah terinstall game-game populer seperti EA FC 24, eFootball, GTA V, God of War, dan Tekken 8. Anda bisa mengecek detail game pada masing-masing halaman produk.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item border-0">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                Bagaimana jika saya ingin memperpanjang masa sewa?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted">
                                Perpanjangan sewa wajib dikonfirmasi ke admin WhatsApp maksimal <b>6 jam sebelum</b> waktu sewa berakhir. Jika stok masih tersedia (tidak di-booking orang lain), perpanjangan bisa dilakukan dengan transfer biaya tambahan.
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