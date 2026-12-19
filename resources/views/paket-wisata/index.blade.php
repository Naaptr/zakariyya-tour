@extends('layouts.front')

@section('title', 'Paket Wisata - Zakariyya Tour Travel')

@section('content')

{{-- Header Halaman --}}
<section class="detail-hero">
    <div class="container">
        <div class="detail-breadcrumb">
            <a href="{{ url('/') }}">Beranda</a>
            <i class="fas fa-chevron-right"></i>
            <span>Paket Wisata</span>
        </div>

        <h1>Jelajahi Paket Wisata Kami</h1>
        <p>
            Temukan berbagai pilihan perjalanan menarik
            bersama Zakariyya Tour Travel.
        </p>
    </div>
</section>

{{-- Daftar Paket --}}
<section class="py-5">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="fw-bold">Pilihan Paket Wisata</h2>
            <p class="text-muted">
                Pilih paket perjalanan yang sesuai dengan keinginan Anda.
            </p>
        </div>

        <div class="row g-4">

            @forelse ($paketWisata as $paket)

            <div class="col-md-6 col-lg-4">

                <div class="card h-100 shadow-sm border-0">

                    {{-- Gambar Placeholder --}}
                    <div style="height: 210px; overflow: hidden;">

                        @if ($paket->foto)
                        <img src="{{ asset('storage/' . $paket->foto) }}"
                            alt="{{ $paket->nama_paket }}"
                            style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                        <div class="d-flex align-items-center justify-content-center bg-light h-100">
                            <div class="text-center text-secondary">
                                <i class="fas fa-mountain fa-3x mb-2"></i>
                                <p class="mb-0">Foto belum tersedia</p>
                            </div>
                        </div>
                        @endif

                    </div>

                    <div class="card-body d-flex flex-column">

                        <h5 class="fw-bold">
                            {{ $paket->nama_paket }}
                        </h5>

                        <p class="text-muted mb-3">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            {{ $paket->destinasi }}
                        </p>

                        <div class="mb-2">
                            <i class="fas fa-calendar-alt me-2 text-primary"></i>
                            {{ \Carbon\Carbon::parse($paket->tanggal_berangkat)->format('d F Y') }}
                        </div>

                        <div class="mb-3">
                            <i class="fas fa-users me-2 text-primary"></i>
                            Sisa kuota: {{ $paket->kuota_tersedia }} peserta
                        </div>

                        <div class="mt-auto">

                            <h5 class="text-primary fw-bold mb-3">
                                Rp{{ number_format($paket->harga, 0, ',', '.') }}
                                <small class="text-muted fw-normal fs-6">
                                    / orang
                                </small>
                            </h5>

                            <a href="{{ route('paket-wisata.show', $paket->id) }}"
                                class="btn btn-primary w-100">
                                Lihat Detail
                                <i class="fas fa-arrow-right ms-2"></i>
                            </a>

                        </div>

                    </div>

                </div>

            </div>

            @empty

            <div class="col-12 text-center py-5">

                <i class="fas fa-suitcase fa-3x text-secondary mb-3"></i>

                <h5>Belum Ada Paket Wisata</h5>

                <p class="text-muted">
                    Saat ini belum tersedia paket wisata yang dapat dipesan.
                    Silakan kunjungi kembali nanti.
                </p>

                <a href="{{ url('/') }}" class="btn btn-primary">
                    Kembali ke Beranda
                </a>

            </div>

            @endforelse

        </div>

    </div>
</section>

@endsection