@extends('layouts.front')

@section('title', 'Beranda - Zakariyya Tour Travel')

@section('content')

<section class="hero-section">
    <div class="container">
        <div class="hero-content">

            <div class="hero-badge">
                <i class="fas fa-plane-departure me-2"></i>
                Temukan Pengalaman Wisata Terbaik
            </div>

            <h1>
                Jelajahi Keindahan
                <span>Destinasi Wisata</span>
                Bersama Kami
            </h1>

            <p>
                Nikmati perjalanan wisata yang menyenangkan dan berkesan
                bersama Zakariyya Tour Travel. Temukan berbagai pilihan
                paket wisata menarik untuk perjalanan Anda.
            </p>

            <div class="hero-buttons">
                <a href="{{ url('/paket-wisata') }}" class="btn-hero-primary">
                    Lihat Paket Wisata
                    <i class="fas fa-arrow-right ms-2"></i>
                </a>

                <a href="{{ url('/booking') }}" class="btn-hero-outline">
                    <i class="fas fa-calendar-check me-2"></i>
                    Booking Sekarang
                </a>
            </div>

        </div>
    </div>
</section>


<!-- Featured Packages -->
<section class="featured-section">
    <div class="container">

        <div class="section-heading text-center">
            <span class="section-label">Pilihan Perjalanan</span>
            <h2>Paket Wisata <span>Unggulan</span></h2>
            <p>
                Temukan berbagai pilihan paket wisata menarik
                untuk perjalanan yang berkesan.
            </p>
        </div>

        @if($paketWisata->count() > 0)

        <div class="row g-4">

            @foreach($paketWisata as $paket)

            <div class="col-lg-4 col-md-6">

                <div class="package-card">

                    <!-- Visual Paket -->

                    <!-- Visual Paket -->
                    <div class="package-image">

                        @if ($paket->foto)
                        <img
                            src="{{ asset('storage/' . $paket->foto) }}"
                            alt="{{ $paket->nama_paket }}"
                            style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                        <i class="fas fa-mountain"></i>
                        @endif

                        <span class="package-status">
                            {{ ucfirst($paket->status) }}
                        </span>

                    </div>


                    <!-- Informasi Paket -->
                    <div class="package-body">

                        <div class="package-destination">
                            <i class="fas fa-map-marker-alt"></i>
                            {{ $paket->destinasi }}
                        </div>

                        <h4>{{ $paket->nama_paket }}</h4>

                        <p class="package-description">
                            {{ Str::limit($paket->deskripsi, 100) }}
                        </p>

                        <div class="package-info">
                            <div>
                                <i class="fas fa-calendar-alt"></i>
                                {{ \Carbon\Carbon::parse($paket->tanggal_berangkat)->format('d M Y') }}
                            </div>

                            <div>
                                <i class="fas fa-users"></i>
                                {{ $paket->kuota_tersedia }} kuota tersedia
                            </div>
                        </div>

                        <hr>

                        <div class="package-footer">
                            <div>
                                <small>Harga per orang</small>
                                <h5>
                                    Rp{{ number_format($paket->harga, 0, ',', '.') }}
                                </h5>
                            </div>

                            <a href="{{ route('paket-wisata.show', $paket->id) }}" class="btn-package">
                                Lihat Detail
                                <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>

                    </div>
                </div>

            </div>

            @endforeach

        </div>

        @else

        <div class="text-center py-5">
            <i class="fas fa-suitcase fa-3x text-secondary mb-3"></i>
            <h5>Belum Ada Paket Wisata</h5>
            <p class="text-muted">
                Paket wisata yang tersedia akan ditampilkan di sini.
            </p>
        </div>

        @endif

    </div>
</section>


@endsection