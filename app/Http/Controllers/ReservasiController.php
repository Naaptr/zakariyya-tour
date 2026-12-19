<?php

namespace App\Http\Controllers;

use App\Models\PaketWisata;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ReservasiController extends Controller
{
    // Menampilkan halaman formulir booking
    public function create(Request $request)
    {
        $paket = null;

        if ($request->filled('paket')) {
            $paket = PaketWisata::where('status', 'tersedia')
                ->findOrFail($request->paket);
        }

        $paketWisata = PaketWisata::where('status', 'tersedia')
            ->where('kuota_tersedia', '>', 0)
            ->orderBy('tanggal_berangkat')
            ->get();

        return view('reservasi.create', compact('paket', 'paketWisata'));
    }

    // Menyimpan data reservasi dan peserta
    public function store(Request $request)
    {
        $validated = $request->validate([
            'paket_wisata_id' => ['required', 'exists:paket_wisata,id'],
            'nama_pemesan' => ['required', 'string', 'max:100'],
            'no_hp' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:100'],
            'peserta' => ['required', 'array', 'min:1'],
            'peserta.*.nama_peserta' => ['required', 'string', 'max:100'],
            'peserta.*.nik_atau_identitas' => ['required', 'string', 'max:30'],
            'peserta.*.no_hp_peserta' => ['nullable', 'string', 'max:20'],
            'peserta.*.jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
        ]);

        $reservasi = DB::transaction(function () use ($validated) {

            $paket = PaketWisata::query()
                ->lockForUpdate()
                ->findOrFail($validated['paket_wisata_id']);

            $jumlahPeserta = count($validated['peserta']);

            if (
                $paket->status !== 'tersedia' ||
                $paket->kuota_tersedia < $jumlahPeserta
            ) {
                throw ValidationException::withMessages([
                    'peserta' => 'Kuota paket wisata tidak mencukupi. Silakan periksa kembali jumlah peserta.',
                ]);
            }

            $totalHarga = (float) $paket->harga * $jumlahPeserta;

            $paket->kuota_tersedia -= $jumlahPeserta;

            if ($paket->kuota_tersedia == 0) {
                $paket->status = 'penuh';
            }

            $paket->save();

            $reservasi = Reservasi::create([
                'kode_reservasi' => 'RSV-' . Str::upper(Str::random(8)),
                'paket_wisata_id' => $paket->id,
                'nama_pemesan' => $validated['nama_pemesan'],
                'no_hp' => $validated['no_hp'],
                'email' => $validated['email'] ?? null,
                'jumlah_peserta' => $jumlahPeserta,
                'total_harga' => $totalHarga,
                'tanggal_reservasi' => now(),
            ]);

            foreach ($validated['peserta'] as $dataPeserta) {
                $reservasi->pesertas()->create($dataPeserta);
            }

            return $reservasi;
        });

        return redirect()
            ->route('reservasi.success', $reservasi->id)
            ->with('success', 'Reservasi berhasil dibuat.');
    }

    // Menampilkan konfirmasi reservasi
    public function success(int $id)
    {
        $reservasi = Reservasi::with(['paketWisata', 'pesertas'])
            ->findOrFail($id);

        return view('reservasi.success', compact('reservasi'));
    }
}
