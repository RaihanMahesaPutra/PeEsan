<footer class="text-white pt-5 pb-3 mt-5" style="background-color: #000000; border-top: 2px solid #0dcaf0;">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <h5 class="fw-bold mb-3" style="color: #0dcaf0;">
                    <i class="bi bi-controller"></i> RENTAL<span class="text-white">PS</span>
                </h5>
                <p class="text-white-50 small pe-lg-3">
                    Solusi hiburan gaming terbaik. Kami menyewakan konsol PlayStation 4 & PlayStation 5 dengan harga terjangkau, unit terawat, dan siap diantar ke tempat Anda.
                </p>
            </div>

            <div class="col-lg-2 col-md-6">
                <h6 class="fw-bold mb-3 text-uppercase" style="letter-spacing: 1px;">Navigasi</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="index.php" class="text-white-50 text-decoration-none footer-link">Beranda</a></li>
                    <li class="mb-2"><a href="index.php#katalog" class="text-white-50 text-decoration-none footer-link">Katalog Konsol</a></li>
                    <li class="mb-2"><a href="index.php#cara-sewa" class="text-white-50 text-decoration-none footer-link">Cara Sewa</a></li>
                    <li class="mb-2"><a href="syarat.php" class="text-white-50 text-decoration-none footer-link">Syarat & Ketentuan</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6">
                <h6 class="fw-bold mb-3 text-uppercase" style="letter-spacing: 1px;">Hubungi Kami</h6>
                <ul class="list-unstyled text-white-50 small">
                    <li class="mb-2"><i class="bi bi-geo-alt text-danger me-2"></i> Jl. Merdeka No. 99, Surakarta</li>
                    <li class="mb-2"><i class="bi bi-whatsapp text-success me-2"></i> 0812-3456-7890</li>
                    <li class="mb-2"><i class="bi bi-envelope text-primary me-2"></i> admin@rentalps.com</li>
                    <li class="mb-2 mt-3 text-warning"><i class="bi bi-clock-history me-2"></i> Buka: 08.00 - 22.00 WIB</li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6">
                <h6 class="fw-bold mb-3 text-uppercase" style="letter-spacing: 1px;">Sosial Media</h6>
                <p class="text-white-50 small">Ikuti kami untuk info promo terbaru!</p>
                <div class="d-flex gap-3 mt-3">
                    <a href="#" class="btn btn-outline-info btn-sm rounded-circle d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="btn btn-outline-info btn-sm rounded-circle d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="btn btn-outline-info btn-sm rounded-circle d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;"><i class="bi bi-tiktok"></i></a>
                </div>
            </div>
        </div>

        <hr class="border-secondary my-4" style="opacity: 0.3;">

        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start text-white-50 small">
                &copy; <?= date('Y') ?> RentalPS. All Rights Reserved.
            </div>
            <div class="col-md-6 text-center text-md-end text-white-50 small mt-2 mt-md-0">
                Developed with <i class="bi bi-code-slash text-info mx-1"></i> by <b>Mahesa</b>
            </div>
        </div>
    </div>
</footer>

<style>
    /* Animasi Hover untuk Link Footer */
    .footer-link { transition: all 0.3s ease; }
    .footer-link:hover { 
        color: #0dcaf0 !important; 
        padding-left: 8px; 
    }
    /* Tombol Sosmed Hover */
    footer .btn-outline-info { border-color: rgba(13, 202, 240, 0.5); color: #0dcaf0; }
    footer .btn-outline-info:hover { 
        background-color: #0dcaf0; 
        color: #000; 
        box-shadow: 0 0 10px rgba(13, 202, 240, 0.8);
        transform: translateY(-3px);
    }
</style>