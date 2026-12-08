@extends('layouts.app')

@section('title', 'Hasil Rekomendasi Smartphone')

@section('content')

@php
    $f = fn ($x, $d = 4) => number_format((float) $x, $d, ',', '.');
    $topN = (int) config('rekomendasi.jumlah_hasil_tampil', 5);
    $namaTipe = $proses->tipe_rekomendasi === 'jenis' ? 'Berdasarkan Jenis HP' : 'Kustom Kriteria';

    $warnaKategori = function (string $nama) {
        return match (true) {
            str_starts_with($nama, 'Sangat') => 'bg-green-50 text-green-700',
            str_starts_with($nama, 'Cukup')  => 'bg-amber-50 text-amber-700',
            str_starts_with($nama, 'Kurang') => 'bg-red-50 text-red-700',
            default                          => 'bg-blue-50 text-blue-700',
        };
    };

    $hasilPerId = $hasil->sortBy('id_hp');
    $jumlahKriteria = count($ids);

    $feedback = \App\Models\Feedback::where('id_proses', $proses->id_proses)
    ->where('id_pengguna', auth()->id())
    ->first();
@endphp

<section class="mx-auto max-w-7xl px-6 py-16">

    <a href="{{ route('rekomendasi.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">
        &larr; Rekomendasi baru
    </a>

    {{-- Judul --}}
    <div class="mb-6 mt-4 max-w-2xl">
        <span class="text-sm font-semibold uppercase text-blue-600">
            Hasil Rekomendasi &middot; {{ $namaTipe }}
        </span>

        <h1 class="mt-3 text-4xl font-bold tracking-tight text-slate-900">
            Smartphone Terbaik untukmu
        </h1>

        <p class="mt-4 leading-relaxed text-slate-500">
            {{ $hasil->count() }} smartphone dihitung dengan {{ $jumlahKriteria }} kriteria.
            Berikut {{ min($topN, $hasil->count()) }} peringkat teratas.
        </p>
    </div>

    {{-- Ringkasan filter --}}
    <div class="mb-10 flex flex-wrap gap-2 text-xs font-medium">
        @if ($proses->jenis)
            <span class="rounded-full bg-blue-50 px-3 py-1.5 text-blue-700">
                Jenis: {{ $proses->jenis->nama_jenis }}
            </span>
        @endif

        <span class="rounded-full bg-slate-100 px-3 py-1.5 text-slate-700">
            Brand: {{ $proses->brand?->nama_brand ?? 'Semua' }}
        </span>

        <span class="rounded-full bg-slate-100 px-3 py-1.5 text-slate-700">
            Budget: {{ $proses->budget_max ? 'Rp ' . number_format($proses->budget_max, 0, ',', '.') : 'Tanpa batas' }}
        </span>

        <span class="rounded-full bg-slate-100 px-3 py-1.5 text-slate-700">
            Tanggal: {{ $proses->tanggal?->format('d/m/Y H:i') }}
        </span>

        <span class="rounded-full px-3 py-1.5 {{ $ahp['konsisten'] ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-700' }}">
            CR = {{ $f($ahp['cr']) }} ({{ $ahp['konsisten'] ? 'konsisten' : 'tidak konsisten' }})
        </span>
    </div>

    {{-- Bobot kriteria yang dipakai --}}
    <div class="mb-10 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-sm font-semibold text-slate-700">Bobot kriteria (hasil AHP)</h2>

        <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($kriteria as $i => $k)
                <div>
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-slate-600">{{ $k->nama_kriteria }}</span>
                        <span class="font-semibold text-blue-600">{{ $f($bobot[$k->id_kriteria] * 100, 1) }}%</span>
                    </div>
                    <div class="mt-1 h-2 rounded-full bg-slate-100">
                        <div class="h-2 rounded-full bg-blue-600"
                             style="width: {{ min(100, $bobot[$k->id_kriteria] * 100) }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Peringkat teratas --}}
    <div class="space-y-4">
        @foreach ($hasil->take($topN) as $h)
            @php
                $skor = (float) $h->nilai_preferensi;
                $juara = ((int) $h->peringkat) === 1;
            @endphp

            <div class="rounded-2xl border {{ $juara ? 'border-blue-300' : 'border-slate-200' }} bg-white p-6 shadow-sm">

                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl text-xl font-extrabold
                                    {{ $juara ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-700' }}">
                            #{{ $h->peringkat }}
                        </div>

                        <div>
                            <h3 class="text-lg font-bold text-slate-900">
                                {{ $h->hp->brand->nama_brand }} {{ $h->hp->nama_hp }}
                            </h3>
                            <p class="text-sm text-slate-500">
                                {{ $h->hp->jenis->nama_jenis }}
                                @if ($h->hp->tahun_rilis)
                                    &middot; rilis {{ $h->hp->tahun_rilis }}
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="text-right">
                        <p class="text-xs text-slate-500">Nilai preferensi (V)</p>
                        <p class="text-2xl font-extrabold text-blue-600">{{ $f($skor) }}</p>
                        <span class="mt-1 inline-block rounded-lg px-3 py-1 text-xs font-semibold {{ $warnaKategori($h->kategori->nama_kategori) }}">
                            {{ $h->kategori->nama_kategori }}
                        </span>
                    </div>
                </div>

                <div class="mt-5 h-2 rounded-full bg-slate-100">
                    <div class="h-2 rounded-full bg-blue-600" style="width: {{ min(100, $skor * 100) }}%"></div>
                </div>

                <dl class="mt-5 grid gap-4 text-sm sm:grid-cols-3 lg:grid-cols-6">
                    @foreach ($spesifikasi[$h->id_hp] ?? [] as $s)
                        <div>
                            <dt class="text-xs text-slate-500">{{ $s['nama'] }}</dt>
                            <dd class="font-semibold text-slate-800">{{ $s['nilai'] }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        @endforeach
    </div>

    {{-- Peringkat lengkap --}}
    <div class="mt-10 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold text-slate-900">Peringkat Lengkap</h2>

        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-slate-200 text-xs uppercase text-slate-500">
                        <th class="py-2 pr-4">Peringkat</th>
                        <th class="py-2 pr-4">Smartphone</th>
                        <th class="py-2 pr-4">Nilai V</th>
                        <th class="py-2">Kategori</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($hasil as $h)
                        <tr class="border-b border-slate-100">
                            <td class="py-2 pr-4 font-semibold text-slate-800">{{ $h->peringkat }}</td>
                            <td class="py-2 pr-4 text-slate-700">{{ $h->hp->brand->nama_brand }} {{ $h->hp->nama_hp }}</td>
                            <td class="py-2 pr-4 font-semibold text-blue-600">{{ $f($h->nilai_preferensi) }}</td>
                            <td class="py-2 text-slate-600">{{ $h->kategori->nama_kategori }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- ===================== DETAIL PERHITUNGAN ===================== --}}
    <div class="mt-10">
        <h2 class="text-lg font-bold text-slate-900">Detail Perhitungan</h2>
        <p class="mt-1 text-sm text-slate-500">
            Seluruh langkah AHP dan SAW untuk memeriksa kebenaran perhitungan.
        </p>

        {{-- 1. Matriks perbandingan berpasangan --}}
        <details class="mt-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <summary class="cursor-pointer text-sm font-semibold text-slate-800">
                1. Matriks Perbandingan Berpasangan (A) dan Jumlah Kolom
            </summary>

            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-center text-xs">
                    <thead>
                        <tr class="bg-slate-50 text-slate-600">
                            <th class="px-3 py-2 text-left">Kriteria</th>
                            @foreach ($kriteria as $k)
                                <th class="px-3 py-2">{{ $k->kode_kriteria }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($kriteria as $i => $ki)
                            <tr class="border-b border-slate-100">
                                <td class="px-3 py-2 text-left text-slate-700">{{ $ki->kode_kriteria }} - {{ $ki->nama_kriteria }}</td>
                                @foreach ($kriteria as $j => $kj)
                                    <td class="px-3 py-2">{{ $f($matriks[$i][$j]) }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                        <tr class="bg-slate-50 font-semibold">
                            <td class="px-3 py-2 text-left">Jumlah kolom</td>
                            @foreach ($kriteria as $j => $kj)
                                <td class="px-3 py-2">{{ $f($ahp['jumlah_kolom'][$j]) }}</td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>
            <p class="mt-3 text-xs text-slate-500">
                a<sub>ij</sub> = nilai perbandingan; a<sub>ji</sub> = 1 / a<sub>ij</sub>; S<sub>j</sub> = &Sigma; a<sub>ij</sub>
            </p>
        </details>

        {{-- 2. Normalisasi AHP dan bobot --}}
        <details class="mt-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <summary class="cursor-pointer text-sm font-semibold text-slate-800">
                2. Normalisasi Matriks, Bobot, dan Uji Konsistensi
            </summary>

            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-center text-xs">
                    <thead>
                        <tr class="bg-slate-50 text-slate-600">
                            <th class="px-3 py-2 text-left">Kriteria</th>
                            @foreach ($kriteria as $k)
                                <th class="px-3 py-2">{{ $k->kode_kriteria }}</th>
                            @endforeach
                            <th class="px-3 py-2">Bobot (w)</th>
                            <th class="px-3 py-2">A &times; w</th>
                            <th class="px-3 py-2">(A&times;w) / w</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($kriteria as $i => $ki)
                            <tr class="border-b border-slate-100">
                                <td class="px-3 py-2 text-left text-slate-700">{{ $ki->kode_kriteria }} - {{ $ki->nama_kriteria }}</td>
                                @foreach ($kriteria as $j => $kj)
                                    <td class="px-3 py-2">{{ $f($ahp['normal'][$i][$j]) }}</td>
                                @endforeach
                                <td class="px-3 py-2 font-semibold text-blue-600">{{ $f($ahp['bobot'][$i]) }}</td>
                                <td class="px-3 py-2">{{ $f($ahp['aw'][$i]) }}</td>
                                <td class="px-3 py-2">{{ $f($ahp['rasio'][$i]) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4 grid gap-3 text-sm sm:grid-cols-5">
                <div class="rounded-xl bg-slate-50 p-3"><p class="text-xs text-slate-500">n</p><p class="font-semibold">{{ $jumlahKriteria }}</p></div>
                <div class="rounded-xl bg-slate-50 p-3"><p class="text-xs text-slate-500">&lambda; maks</p><p class="font-semibold">{{ $f($ahp['lambda_max']) }}</p></div>
                <div class="rounded-xl bg-slate-50 p-3"><p class="text-xs text-slate-500">CI</p><p class="font-semibold">{{ $f($ahp['ci']) }}</p></div>
                <div class="rounded-xl bg-slate-50 p-3"><p class="text-xs text-slate-500">RI</p><p class="font-semibold">{{ $f($ahp['ri'], 2) }}</p></div>
                <div class="rounded-xl bg-slate-50 p-3"><p class="text-xs text-slate-500">CR</p><p class="font-semibold">{{ $f($ahp['cr']) }}</p></div>
            </div>

            <p class="mt-3 text-xs text-slate-500">
                n<sub>ij</sub> = a<sub>ij</sub> / S<sub>j</sub>; w<sub>i</sub> = rata-rata baris;
                &lambda;maks = rata-rata (A&times;w)<sub>i</sub> / w<sub>i</sub>;
                CI = (&lambda;maks &minus; n) / (n &minus; 1); CR = CI / RI.
                Konsisten bila CR &le; 0,1.
            </p>
        </details>

        {{-- 3. Matriks keputusan --}}
        <details class="mt-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <summary class="cursor-pointer text-sm font-semibold text-slate-800">
                3. Matriks Keputusan (X)
            </summary>

            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-center text-xs">
                    <thead>
                        <tr class="bg-slate-50 text-slate-600">
                            <th class="px-3 py-2 text-left">Smartphone</th>
                            @foreach ($kriteria as $k)
                                <th class="px-3 py-2">{{ $k->kode_kriteria }}<br><span class="font-normal">{{ $k->atribut }}</span></th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($hasilPerId as $h)
                            <tr class="border-b border-slate-100">
                                <td class="px-3 py-2 text-left text-slate-700">{{ $h->hp->brand->nama_brand }} {{ $h->hp->nama_hp }}</td>
                                @foreach ($kriteria as $k)
                                    <td class="px-3 py-2">{{ $f($nilai[$h->id_hp][$k->id_kriteria] ?? 0, 2) }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                        <tr class="bg-slate-50 font-semibold">
                            <td class="px-3 py-2 text-left">Nilai maks</td>
                            @foreach ($kriteria as $k)
                                <td class="px-3 py-2">{{ $f($maks[$k->id_kriteria], 2) }}</td>
                            @endforeach
                        </tr>
                        <tr class="bg-slate-50 font-semibold">
                            <td class="px-3 py-2 text-left">Nilai min</td>
                            @foreach ($kriteria as $k)
                                <td class="px-3 py-2">{{ $f($min[$k->id_kriteria], 2) }}</td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>
            <p class="mt-3 text-xs text-slate-500">
                Nilai maks dan min dihitung hanya dari smartphone yang lolos filter pada proses ini.
                Harga dalam satuan pada database; jenis kamera berupa skor (Single=1, Dual=2, Triple=3, Quad=4).
            </p>
        </details>

        {{-- 4. Normalisasi SAW --}}
        <details class="mt-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <summary class="cursor-pointer text-sm font-semibold text-slate-800">
                4. Normalisasi SAW (R)
            </summary>

            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-center text-xs">
                    <thead>
                        <tr class="bg-slate-50 text-slate-600">
                            <th class="px-3 py-2 text-left">Smartphone</th>
                            @foreach ($kriteria as $k)
                                <th class="px-3 py-2">{{ $k->kode_kriteria }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($hasilPerId as $h)
                            <tr class="border-b border-slate-100">
                                <td class="px-3 py-2 text-left text-slate-700">{{ $h->hp->brand->nama_brand }} {{ $h->hp->nama_hp }}</td>
                                @foreach ($kriteria as $k)
                                    <td class="px-3 py-2">{{ $f($normal[$h->id_hp][$k->id_kriteria] ?? 0) }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <p class="mt-3 text-xs text-slate-500">
                Benefit: r<sub>ij</sub> = x<sub>ij</sub> / maks<sub>j</sub>.
                Cost: r<sub>ij</sub> = min<sub>j</sub> / x<sub>ij</sub>.
            </p>
        </details>

        {{-- 5. Nilai preferensi --}}
        <details class="mt-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <summary class="cursor-pointer text-sm font-semibold text-slate-800">
                5. Nilai Preferensi (V = &Sigma; w &times; r)
            </summary>

            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-center text-xs">
                    <thead>
                        <tr class="bg-slate-50 text-slate-600">
                            <th class="px-3 py-2 text-left">Smartphone</th>
                            @foreach ($kriteria as $k)
                                <th class="px-3 py-2">w &times; r {{ $k->kode_kriteria }}</th>
                            @endforeach
                            <th class="px-3 py-2">V</th>
                            <th class="px-3 py-2">Peringkat</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b border-slate-100 bg-slate-50 font-semibold">
                            <td class="px-3 py-2 text-left">Bobot (w)</td>
                            @foreach ($kriteria as $k)
                                <td class="px-3 py-2">{{ $f($bobot[$k->id_kriteria]) }}</td>
                            @endforeach
                            <td class="px-3 py-2"></td>
                            <td class="px-3 py-2"></td>
                        </tr>
                        @foreach ($hasil as $h)
                            <tr class="border-b border-slate-100">
                                <td class="px-3 py-2 text-left text-slate-700">{{ $h->hp->brand->nama_brand }} {{ $h->hp->nama_hp }}</td>
                                @foreach ($kriteria as $k)
                                    <td class="px-3 py-2">{{ $f(($normal[$h->id_hp][$k->id_kriteria] ?? 0) * $bobot[$k->id_kriteria]) }}</td>
                                @endforeach
                                <td class="px-3 py-2 font-semibold text-blue-600">{{ $f($h->nilai_preferensi) }}</td>
                                <td class="px-3 py-2 font-semibold">{{ $h->peringkat }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </details>
    </div>

{{-- ===================== RATING ===================== --}}
<div class="mt-10 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
    <h2 class="text-lg font-bold text-slate-900">Apakah hasil rekomendasi ini membantu?</h2>
    <p class="mt-1 text-sm text-slate-500">Penilaianmu membantu kami meningkatkan kualitas sistem.</p>

    @if (session('feedback_sukses'))
        <div class="mt-4 rounded-xl bg-green-50 px-4 py-3 text-sm font-medium text-green-700">
            {{ session('feedback_sukses') }}
        </div>
    @endif

    <form method="POST" action="{{ route('feedback.store', $proses->id_proses) }}" class="mt-5">
        @csrf

        <div class="flex flex-wrap gap-3">
            {{-- Like --}}
            <label class="cursor-pointer">
                <input type="radio" name="rating" value="like" class="peer sr-only"
                       {{ old('rating', $feedback?->rating) === 'like' ? 'checked' : '' }}>
                <span class="flex items-center gap-2 rounded-xl border border-slate-300 px-6 py-3 text-sm font-semibold text-slate-700 transition
                             hover:bg-slate-50 peer-checked:border-green-500 peer-checked:bg-green-50 peer-checked:text-green-700">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M14 9V5a3 3 0 00-3-3l-4 9v11h11.28a2 2 0 002-1.7l1.38-9a2 2 0 00-2-2.3H14zM7 22H4a2 2 0 01-2-2v-7a2 2 0 012-2h3"/>
                    </svg>
                    Membantu
                </span>
            </label>

            {{-- Dislike --}}
            <label class="cursor-pointer">
                <input type="radio" name="rating" value="dislike" class="peer sr-only"
                       {{ old('rating', $feedback?->rating) === 'dislike' ? 'checked' : '' }}>
                <span class="flex items-center gap-2 rounded-xl border border-slate-300 px-6 py-3 text-sm font-semibold text-slate-700 transition
                             hover:bg-slate-50 peer-checked:border-red-500 peer-checked:bg-red-50 peer-checked:text-red-700">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M10 15v4a3 3 0 003 3l4-9V2H5.72a2 2 0 00-2 1.7l-1.38 9a2 2 0 002 2.3H10zM17 2h2.67A2.31 2.31 0 0122 4v7a2.31 2.31 0 01-2.33 2H17"/>
                    </svg>
                    Tidak Membantu
                </span>
            </label>
        </div>

        @error('rating')
            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
        @enderror

        <div class="mt-5">
            <label for="saran" class="text-sm font-medium text-slate-700">Saran (opsional)</label>
            <textarea id="saran" name="saran" rows="3" maxlength="1000"
                      placeholder="Tulis masukan atau saran untuk sistem ini..."
                      class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-700
                             focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">{{ old('saran', $feedback?->saran) }}</textarea>
            @error('saran')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit"
                class="mt-5 rounded-xl bg-blue-600 px-8 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">
            {{ $feedback ? 'Perbarui Penilaian' : 'Kirim Penilaian' }}
        </button>
    </form>
</div>

    {{-- Tombol --}}
    <div class="mt-10 flex flex-wrap gap-4">
        <a href="{{ route('rekomendasi.index') }}"
           class="rounded-xl bg-blue-600 px-8 py-3.5 font-semibold text-white shadow-sm transition hover:bg-blue-700">
            Rekomendasi Baru
        </a>

        <a href="{{ route('home') }}#riwayat"
           class="rounded-xl border border-slate-300 px-8 py-3.5 font-semibold text-slate-700 transition hover:bg-slate-50">
            Lihat Riwayat
        </a>
    </div>

</section>

@endsection
