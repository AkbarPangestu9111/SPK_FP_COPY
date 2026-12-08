<?php

namespace App\Services;

/**
 * Perhitungan murni AHP (bobot kriteria) dan SAW (nilai preferensi).
 * Tidak mengakses database. Rumus identik dengan file
 * SPK_AHP_SAW_Rekomendasi_HP.xlsx (sheet "Cara Hitung").
 */
class AhpSawService
{
    public const BATAS_CR = 0.1;

    /**
     * Membangun matriks perbandingan berpasangan A.
     *   a_ij = nilai Saaty (i dibanding j), a_ji = 1 / a_ij, a_ii = 1.
     *
     * @param  array<int,int>  $idKriteria  urutan id_kriteria (baris/kolom matriks)
     * @param  array<int,array{0:int,1:int,2:float}>  $pasangan  [id_1, id_2, nilai]
     * @return array<int,array<int,float>>
     */
    public function bangunMatriks(array $idKriteria, array $pasangan): array
    {
        $idKriteria = array_map('intval', array_values($idKriteria));
        $n = count($idKriteria);
        $posisi = array_flip($idKriteria);
        $a = array_fill(0, $n, array_fill(0, $n, 1.0));

        foreach ($pasangan as $p) {
            $i = $posisi[(int) $p[0]];
            $j = $posisi[(int) $p[1]];
            $nilai = (float) $p[2];
            $a[$i][$j] = $nilai;
            $a[$j][$i] = 1 / $nilai;
        }

        return $a;
    }

    /**
     * AHP: normalisasi matriks, bobot (rata-rata baris), dan uji konsistensi.
     *   S_j  = jumlah kolom j
     *   n_ij = a_ij / S_j
     *   w_i  = rata-rata baris ke-i pada matriks normalisasi
     *   λmax = rata-rata dari (A·w)_i / w_i
     *   CI   = (λmax - n) / (n - 1)
     *   CR   = CI / RI
     *
     * @param  array<int,array<int,float>>  $a  matriks perbandingan berpasangan
     * @param  float  $ri  nilai Indeks Random untuk n = jumlah kriteria
     */
    public function hitungAhp(array $a, float $ri): array
    {
        $n = count($a);

        $jumlahKolom = array_fill(0, $n, 0.0);
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $jumlahKolom[$j] += $a[$i][$j];
            }
        }

        $normal = [];
        $bobot = [];
        for ($i = 0; $i < $n; $i++) {
            $jumlahBaris = 0.0;
            for ($j = 0; $j < $n; $j++) {
                $normal[$i][$j] = $a[$i][$j] / $jumlahKolom[$j];
                $jumlahBaris += $normal[$i][$j];
            }
            $bobot[$i] = $jumlahBaris / $n;
        }

        $aw = [];
        $rasio = [];
        for ($i = 0; $i < $n; $i++) {
            $s = 0.0;
            for ($j = 0; $j < $n; $j++) {
                $s += $a[$i][$j] * $bobot[$j];
            }
            $aw[$i] = $s;
            $rasio[$i] = $s / $bobot[$i];
        }

        $lambdaMax = array_sum($rasio) / $n;
        $ci = $n > 1 ? max(0.0, ($lambdaMax - $n) / ($n - 1)) : 0.0;
        $cr = $ri > 0 ? $ci / $ri : 0.0;

        return [
            'jumlah_kolom' => $jumlahKolom,
            'normal'       => $normal,
            'bobot'        => $bobot,
            'aw'           => $aw,
            'rasio'        => $rasio,
            'lambda_max'   => $lambdaMax,
            'ci'           => $ci,
            'ri'           => $ri,
            'cr'           => $cr,
            'konsisten'    => $cr <= self::BATAS_CR,
        ];
    }

    /**
     * SAW: normalisasi matriks keputusan, nilai preferensi, dan peringkat.
     *   benefit : r_ij = x_ij / max_i(x_ij)
     *   cost    : r_ij = min_i(x_ij) / x_ij
     *   V_i     = Σ_j (w_j · r_ij)
     *
     * @param  array<int,array<int,float>>  $nilai    [id_hp][id_kriteria] => nilai
     * @param  array<int,string>            $atribut  [id_kriteria] => 'benefit'|'cost'
     * @param  array<int,float>             $bobot    [id_kriteria] => bobot
     */
    public function hitungSaw(array $nilai, array $atribut, array $bobot): array
    {
        $maks = [];
        $min = [];
        foreach ($atribut as $idK => $jenis) {
            $kolom = [];
            foreach ($nilai as $baris) {
                $kolom[] = (float) $baris[$idK];
            }
            $maks[$idK] = max($kolom);
            $min[$idK] = min($kolom);
        }

        $normal = [];
        $skor = [];
        foreach ($nilai as $idHp => $baris) {
            $v = 0.0;
            foreach ($atribut as $idK => $jenis) {
                $x = (float) $baris[$idK];

                if ($jenis === 'cost') {
                    $r = $x > 0 ? $min[$idK] / $x : 0.0;
                } else {
                    $r = $maks[$idK] > 0 ? $x / $maks[$idK] : 0.0;
                }

                $r = round($r, 6);
                $normal[$idHp][$idK] = $r;
                $v += $bobot[$idK] * $r;
            }
            $skor[$idHp] = round($v, 6);
        }

        // Peringkat kompetisi: 1 + jumlah alternatif dengan V lebih besar.
        $peringkat = [];
        foreach ($skor as $idHp => $v) {
            $lebihBesar = 0;
            foreach ($skor as $v2) {
                if ($v2 > $v) {
                    $lebihBesar++;
                }
            }
            $peringkat[$idHp] = $lebihBesar + 1;
        }

        return [
            'maks'      => $maks,
            'min'       => $min,
            'normal'    => $normal,
            'skor'      => $skor,
            'peringkat' => $peringkat,
        ];
    }
}
