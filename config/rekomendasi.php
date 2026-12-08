<?php

/*
|--------------------------------------------------------------------------
| Konfigurasi fitur rekomendasi smartphone (AHP + SAW)
|--------------------------------------------------------------------------
| Salin ke: config/rekomendasi.php
| Setelah mengubah file ini jalankan: php artisan config:clear
*/

return [

    // Kode kriteria harga (atribut cost). Dipakai untuk filter budget.
    'kode_harga' => 'C1',

    // Kode kriteria jenis kamera (nilai berupa skor) dan label tampilannya.
    'kode_jenis_kamera'  => 'C6',
    'label_jenis_kamera' => [1 => 'Single', 2 => 'Dual', 3 => 'Triple', 4 => 'Quad'],

    // Batas pada rekomendasi kustom.
    'kustom' => [
        'min_kriteria'  => 2,
        'maks_kriteria' => 6,
    ],

    // Jumlah smartphone yang ditampilkan pada halaman hasil.
    'jumlah_hasil_tampil' => 5,

    // Jumlah riwayat per tipe yang ditampilkan pada beranda.
    'jumlah_riwayat_beranda' => 5,

    // Jumlah minimal smartphone yang lolos filter agar perankingan dapat dihitung.
    'minimal_kandidat' => 2,

    /*
    |----------------------------------------------------------------------
    | Paket bobot bawaan per jenis HP
    |----------------------------------------------------------------------
    | Kunci = nama_jenis pada tabel jenis_hp (harus sama persis).
    | 'perbandingan' = matriks perbandingan berpasangan AHP (segitiga atas),
    | skala Saaty. Format 'Ca-Cb' => nilai: kriteria Ca dibanding Cb.
    |   nilai > 1 : Ca lebih penting dari Cb
    |   nilai < 1 : Cb lebih penting dari Ca (mis. 1/3)
    |
    | Kode kriteria: C1 Harga (cost), C2 RAM, C3 Penyimpanan, C4 Baterai,
    |                C5 Kamera MP, C6 Jenis Kamera.
    |
    | Urutan kepentingan hasil perhitungan:
    |   Flagship  : C5 > C2 > C3 > C6 > C4 > C1   (CR = 0,0143)
    |   Gaming    : C2 > C4 > C1 > C3 > C5 > C6   (CR = 0,0092)
    |   Fotografi : C5 > C1 > C6 > C3 > C4 > C2   (CR = 0,0179)
    */
    'paket' => [

        'Flagship' => [
            'perbandingan' => [
                'C1-C2' => 1/4, 'C1-C3' => 1/2, 'C1-C4' => 1/2, 'C1-C5' => 1/4, 'C1-C6' => 1/2,
                'C2-C3' => 2,   'C2-C4' => 2,   'C2-C5' => 1/2, 'C2-C6' => 2,
                'C3-C4' => 2,   'C3-C5' => 1/3, 'C3-C6' => 1,
                'C4-C5' => 1/3, 'C4-C6' => 1,
                'C5-C6' => 3,
            ],
        ],

        'Gaming' => [
            'perbandingan' => [
                'C1-C2' => 1/2, 'C1-C3' => 2,   'C1-C4' => 1,   'C1-C5' => 2,   'C1-C6' => 5,
                'C2-C3' => 3,   'C2-C4' => 1,   'C2-C5' => 4,   'C2-C6' => 8,
                'C3-C4' => 1/2, 'C3-C5' => 2,   'C3-C6' => 3,
                'C4-C5' => 3,   'C4-C6' => 6,
                'C5-C6' => 2,
            ],
        ],

        'Fotografi' => [
            'perbandingan' => [
                'C1-C2' => 5,   'C1-C3' => 3,   'C1-C4' => 3,   'C1-C5' => 1/2, 'C1-C6' => 2,
                'C2-C3' => 1/3, 'C2-C4' => 1/2, 'C2-C5' => 1/7, 'C2-C6' => 1/4,
                'C3-C4' => 2,   'C3-C5' => 1/4, 'C3-C6' => 1/2,
                'C4-C5' => 1/4, 'C4-C6' => 1/2,
                'C5-C6' => 3,
            ],
        ],

    ],
];
