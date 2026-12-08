@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')
@section('header_title', 'Manajemen Pengguna')
@section('header_subtitle', 'Kelola akun pengguna sistem')

@section('content')

    <div>
        <h3 class="text-2xl font-bold text-slate-800">Manajemen Pengguna</h3>
        <p class="mt-1 text-sm text-slate-500">Lihat informasi akun dan kelola status pengguna.</p>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3 mt-6">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Pengguna</p>
                    <h4 id="totalUsers" class="mt-2 text-3xl font-bold text-slate-800">0</h4>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2m14-11a4 4 0 1 0-8 0 4 4 0 0 0 8 0Zm4 11v-2a4 4 0 0 0-3-3.87M18 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
            </div>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Pengguna Aktif</p>
                    <h4 id="activeUsers" class="mt-2 text-3xl font-bold text-slate-800">0</h4>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="m8 12 3 3 5-6"/></svg>
                </div>
            </div>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Pengguna Nonaktif</p>
                    <h4 id="inactiveUsers" class="mt-2 text-3xl font-bold text-slate-800">0</h4>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-red-50 text-red-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="m9 9 6 6m0-6-6 6"/></svg>
                </div>
            </div>
        </div>
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm mt-6">
        <div class="border-b border-slate-200 p-5">
            <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
                <div>
                    <h4 class="font-semibold text-slate-800">Daftar Pengguna</h4>
                    <p class="mt-1 text-sm text-slate-500">Informasi akun yang terdaftar dalam sistem.</p>
                </div>
                <div class="flex flex-col gap-3 sm:flex-row">
                    <div class="relative">
                        <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path stroke-linecap="round" d="m21 21-4.35-4.35"/></svg>
                        <input type="text" id="searchUser" placeholder="Cari nama atau email..." class="w-full rounded-lg border border-slate-300 py-2 pl-9 pr-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 sm:w-64">
                    </div>
                    <select id="statusFilter" class="rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-blue-500">
                        <option value="all">Semua Status</option>
                        <option value="active">Aktif</option>
                        <option value="inactive">Nonaktif</option>
                    </select>
                </div>
            </div>
            <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center">
                <div class="flex flex-col gap-1">
                    <label for="startDate" class="text-xs font-medium text-slate-500">Tanggal Mulai</label>
                    <input type="date" id="startDate" class="rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-blue-500">
                </div>
                <div class="flex flex-col gap-1">
                    <label for="endDate" class="text-xs font-medium text-slate-500">Tanggal Akhir</label>
                    <input type="date" id="endDate" class="rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-blue-500">
                </div>
                <button id="resetFilters" class="mt-0 rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50 sm:mt-5">Reset Filter</button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1000px] text-left">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wider text-slate-500">No.</th>
                        <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wider text-slate-500">Pengguna</th>
                        <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wider text-slate-500">Tanggal Registrasi</th>
                        <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wider text-slate-500">Rekomendasi</th>
                        <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wider text-slate-500">Status</th>
                        <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wider text-slate-500">Aksi</th>
                    </tr>
                </thead>
                <tbody id="userTableBody" class="divide-y divide-slate-100"></tbody>
            </table>
        </div>

        <div id="emptyState" class="hidden px-5 py-12 text-center">
            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path stroke-linecap="round" d="m21 21-4.35-4.35"/></svg>
            </div>
            <p class="mt-3 font-medium text-slate-700">Pengguna tidak ditemukan</p>
            <p class="mt-1 text-sm text-slate-500">Coba ubah kata kunci atau filter.</p>
        </div>

        <div class="border-t border-slate-200 px-5 py-4">
            <p id="tableInfo" class="text-sm text-slate-500"></p>
        </div>
    </div>

{{-- DETAIL MODAL --}}
<div id="detailModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
    <div class="max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl bg-white shadow-xl">
        <div class="flex items-center justify-between border-b border-slate-200 px-6 py-5">
            <div>
                <h3 class="text-lg font-bold text-slate-800">Detail Pengguna</h3>
                <p class="mt-1 text-sm text-slate-500">Informasi lengkap akun pengguna</p>
            </div>
            <button onclick="closeDetailModal()" class="rounded-lg p-2 text-slate-400 hover:bg-slate-100 hover:text-slate-600">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18"/></svg>
            </button>
        </div>
        <div class="space-y-6 p-6">
            <div class="flex items-center gap-4">
                <div id="detailAvatar" class="flex h-16 w-16 items-center justify-center rounded-full bg-blue-100 text-xl font-bold text-blue-700"></div>
                <div>
                    <h4 id="detailName" class="text-lg font-bold text-slate-800"></h4>
                    <p id="detailEmail" class="text-sm text-slate-500"></p>
                    <div id="detailStatus" class="mt-2"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Menggunakan data dummy untuk tampilan
    const users = [
        { name: "Administrator", email: "admin@example.com", created_at: "2026-11-18T13:01:27", role: "admin", status: "active", recommendations: 0 },
        { name: "Pengguna Uji", email: "user@example.com", created_at: "2026-11-18T13:01:27", role: "user", status: "active", recommendations: 2 }
    ];

    function renderUsers() {
        const tbody = document.getElementById('userTableBody');
        tbody.innerHTML = users.map((user, index) => `
            <tr class="transition hover:bg-slate-50">
                <td class="px-5 py-4 text-slate-500">${index + 1}</td>
                <td class="px-5 py-4">
                    <div class="flex items-center gap-3">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-100 text-sm font-bold text-blue-700">${user.name.charAt(0)}</div>
                        <div>
                            <p class="font-semibold text-slate-800">${user.name}</p>
                            <p class="text-xs text-slate-500">${user.email}</p>
                        </div>
                    </div>
                </td>
                <td class="px-5 py-4 text-slate-500">${new Date(user.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' })}</td>
                <td class="px-5 py-4 font-semibold text-slate-700">${user.recommendations}x</td>
                <td class="px-5 py-4">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Aktif
                    </span>
                </td>
                <td class="px-5 py-4">
                    <button onclick="showDetail(${index})" class="text-sm font-medium text-blue-600 hover:underline">Detail</button>
                </td>
            </tr>
        `).join('');
    }

    function showDetail(index) {
        const user = users[index];
        document.getElementById('detailName').textContent = user.name;
        document.getElementById('detailEmail').textContent = user.email;
        document.getElementById('detailAvatar').textContent = user.name.charAt(0);
        document.getElementById('detailStatus').innerHTML = `<span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Aktif</span>`;
        
        const modal = document.getElementById('detailModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeDetailModal() {
        const modal = document.getElementById('detailModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    renderUsers();
</script>
@endsection