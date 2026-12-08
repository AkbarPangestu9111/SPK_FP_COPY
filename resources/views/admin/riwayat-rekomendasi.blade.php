@extends('layouts.admin')

@section('title', 'Riwayat Rekomendasi')

@section('header_title', 'Riwayat Rekomendasi')
@section('header_subtitle', 'Pemantauan aktivitas rekomendasi smartphone pengguna')

@section('content')

            <div class="">
                {{-- PAGE HEADER --}}
                <div class="mb-7">
                    <h1 class="text-2xl font-bold tracking-tight text-slate-800">Riwayat Rekomendasi</h1>
                    <p class="mt-1 text-sm text-slate-500">Lihat dan telusuri hasil rekomendasi smartphone yang pernah dibuat pengguna.</p>
                </div>

                {{-- SUMMARY --}}
                <div class="mb-7 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
                    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-500">Total Rekomendasi</p>
                                <h3 class="mt-2 text-2xl font-bold text-slate-800">{{ number_format($ringkasan['total'], 0, ',', '.') }}</h3>
                            </div>
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 8h6m-6 4h6" />
                                </svg>
                            </div>
                        </div>
                        <p class="mt-3 text-xs text-slate-400">Jumlah proses rekomendasi tercatat</p>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-500">Pengguna Beraktivitas</p>
                                <h3 class="mt-2 text-2xl font-bold text-slate-800">{{ number_format($ringkasan['pengguna'], 0, ',', '.') }}</h3>
                            </div>
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-violet-50 text-violet-600">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.196-2.04M17 20H7m10 0v-2c0-.728-.195-1.411-.536-2M7 20H2v-2a3 3 0 015.196-2.04M7 20v-2c0-.728.195-1.411.536-2m0 0a5.002 5.002 0 019.928 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                        </div>
                        <p class="mt-3 text-xs text-slate-400">Pengguna yang pernah membuat rekomendasi</p>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-500">Profil Digunakan</p>
                                <h3 class="mt-2 text-2xl font-bold text-slate-800">{{ number_format($ringkasan['profil'], 0, ',', '.') }}</h3>
                            </div>
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="9" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2" />
                                </svg>
                            </div>
                        </div>
                        <p class="mt-3 text-xs text-slate-400">Jenis HP dan rekomendasi kustom yang dipakai</p>
                    </div>
                </div>

                {{-- FILTER --}}
                <div class="mb-6 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="mb-4">
                        <h2 class="font-bold text-slate-800">Filter Riwayat</h2>
                        <p class="mt-1 text-sm text-slate-500">Gunakan pencarian dan filter untuk menemukan riwayat tertentu.</p>
                    </div>

                    <form method="GET" action="{{ route('admin.riwayat') }}">
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
                        <div class="xl:col-span-2">
                            <label for="searchHistory" class="mb-2 block text-sm font-medium text-slate-700">Cari Pengguna</label>
                            <div class="relative">
                                <svg class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <circle cx="11" cy="11" r="7" />
                                    <path stroke-linecap="round" d="m16 16 4 4" />
                                </svg>
                                <input id="searchHistory" name="q" value="{{ $filter['q'] }}" type="text" placeholder="Masukkan nama pengguna..." class="w-full rounded-lg border border-slate-200 py-2.5 pl-10 pr-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                            </div>
                        </div>
                        <div>
                            <label for="profileFilter" class="mb-2 block text-sm font-medium text-slate-700">Profil Kebutuhan</label>
                            <select id="profileFilter" name="profil" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                <option value="">Semua Profil</option>
                                @foreach ($daftarJenis as $j)
                                    <option value="{{ $j->id_jenis }}" @selected($filter['profil'] === (string) $j->id_jenis)>{{ $j->nama_jenis }}</option>
                                @endforeach
                                <option value="kustom" @selected($filter['profil'] === 'kustom')>Kustom</option>
                            </select>
                        </div>
                        <div>
                            <label for="dateFilter" class="mb-2 block text-sm font-medium text-slate-700">Tanggal</label>
                            <input id="dateFilter" name="tanggal" value="{{ $filter['tanggal'] }}" type="date" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                        </div>
                    </div>

                    <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
                        <p class="text-xs text-slate-400">Data berasal dari database proses rekomendasi.</p>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.riwayat') }}" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                                Reset Filter
                            </a>
                            <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-700">
                                Terapkan
                            </button>
                        </div>
                    </div>
                    </form>
                </div>

                {{-- HISTORY TABLE --}}
                <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex flex-col justify-between gap-2 border-b border-slate-200 p-5 sm:flex-row sm:items-center">
                        <div>
                            <h2 class="font-bold text-slate-800">Daftar Riwayat</h2>
                            <p class="mt-1 text-sm text-slate-500">Daftar proses rekomendasi yang dilakukan pengguna.</p>
                        </div>
                        <span class="text-sm font-medium text-slate-500">
                            @if ($riwayat->total() > 0)
                                Menampilkan {{ $riwayat->firstItem() }}-{{ $riwayat->lastItem() }} dari {{ $riwayat->total() }} riwayat
                            @else
                                Tidak ada riwayat
                            @endif
                        </span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[900px] text-left text-sm">
                            <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                                <tr>
                                    <th class="px-6 py-4 font-semibold">No.</th>
                                    <th class="px-6 py-4 font-semibold">Tanggal</th>
                                    <th class="px-6 py-4 font-semibold">Pengguna</th>
                                    <th class="px-6 py-4 font-semibold">Profil Kebutuhan</th>
                                    <th class="px-6 py-4 font-semibold">Anggaran</th>
                                    <th class="px-6 py-4 font-semibold">Hasil</th>
                                    <th class="px-6 py-4 text-center font-semibold">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($riwayat as $row)
                                    @php $t = $teratas->get($row->id_proses); @endphp
                                    <tr class="transition hover:bg-slate-50">
                                        <td class="px-6 py-4 text-slate-500">{{ $riwayat->firstItem() + $loop->index }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-slate-600">{{ $row->tanggal?->format('d/m/Y H:i') }}</td>
                                        <td class="px-6 py-4">
                                            <p class="font-semibold text-slate-800">{{ $row->pengguna?->nama ?? '(pengguna dihapus)' }}</p>
                                            <p class="mt-0.5 text-xs text-slate-400">{{ $row->pengguna?->email }}</p>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="inline-flex rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">{{ $row->profil_label }}</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap font-medium text-slate-700">
                                            {{ $row->budget_max ? 'Rp ' . number_format($row->budget_max, 0, ',', '.') : 'Tanpa batas' }}
                                        </td>
                                        <td class="px-6 py-4 text-slate-600">
                                            @if ($t)
                                                <p class="font-medium text-slate-800">{{ trim(($t->hp->brand->nama_brand ?? '') . ' ' . $t->hp->nama_hp) }}</p>
                                                <p class="mt-0.5 text-xs text-slate-400">{{ $row->hasil_count }} smartphone diperingkat</p>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <button type="button" onclick="showDetail({{ $row->id_proses }})" class="inline-flex items-center gap-2 rounded-lg border border-blue-200 px-3 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-50">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z" />
                                                    <circle cx="12" cy="12" r="2.5" />
                                                </svg>
                                                Detail
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="{{ $riwayat->total() > 0 ? 'hidden ' : '' }}px-6 py-12 text-center">
                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="7" />
                                <path stroke-linecap="round" d="m16 16 4 4" />
                            </svg>
                        </div>
                        <h3 class="mt-3 font-semibold text-slate-800">Riwayat tidak ditemukan</h3>
                        <p class="mt-1 text-sm text-slate-500">Coba ubah kata kunci atau filter pencarian.</p>
                    </div>

                    <div class="flex flex-col justify-between gap-3 border-t border-slate-200 px-5 py-4 sm:flex-row sm:items-center">
                        <p class="text-xs text-slate-500">Halaman {{ $riwayat->currentPage() }} dari {{ max($riwayat->lastPage(), 1) }}</p>
                        <div class="flex items-center gap-2">
                            @if ($riwayat->onFirstPage())
                                <span class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-300">Sebelumnya</span>
                            @else
                                <a href="{{ $riwayat->previousPageUrl() }}" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50">Sebelumnya</a>
                            @endif

                            <span class="rounded-lg bg-blue-600 px-3 py-2 text-xs font-semibold text-white">{{ $riwayat->currentPage() }}</span>

                            @if ($riwayat->hasMorePages())
                                <a href="{{ $riwayat->nextPageUrl() }}" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50">Selanjutnya</a>
                            @else
                                <span class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-300">Selanjutnya</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

{{-- MODAL DETAIL RIWAYAT --}}
<div id="detailModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
    <div class="max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl bg-white shadow-xl">
        <div class="flex items-center justify-between border-b border-slate-200 px-6 py-5">
            <div>
                <h3 class="text-lg font-bold text-slate-800">Detail Rekomendasi</h3>
                <p class="mt-1 text-xs text-slate-500">Informasi proses dan hasil rekomendasi pengguna</p>
            </div>
            <button onclick="closeDetailModal()" class="rounded-lg p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18" />
                </svg>
            </button>
        </div>

        <div class="space-y-5 p-6">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-xs text-slate-500">Pengguna</p>
                    <p id="detailUser" class="mt-1 font-semibold text-slate-800">-</p>
                </div>
                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-xs text-slate-500">Tanggal Rekomendasi</p>
                    <p id="detailDate" class="mt-1 font-semibold text-slate-800">-</p>
                </div>
                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-xs text-slate-500">Profil Kebutuhan</p>
                    <p id="detailProfile" class="mt-1 font-semibold text-slate-800">-</p>
                </div>
                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-xs text-slate-500">Anggaran Maksimal</p>
                    <p id="detailBudget" class="mt-1 font-semibold text-slate-800">-</p>
                </div>
            </div>

            <div id="detailKriteriaWrap" class="hidden">
                <h4 class="mb-3 font-bold text-slate-800">Bobot Kriteria</h4>
                <div id="detailKriteria" class="flex flex-wrap gap-2"></div>
            </div>

            <div>
                <h4 class="mb-3 font-bold text-slate-800">Daftar Smartphone yang Direkomendasikan</h4>
                <div id="detailPhones" class="space-y-2"></div>
            </div>
        </div>

        <div class="flex justify-end border-t border-slate-200 px-6 py-5">
            <button onclick="closeDetailModal()" class="rounded-lg bg-slate-800 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-900">Tutup</button>
        </div>
    </div>
</div>

<script>
    const urlDetail = "{{ url('/admin/riwayat') }}";

    function formatRupiah(value) {
        if (!value) return 'Tanpa batas';
        return new Intl.NumberFormat('id-ID', {
            style: 'currency', currency: 'IDR', maximumFractionDigits: 0
        }).format(value);
    }

    function esc(text) {
        const d = document.createElement('div');
        d.textContent = text ?? '';
        return d.innerHTML;
    }

    async function showDetail(id) {
        const modal = document.getElementById('detailModal');
        document.getElementById('detailPhones').innerHTML =
            '<p class="text-sm text-slate-400">Memuat data...</p>';
        modal.classList.remove('hidden');
        modal.classList.add('flex');

        try {
            const res = await fetch(`${urlDetail}/${id}`, { headers: { 'Accept': 'application/json' } });
            if (!res.ok) throw new Error(res.status);
            const d = await res.json();

            document.getElementById('detailUser').textContent = `${d.pengguna} (${d.email})`;
            document.getElementById('detailDate').textContent = d.tanggal ?? '-';
            document.getElementById('detailProfile').textContent = d.profil;
            document.getElementById('detailBudget').textContent = formatRupiah(d.budget);

            const wrap = document.getElementById('detailKriteriaWrap');
            wrap.classList.toggle('hidden', d.kriteria.length === 0);
            document.getElementById('detailKriteria').innerHTML = d.kriteria.map(k => `
                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-600">
                    ${esc(k.nama)} (${(k.bobot * 100).toFixed(1).replace('.', ',')}%)
                </span>`).join('');

            document.getElementById('detailPhones').innerHTML = d.hasil.map(h => `
                <div class="flex items-center gap-3 rounded-lg border border-slate-200 p-3">
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-xs font-bold text-blue-700">${h.peringkat}</div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-slate-700">${esc(h.nama)}</p>
                        <p class="text-xs text-slate-400">${esc(h.kategori)}</p>
                    </div>
                    <p class="text-sm font-bold text-blue-600">V = ${String(h.skor).replace('.', ',')}</p>
                </div>`).join('');
        } catch (e) {
            document.getElementById('detailPhones').innerHTML =
                '<p class="text-sm text-red-600">Gagal memuat detail riwayat.</p>';
        }
    }

    function closeDetailModal() {
        const modal = document.getElementById('detailModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endsection
