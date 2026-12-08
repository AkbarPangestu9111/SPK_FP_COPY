@extends('layouts.app')

@section('title', 'Rekomendasi Smartphone')

@section('content')

@php
    $labelSkala = [
        1 => 'Kurang penting',
        2 => 'Cukup penting',
        3 => 'Penting',
        4 => 'Sangat penting',
        5 => 'Paling penting',
    ];
    $minKriteria = (int) config('rekomendasi.kustom.min_kriteria', 2);
    $maksKriteria = (int) config('rekomendasi.kustom.maks_kriteria', 6);
@endphp

<section class="mx-auto max-w-7xl px-6 py-16">

    <div class="mb-10 max-w-2xl">
        <span class="text-sm font-semibold text-blue-600">
            SMARTPHONE RECOMMENDATION
        </span>

        <h1 class="mt-3 text-4xl font-bold tracking-tight text-slate-900">
            Temukan Smartphone yang Tepat untukmu
        </h1>

        <p class="mt-4 leading-relaxed text-slate-500">
            Pilih salah satu dari dua cara rekomendasi. Sistem menghitung
            bobot kriteria dengan AHP dan peringkat smartphone dengan SAW.
        </p>
    </div>

    {{-- Pesan kesalahan --}}
    @if ($errors->any())
        <div class="mb-8 rounded-xl border border-red-200 bg-red-50 p-5">
            <p class="text-sm font-semibold text-red-700">Rekomendasi belum dapat diproses:</p>
            <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-red-600">
                @foreach ($errors->all() as $pesan)
                    <li>{{ $pesan }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Pilihan tipe rekomendasi --}}
    <div class="mb-8 grid gap-4 md:grid-cols-2">

        <button type="button" data-tab="jenis"
                class="tab-btn rounded-2xl border-2 p-6 text-left transition">
            <span class="text-xs font-semibold uppercase tracking-wider text-blue-600">Tipe 1</span>
            <span class="mt-1 block text-lg font-bold text-slate-900">Berdasarkan Jenis HP</span>
            <span class="mt-1 block text-sm text-slate-500">
                Pilih jenis HP. Urutan kepentingan kriteria sudah ditentukan dalam paket bawaan.
            </span>
        </button>

        <button type="button" data-tab="kustom"
                class="tab-btn rounded-2xl border-2 p-6 text-left transition">
            <span class="text-xs font-semibold uppercase tracking-wider text-blue-600">Tipe 2</span>
            <span class="mt-1 block text-lg font-bold text-slate-900">Kustom Kriteria</span>
            <span class="mt-1 block text-sm text-slate-500">
                Pilih sendiri kriteria seperti RAM atau harga dan atur tingkat kepentingannya.
            </span>
        </button>

    </div>

    {{-- ============================ TIPE 1: JENIS HP ============================ --}}
    <div id="panel-jenis" class="hidden rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">

        <form method="POST" action="{{ route('rekomendasi.jenis') }}">
            @csrf
            <input type="hidden" name="tipe" value="jenis">

            <h2 class="text-xl font-bold text-slate-900">Pilih Jenis HP</h2>
            <p class="mt-2 text-sm text-slate-500">
                Setiap jenis memakai paket bobot kriteria sendiri. Daftar di bawah menunjukkan
                urutan kepentingan dan bobot hasil perhitungan AHP.
            </p>

            <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">

                @foreach ($jenis as $j)
                    @php
                        $info = $paket[$j->id_jenis] ?? ['tersedia' => false];
                        $total = $jumlahHp[$j->id_jenis] ?? 0;
                    @endphp

                    <label class="flex items-start gap-3 rounded-xl border border-slate-200 p-5 transition
                                  {{ $info['tersedia'] ? 'cursor-pointer hover:border-blue-500 hover:bg-blue-50' : 'cursor-not-allowed opacity-60' }}">

                        <input
                            type="radio"
                            name="id_jenis"
                            value="{{ $j->id_jenis }}"
                            class="mt-1 h-4 w-4 accent-blue-600"
                            @checked((string) old('id_jenis') === (string) $j->id_jenis)
                            @disabled(! $info['tersedia'])
                        >

                        <div class="flex-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-semibold text-slate-900">{{ $j->nama_jenis }}</span>
                                <span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-600">
                                    {{ $total }} HP
                                </span>
                            </div>

                            @if ($j->keterangan)
                                <p class="mt-1 text-xs text-slate-500">{{ $j->keterangan }}</p>
                            @endif

                            @if ($info['tersedia'])
                                <p class="mt-4 text-xs font-semibold text-slate-600">Urutan kepentingan</p>
                                <ol class="mt-2 space-y-1.5 text-xs">
                                    @foreach ($info['urutan'] as $i => $u)
                                        <li class="flex items-center justify-between gap-2">
                                            <span class="text-slate-700">{{ $i + 1 }}. {{ $u['nama'] }}</span>
                                            <span class="font-semibold text-blue-600">
                                                {{ number_format($u['bobot'] * 100, 1, ',', '.') }}%
                                            </span>
                                        </li>
                                    @endforeach
                                </ol>
                            @else
                                <p class="mt-4 text-xs text-slate-400">Paket bobot belum tersedia.</p>
                            @endif
                        </div>
                    </label>
                @endforeach

            </div>

            @include('rekomendasi._filter', ['prefix' => 'jenis', 'brand' => $brand])

            <div class="mt-10 border-t border-slate-100 pt-6">
                <button type="submit"
                        class="rounded-xl bg-blue-600 px-10 py-4 font-semibold text-white shadow-sm transition hover:bg-blue-700">
                    Cari Rekomendasi Smartphone
                </button>
            </div>
        </form>
    </div>

    {{-- ============================ TIPE 2: KUSTOM ============================ --}}
    <div id="panel-kustom" class="hidden rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">

        <form method="POST" action="{{ route('rekomendasi.kustom') }}" id="form-kustom">
            @csrf
            <input type="hidden" name="tipe" value="kustom">

            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">Kustom Kriteria</h2>
                    <p class="mt-2 text-sm text-slate-500">
                        Centang kriteria yang dipertimbangkan, lalu atur skala kepentingan 1 sampai 5.
                    </p>
                </div>

                <span class="rounded-full bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-600">
                    Pilih {{ $minKriteria }} sampai {{ $maksKriteria }} kriteria
                    (dipilih: <span id="jumlah-dipilih">0</span>)
                </span>
            </div>

            <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">

                @foreach ($kriteria as $k)
                    @php
                        $dipilih = in_array((int) $k->id_kriteria, array_map('intval', (array) old('kriteria', [])), true);
                        $skalaLama = (int) old('skala.' . $k->id_kriteria, 3);
                    @endphp

                    <div data-kriteria class="rounded-xl border border-slate-200 p-4 transition hover:border-blue-300">

                        <label class="flex cursor-pointer items-start gap-3">
                            <input
                                type="checkbox"
                                name="kriteria[]"
                                value="{{ $k->id_kriteria }}"
                                class="kriteria-cb mt-1 h-4 w-4 accent-blue-600"
                                @checked($dipilih)
                            >
                            <span>
                                <span class="block text-sm font-semibold text-slate-800">{{ $k->nama_kriteria }}</span>
                                <span class="block text-xs text-slate-500">
                                    {{ $k->atribut === 'cost' ? 'Makin kecil makin baik' : 'Makin besar makin baik' }}
                                </span>
                            </span>
                        </label>

                        <div class="skala-box mt-4 {{ $dipilih ? '' : 'hidden' }}">
                            <label class="mb-1 block text-xs font-semibold text-slate-600">Skala kepentingan</label>

                            <select
                                name="skala[{{ $k->id_kriteria }}]"
                                class="skala-select w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                                @disabled(! $dipilih)
                            >
                                @foreach ($labelSkala as $angka => $label)
                                    <option value="{{ $angka }}" @selected($skalaLama === $angka)>
                                        {{ $angka }} - {{ $label }}
                                    </option>
                                @endforeach
                            </select>

                            <p class="mt-2 text-xs text-slate-500">
                                Bobot:
                                <span class="bobot-preview font-semibold text-blue-600">-</span>
                            </p>
                        </div>
                    </div>
                @endforeach

            </div>

            <p id="pesan-kriteria" class="mt-3 hidden text-sm text-red-500"></p>

            <p class="mt-4 text-xs leading-relaxed text-slate-500">
                Matriks perbandingan AHP dibentuk dari rasio skala (a<sub>ij</sub> = skala<sub>i</sub> / skala<sub>j</sub>),
                sehingga selalu konsisten (CR = 0). Bobot akhir = skala kriteria / jumlah seluruh skala.
            </p>

            @include('rekomendasi._filter', [
                'prefix' => 'kustom',
                'brand' => $brand,
                'jenis' => $jenis,
                'denganJenis' => true,
            ])

            <div class="mt-10 border-t border-slate-100 pt-6">
                <button type="submit"
                        class="rounded-xl bg-blue-600 px-10 py-4 font-semibold text-white shadow-sm transition hover:bg-blue-700">
                    Cari Rekomendasi Smartphone
                </button>
            </div>
        </form>
    </div>

