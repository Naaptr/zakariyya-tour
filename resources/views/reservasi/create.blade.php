@extends('layouts.front')

@section('title', 'Formulir Reservasi - Zakariyya Tour Travel')

@section('content')
<div class="container py-5">
    <div class="text-center mb-4">
        <h2>Formulir Reservasi</h2>
        <p class="text-muted">Lengkapi data pemesanan dan peserta wisata.</p>
    </div>

    <form action="{{ route('reservasi.store') }}" method="POST">
        @csrf

        {{-- Pilih Paket Wisata --}}
        <div class="card shadow-sm mb-4">
            <div class="card-body p-4">
                <h5 class="mb-3">1. Pilih Paket Wisata</h5>

                <label class="form-label">Paket Wisata</label>
                <select name="paket_wisata_id" id="paket_wisata_id"
                    class="form-select" required>
                    <option value="">-- Pilih Paket Wisata --</option>

                    @foreach ($paketWisata as $item)
                    <option value="{{ $item->id }}"
                        data-harga="{{ $item->harga }}"
                        data-kuota="{{ $item->kuota_tersedia }}"
                        @selected(old('paket_wisata_id', $paket?->id) == $item->id)>
                        {{ $item->nama_paket }}
                        - Rp{{ number_format($item->harga, 0, ',', '.') }}
                    </option>
                    @endforeach
                </select>
                @error('paket_wisata_id')
                <small class="text-danger">{{ $message }}</small>
                @enderror

                <div class="mt-3 p-3 bg-light rounded">
                    <p class="mb-1">Harga per peserta:
                        <strong id="harga-paket">Rp0</strong>
                    </p>
                    <p class="mb-0">Sisa kuota:
                        <strong id="kuota-paket">-</strong>
                    </p>
                </div>
            </div>
        </div>

        {{-- Data Pemesan --}}
        <div class="card shadow-sm mb-4">
            <div class="card-body p-4">
                <h5 class="mb-3">2. Data Pemesan</h5>

                <div class="mb-3">
                    <label class="form-label">Nama Pemesan</label>
                    <input type="text" name="nama_pemesan"
                        class="form-control"
                        value="{{ old('nama_pemesan') }}" required>
                    @error('nama_pemesan')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Nomor HP</label>
                    <input type="text" name="no_hp"
                        class="form-control"
                        value="{{ old('no_hp') }}" required>
                    @error('no_hp')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Email (Opsional)</label>
                    <input type="email" name="email"
                        class="form-control"
                        value="{{ old('email') }}">
                    @error('email')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Data Peserta --}}
        <div class="card shadow-sm mb-4">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">3. Data Peserta</h5>
                    <button type="button" class="btn btn-outline-primary btn-sm"
                        id="tambah-peserta">
                        <i class="fas fa-plus"></i> Tambah Peserta
                    </button>
                </div>

                <div id="daftar-peserta">
                    @php
                    $pesertaLama = old('peserta', [[]]);
                    @endphp

                    @foreach ($pesertaLama as $index => $peserta)
                    <div class="border rounded p-3 mb-3 peserta-item">
                        <div class="d-flex justify-content-between mb-3">
                            <strong>Peserta {{ $index + 1 }}</strong>
                            <button type="button"
                                class="btn btn-sm btn-outline-danger hapus-peserta">
                                Hapus
                            </button>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama Peserta</label>
                            <input type="text"
                                name="peserta[{{ $index }}][nama_peserta]"
                                class="form-control"
                                value="{{ $peserta['nama_peserta'] ?? '' }}"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">NIK / Nomor Identitas</label>
                            <input type="text"
                                name="peserta[{{ $index }}][nik_atau_identitas]"
                                class="form-control"
                                value="{{ $peserta['nik_atau_identitas'] ?? '' }}"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nomor HP Peserta</label>
                            <input type="text"
                                name="peserta[{{ $index }}][no_hp_peserta]"
                                class="form-control"
                                value="{{ $peserta['no_hp_peserta'] ?? '' }}">
                        </div>

                        <div>
                            <label class="form-label">Jenis Kelamin</label>
                            <select name="peserta[{{ $index }}][jenis_kelamin]"
                                class="form-select" required>
                                <option value="">-- Pilih --</option>
                                <option value="Laki-laki"
                                    @selected(($peserta['jenis_kelamin'] ?? '' )=='Laki-laki' )>
                                    Laki-laki
                                </option>
                                <option value="Perempuan"
                                    @selected(($peserta['jenis_kelamin'] ?? '' )=='Perempuan' )>
                                    Perempuan
                                </option>
                            </select>
                        </div>
                    </div>
                    @endforeach
                </div>

                @error('peserta')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>

        {{-- Total Harga --}}
        <div class="card shadow-sm mb-4">
            <div class="card-body p-4">
                <h5>Total Harga</h5>
                <h3 class="text-primary" id="total-harga">Rp0</h3>
                <small class="text-muted">
                    Estimasi total biaya untuk seluruh peserta yang didaftarkan.
                </small>
            </div>
        </div>

        <div class="d-flex justify-content-between">
            <a href="{{ request('asal') === 'detail' && request('paket')
                    ? route('paket-wisata.show', request('paket'))
                    : url('/') }}"
                class="btn btn-outline-secondary">
                <i class="fas fa-times me-1"></i>
                Batal
            </a>

            <button type="submit" class="btn btn-primary">
                Kirim Reservasi
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const pilihanPaket = document.getElementById('paket_wisata_id');
    const daftarPeserta = document.getElementById('daftar-peserta');
    const tombolTambah = document.getElementById('tambah-peserta');

    function formatRupiah(angka) {
        return 'Rp' + Number(angka).toLocaleString('id-ID');
    }

    function perbaruiRingkasan() {
        const pilihan = pilihanPaket.options[pilihanPaket.selectedIndex];
        const harga = Number(pilihan?.dataset.harga || 0);
        const kuota = pilihan?.dataset.kuota || '-';
        const jumlah = daftarPeserta.querySelectorAll('.peserta-item').length;

        document.getElementById('harga-paket').textContent = formatRupiah(harga);
        document.getElementById('kuota-paket').textContent = kuota;
        document.getElementById('total-harga').textContent =
            formatRupiah(harga * jumlah);
    }

    function aturNomorPeserta() {
        const peserta = daftarPeserta.querySelectorAll('.peserta-item');

        peserta.forEach((item, index) => {
            item.querySelector('strong').textContent = 'Peserta ' + (index + 1);
        });

        perbaruiRingkasan();
    }

    tombolTambah.addEventListener('click', function() {
        const index = daftarPeserta.querySelectorAll('.peserta-item').length;

        const html = `
            <div class="border rounded p-3 mb-3 peserta-item">
                <div class="d-flex justify-content-between mb-3">
                    <strong>Peserta ${index + 1}</strong>
                    <button type="button"
                        class="btn btn-sm btn-outline-danger hapus-peserta">
                        Hapus
                    </button>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Peserta</label>
                    <input type="text" name="peserta[${index}][nama_peserta]"
                        class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">NIK / Nomor Identitas</label>
                    <input type="text" name="peserta[${index}][nik_atau_identitas]"
                        class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nomor HP Peserta</label>
                    <input type="text" name="peserta[${index}][no_hp_peserta]"
                        class="form-control">
                </div>

                <div>
                    <label class="form-label">Jenis Kelamin</label>
                    <select name="peserta[${index}][jenis_kelamin]"
                        class="form-select" required>
                        <option value="">-- Pilih --</option>
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>
            </div>
        `;

        daftarPeserta.insertAdjacentHTML('beforeend', html);
        aturNomorPeserta();
    });

    daftarPeserta.addEventListener('click', function(event) {
        if (event.target.classList.contains('hapus-peserta')) {
            const jumlah = daftarPeserta.querySelectorAll('.peserta-item').length;

            if (jumlah <= 1) {
                alert('Minimal harus ada satu peserta.');
                return;
            }

            event.target.closest('.peserta-item').remove();
            aturNomorPeserta();
        }
    });

    pilihanPaket.addEventListener('change', perbaruiRingkasan);

    perbaruiRingkasan();
</script>
@endpush