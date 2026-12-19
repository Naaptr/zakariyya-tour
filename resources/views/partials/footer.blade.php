<footer class="bg-dark text-white pt-5 pb-3">
    <div class="container">
        <div class="row g-4">

            <!-- Brand -->
            <div class="col-lg-4 col-md-6">
                <h4 class="fw-bold mb-3">
                    <i class="fas fa-plane-departure text-primary me-2"></i>
                    Zakariyya Tour Travel
                </h4>

                <p class="text-white-50">
                    Temukan pengalaman perjalanan wisata yang menyenangkan
                    bersama Zakariyya Tour Travel.
                    Nikmati perjalanan yang nyaman dan berkesan.
                </p>

                <div class="d-flex gap-3 mt-3">
                    <a href="#" class="text-white fs-5"><i class="fab fa-facebook"></i></a>
                    <a href="#" class="text-white fs-5"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="text-white fs-5"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>

            <!-- Navigasi -->
            <div class="col-lg-2 col-md-6">
                <h5 class="fw-semibold mb-3">Navigasi</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="{{ url('/') }}" class="text-white-50 text-decoration-none">Beranda</a></li>
                    <li class="mb-2"><a href="{{ url('/paket-wisata') }}" class="text-white-50 text-decoration-none">Paket Wisata</a></li>
                    <li class="mb-2"><a href="{{ url('/tentang-kami') }}" class="text-white-50 text-decoration-none">Tentang Kami</a></li>
                    <li class="mb-2"><a href="{{ url('/kontak') }}" class="text-white-50 text-decoration-none">Kontak</a></li>
                </ul>
            </div>

            <!-- Layanan -->
            <div class="col-lg-3 col-md-6">
                <h5 class="fw-semibold mb-3">Layanan Kami</h5>
                <ul class="list-unstyled text-white-50">
                    <li class="mb-2">Paket Wisata</li>
                    <li class="mb-2">Reservasi Wisata</li>
                    <li class="mb-2">Perjalanan Rombongan</li>
                    <li class="mb-2">Informasi Perjalanan</li>
                </ul>
            </div>

            <!-- Kontak -->
            <div class="col-lg-3 col-md-6">
                <h5 class="fw-semibold mb-3">Hubungi Kami</h5>

                <p class="text-white-50 mb-2">
                    <i class="fas fa-map-marker-alt me-2"></i>
                    Informasi alamat travel
                </p>

                <p class="text-white-50 mb-2">
                    <i class="fas fa-phone me-2"></i>
                    Nomor telepon
                </p>

                <p class="text-white-50 mb-2">
                    <i class="fas fa-envelope me-2"></i>
                    Email travel
                </p>
            </div>

        </div>

        <hr class="border-secondary mt-4">

        <!-- Copyright -->
        <div class="text-center text-white-50">
            <small>
                &copy; {{ date('Y') }} Zakariyya Tour Travel.
                All Rights Reserved.
            </small>
        </div>
    </div>
</footer>