<?php

namespace App\Http\Controllers;

use App\Models\HasilRekomendasi;
use App\Models\JenisHp;
use App\Models\ProsesRekomendasi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminRiwayatController extends Controller
{
    private const PER_HALAMAN = 10;

    /** Daftar seluruh riwayat rekomendasi (semua pengguna) dengan filter dan pagination. */
    public function index(Request $request)
    {
        $data = $request->validate([
            'q'       => ['nullable', 'string', 'max:100'],
            'profil'  => ['nullable', 'string', 'max:20'],
            'tanggal' => ['nullable', 'date'],
        ]);

        $q      = trim($data['q'] ?? '');
        $profil = $data['profil'] ?? '';
        $tanggal = $data['tanggal'] ?? '';

        $riwayat = ProsesRekomendasi::with(['pengguna', 'jenis', 'brand'])
            ->withCount('hasil')
            ->when($q !== '', function ($query) use ($q) {
                $like = '%' . addcslashes($q, '%_\\') . '%';
                $query->whereHas('pengguna', fn ($u) => $u->where('nama', 'like', $like));
            })
            ->when($profil === 'kustom', fn ($query) => $query->where('tipe_rekomendasi', 'kustom'))
            ->when(ctype_digit($profil), fn ($query) => $query
                ->where('tipe_rekomendasi', 'jenis')
                ->where('id_jenis_filter', (int) $profil))
            ->when($tanggal !== '', fn ($query) => $query->whereDate('tanggal', $tanggal))
            ->orderByDesc('tanggal')
            ->orderByDesc('id_proses')
            ->paginate(self::PER_HALAMAN)
            ->withQueryString();

        // Peringkat 1 untuk baris yang tampil di halaman ini (satu query).
        $teratas = HasilRekomendasi::with('hp.brand')
            ->whereIn('id_proses', $riwayat->pluck('id_proses'))
            ->where('peringkat', 1)
            ->get()
            ->keyBy('id_proses');

        $ringkasan = [
            'total'    => ProsesRekomendasi::count(),
            'pengguna' => ProsesRekomendasi::distinct()->count('id_pengguna'),
            'profil'   => ProsesRekomendasi::where('tipe_rekomendasi', 'jenis')->distinct()->count('id_jenis_filter')
                          + (ProsesRekomendasi::where('tipe_rekomendasi', 'kustom')->exists() ? 1 : 0),
        ];

        return view('admin.riwayat-rekomendasi', [
            'riwayat'   => $riwayat,
            'teratas'   => $teratas,
            'ringkasan' => $ringkasan,
            'daftarJenis' => JenisHp::orderBy('id_jenis')->get(),
            'filter'    => ['q' => $q, 'profil' => $profil, 'tanggal' => $tanggal],
        ]);
    }

    /** Detail satu riwayat (JSON, dipakai modal pada halaman admin). */
    public function show(int $id): JsonResponse
    {
        $proses = ProsesRekomendasi::with(['pengguna', 'jenis', 'brand'])->findOrFail($id);

        $batas = (int) config('rekomendasi.jumlah_hasil_tampil', 5);

        $hasil = HasilRekomendasi::with(['hp.brand', 'kategori'])
            ->where('id_proses', $id)
            ->orderBy('peringkat')
            ->limit($batas)
            ->get()
            ->map(fn ($h) => [
                'peringkat' => $h->peringkat,
                'nama'      => trim(($h->hp->brand->nama_brand ?? '') . ' ' . $h->hp->nama_hp),
                'skor'      => round((float) $h->nilai_preferensi, 4),
                'kategori'  => $h->kategori->nama_kategori ?? '-',
            ]);

        $kriteria = DB::table('bobot_kriteria as b')
            ->join('kriteria as k', 'k.id_kriteria', '=', 'b.id_kriteria')
            ->where('b.id_proses', $id)
            ->orderByDesc('b.bobot')
            ->get(['k.nama_kriteria', 'b.bobot'])
            ->map(fn ($r) => ['nama' => $r->nama_kriteria, 'bobot' => round((float) $r->bobot, 4)]);

        return response()->json([
            'pengguna' => $proses->pengguna?->nama ?? '-',
            'email'    => $proses->pengguna?->email ?? '-',
            'tanggal'  => $proses->tanggal?->format('d/m/Y H:i'),
            'profil'   => $proses->profil_label,
            'brand'    => $proses->brand?->nama_brand ?? 'Semua',
            'budget'   => $proses->budget_max,
            'cr'       => $proses->cr,
            'hasil'    => $hasil,
            'kriteria' => $kriteria,
        ]);
    }
}
