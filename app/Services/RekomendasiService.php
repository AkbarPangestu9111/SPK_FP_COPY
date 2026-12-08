<?php

namespace App\Services;

use App\Models\HasilRekomendasi;
use App\Models\JenisHp;
use App\Models\KategoriHasil;
use App\Models\Kriteria;
use App\Models\ProsesRekomendasi;
use DomainException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Alur rekomendasi:
 *   1. Tentukan matriks perbandingan kriteria
 *        - tipe 'jenis'  : dari paket bawaan (config/rekomendasi.php)
 *        - tipe 'kustom' : dari skala kepentingan 1-5 pengguna (a_ij = s_i / s_j)
 *   2. AHP  -> bobot kriteria + uji konsistensi (CR)
 *   3. Ambil smartphone kandidat (filter jenis, brand, budget)
 *   4. SAW  -> normalisasi, nilai preferensi V, peringkat, kategori
 *   5. Simpan seluruh proses ke database (riwayat)
 */
class RekomendasiService
{
    public function __construct(private AhpSawService $hitung)
    {
    }

    /* ------------------------------------------------------------------
     |  Informasi paket (untuk halaman form)
     | ------------------------------------------------------------------ */

    /**
     * Urutan kepentingan kriteria tiap paket bawaan, dihitung dengan AHP.
     *
     * @return array<int,array>  [id_jenis => ['tersedia'=>bool, 'urutan'=>[[nama,bobot]...], 'cr'=>float]]
     */
    public function infoPaket(Collection $jenisList, Collection $kriteria): array
    {
        $byKode = $kriteria->keyBy('kode_kriteria');
        $byId = $kriteria->keyBy('id_kriteria');
        $konfig = config('rekomendasi.paket', []);
        $info = [];

        foreach ($jenisList as $jenis) {
            $paket = $konfig[$jenis->nama_jenis] ?? null;
            if (! $paket) {
                $info[$jenis->id_jenis] = ['tersedia' => false];
                continue;
            }

            [$ids, $pasangan] = $this->pasanganPaket($paket['perbandingan'], $byKode);
            if (count($ids) < 2) {
                $info[$jenis->id_jenis] = ['tersedia' => false];
                continue;
            }

            $matriks = $this->hitung->bangunMatriks($ids, $pasangan);
            $ahp = $this->hitung->hitungAhp($matriks, $this->ri(count($ids)));

            $urutan = [];
            foreach ($ids as $i => $idK) {
                $urutan[] = [
                    'nama'  => $byId[$idK]->nama_kriteria,
                    'bobot' => $ahp['bobot'][$i],
                ];
            }
            usort($urutan, fn ($x, $y) => $y['bobot'] <=> $x['bobot']);

            $info[$jenis->id_jenis] = [
                'tersedia' => true,
                'urutan'   => $urutan,
                'cr'       => $ahp['cr'],
            ];
        }

        return $info;
    }

    /* ------------------------------------------------------------------
     |  Dua tipe rekomendasi
     | ------------------------------------------------------------------ */

    /** Tipe 1: rekomendasi berdasarkan jenis HP (paket bobot bawaan). */
    public function prosesJenis(int $idPengguna, int $idJenis, ?int $idBrand, ?int $budget): int
    {
        $jenis = JenisHp::findOrFail($idJenis);
        $paket = config('rekomendasi.paket', [])[$jenis->nama_jenis] ?? null;

        if (! $paket) {
            throw new DomainException("Paket bobot untuk jenis {$jenis->nama_jenis} belum tersedia.");
        }

        $kriteria = Kriteria::orderBy('id_kriteria')->get()->keyBy('kode_kriteria');
        [$ids, $pasangan] = $this->pasanganPaket($paket['perbandingan'], $kriteria);

        return $this->jalankan([
            'id_pengguna' => $idPengguna,
            'tipe'        => 'jenis',
            'id_jenis'    => $idJenis,
            'id_brand'    => $idBrand,
            'budget'      => $budget,
            'ids'         => $ids,
            'pasangan'    => $pasangan,
        ]);
    }

