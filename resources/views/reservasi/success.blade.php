@extends('layouts.front')

@section('title', 'Reservasi Berhasil - Zakariyya Tour Travel')

@section('content')
<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-lg-8">

            {{-- Notifikasi Berhasil --}}
            <div class="card shadow-sm border-0 text-center mb-4">
                <div class="card-body py-5">

                    <div class="mb-3">
                        <i class="fas fa-check-circle text-success"
                            style="font-size: 70px;"></i>
                    </div>

                    <h2 class="fw-bold">Reservasi Berhasil!</h2>

                    <p class="text-muted mb-0">
                        Terima kasih telah melakukan pemesanan.
                        Data reservasi Anda berhasil kami terima.
                    </p>

                </div>
            </div>

            {{-- Kode Reservasi --}}
            <div class="card shadow-sm mb-4">
                <div class="card-body p-4 text-center">

                    <p class="text-muted mb-2">Kode Reservasi Anda</p>

                    <h3 class="text-primary fw-bold">
                        {{ $reservasi->kode_reservasi }}
                    </h3>

                    <small class="text-muted">
                        Simpan kode reservasi ini untuk keperluan konfirmasi.
                    </small>

                </div>
            </div>

            {{-- Detail Reservasi --}}
            <div class="card shadow-sm mb-4">
                <div class="card-body p-4">

                    <h5 class="fw-bold mb-3">Detail Reservasi</h5>

                    <table class="table table-borderless">
                        <tr>
                            <td width="40%">Nama Pemesan</td>
                            <td>: {{ $reservasi->nama_pemesan }}</td>
                        </tr>

                        <tr>
                            <td>Nomor HP</td>
                            <td>: {{ $reservasi->no_hp }}</td>
                        </tr>

                        <tr>
                            <td>Email</td>
                            <td>: {{ $reservasi->email ?? '-' }}</td>
                        </tr>

                        <tr>
                            <td>Paket Wisata</td>
                            <td>: {{ $reservasi->paketWisata->nama_paket }}</td>
                        </tr>

                        <tr>
                            <td>Jumlah Peserta</td>
                            <td>: {{ $reservasi->jumlah_peserta }} orang</td>
                        </tr>

                        <tr>
                            <td>Tanggal Reservasi</td>
                            <td>: {{ $reservasi->tanggal_reservasi->format('d-m-Y H:i') }}</td>
                        </tr>
                    </table>

                    <hr>

                    <div class="d-flex justify-content-between align-items-center">
                        <strong>Total Harga</strong>

                        <h4 class="text-primary fw-bold mb-0">
                            Rp{{ number_format($reservasi->total_harga, 0, ',', '.') }}
                        </h4>
                    </div>

                </div>
            </div>

            {{-- Daftar Peserta --}}
            <div class="card shadow-sm mb-4">
                <div class="card-body p-4">

                    <h5 class="fw-bold mb-3">Daftar Peserta</h5>

                    @foreach ($reservasi->pesertas as $index => $peserta)
                    <div class="border rounded p-3 mb-3">

                        <strong>Peserta {{ $index + 1 }}</strong>

                        <p class="mb-1 mt-2">
                            Nama: {{ $peserta->nama_peserta }}
                        </p>

                        <p class="mb-1">
                            Nomor Identitas:
                            {{ $peserta->nik_atau_identitas }}
                        </p>

                        <p class="mb-1">
                            Nomor HP:
                            {{ $peserta->no_hp_peserta ?? '-' }}
                        </p>

                        <p class="mb-0">
                            Jenis Kelamin:
                            {{ $peserta->jenis_kelamin }}
                        </p>

                    </div>
                    @endforeach

                </div>
            </div>

            {{-- Informasi Pembayaran --}}
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>
                Silakan hubungi admin Zakariyya Tour Travel untuk
                mendapatkan informasi mengenai pembayaran dan konfirmasi
                reservasi.
            </div>

            {{-- Tombol Navigasi --}}
            <div class="text-center mt-4">
                <a href="{{ url('/') }}" class="btn btn-primary px-4">
                    <i class="fas fa-home me-2"></i>
                    Kembali ke Beranda
                </a>
            </div>

        </div>
    </div>

</div>
@endsection