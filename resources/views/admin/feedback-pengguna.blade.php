@extends('layouts.admin')

@section('title', 'Feedback Pengguna')
@section('header_title', 'Feedback Pengguna')
@section('header_subtitle', 'Evaluasi pengalaman pengguna terhadap sistem rekomendasi')

@section('content')

    <div class="mb-7">
        <h1 class="text-2xl font-bold tracking-tight text-slate-800">Feedback Pengguna</h1>
        <p class="mt-1 text-sm text-slate-500">Lihat penilaian dan saran pengguna untuk membantu meningkatkan kualitas sistem.</p>
    </div>

    {{-- STATISTIK --}}
    <div class="mb-7 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Feedback</p>
                    <h3 id="totalFeedback" class="mt-2 text-2xl font-bold text-slate-800">8</h3>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 8h10M7 12h6m-9 8l3-3h10a3 3 0 003-3V6a3 3 0 00-3-3H4a3 3 0 00-3 3v14z" /></svg>
                </div>
            </div>
            <p class="mt-3 text-xs text-slate-400">Seluruh masukan yang diterima</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Membantu</p>
                    <h3 id="helpfulCount" class="mt-2 text-2xl font-bold text-emerald-600">6</h3>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 10v11m0-11l4-7a3 3 0 013 3v4h5a2 2 0 012 2l-2 7a2 2 0 01-2 2H7m0-11H4a2 2 0 00-2 2v7a2 2 0 002 2h3" /></svg>
                </div>
            </div>
            <p class="mt-3 text-xs text-slate-400">Pengguna menjawab Ya</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Tidak Membantu</p>
                    <h3 id="notHelpfulCount" class="mt-2 text-2xl font-bold text-rose-600">2</h3>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-rose-50 text-rose-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 14V3m0 11l-4 7a3 3 0 01-3-3v-4H5a2 2 0 01-2-2l2-7a2 2 0 012-2h10m0 11h3a2 2 0 002-2V7a2 2 0 00-2-2h-3" /></svg>
                </div>
            </div>
            <p class="mt-3 text-xs text-slate-400">Pengguna menjawab Tidak</p>
        </div>
    </div>

    {{-- FILTER --}}
    <div class="mb-6 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="mb-4">
            <h2 class="font-bold text-slate-800">Filter Feedback</h2>
            <p class="mt-1 text-sm text-slate-500">Cari feedback berdasarkan pengguna, penilaian, atau tanggal.</p>
        </div>
        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
            <div>
                <label for="searchFeedback" class="mb-2 block text-sm font-medium text-slate-700">Cari Pengguna</label>
                <div class="relative">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7" /><path stroke-linecap="round" d="m16 16 4 4" /></svg>
                    <input id="searchFeedback" type="text" placeholder="Masukkan nama pengguna..." class="w-full rounded-lg border border-slate-200 py-2.5 pl-10 pr-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                </div>
            </div>
            <div>
                <label for="ratingFilter" class="mb-2 block text-sm font-medium text-slate-700">Penilaian</label>
                <select id="ratingFilter" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                    <option value="">Semua Penilaian</option>
                    <option value="yes">Membantu (Ya)</option>
                    <option value="no">Tidak Membantu (Tidak)</option>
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

    {{-- DAFTAR FEEDBACK --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col justify-between gap-2 border-b border-slate-200 p-5 sm:flex-row sm:items-center">
            <div>
                <h2 class="font-bold text-slate-800">Daftar Feedback</h2>
                <p class="mt-1 text-sm text-slate-500">Penilaian dan saran yang dikirimkan oleh pengguna.</p>
            </div>
            <span id="resultCount" class="text-sm font-medium text-slate-500">Menampilkan 8 feedback</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[850px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-4 font-semibold">No.</th>
                        <th class="px-6 py-4 font-semibold">Tanggal</th>
                        <th class="px-6 py-4 font-semibold">Pengguna</th>
                        <th class="px-6 py-4 font-semibold">Penilaian</th>
                        <th class="px-6 py-4 font-semibold">Saran</th>
                        <th class="px-6 py-4 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody id="feedbackTableBody" class="divide-y divide-slate-100"></tbody>
            </table>
        </div>
        <div id="emptyState" class="hidden px-6 py-12 text-center">
            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7" /><path stroke-linecap="round" d="m16 16 4 4" /></svg>
            </div>
            <h3 class="mt-3 font-semibold text-slate-800">Feedback tidak ditemukan</h3>
            <p class="mt-1 text-sm text-slate-500">Coba ubah kata kunci atau filter pencarian.</p>
        </div>
        <div class="flex flex-col justify-between gap-3 border-t border-slate-200 px-5 py-4 sm:flex-row sm:items-center">
            <p class="text-xs text-slate-500">Data ditampilkan berdasarkan contoh feedback.</p>
            <div class="flex items-center gap-2">
                <button disabled class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-300">Sebelumnya</button>
                <span class="rounded-lg bg-blue-600 px-3 py-2 text-xs font-semibold text-white">1</span>
                <button disabled class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-300">Selanjutnya</button>
            </div>
        </div>
    </div>

{{-- MODAL DETAIL FEEDBACK --}}
<div id="detailModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
    <div class="w-full max-w-xl overflow-hidden rounded-2xl bg-white shadow-xl">
        <div class="flex items-center justify-between border-b border-slate-200 px-6 py-5">
            <div>
                <h3 class="text-lg font-bold text-slate-800">Detail Feedback</h3>
                <p class="mt-1 text-xs text-slate-500">Informasi lengkap masukan pengguna</p>
            </div>
            <button onclick="closeDetailModal()" class="rounded-lg p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18" /></svg>
            </button>
        </div>
        <div class="space-y-5 p-6">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-xs text-slate-500">Nama Pengguna</p>
                    <p id="detailUser" class="mt-1 font-semibold text-slate-800">-</p>
                </div>
                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-xs text-slate-500">Tanggal Feedback</p>
                    <p id="detailDate" class="mt-1 font-semibold text-slate-800">-</p>
                </div>
            </div>
            <div>
                <p class="mb-2 text-sm font-semibold text-slate-700">Penilaian terhadap hasil rekomendasi</p>
                <div id="detailRating" class="inline-flex rounded-full px-3 py-1.5 text-sm font-semibold">-</div>
            </div>
            <div>
                <p class="mb-2 text-sm font-semibold text-slate-700">Saran atau Masukan</p>
                <div id="detailSuggestion" class="min-h-28 rounded-xl border border-slate-200 bg-white p-4 text-sm leading-6 text-slate-600">-</div>
            </div>
        </div>
        <div class="flex justify-end border-t border-slate-200 px-6 py-5">
            <button onclick="closeDetailModal()" class="rounded-lg bg-slate-800 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-900">Tutup</button>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // (SALIN SELURUH ISI SCRIPT JAVASCRIPT ANDA DARI FILE SEBELUMNYA KE SINI)
    const feedbackData = [
        { id: 1, date: '2026-11-24', user: 'Andi Pratama', email: 'andi@example.com', rating: 'yes', suggestion: 'Hasil rekomendasi cukup membantu dan pilihan smartphone sesuai dengan kebutuhan gaming saya. Akan lebih baik jika informasi harga dapat diperbarui secara berkala.' },
        { id: 2, date: '2026-11-23', user: 'Siti Rahma', email: 'siti@example.com', rating: 'yes', suggestion: 'Rekomendasi untuk fotografi sudah cukup sesuai. Saya terbantu membandingkan beberapa pilihan smartphone sebelum membeli.' },
        { id: 3, date: '2026-11-22', user: 'Budi Santoso', email: 'budi@example.com', rating: 'no', suggestion: 'Beberapa smartphone yang muncul kurang sesuai dengan preferensi saya. Mohon pertimbangkan informasi ketersediaan produk dan harga terbaru.' },
        { id: 4, date: '2026-11-21', user: 'Dewi Lestari', email: 'dewi@example.com', rating: 'yes', suggestion: 'Tampilan hasil rekomendasi mudah dipahami. Urutan rekomendasi juga membantu saya menentukan pilihan.' },
        { id: 5, date: '2026-11-20', user: 'Andi Pratama', email: 'andi@example.com', rating: 'yes', suggestion: 'Proses rekomendasi cepat dan hasilnya relevan. Semoga ke depannya pilihan merek smartphone bisa semakin banyak.' },
        { id: 6, date: '2026-11-18', user: 'Rizky Maulana', email: 'rizky@example.com', rating: 'no', suggestion: 'Saya berharap kriteria kamera dapat dijelaskan lebih rinci agar pengguna memahami dasar penilaian kamera.' },
        { id: 7, date: '2026-11-16', user: 'Siti Rahma', email: 'siti@example.com', rating: 'yes', suggestion: 'Sistem ini memudahkan saya menemukan alternatif smartphone sesuai anggaran.' },
        { id: 8, date: '2026-11-14', user: 'Fajar Nugraha', email: 'fajar@example.com', rating: 'yes', suggestion: 'Hasilnya informatif. Akan lebih menarik jika tersedia penjelasan singkat mengenai kelebihan setiap rekomendasi.' }
    ];

    function formatDate(value) { return new Date(value + 'T00:00:00').toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' }); }
    function ratingLabel(rating) { return rating === 'yes' ? 'Membantu' : 'Tidak Membantu'; }
    
    function renderFeedback() {
        const keyword = document.getElementById('searchFeedback').value.trim().toLowerCase();
        const rating = document.getElementById('ratingFilter').value;
        const date = document.getElementById('dateFilter').value;
        const filtered = feedbackData.filter(item => { const matchesName = item.user.toLowerCase().includes(keyword); const matchesRating = !rating || item.rating === rating; const matchesDate = !date || item.date === date; return matchesName && matchesRating && matchesDate; });
        const tbody = document.getElementById('feedbackTableBody');
        document.getElementById('resultCount').textContent = `Menampilkan ${filtered.length} dari ${feedbackData.length} feedback`;
        document.getElementById('emptyState').classList.toggle('hidden', filtered.length !== 0);
        tbody.innerHTML = filtered.map((item, index) => {
            const badgeClass = item.rating === 'yes' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700';
            const suggestionPreview = item.suggestion.length > 58 ? item.suggestion.slice(0, 58) + '...' : item.suggestion;
            return `
                <tr class="transition hover:bg-slate-50">
                    <td class="px-6 py-4 text-slate-500">${index + 1}</td>
                    <td class="whitespace-nowrap px-6 py-4 text-slate-600">${formatDate(item.date)}</td>
                    <td class="px-6 py-4"><p class="font-semibold text-slate-800">${item.user}</p><p class="mt-0.5 text-xs text-slate-400">${item.email}</p></td>
                    <td class="px-6 py-4"><span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold ${badgeClass}">${ratingLabel(item.rating)}</span></td>
                    <td class="max-w-xs px-6 py-4 text-slate-600">${suggestionPreview}</td>
                    <td class="px-6 py-4 text-center">
                        <button onclick="showDetail(${item.id})" class="inline-flex items-center gap-2 rounded-lg border border-blue-200 px-3 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-50">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z" /><circle cx="12" cy="12" r="2.5" /></svg>
                            Detail
                        </button>
                    </td>
                </tr>
            `;
        }).join('');
    }

    function showDetail(id) {
        const item = feedbackData.find(feedback => feedback.id === id);
        if (!item) return;
        document.getElementById('detailUser').textContent = item.user;
        document.getElementById('detailDate').textContent = formatDate(item.date);
        const ratingElement = document.getElementById('detailRating');
        ratingElement.textContent = ratingLabel(item.rating);
        ratingElement.className = item.rating === 'yes' ? 'inline-flex rounded-full bg-emerald-50 px-3 py-1.5 text-sm font-semibold text-emerald-700' : 'inline-flex rounded-full bg-rose-50 px-3 py-1.5 text-sm font-semibold text-rose-700';
        document.getElementById('detailSuggestion').textContent = item.suggestion;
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
        document.getElementById('searchFeedback').value = '';
        document.getElementById('ratingFilter').value = '';
        document.getElementById('dateFilter').value = '';
        renderFeedback();
    }

    document.getElementById('searchFeedback').addEventListener('input', renderFeedback);
    document.getElementById('ratingFilter').addEventListener('change', renderFeedback);
    document.getElementById('dateFilter').addEventListener('change', renderFeedback);
    renderFeedback();
</script>
@endpush