<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container">

        <!-- Logo dan Brand -->
        <a class="navbar-brand fw-bold" href="{{ url('/') }}">
            <i class="fas fa-plane-departure text-primary me-2"></i>
            Zakariyya <span class="text-primary">Tour Travel</span>
        </a>

        <!-- Tombol Mobile -->
        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarZakariyya"
            aria-controls="navbarZakariyya"
            aria-expanded="false"
            aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu Navigasi -->
        <div class="collapse navbar-collapse" id="navbarZakariyya">

            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">

                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/') }}">
                        Beranda
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/paket-wisata') }}">
                        Paket Wisata
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/tentang-kami') }}">
                        Tentang Kami
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/kontak') }}">
                        Kontak
                    </a>
                </li>

                <li class="nav-item ms-lg-2">
                    <a href="{{ url('/booking') }}" class="btn btn-primary px-4">
                        <i class="fas fa-calendar-check me-1"></i>
                        Booking Sekarang
                    </a>
                </li>

            </ul>

        </div>
    </div>
</nav>