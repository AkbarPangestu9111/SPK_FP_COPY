{{--
    Filter bersama untuk kedua tipe rekomendasi.
    Variabel: $prefix (string), $brand (Collection), $denganJenis (bool, opsional), $jenis (Collection, opsional)
--}}
@php
    $denganJenis = $denganJenis ?? false;
    $kolom = $denganJenis ? 'md:grid-cols-3' : 'md:grid-cols-2';
@endphp

<div class="mt-8 grid gap-6 {{ $kolom }}">

    @if ($denganJenis)
        {{-- Filter jenis (opsional, khusus tipe kustom) --}}
        <div>
            <label class="mb-2 block text-sm font-semibold text-slate-700">
                Jenis HP (opsional)
            </label>

            <select name="id_jenis"
                    class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-blue-500">
                <option value="">Semua Jenis</option>
                @foreach ($jenis as $j)
                    <option value="{{ $j->id_jenis }}" @selected((string) old('id_jenis') === (string) $j->id_jenis)>
                        {{ $j->nama_jenis }}
                    </option>
                @endforeach
            </select>
        </div>
    @endif

    {{-- Pilih Brand --}}
    <div>
        <label class="mb-2 block text-sm font-semibold text-slate-700">
            Pilih Brand
        </label>

        <select name="id_brand"
                class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-blue-500">
            <option value="">Semua Brand</option>
            @foreach ($brand as $b)
                <option value="{{ $b->id_brand }}" @selected((string) old('id_brand') === (string) $b->id_brand)>
                    {{ $b->nama_brand }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Budget Maksimal --}}
    <div>
        <label class="mb-2 block text-sm font-semibold text-slate-700">
            Budget Maksimal
        </label>

        <div class="relative">
            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-500">
                Rp :
            </span>

            <input
                type="text"
                id="budget_max_{{ $prefix }}"
                name="budget_max"
                value="{{ old('budget_max') }}"
                inputmode="numeric"
                autocomplete="off"
                placeholder="Kosongkan bila tanpa batas"
                oninput="this.value = this.value.replace(/\D/g, '').replace(/\B(?=(\d{3})+(?!\d))/g, '.')"
                class="w-full rounded-lg border border-slate-300 py-3 pl-12 pr-4 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
            >
        </div>
    </div>

</div>