    /**
     * Tipe 2: rekomendasi kustom.
     * Pengguna memilih kriteria dan skala kepentingan 1-5 untuk tiap kriteria.
     * Matriks dibangun dari rasio skala (a_ij = s_i / s_j), sehingga matriks
     * selalu konsisten (CR = 0) dan bobot AHP = s_i / Σ s.
     *
     * @param  array<int,int>  $skala  [id_kriteria => skala 1..5]
     */
    public function prosesKustom(int $idPengguna, array $skala, ?int $idJenis, ?int $idBrand, ?int $budget): int
    {
        $ids = array_map('intval', array_keys($skala));
        sort($ids);

        $pasangan = [];
        $jumlah = count($ids);
        for ($i = 0; $i < $jumlah - 1; $i++) {
            for ($j = $i + 1; $j < $jumlah; $j++) {
                $pasangan[] = [$ids[$i], $ids[$j], $skala[$ids[$i]] / $skala[$ids[$j]]];
            }
        }

        return $this->jalankan([
            'id_pengguna' => $idPengguna,
            'tipe'        => 'kustom',
            'id_jenis'    => $idJenis,
            'id_brand'    => $idBrand,
            'budget'      => $budget,
            'ids'         => $ids,
            'pasangan'    => $pasangan,
        ]);
    }

    /* ------------------------------------------------------------------
     |  Inti proses: AHP + SAW + simpan
     | ------------------------------------------------------------------ */

    private function jalankan(array $p): int
    {
        $ids = $p['ids'];
        $kriteria = Kriteria::whereIn('id_kriteria', $ids)->get()->keyBy('id_kriteria');

        // --- AHP ---
        $matriks = $this->hitung->bangunMatriks($ids, $p['pasangan']);
        $ahp = $this->hitung->hitungAhp($matriks, $this->ri(count($ids)));

        if (! $ahp['konsisten']) {
            throw new DomainException(
                'Matriks perbandingan tidak konsisten (CR = ' . number_format($ahp['cr'], 4, ',', '.') . ').'
            );
        }

        $bobot = [];
        $atribut = [];
        foreach ($ids as $i => $idK) {
            $bobot[$idK] = $ahp['bobot'][$i];
            $atribut[$idK] = $kriteria[$idK]->atribut;
        }

        // --- Kandidat smartphone ---
        $nilai = $this->ambilKandidat($p['id_jenis'], $p['id_brand'], $p['budget'], $ids);
        $minimal = (int) config('rekomendasi.minimal_kandidat', 2);

        if (count($nilai) < $minimal) {
            throw new DomainException(
                'Hanya ' . count($nilai) . ' smartphone yang memenuhi filter; minimal ' . $minimal
                . ' diperlukan untuk perankingan. Ubah jenis, brand, atau budget.'
            );
        }

        // --- SAW ---
        $saw = $this->hitung->hitungSaw($nilai, $atribut, $bobot);
        $kategori = KategoriHasil::orderByDesc('batas_min')->get();

        // --- Simpan ---
        return DB::transaction(function () use ($p, $ids, $ahp, $bobot, $nilai, $saw, $kategori) {
            $proses = ProsesRekomendasi::create([
                'id_pengguna'      => $p['id_pengguna'],
                'tipe_rekomendasi' => $p['tipe'],
                'id_jenis_filter'  => $p['id_jenis'],
                'id_brand_filter'  => $p['id_brand'],
                'budget_max'       => $p['budget'],
                'lambda_max'       => round($ahp['lambda_max'], 6),
                'ci'               => round($ahp['ci'], 6),
                'cr'               => round($ahp['cr'], 6),
            ]);
            $idProses = $proses->id_proses;

            $baris = [];
            foreach ($p['pasangan'] as $ps) {
                $baris[] = [
                    'id_proses'     => $idProses,
                    'id_kriteria_1' => $ps[0],
                    'id_kriteria_2' => $ps[1],
                    'nilai'         => round((float) $ps[2], 6),
                ];
            }
            DB::table('perbandingan_kriteria')->insert($baris);

            $baris = [];
            foreach ($bobot as $idK => $w) {
                $baris[] = ['id_proses' => $idProses, 'id_kriteria' => $idK, 'bobot' => round($w, 6)];
            }
            DB::table('bobot_kriteria')->insert($baris);

            $baris = [];
            foreach ($saw['normal'] as $idHp => $kolom) {
                foreach ($kolom as $idK => $r) {
                    $baris[] = [
                        'id_proses'         => $idProses,
                        'id_hp'             => $idHp,
                        'id_kriteria'       => $idK,
                        'nilai_normalisasi' => $r,
                    ];
                }
            }
            DB::table('detail_normalisasi')->insert($baris);

            $baris = [];
            foreach ($saw['skor'] as $idHp => $v) {
                $baris[] = [
                    'id_proses'        => $idProses,
                    'id_hp'            => $idHp,
                    'nilai_preferensi' => $v,
                    'peringkat'        => $saw['peringkat'][$idHp],
                    'id_kategori'      => $this->cariKategori($kategori, $v),
                ];
            }
            DB::table('hasil_rekomendasi')->insert($baris);

            return (int) $idProses;
        });
    }

