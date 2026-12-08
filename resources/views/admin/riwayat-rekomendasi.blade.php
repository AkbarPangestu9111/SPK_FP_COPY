@extends('layouts.admin')

@section('title', 'Riwayat Rekomendasi')
@section('header_title', 'Riwayat Rekomendasi')
@section('header_subtitle', 'Pemantauan aktivitas rekomendasi smartphone pengguna')

@section('content')

    <div class="mb-7">
        <h1 class="text-2xl font-bold tracking-tight text-slate-800">Riwayat Rekomendasi</h1>
        <p class="mt-1 text-sm text-slate-500">Lihat dan telusuri hasil rekomendasi smartphone yang pernah dibuat pengguna.</p>
    </div>

    <div class="mb-7 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Rekomendasi</p>
                    <h3 id="totalHistory" class="mt-2 text-2xl font-bold text-slate-800">8</h3>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 8h6m-6 4h6" /></svg>
                </div>
            </div>
            <p class="mt-3 text-xs text-slate-400">Jumlah proses rekomendasi tercatat</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Pengguna Beraktivitas</p>
                    <h3 id="activeUsers" class="mt-2 text-2xl font-bold text-slate-800">6</h3>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-violet-50 text-violet-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.196-2.04M17 20H7m10 0v-2c0-.728-.195-1.411-.536-2M7 20H2v-2a3 3 0 015.196-2.04M7 20v-2c0-.728.195-1.411.536-2m0 0a5.002 5.002 0 019.928 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                </div>
            </div>
            <p class="mt-3 text-xs text-slate-400">Pengguna unik pada data contoh</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Profil Digunakan</p>
                    <h3 id="usedProfiles" class="mt-2 text-2xl font-bold text-slate-800">4</h3>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" /><path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2" /></svg>
                </div>
            </div>
            <p class="mt-3 text-xs text-slate-400">Jenis profil pada data contoh</p>
        </div>
    </div>

    <div class="mb-6 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="mb-4">
            <h2 class="font-bold text-slate-800">Filter Riwayat</h2>
            <p class="mt-1 text-sm text-slate-500">Gunakan pencarian dan filter untuk menemukan riwayat tertentu.</p>
        </div>
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
            <div class="xl:col-span-2">
                <label for="searchHistory" class="mb-2 block text-sm font-medium text-slate-700">Cari Pengguna</label>
                <div class="relative">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7" /><path stroke-linecap="round" d="m16 16 4 4" /></svg>
                    <input id="searchHistory" type="text" placeholder="Masukkan nama pengguna..." class="w-full rounded-lg border border-slate-200 py-2.5 pl-10 pr-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                </div>
            </div>
            <div>
                <label for="profileFilter" class="mb-2 block text-sm font-medium text-slate-700">Profil Kebutuhan</label>
                <select id="profileFilter" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                    <option value="">Semua Profil</option>
                    <option value="Gaming">Gaming</option>
                    <option value="Fotografi">Fotografi</option>
                    <option value="Produktivitas">Produktivitas</option>
                    <option value="Penggunaan Sehari-hari">Penggunaan Sehari-hari</option>
                </select>
            </div>
            <div>
                <label for="dateFilter" class="mb-2 block text-sm font-medium text-slate-700">Tanggal</label>
                <input id="dateFilter" type="date" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
            </div>
        </div>
        <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
            <p class="text-xs text-slate-400">Data contoh untuk pratinjau tampilan admin.</p>
            <button onclick="resetFilters()" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">Reset Filter</button>
        </div>
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col justify-between gap-2 border-b border-slate-200 p-5 sm:flex-row sm:items-center">
            <div>
                <h2 class="font-bold text-slate-800">Daftar Riwayat</h2>
                <p class="mt-1 text-sm text-slate-500">Daftar proses rekomendasi yang dilakukan pengguna.</p>
            </div>
            <span id="resultCount" class="text-sm font-medium text-slate-500">Menampilkan 8 riwayat</span>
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
                <tbody id="historyTableBody" class="divide-y divide-slate-100"></tbody>
            </table>
        </div>
        <div id="emptyState" class="hidden px-6 py-12 text-center">
            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7" /><path stroke-linecap="round" d="m16 16 4 4" /></svg>
            </div>
            <h3 class="mt-3 font-semibold text-slate-800">Riwayat tidak ditemukan</h3>
            <p class="mt-1 text-sm text-slate-500">Coba ubah kata kunci atau filter pencarian.</p>
        </div>
        <div class="flex flex-col justify-between gap-3 border-t border-slate-200 px-5 py-4 sm:flex-row sm:items-center">
            <p class="text-xs text-slate-500">Data ditampilkan berdasarkan contoh riwayat.</p>
            <div class="flex items-center gap-2">
                <button disabled class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-300">Sebelumnya</button>
                <span class="rounded-lg bg-blue-600 px-3 py-2 text-xs font-semibold text-white">1</span>
                <button disabled class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-300">Selanjutnya</button>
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
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18" /></svg>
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
    const historyData = [
        { id: 1, date: '2026-11-24', user: 'Andi Pratama', email: 'andi@example.com', profile: 'Gaming', budget: 5000000, phones: ['POCO X7 Pro', 'iQOO Neo 10', 'Infinix GT 30 Pro', 'POCO X6 Pro', 'Samsung Galaxy A56'] },
        { id: 2, date: '2026-11-23', user: 'Siti Rahma', email: 'siti@example.com', profile: 'Fotografi', budget: 7000000, phones: ['Samsung Galaxy S24 FE', 'Xiaomi 14T', 'Vivo V40', 'OPPO Reno 12 Pro', 'Google Pixel 8a'] },
        { id: 3, date: '2026-11-22', user: 'Budi Santoso', email: 'budi@example.com', profile: 'Produktivitas', budget: 6000000, phones: ['Samsung Galaxy A56', 'Xiaomi 14T', 'POCO X7 Pro', 'Vivo V40', 'iQOO Neo 10'] },
        { id: 4, date: '2026-11-21', user: 'Dewi Lestari', email: 'dewi@example.com', profile: 'Penggunaan Sehari-hari', budget: 3500000, phones: ['Samsung Galaxy A26', 'Redmi Note 14 Pro', 'Infinix Note 50 Pro', 'Vivo Y100', 'OPPO A5 Pro'] },
        { id: 5, date: '2026-11-20', user: 'Andi Pratama', email: 'andi@example.com', profile: 'Gaming', budget: 8000000, phones: ['iQOO Neo 10', 'POCO F7', 'POCO X7 Pro', 'Xiaomi 14T', 'Infinix GT 30 Pro'] },
        { id: 6, date: '2026-11-18', user: 'Rizky Maulana', email: 'rizky@example.com', profile: 'Fotografi', budget: 5000000, phones: ['Redmi Note 14 Pro+', 'Vivo V40', 'Samsung Galaxy A56', 'OPPO Reno 12', 'Xiaomi 14T'] },
        { id: 7, date: '2026-11-16', user: 'Siti Rahma', email: 'siti@example.com', profile: 'Penggunaan Sehari-hari', budget: 4000000, phones: ['Samsung Galaxy A26', 'Redmi Note 14 Pro', 'Infinix Note 50 Pro', 'Vivo Y100', 'OPPO A5 Pro'] },
        { id: 8, date: '2026-11-14', user: 'Fajar Nugraha', email: 'fajar@example.com', profile: 'Produktivitas', budget: 9000000, phones: ['Samsung Galaxy S24 FE', 'Xiaomi 14T Pro', 'POCO F7', 'iQOO Neo 10', 'Vivo V40'] }
    ];

    function formatRupiah(value) {
        return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(value);
    }

    function formatDate(value) {
        return new Date(value + 'T00:00:00').toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' });
    }

    function renderHistory() {
        const keyword = document.getElementById('searchHistory').value.trim().toLowerCase();
        const profile = document.getElementById('profileFilter').value;
        const date = document.getElementById('dateFilter').value;
        const filtered = historyData.filter(item => {
            const matchesName = item.user.toLowerCase().includes(keyword);
            const matchesProfile = !profile || item.profile === profile;
            const matchesDate = !date || item.date === date;
            return matchesName && matchesProfile && matchesDate;
        });

        const tbody = document.getElementById('historyTableBody');
        document.getElementById('resultCount').textContent = `Menampilkan ${filtered.length} dari ${historyData.length} riwayat`;
        document.getElementById('emptyState').classList.toggle('hidden', filtered.length !== 0);

        tbody.innerHTML = filtered.map((item, index) => `
            <tr class="transition hover:bg-slate-50">
                <td class="px-6 py-4 text-slate-500">${index + 1}</td>
                <td class="px-6 py-4 whitespace-nowrap text-slate-600">${formatDate(item.date)}</td>
                <td class="px-6 py-4"><p class="font-semibold text-slate-800">${item.user}</p><p class="mt-0.5 text-xs text-slate-400">${item.email}</p></td>
                <td class="px-6 py-4"><span class="inline-flex rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">${item.profile}</span></td>
                <td class="px-6 py-4 whitespace-nowrap font-medium text-slate-700">${formatRupiah(item.budget)}</td>
                <td class="px-6 py-4 text-slate-600">${item.phones.length} smartphone</td>
                <td class="px-6 py-4 text-center">
                    <button onclick="showDetail(${item.id})" class="inline-flex items-center gap-2 rounded-lg border border-blue-200 px-3 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-50">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z" /><circle cx="12" cy="12" r="2.5" /></svg>
                        Detail
                    </button>
                </td>
            </tr>
        `).join('');
    }

    function showDetail(id) {
        const item = historyData.find(history => history.id === id);
        if (!item) return;
        document.getElementById('detailUser').textContent = item.user;
        document.getElementById('detailDate').textContent = formatDate(item.date);
        document.getElementById('detailProfile').textContent = item.profile;
        document.getElementById('detailBudget').textContent = formatRupiah(item.budget);
        document.getElementById('detailPhones').innerHTML = item.phones.map((phone, index) => `
            <div class="flex items-center gap-3 rounded-lg border border-slate-200 p-3">
                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-xs font-bold text-blue-700">${index + 1}</div>
                <p class="text-sm font-medium text-slate-700">${phone}</p>
            </div>
        `).join('');
        const modal = document.getElementById('detailModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeDetailModal() {
        const modal = document.getElementById('detailModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function resetFilters() {
        document.getElementById('searchHistory').value = '';
        document.getElementById('profileFilter').value = '';
        document.getElementById('dateFilter').value = '';
        renderHistory();
    }

    document.getElementById('searchHistory').addEventListener('input', renderHistory);
    document.getElementById('profileFilter').addEventListener('change', renderHistory);
    document.getElementById('dateFilter').addEventListener('change', renderHistory);
    renderHistory();
</script>
@endsection