</section>

{{-- JavaScript: tab, pemilihan kriteria kustom, dan pratinjau bobot --}}
<script>
    (function () {
        var MIN = {{ $minKriteria }};
        var MAKS = {{ $maksKriteria }};

        /* ----- Tab tipe rekomendasi ----- */
        function setTab(nama) {
            ['jenis', 'kustom'].forEach(function (n) {
                var aktif = (n === nama);
                document.getElementById('panel-' + n).classList.toggle('hidden', !aktif);

                var tombol = document.querySelector('[data-tab="' + n + '"]');
                tombol.classList.toggle('border-blue-600', aktif);
                tombol.classList.toggle('bg-blue-50', aktif);
                tombol.classList.toggle('border-slate-200', !aktif);
                tombol.classList.toggle('bg-white', !aktif);
            });
        }

        document.querySelectorAll('.tab-btn').forEach(function (tombol) {
            tombol.addEventListener('click', function () {
                setTab(tombol.getAttribute('data-tab'));
            });
        });

        setTab(@json(old('tipe', 'jenis')));

        /* ----- Kriteria kustom ----- */
        var kartu = document.querySelectorAll('[data-kriteria]');
        var pesan = document.getElementById('pesan-kriteria');

        function perbarui() {
            var total = 0;
            var jumlah = 0;

            kartu.forEach(function (k) {
                if (k.querySelector('.kriteria-cb').checked) {
                    total += parseInt(k.querySelector('.skala-select').value, 10);
                    jumlah++;
                }
            });

            kartu.forEach(function (k) {
                var cb = k.querySelector('.kriteria-cb');
                var sel = k.querySelector('.skala-select');

                k.querySelector('.skala-box').classList.toggle('hidden', !cb.checked);
                sel.disabled = !cb.checked;

                k.querySelector('.bobot-preview').textContent = (cb.checked && total > 0)
                    ? (parseInt(sel.value, 10) / total * 100).toFixed(1).replace('.', ',') + '%'
                    : '-';
            });

            document.getElementById('jumlah-dipilih').textContent = jumlah;
        }

        kartu.forEach(function (k) {
            var cb = k.querySelector('.kriteria-cb');

            cb.addEventListener('change', function () {
                var terpilih = document.querySelectorAll('.kriteria-cb:checked').length;

                if (terpilih > MAKS) {
                    cb.checked = false;
                    pesan.textContent = 'Kamu hanya dapat memilih maksimal ' + MAKS + ' kriteria.';
                    pesan.classList.remove('hidden');
                } else {
                    pesan.classList.add('hidden');
                }

                perbarui();
            });

            k.querySelector('.skala-select').addEventListener('change', perbarui);
        });

        document.getElementById('form-kustom').addEventListener('submit', function (e) {
            if (document.querySelectorAll('.kriteria-cb:checked').length < MIN) {
                e.preventDefault();
                pesan.textContent = 'Pilih minimal ' + MIN + ' kriteria.';
                pesan.classList.remove('hidden');
            }
        });

        perbarui();
    })();
</script>

@endsection