    /**
     * Smartphone kandidat setelah filter, beserta nilai pada kriteria yang dipakai.
     *
     * @return array<int,array<int,float>>  [id_hp][id_kriteria] => nilai
     */
    private function ambilKandidat(?int $idJenis, ?int $idBrand, ?int $budget, array $idsKriteria): array
    {
        $query = DB::table('hp');
        if ($idJenis) {
            $query->where('id_jenis', $idJenis);
        }
        if ($idBrand) {
            $query->where('id_brand', $idBrand);
        }
        $idHp = $query->pluck('id_hp')->map(fn ($v) => (int) $v)->all();
        if (empty($idHp)) {
            return [];
        }

        // Filter budget (Rupiah) terhadap nilai kriteria harga.
        if ($budget !== null) {
            $kHarga = Kriteria::where('kode_kriteria', config('rekomendasi.kode_harga'))->first();
            if ($kHarga) {
                $pembagi = $this->pembagiSatuan($kHarga);
                $harga = DB::table('nilai_hp')
                    ->where('id_kriteria', $kHarga->id_kriteria)
                    ->whereIn('id_hp', $idHp)
                    ->pluck('nilai', 'id_hp');

                $idHp = array_values(array_filter($idHp, function ($id) use ($harga, $pembagi, $budget) {
                    return isset($harga[$id]) && round((float) $harga[$id] * $pembagi) <= $budget;
                }));
                if (empty($idHp)) {
                    return [];
                }
            }
        }

        $nilai = [];
        $rows = DB::table('nilai_hp')
            ->whereIn('id_hp', $idHp)
            ->whereIn('id_kriteria', $idsKriteria)
            ->get();
        foreach ($rows as $r) {
            $nilai[(int) $r->id_hp][(int) $r->id_kriteria] = (float) $r->nilai;
        }

        // Buang smartphone yang nilainya tidak lengkap.
        return array_filter($nilai, fn ($baris) => count($baris) === count($idsKriteria));
    }

    /* ------------------------------------------------------------------
     |  Detail hasil (untuk halaman hasil, dibaca dari database)
     | ------------------------------------------------------------------ */

