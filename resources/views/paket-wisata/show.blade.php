@extends('layouts.front')

@section('title', $paket->nama_paket . ' - Zakariyya Tour Travel')

@section('content')

<!-- Page Header -->
<section class="detail-hero">
    <div class="container">
        <div class="detail-breadcrumb">
            <a href="{{ url('/') }}">Beranda</a>
            <i class="fas fa-chevron-right"></i>
            <span>Detail Paket</span>
        </div>

        <h1>{{ $paket->nama_paket }}</h1>
        <p>
            <i class="fas fa-map-marker-alt me-2"></i>
            {{ $paket->destinasi }}
        </p>
    </div>
</section>

<!-- Detail Content -->
<section class="detail-section">
    <div class="container">
        <div class="row g-4">

            <!-- Informasi Utama -->
            <div class="col-lg-8">

                <div class="detail-card mb-4">

                    <div class="detail-image-placeholder">
                        <i class="fas fa-mountain"></i>
                        <span>Informasi Paket Wisata</span>
                    </div>

                    <div class="detail-content">
                        <h3>Deskripsi Paket Wisata</h3>

                        <p>
                            {{ $paket->deskripsi ?: 'Informasi paket wisata belum tersedia.' }}
                        </p>

                        <hr>

                        <h4>Informasi Perjalanan</h4>

                        <div class="row g-3 mt-2">

                            <div class="col-md-6">
                                <div class="detail-info-item">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <div>
                                        <small>Destinasi</small>
                                        <strong>{{ $paket->destinasi }}</strong>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="detail-info-item">
                                    <i class="fas fa-calendar-alt"></i>
                                    <div>
                                        <small>Tanggal Keberangkatan</small>
                                        <strong>
                                            {{ \Carbon\Carbon::parse($paket->tanggal_berangkat)->format('d F Y') }}
                                        </strong>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="detail-info-item">
                                    <i class="fas fa-users"></i>
                                    <div>
                                        <small>Kuota Tersedia</small>
                                        <strong>{{ $paket->kuota_tersedia }} peserta</strong>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="detail-info-item">
                                    <i class="fas fa-info-circle"></i>
                                    <div>
                                        <small>Status Paket</small>
                                        <strong>{{ ucfirst($paket->status) }}</strong>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </div>

            <!-- Sidebar Harga -->
            <div class="col-lg-4">

                <div class="detail-price-card">

                    <small>Harga per orang</small>

                    <h2>
                        Rp{{ number_format($paket->harga, 0, ',', '.') }}
                    </h2>

                    <hr>

                    <div class="price-info">
                        <span>Nama Paket</span>
                        <strong>{{ $paket->nama_paket }}</strong>
                    </div>

                    <div class="price-info">
                        <span>Kuota Tersedia</span>
                        <strong>{{ $paket->kuota_tersedia }} peserta</strong>
                    </div>

                    <div class="price-info">
                        <span>Status</span>
                        <strong>{{ ucfirst($paket->status) }}</strong>
                    </div>

                    <a href="{{ route('reservasi.create', ['paket' => $paket->id, 'asal' => 'detail']) }}"
                        class="btn btn-primary">
                        Booking Sekarang
                    </a>

                    <a href="{{ url('/') }}" class="btn-detail-back">
                        <i class="fas fa-arrow-left me-2"></i>
                        Kembali ke Beranda
                    </a>

                </div>

            </div>
        </div>
    </div>
</section>

@endsection