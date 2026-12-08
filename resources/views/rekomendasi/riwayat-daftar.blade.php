{{--
    Daftar kartu riwayat rekomendasi.
    Variabel: $items (array dari RekomendasiService::riwayatBeranda), $kosong (teks bila belum ada riwayat)
--}}
<div class="space-y-4">
    @forelse ($items as $item)
        @php
            $kategori = $item['teratas']['kategori'] ?? '';
            $warna = match (true) {
                str_starts_with($kategori, 'Sangat') => 'bg-green-50 text-green-700',
                str_starts_with($kategori, 'Cukup')  => 'bg-amber-50 text-amber-700',
                str_starts_with($kategori, 'Kurang') => 'bg-red-50 text-red-700',
                default                              => 'bg-blue-50 text-blue-700',
            };
        @endphp

        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">

            <div class="flex items-start justify-between gap-3">
                <p class="text-xs font-medium text-slate-500">
                    {{ $item['tanggal']?->format('d/m/Y H:i') }}
                </p>

                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $item['konsisten'] ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-700' }}">
                    CR {{ number_format((float) $item['cr'], 4, ',', '.') }}
                </span>
            </div>

            {{-- Ringkasan masukan --}}
            <div class="mt-3 flex flex-wrap gap-2 text-xs">
                @if ($item['jenis'])
                    <span class="rounded-full bg-blue-50 px-2.5 py-1 font-medium text-blue-700">
                        Jenis: {{ $item['jenis'] }}
                    </span>
                @endif

                <span class="rounded-full bg-white px-2.5 py-1 font-medium text-slate-600 ring-1 ring-slate-200">
                    Brand: {{ $item['brand'] ?? 'Semua' }}
                </span>

                <span class="rounded-full bg-white px-2.5 py-1 font-medium text-slate-600 ring-1 ring-slate-200">
                    Budget: {{ $item['budget'] ? 'Rp ' . number_format($item['budget'], 0, ',', '.') : 'Tanpa batas' }}
                </span>
            </div>

            {{-- Kriteria dan bobot (tipe kustom) --}}
            @if ($item['tipe'] === 'kustom' && count($item['kriteria']) > 0)
                <p class="mt-3 text-xs text-slate-600">
                    <span class="font-semibold">Kriteria:</span>
                    @foreach ($item['kriteria'] as $k)
                        {{ $k['nama'] }} ({{ number_format($k['bobot'] * 100, 1, ',', '.') }}%){{ ! $loop->last ? ',' : '' }}
                    @endforeach
                </p>
            @endif

            {{-- Hasil teratas --}}
            @if ($item['teratas'])
                <div class="mt-4 flex items-center justify-between gap-3 rounded-xl bg-white p-3 ring-1 ring-slate-200">
                    <div>
                        <p class="text-xs text-slate-500">Peringkat 1</p>
                        <p class="text-sm font-bold text-slate-900">{{ $item['teratas']['nama'] }}</p>
                    </div>

                    <div class="text-right">
                        <p class="text-sm font-extrabold text-blue-600">
                            V = {{ number_format($item['teratas']['skor'], 4, ',', '.') }}
                        </p>
                        <span class="mt-1 inline-block rounded-md px-2 py-0.5 text-xs font-semibold {{ $warna }}">
                            {{ $kategori }}
                        </span>
                    </div>
                </div>
            @endif

            <div class="mt-4 flex items-center justify-between">
                <a href="{{ route('rekomendasi.hasil', $item['id']) }}"
                   class="text-sm font-semibold text-blue-600 hover:text-blue-700">
                    Lihat detail &rarr;
                </a>

                <form method="POST" action="{{ route('rekomendasi.hapus', $item['id']) }}"
                      onsubmit="return confirm('Hapus riwayat rekomendasi ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-xs font-medium text-slate-400 hover:text-red-600">
                        Hapus
                    </button>
                </form>
            </div>
        </div>

    @empty
        <div class="rounded-2xl border border-dashed border-slate-300 p-8 text-center">
            <p class="text-sm text-slate-500">{{ $kosong }}</p>
        </div>
    @endforelse
</div>
