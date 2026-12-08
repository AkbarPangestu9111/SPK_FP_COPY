@extends('layouts.admin')

@section('title', 'Profil & Bobot AHP')
@section('header_title', 'Profil & Bobot AHP')
@section('header_subtitle', 'Pengelolaan profil kebutuhan dan bobot kriteria')

@section('content')

    {{-- PAGE HEADER --}}
    <div class="mb-7">
        <h1 class="text-2xl font-bold tracking-tight text-slate-800">
            Profil Kebutuhan & Bobot AHP
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            Kelola profil kebutuhan pengguna dan konfigurasi bobot kriteria pada sistem rekomendasi.
        </p>
    </div>

    {{-- STATISTICS --}}
    <div class="mb-7 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Profil</p>
                    <h3 id="totalProfiles" class="mt-2 text-2xl font-bold text-slate-800">4</h3>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M17 20h5v-2a3 3 0 00-5.196-2.04M17 20H7m10 0v-2c0-.728-.195-1.411-.536-2M7 20H2v-2a3 3 0 015.196-2.04M7 20v-2c0-.728.195-1.411.536-2m0 0a5.002 5.002 0 019.928 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
            </div>
            <p class="mt-3 text-xs text-slate-400">Profil kebutuhan rekomendasi</p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Kriteria</p>
                    <h3 class="mt-2 text-2xl font-bold text-slate-800">6</h3>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-violet-50 text-violet-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 8h6m-6 4h6" />
                    </svg>
                </div>
            </div>
            <p class="mt-3 text-xs text-slate-400">Kriteria utama sistem SPK</p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Metode Pembobotan</p>
                    <h3 class="mt-2 text-2xl font-bold text-slate-800">AHP</h3>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12l2 2 4-4m5 2a8 8 0 11-16 0 8 8 0 0116 0z" />
                    </svg>
                </div>
            </div>
            <p class="mt-3 text-xs text-slate-400">Analytic Hierarchy Process</p>
        </div>

    </div>

    {{-- INFORMATION --}}
    <div class="mb-6 flex gap-3 rounded-xl border border-blue-100 bg-blue-50 p-4">
        <svg class="mt-0.5 h-5 w-5 shrink-0 text-blue-600" fill="none"
            stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="10" />
            <path stroke-linecap="round" d="M12 11v5m0-8h.01" />
        </svg>
        <div>
            <p class="text-sm font-semibold text-blue-800">Informasi Pembobotan AHP</p>
            <p class="mt-1 text-sm leading-relaxed text-blue-700">
                Setiap profil kebutuhan memiliki bobot kriteria yang berbeda.
                Bobot diperoleh dari perbandingan berpasangan antar kriteria
                dan perlu memenuhi nilai Consistency Ratio (CR) maksimal 0,10.
            </p>
        </div>
    </div>

    {{-- PROFILE CARDS --}}
    <div class="mb-7">
        <div class="mb-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-lg font-bold text-slate-800">Profil Kebutuhan</h2>
                <p class="mt-1 text-sm text-slate-500">Pilih profil untuk melihat konfigurasi bobot kriteria.</p>
            </div>
            <button onclick="openAddProfileModal()"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                <span class="text-lg leading-none">+</span> Tambah Profil Kebutuhan
            </button>
        </div>
        <div id="profileCards" class="grid grid-cols-1 gap-5 xl:grid-cols-2"></div>
    </div>

    {{-- CRITERIA WEIGHT OVERVIEW --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 p-5">
            <h2 class="font-bold text-slate-800">Kriteria Pembobotan</h2>
            <p class="mt-1 text-sm text-slate-500">
                Kriteria yang digunakan pada seluruh profil kebutuhan.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Kode</th>
                        <th class="px-6 py-4 font-semibold">Kriteria</th>
                        <th class="px-6 py-4 font-semibold">Atribut</th>
                        <th class="px-6 py-4 font-semibold">Satuan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <tr>
                        <td class="px-6 py-4 font-semibold text-slate-700">C1</td>
                        <td class="px-6 py-4 font-medium text-slate-800">RAM</td>
                        <td class="px-6 py-4">
                            <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">Benefit</span>
                        </td>
                        <td class="px-6 py-4 text-slate-500">GB</td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 font-semibold text-slate-700">C2</td>
                        <td class="px-6 py-4 font-medium text-slate-800">Harga</td>
                        <td class="px-6 py-4">
                            <span class="rounded-full bg-orange-50 px-3 py-1 text-xs font-semibold text-orange-700">Cost</span>
                        </td>
                        <td class="px-6 py-4 text-slate-500">Rupiah</td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 font-semibold text-slate-700">C3</td>
                        <td class="px-6 py-4 font-medium text-slate-800">Baterai</td>
                        <td class="px-6 py-4">
                            <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">Benefit</span>
                        </td>
                        <td class="px-6 py-4 text-slate-500">mAh</td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 font-semibold text-slate-700">C4</td>
                        <td class="px-6 py-4 font-medium text-slate-800">Kamera</td>
                        <td class="px-6 py-4">
                            <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">Benefit</span>
                        </td>
                        <td class="px-6 py-4 text-slate-500">Skor 0–100</td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 font-semibold text-slate-700">C5</td>
                        <td class="px-6 py-4 font-medium text-slate-800">Penyimpanan</td>
                        <td class="px-6 py-4">
                            <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">Benefit</span>
                        </td>
                        <td class="px-6 py-4 text-slate-500">GB</td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 font-semibold text-slate-700">C6</td>
                        <td class="px-6 py-4 font-medium text-slate-800">Prosesor</td>
                        <td class="px-6 py-4">
                            <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">Benefit</span>
                        </td>
                        <td class="px-6 py-4 text-slate-500">Geekbench 6 Multi-Core</td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>

{{-- MODAL TAMBAH PROFIL --}}
<div id="addProfileModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
    <div class="w-full max-w-lg rounded-2xl bg-white shadow-xl">
        <div class="flex items-center justify-between border-b border-slate-200 px-6 py-5">
            <div>
                <h3 class="text-lg font-bold text-slate-800">Tambah Profil Kebutuhan</h3>
                <p class="mt-1 text-xs text-slate-500">Buat profil baru untuk konfigurasi bobot AHP.</p>
            </div>
            <button onclick="closeAddProfileModal()" class="rounded-lg p-2 text-slate-400 hover:bg-slate-100 hover:text-slate-700">✕</button>
        </div>
        <div class="space-y-4 p-6">
            <div>
                <label for="newProfileName" class="mb-2 block text-sm font-medium text-slate-700">Nama Profil</label>
                <input id="newProfileName" type="text" maxlength="60" placeholder="Contoh: Desain dan Multimedia"
                    class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
            </div>
            <div>
                <label for="newProfileDescription" class="mb-2 block text-sm font-medium text-slate-700">Deskripsi / Prioritas</label>
                <textarea id="newProfileDescription" rows="3" maxlength="250" placeholder="Jelaskan prioritas profil ini..."
                    class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"></textarea>
            </div>
            <p class="text-xs text-slate-500">Setelah dibuat, profil dapat dikonfigurasi melalui perbandingan berpasangan AHP.</p>
        </div>
        <div class="flex justify-end gap-3 border-t border-slate-200 px-6 py-5">
            <button onclick="closeAddProfileModal()" class="rounded-lg border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">Batal</button>
            <button onclick="addProfile()" class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">Tambah Profil</button>
        </div>
    </div>
</div>

{{-- MODAL DETAIL PROFIL --}}
<div id="profileModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
    <div class="max-h-[90vh] w-full max-w-5xl overflow-y-auto rounded-2xl bg-white shadow-xl">

        {{-- MODAL HEADER --}}
        <div class="flex items-center justify-between border-b border-slate-200 px-6 py-5">
            <div>
                <h3 id="profileModalTitle" class="text-lg font-bold text-slate-800">Profil</h3>
                <p class="mt-1 text-xs text-slate-500">Konfigurasi perbandingan kriteria AHP</p>
            </div>
            <button onclick="closeProfileModal()"
                class="rounded-lg p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M6 6l12 12M18 6L6 18" />
                </svg>
            </button>
        </div>

        {{-- MODAL BODY --}}
        <div class="space-y-6 p-6">

            <div class="rounded-xl border border-blue-100 bg-blue-50 p-4">
                <p class="text-sm font-semibold text-blue-800">Petunjuk Perbandingan</p>
                <p class="mt-1 text-sm leading-relaxed text-blue-700">
                    Bandingkan tingkat kepentingan dua kriteria menggunakan skala Saaty.
                    Nilai 1 berarti sama penting, 3 sedikit lebih penting, 5 lebih penting,
                    7 sangat lebih penting, dan 9 mutlak lebih penting.
                    Nilai 2, 4, 6, dan 8 digunakan sebagai nilai antara.
                </p>
            </div>

            {{-- MATRIX INPUT --}}
            <div>
                <h4 class="mb-3 font-bold text-slate-800">Perbandingan Berpasangan</h4>

                <div class="overflow-x-auto rounded-xl border border-slate-200">
                    <table class="w-full min-w-[750px] text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-4 py-3">Kriteria Pertama</th>
                                <th class="px-4 py-3">Kriteria Kedua</th>
                                <th class="px-4 py-3">Nilai Saaty (1–9)</th>
                            </tr>
                        </thead>
                        <tbody id="pairwiseTable" class="divide-y divide-slate-100"></tbody>
                    </table>
                </div>
            </div>

            {{-- RESULT --}}
            <div>
                <h4 class="mb-3 font-bold text-slate-800">Hasil Bobot Prioritas</h4>

                <div class="overflow-x-auto rounded-xl border border-slate-200">
                    <table class="w-full min-w-[500px] text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-4 py-3">Kriteria</th>
                                <th class="px-4 py-3">Bobot</th>
                                <th class="px-4 py-3">Persentase</th>
                            </tr>
                        </thead>
                        <tbody id="weightTable" class="divide-y divide-slate-100"></tbody>
                    </table>
                </div>
            </div>

            {{-- CR --}}
            <div class="rounded-xl border border-slate-200 p-5">
                <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                    <div>
                        <p class="text-sm font-semibold text-slate-800">Consistency Ratio (CR)</p>
                        <p class="mt-1 text-xs text-slate-500">
                            Batas konsistensi yang diterima adalah CR ≤ 0,10.
                        </p>
                    </div>

                    <div class="text-right">
                        <h3 id="crValue" class="text-2xl font-bold text-slate-800">-</h3>
                        <p id="crStatus" class="text-xs text-slate-500">Belum dihitung</p>
                    </div>
                </div>
            </div>

        </div>

        {{-- MODAL FOOTER --}}
        <div class="flex flex-col justify-end gap-3 border-t border-slate-200 px-6 py-5 sm:flex-row">
            <button onclick="closeProfileModal()"
                class="rounded-lg border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                Tutup
            </button>

            <button onclick="calculateAHP()"
                class="rounded-lg bg-slate-800 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-900">
                Hitung Bobot & CR
            </button>

            <button onclick="saveProfile()"
                class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                Simpan Bobot
            </button>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script>
    const criteria = [
        { code: 'C1', name: 'RAM' },
        { code: 'C2', name: 'Harga' },
        { code: 'C3', name: 'Baterai' },
        { code: 'C4', name: 'Kamera' },
        { code: 'C5', name: 'Penyimpanan' },
        { code: 'C6', name: 'Prosesor' }
    ];

    let profiles = [
        { name: 'Gaming', description: 'Prioritas pada performa prosesor, RAM, baterai dan kemampuan smartphone untuk menjalankan aplikasi permainan.', color: 'blue' },
        { name: 'Fotografi', description: 'Prioritas pada kualitas kamera, kemampuan pemrosesan gambar, penyimpanan dan aspek pendukung fotografi.', color: 'violet' },
        { name: 'Produktivitas', description: 'Prioritas pada performa, kapasitas RAM, penyimpanan dan kemampuan mendukung aktivitas produktif.', color: 'amber' },
        { name: 'Penggunaan Sehari-hari', description: 'Prioritas pada keseimbangan seluruh kriteria agar smartphone mendukung komunikasi, hiburan, pekerjaan ringan dan aktivitas umum.', color: 'slate' }
    ];

    const pairs = [];
    for (let i = 0; i < criteria.length; i++) {
        for (let j = i + 1; j < criteria.length; j++) {
            pairs.push({ i, j, value: 1 });
        }
    }

    let selectedProfile = '';
    let calculated = false;

    function renderProfileCards() {
        const container = document.getElementById('profileCards');
        const colorClasses = {
            blue: 'bg-blue-50 text-blue-600',
            violet: 'bg-violet-50 text-violet-600',
            amber: 'bg-amber-50 text-amber-600',
            slate: 'bg-slate-100 text-slate-600',
            emerald: 'bg-emerald-50 text-emerald-600',
            rose: 'bg-rose-50 text-rose-600'
        };
        container.innerHTML = profiles.map((profile, index) => `
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl ${colorClasses[profile.color] || colorClasses.slate}">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v3m0 12v3m9-9h-3M6 12H3m15.364-6.364l-2.121 2.121M7.757 16.243l-2.121 2.121m12.728 0l-2.121-2.121M7.757 7.757L5.636 5.636M12 8a4 4 0 100 8 4 4 0 000-8z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-800">${escapeHtml(profile.name)}</h3>
                            <p class="text-xs text-slate-500">Profil kebutuhan pengguna</p>
                        </div>
                    </div>
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">Profil ${String(index + 1).padStart(2, '0')}</span>
                </div>
                <p class="mt-4 min-h-[3rem] text-sm leading-relaxed text-slate-500">${escapeHtml(profile.description)}</p>
                <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
                    <span class="text-xs text-slate-500">6 kriteria pembobotan</span>
                    <div class="flex gap-2">
                        <button onclick="deleteProfile(${index})" class="rounded-lg border border-red-200 px-3 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-50">Hapus</button>
                        <button onclick="openProfile(${JSON.stringify(profile.name).replace(/"/g, '&quot;')})" class="rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">Kelola Bobot</button>
                    </div>
                </div>
            </div>
        `).join('');
        document.getElementById('totalProfiles').textContent = profiles.length;
    }

    function escapeHtml(value) {
        return String(value).replace(/[&<>"']/g, character => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
        }[character]));
    }

    function openAddProfileModal() {
        document.getElementById('newProfileName').value = '';
        document.getElementById('newProfileDescription').value = '';
        const modal = document.getElementById('addProfileModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.getElementById('newProfileName').focus();
    }

    function closeAddProfileModal() {
        const modal = document.getElementById('addProfileModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function addProfile() {
        const name = document.getElementById('newProfileName').value.trim();
        const description = document.getElementById('newProfileDescription').value.trim();

        if (!name) {
            alert('Nama profil harus diisi.');
            return;
        }
        if (profiles.some(profile => profile.name.toLowerCase() === name.toLowerCase())) {
            alert('Nama profil tersebut sudah tersedia.');
            return;
        }

        profiles.push({
            name,
            description: description || 'Profil kebutuhan baru.',
            color: 'emerald',
            custom: true
        });
        renderProfileCards();
        closeAddProfileModal();
    }

    function deleteProfile(index) {
        if (!profiles[index]) return;

        const profileName = profiles[index].name;
        if (!confirm('Apakah Anda yakin ingin menghapus profil "' + profileName + '"?')) return;

        profiles.splice(index, 1);
        renderProfileCards();

        if (selectedProfile === profileName) {
            closeProfileModal();
            selectedProfile = '';
            calculated = false;
        }
    }

    function openProfile(profile) {
        selectedProfile = profile;
        calculated = false;
        pairs.forEach(pair => pair.value = 1);
        document.getElementById('profileModalTitle').textContent = 'Profil: ' + profile;
        document.getElementById('crValue').textContent = '-';
        document.getElementById('crStatus').textContent = 'Belum dihitung';
        renderPairwise();
        renderWeights([]);
        const modal = document.getElementById('profileModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeProfileModal() {
        const modal = document.getElementById('profileModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function renderPairwise() {
        const tbody = document.getElementById('pairwiseTable');
        tbody.innerHTML = pairs.map((pair, index) => `
            <tr>
                <td class="px-4 py-3 font-medium text-slate-700">${criteria[pair.i].code} - ${criteria[pair.i].name}</td>
                <td class="px-4 py-3 font-medium text-slate-700">${criteria[pair.j].code} - ${criteria[pair.j].name}</td>
                <td class="px-4 py-3">
                    <select onchange="updatePair(${index}, this.value)" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-blue-500">
                        ${[1,2,3,4,5,6,7,8,9].map(v => `<option value="${v}" ${pair.value === v ? 'selected' : ''}>${v}</option>`).join('')}
                    </select>
                </td>
            </tr>
        `).join('');
    }

    function updatePair(index, value) {
        pairs[index].value = Number(value);
        calculated = false;
        document.getElementById('crValue').textContent = '-';
        document.getElementById('crStatus').textContent = 'Perbandingan berubah, hitung kembali';
        renderWeights([]);
    }

    function buildMatrix() {
        const n = criteria.length;
        const matrix = Array.from({ length: n }, () => Array(n).fill(1));
        pairs.forEach(pair => {
            matrix[pair.i][pair.j] = pair.value;
            matrix[pair.j][pair.i] = 1 / pair.value;
        });
        return matrix;
    }

    function calculateAHP() {
        const matrix = buildMatrix();
        const n = matrix.length;
        const geometricMeans = matrix.map(row => Math.pow(row.reduce((acc, value) => acc * value, 1), 1 / n));
        const sumGM = geometricMeans.reduce((a, b) => a + b, 0);
        const weights = geometricMeans.map(value => value / sumGM);
        const weightedVector = matrix.map(row => row.reduce((sum, value, j) => sum + value * weights[j], 0));
        const lambdaValues = weightedVector.map((value, i) => value / weights[i]);
        const lambdaMax = lambdaValues.reduce((a, b) => a + b, 0) / n;
        const CI = (lambdaMax - n) / (n - 1);
        const RI = 1.24;
        const CR = CI / RI;
        calculated = true;
        renderWeights(weights);
        document.getElementById('crValue').textContent = CR.toFixed(4);
        if (CR <= 0.10) {
            document.getElementById('crStatus').textContent = 'Konsisten (CR ≤ 0,10)';
            document.getElementById('crStatus').className = 'text-xs font-semibold text-emerald-600';
        } else {
            document.getElementById('crStatus').textContent = 'Tidak konsisten (CR > 0,10)';
            document.getElementById('crStatus').className = 'text-xs font-semibold text-red-600';
        }
        return { weights, CR };
    }

    function renderWeights(weights) {
        const tbody = document.getElementById('weightTable');
        if (!weights.length) {
            tbody.innerHTML = `<tr><td colspan="3" class="px-4 py-6 text-center text-sm text-slate-400">Hitung bobot terlebih dahulu.</td></tr>`;
            return;
        }
        tbody.innerHTML = weights.map((weight, i) => `
            <tr>
                <td class="px-4 py-3 font-medium text-slate-700">${criteria[i].code} - ${criteria[i].name}</td>
                <td class="px-4 py-3 text-slate-600">${weight.toFixed(4)}</td>
                <td class="px-4 py-3 text-slate-600">${(weight * 100).toFixed(2)}%</td>
            </tr>
        `).join('');
    }

    function saveProfile() {
        if (!calculated) {
            alert('Silakan hitung bobot dan CR terlebih dahulu.');
            return;
        }
        const result = calculateAHP();
        if (result.CR > 0.10) {
            alert('Bobot belum dapat disimpan karena CR melebihi 0,10.');
            return;
        }
        alert('Simulasi penyimpanan profil ' + selectedProfile + ' berhasil. Penyimpanan ini masih frontend dan belum masuk database.');
    }

    // Jalankan saat halaman dimuat
    renderProfileCards();
</script>
@endpush