    public function detail(ProsesRekomendasi $proses): array
    {
        $idProses = $proses->id_proses;

        $bobotTersimpan = DB::table('bobot_kriteria')->where('id_proses', $idProses)->pluck('bobot', 'id_kriteria');
        $kriteria = Kriteria::whereIn('id_kriteria', $bobotTersimpan->keys()->all())->orderBy('id_kriteria')->get();
        $semuaKriteria = Kriteria::orderBy('id_kriteria')->get();
        $ids = $kriteria->pluck('id_kriteria')->map(fn ($v) => (int) $v)->values()->all();

        $bobot = [];
        foreach ($ids as $idK) {
            $bobot[$idK] = (float) $bobotTersimpan[$idK];
        }

        // Matriks perbandingan dari segitiga atas yang tersimpan.
        $pasangan = DB::table('perbandingan_kriteria')
            ->where('id_proses', $idProses)
            ->get()
            ->map(fn ($r) => [(int) $r->id_kriteria_1, (int) $r->id_kriteria_2, (float) $r->nilai])
            ->all();
        $matriks = $this->hitung->bangunMatriks($ids, $pasangan);
        $ahp = $this->hitung->hitungAhp($matriks, $this->ri(count($ids)));

        $hasil = HasilRekomendasi::with(['hp.brand', 'hp.jenis', 'kategori'])
            ->where('id_proses', $idProses)
            ->orderBy('peringkat')
            ->orderBy('id_hp')
            ->get();
        $idHp = $hasil->pluck('id_hp')->all();

        $semuaNilai = [];
        foreach (DB::table('nilai_hp')->whereIn('id_hp', $idHp)->get() as $r) {
            $semuaNilai[(int) $r->id_hp][(int) $r->id_kriteria] = (float) $r->nilai;
        }

        $nilai = [];
        foreach ($semuaNilai as $idH => $baris) {
            foreach ($ids as $idK) {
                $nilai[$idH][$idK] = $baris[$idK] ?? 0.0;
            }
        }

        $normal = [];
        foreach (DB::table('detail_normalisasi')->where('id_proses', $idProses)->get() as $r) {
            $normal[(int) $r->id_hp][(int) $r->id_kriteria] = (float) $r->nilai_normalisasi;
        }

        $spesifikasi = [];
        foreach ($semuaNilai as $idH => $baris) {
            foreach ($semuaKriteria as $k) {
                $idK = (int) $k->id_kriteria;
                if (isset($baris[$idK])) {
                    $spesifikasi[$idH][] = [
                        'nama'  => $k->nama_kriteria,
                        'nilai' => $this->formatNilai($k, $baris[$idK]),
                    ];
                }
            }
        }

        $maks = [];
        $min = [];
        foreach ($ids as $idK) {
            $kolom = array_column($nilai, $idK);
            $maks[$idK] = $kolom ? max($kolom) : 0;
            $min[$idK] = $kolom ? min($kolom) : 0;
        }

        return [
            'kriteria'    => $kriteria,
            'ids'         => $ids,
            'bobot'       => $bobot,
            'matriks'     => $matriks,
            'ahp'         => $ahp,
            'hasil'       => $hasil,
            'nilai'       => $nilai,
            'normal'      => $normal,
            'spesifikasi' => $spesifikasi,
            'maks'        => $maks,
            'min'         => $min,
        ];
    }

    /* ------------------------------------------------------------------
     |  Riwayat untuk halaman beranda
     | ------------------------------------------------------------------ */

    /** @return array{jenis: array, kustom: array} */
    public function riwayatBeranda(int $idPengguna): array
    {
        $batas = (int) config('rekomendasi.jumlah_riwayat_beranda', 5);
        $hasil = ['jenis' => [], 'kustom' => []];

        foreach (['jenis', 'kustom'] as $tipe) {
            $proses = ProsesRekomendasi::with(['jenis', 'brand'])
                ->where('id_pengguna', $idPengguna)
                ->where('tipe_rekomendasi', $tipe)
                ->orderByDesc('tanggal')
                ->orderByDesc('id_proses')
                ->limit($batas)
                ->get();

            $hasil[$tipe] = $this->susunRiwayat($proses);
        }

        return $hasil;
    }

