<?php

namespace App\Http\Controllers;

use App\Models\BrandHp;
use App\Models\Hp;
use App\Models\JenisHp;
use App\Models\Kriteria;
use App\Models\ProsesRekomendasi;
use App\Services\RekomendasiService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RekomendasiController extends Controller
{
    public function __construct(private RekomendasiService $service)
    {
    }

    /** Halaman form: tab "Berdasarkan Jenis HP" dan tab "Kustom Kriteria". */
    public function index()
    {
        $kriteria = Kriteria::orderBy('id_kriteria')->get();
        $brand = BrandHp::orderBy('nama_brand')->get();
        $jenis = JenisHp::orderBy('id_jenis')->get();
        $jumlahHp = Hp::selectRaw('id_jenis, COUNT(*) as total')->groupBy('id_jenis')->pluck('total', 'id_jenis');
        $paket = $this->service->infoPaket($jenis, $kriteria);

        return view('rekomendasi.index', compact('kriteria', 'brand', 'jenis', 'jumlahHp', 'paket'));
    }

    /** Tipe 1: rekomendasi berdasarkan jenis HP (paket bobot bawaan). */
    public function prosesJenis(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id_jenis'   => ['required', 'integer', 'exists:jenis_hp,id_jenis'],
            'id_brand'   => ['nullable', 'integer', 'exists:brand_hp,id_brand'],
            'budget_max' => ['nullable', 'string', 'max:20'],
        ], [
            'id_jenis.required' => 'Pilih salah satu jenis HP.',
        ]);

        try {
            $idProses = $this->service->prosesJenis(
                (int) Auth::id(),
                (int) $data['id_jenis'],
                $this->angkaAtauNull($data['id_brand'] ?? null),
                $this->angkaAtauNull($data['budget_max'] ?? null)
            );
        } catch (DomainException $e) {
            return back()->withInput()->withErrors(['rekomendasi' => $e->getMessage()]);
        }

        return redirect()->route('rekomendasi.hasil', $idProses);
    }

    /** Tipe 2: rekomendasi kustom (kriteria dan skala kepentingan dari pengguna). */
    public function prosesKustom(Request $request): RedirectResponse
    {
        $min = (int) config('rekomendasi.kustom.min_kriteria', 2);
        $maks = (int) config('rekomendasi.kustom.maks_kriteria', 6);

        $data = $request->validate([
            'kriteria'   => ['required', 'array', 'min:' . $min, 'max:' . $maks],
            'kriteria.*' => ['integer', 'distinct', 'exists:kriteria,id_kriteria'],
            'skala'      => ['nullable', 'array'],
            'skala.*'    => ['nullable', 'integer', 'between:1,5'],
            'id_jenis'   => ['nullable', 'integer', 'exists:jenis_hp,id_jenis'],
            'id_brand'   => ['nullable', 'integer', 'exists:brand_hp,id_brand'],
            'budget_max' => ['nullable', 'string', 'max:20'],
        ], [
            'kriteria.required' => "Pilih minimal {$min} kriteria.",
            'kriteria.min'      => "Pilih minimal {$min} kriteria.",
            'kriteria.max'      => "Pilih maksimal {$maks} kriteria.",
        ]);

        $skala = [];
        foreach ($data['kriteria'] as $idK) {
            $nilai = $data['skala'][$idK] ?? null;
            if ($nilai === null || $nilai === '') {
                return back()->withInput()->withErrors([
                    'rekomendasi' => 'Skala kepentingan belum dipilih untuk semua kriteria.',
                ]);
            }
            $skala[(int) $idK] = (int) $nilai;
        }

        try {
            $idProses = $this->service->prosesKustom(
                (int) Auth::id(),
                $skala,
                $this->angkaAtauNull($data['id_jenis'] ?? null),
                $this->angkaAtauNull($data['id_brand'] ?? null),
                $this->angkaAtauNull($data['budget_max'] ?? null)
            );
        } catch (DomainException $e) {
            return back()->withInput()->withErrors(['rekomendasi' => $e->getMessage()]);
        }

        return redirect()->route('rekomendasi.hasil', $idProses);
    }

    /** Halaman hasil; seluruh data dibaca dari database sehingga bisa dibuka dari riwayat. */
    public function hasil(int $id)
    {
        $proses = ProsesRekomendasi::with(['jenis', 'brand'])
            ->where('id_pengguna', Auth::id())
            ->findOrFail($id);

        $detail = $this->service->detail($proses);

        return view('rekomendasi.hasil', array_merge(['proses' => $proses], $detail));
    }

    /** Hapus satu riwayat (tabel anak ikut terhapus lewat ON DELETE CASCADE). */
    public function destroy(int $id): RedirectResponse
    {
        $proses = ProsesRekomendasi::where('id_pengguna', Auth::id())->findOrFail($id);
        $proses->delete();

        return redirect()->route('home')->with('success', 'Riwayat rekomendasi berhasil dihapus.');
    }

    /** "5.000.000" -> 5000000 ; kosong -> null. */
    private function angkaAtauNull($nilai): ?int
    {
        $angka = preg_replace('/\D/', '', (string) $nilai);

        return $angka === '' ? null : (int) $angka;
    }
}