    private function susunRiwayat(Collection $proses): array
    {
        if ($proses->isEmpty()) {
            return [];
        }

        $ids = $proses->pluck('id_proses')->all();

        $teratas = HasilRekomendasi::with(['hp.brand', 'kategori'])
            ->whereIn('id_proses', $ids)
            ->where('peringkat', 1)
            ->get()
            ->groupBy('id_proses');

        $bobot = DB::table('bobot_kriteria as b')
            ->join('kriteria as k', 'k.id_kriteria', '=', 'b.id_kriteria')
            ->whereIn('b.id_proses', $ids)
            ->orderByDesc('b.bobot')
            ->get(['b.id_proses', 'k.nama_kriteria', 'b.bobot'])
            ->groupBy('id_proses');

        return $proses->map(function ($p) use ($teratas, $bobot) {
            $t = ($teratas->get($p->id_proses) ?? collect())->first();
            $daftarBobot = ($bobot->get($p->id_proses) ?? collect())
                ->map(fn ($b) => ['nama' => $b->nama_kriteria, 'bobot' => (float) $b->bobot])
                ->all();

            return [
                'id'        => $p->id_proses,
                'tanggal'   => $p->tanggal,
                'tipe'      => $p->tipe_rekomendasi,
                'jenis'     => $p->jenis?->nama_jenis,
                'brand'     => $p->brand?->nama_brand,
                'budget'    => $p->budget_max,
                'cr'        => $p->cr,
                'konsisten' => (bool) $p->status_konsisten,
                'kriteria'  => $daftarBobot,
                'teratas'   => $t ? [
                    'nama'     => $t->hp->brand->nama_brand . ' ' . $t->hp->nama_hp,
                    'skor'     => (float) $t->nilai_preferensi,
                    'kategori' => $t->kategori->nama_kategori,
                ] : null,
            ];
        })->all();
    }

    /* ------------------------------------------------------------------
     |  Pembantu
     | ------------------------------------------------------------------ */

    /**
     * Mengubah daftar 'C1-C2' => nilai menjadi [id_1, id_2, nilai]; pasangan yang
     * kriterianya tidak ada di database dilewati.
     *
     * @return array{0: array<int,int>, 1: array}
     */
    private function pasanganPaket(array $perbandingan, Collection $kriteriaByKode): array
    {
        $pasangan = [];
        $ids = [];

        foreach ($perbandingan as $kunci => $nilai) {
            [$k1, $k2] = explode('-', $kunci);
            if (! $kriteriaByKode->has($k1) || ! $kriteriaByKode->has($k2)) {
                continue;
            }

            $id1 = (int) $kriteriaByKode[$k1]->id_kriteria;
            $id2 = (int) $kriteriaByKode[$k2]->id_kriteria;
            $pasangan[] = [$id1, $id2, (float) $nilai];
            $ids[$id1] = true;
            $ids[$id2] = true;
        }

        $ids = array_keys($ids);
        sort($ids);

        return [$ids, $pasangan];
    }

    private function ri(int $n): float
    {
        return (float) (DB::table('indeks_random')->where('jumlah_kriteria', $n)->value('nilai_ri') ?? 0);
    }

    private function cariKategori(Collection $kategori, float $v): int
    {
        foreach ($kategori as $k) {   // urut batas_min menurun
            if ((float) $k->batas_min <= $v) {
                return (int) $k->id_kategori;
            }
        }

        return (int) $kategori->last()->id_kategori;
    }

    /** Nilai harga pada database berupa 'juta Rp' atau 'Rp' (dari kolom satuan). */
    private function pembagiSatuan(Kriteria $k): int
    {
        return str_contains(strtolower((string) $k->satuan), 'juta') ? 1000000 : 1;
    }

    public function formatNilai(Kriteria $k, float $nilai): string
    {
        if ($k->kode_kriteria === config('rekomendasi.kode_jenis_kamera')) {
            return config('rekomendasi.label_jenis_kamera')[(int) round($nilai)] ?? (string) $nilai;
        }

        if ($k->kode_kriteria === config('rekomendasi.kode_harga')) {
            return 'Rp ' . number_format($nilai * $this->pembagiSatuan($k), 0, ',', '.');
        }

        $angka = floor($nilai) == $nilai
            ? number_format($nilai, 0, ',', '.')
            : number_format($nilai, 2, ',', '.');

        return trim($angka . ' ' . ($k->satuan ?? ''));
    }
}
