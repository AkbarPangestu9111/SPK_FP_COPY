@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('header_title', 'Dashboard')
@section('header_subtitle', 'Ringkasan aktivitas sistem SPK Smartphone')

@section('content')

    <!-- Welcome -->
    <div class="mb-7">
        <h1 class="text-2xl font-bold text-slate-800">
            Selamat Datang, Admin!
        </h1>
        <p class="text-slate-500 mt-1">
            Berikut adalah ringkasan data dan aktivitas aplikasi saat ini.
        </p>
    </div>

    <!-- STATISTIC CARDS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">

        <!-- Total Smartphone -->
        <a href="/admin/smartphone" class="bg-white p-6 rounded-xl border border-slate-200 hover:border-blue-400 hover:shadow-md transition">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm text-slate-500 font-medium">Total Smartphone</p>
                    <h3 class="text-3xl font-bold text-slate-800 mt-3">{{ $totalSmartphone }}</h3>
                    <p class="text-xs text-slate-400 mt-2">Data alternatif tersedia</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-2xl">▣</div>
            </div>
            <p class="text-sm text-blue-600 font-medium mt-5">Kelola data smartphone →</p>
        </a>

        <!-- Total Pengguna -->
        <a href="/admin/pengguna" class="bg-white p-6 rounded-xl border border-slate-200 hover:border-blue-400 hover:shadow-md transition">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm text-slate-500 font-medium">Total Pengguna</p>
                    <h3 class="text-3xl font-bold text-slate-800 mt-3">{{ $totalPengguna }}</h3>
                    <p class="text-xs text-slate-400 mt-2">Pengguna terdaftar</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-violet-50 text-violet-600 flex items-center justify-center text-2xl">♙</div>
            </div>
            <p class="text-sm text-blue-600 font-medium mt-5">Lihat pengguna →</p>
        </a>

        <!-- Total Rekomendasi -->
        <a href="/admin/riwayat" class="bg-white p-6 rounded-xl border border-slate-200 hover:border-blue-400 hover:shadow-md transition">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm text-slate-500 font-medium">Total Rekomendasi</p>
                    <h3 class="text-3xl font-bold text-slate-800 mt-3">{{ $totalRekomendasi }}</h3>
                    <p class="text-xs text-slate-400 mt-2">Rekomendasi diproses</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl">◷</div>
            </div>
            <p class="text-sm text-blue-600 font-medium mt-5">Lihat riwayat →</p>
        </a>

        <!-- Total Kriteria -->
        <a href="/admin/kriteria" class="bg-white p-6 rounded-xl border border-slate-200 hover:border-blue-400 hover:shadow-md transition">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm text-slate-500 font-medium">Total Kriteria</p>
                    <h3 class="text-3xl font-bold text-slate-800 mt-3">{{ $totalKriteria }}</h3>
                    <p class="text-xs text-slate-400 mt-2">Kriteria utama sistem</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-2xl">◈</div>
            </div>
            <p class="text-sm text-blue-600 font-medium mt-5">Kelola kriteria →</p>
        </a>

        <!-- Feedback Positif -->
        <a href="/admin/feedback" class="bg-white p-6 rounded-xl border border-slate-200 hover:border-emerald-400 hover:shadow-md transition">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm text-slate-500 font-medium">Feedback Positif</p>
                    <h3 class="text-3xl font-bold text-slate-800 mt-3">{{ $feedbackPositif }}</h3>
                    <p class="text-xs text-emerald-600 mt-2">Hasil rekomendasi membantu</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl">✓</div>
            </div>
            <p class="text-sm text-blue-600 font-medium mt-5">Lihat feedback →</p>
        </a>

        <!-- Feedback Negatif -->
        <a href="/admin/feedback" class="bg-white p-6 rounded-xl border border-slate-200 hover:border-red-400 hover:shadow-md transition">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm text-slate-500 font-medium">Feedback Negatif</p>
                    <h3 class="text-3xl font-bold text-slate-800 mt-3">{{ $feedbackNegatif }}</h3>
                    <p class="text-xs text-red-600 mt-2">Hasil rekomendasi tidak membantu</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-red-50 text-red-600 flex items-center justify-center text-2xl">!</div>
            </div>
            <p class="text-sm text-blue-600 font-medium mt-5">Lihat feedback →</p>
        </a>

    </div>

    <!-- ACTIVITY AND FEEDBACK -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mt-8">

        <!-- Latest Recommendation -->
        <section class="xl:col-span-2 bg-white rounded-xl border border-slate-200">
            <div class="p-6 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-slate-800">Aktivitas Rekomendasi Terbaru</h3>
                    <p class="text-sm text-slate-500 mt-1">Riwayat rekomendasi pengguna</p>
                </div>
                <a href="/admin/riwayat" class="text-sm text-blue-600 font-semibold hover:text-blue-800">Lihat Semua →</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-slate-500">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Pengguna</th>
                            <th class="px-6 py-4 font-semibold">Kebutuhan</th>
                            <th class="px-6 py-4 font-semibold">Tanggal</th>
                            <th class="px-6 py-4 font-semibold">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        {{-- LOOPING DATA ASLI DARI DATABASE --}}
                        @forelse($latestRekomendasi as $rek)
                            <tr>
                                <td class="px-6 py-4 font-medium text-slate-700">
                                    {{ $rek->pengguna->nama ?? 'Pengguna Dihapus' }}
                                </td>
                                <td class="px-6 py-4 text-slate-600">
                                    {{ $rek->jenisHp->nama_jenis ?? 'Kustom' }}
                                </td>
                                <td class="px-6 py-4 text-slate-500">
                                    {{ \Carbon\Carbon::parse($rek->tanggal)->translatedFormat('d M Y') }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="bg-emerald-50 text-emerald-700 px-3 py-1 rounded-full text-xs font-semibold">
                                        Selesai
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-slate-500">
                                    Belum ada aktivitas rekomendasi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Feedback Summary -->
        <section class="bg-white rounded-xl border border-slate-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-slate-800">Ringkasan Feedback</h3>
                    <p class="text-sm text-slate-500 mt-1">Tanggapan pengguna</p>
                </div>
                <a href="/admin/feedback" class="text-sm text-blue-600 font-semibold">Detail →</a>
            </div>

            <div class="mt-8 flex justify-center">
                <div class="w-40 h-40 rounded-full flex items-center justify-center" style="background: conic-gradient(#10b981 0% 87.6%, #ef4444 87.6% 100%);">
                    <div class="w-28 h-28 rounded-full bg-white flex flex-col items-center justify-center">
                        <span class="text-2xl font-bold text-slate-800">{{ $totalFeedback }}</span>
                        <span class="text-xs text-slate-500">Total feedback</span>
                    </div>
                </div>
            </div>

            <div class="mt-8 space-y-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
                        <span class="text-sm text-slate-600">Positif</span>
                    </div>
                    <span class="text-sm font-semibold text-slate-800">{{ $feedbackPositif }} (87,6%)</span>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-red-500"></span>
                        <span class="text-sm text-slate-600">Negatif</span>
                    </div>
                    <span class="text-sm font-semibold text-slate-800">{{ $feedbackNegatif }} (12,4%)</span>
                </div>
            </div>

            <a href="/admin/feedback" class="block text-center mt-7 py-3 rounded-lg bg-blue-50 text-blue-700 font-semibold text-sm hover:bg-blue-100 transition">Lihat Semua Feedback</a>
        </section>
    </div>

    <!-- Latest Feedback -->
    <section class="bg-white rounded-xl border border-slate-200 mt-6">
        <div class="p-6 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h3 class="font-bold text-slate-800">Feedback Pengguna Terbaru</h3>
                <p class="text-sm text-slate-500 mt-1">Tanggapan terhadap hasil rekomendasi</p>
            </div>
            <a href="/admin/feedback" class="text-sm text-blue-600 font-semibold hover:text-blue-800">Lihat Semua →</a>
        </div>

        <div class="divide-y divide-slate-100">
            <div class="p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="font-semibold text-slate-800">Andi</span>
                        <span class="bg-emerald-50 text-emerald-700 px-2 py-1 rounded-full text-xs font-semibold">Positif</span>
                    </div>
                    <p class="text-sm text-slate-500 mt-2">Hasil rekomendasi cukup membantu saya menemukan smartphone gaming.</p>
                </div>
                <span class="text-xs text-slate-400 whitespace-nowrap">14 Nov 2026</span>
            </div>

            <div class="p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="font-semibold text-slate-800">Budi</span>
                        <span class="bg-red-50 text-red-700 px-2 py-1 rounded-full text-xs font-semibold">Negatif</span>
                    </div>
                    <p class="text-sm text-slate-500 mt-2">Saya berharap ada lebih banyak pilihan smartphone dengan harga terjangkau.</p>
                </div>
                <span class="text-xs text-slate-400 whitespace-nowrap">13 Nov 2026</span>
            </div>
        </div>
    </section>

    <p class="text-xs text-slate-400 text-center mt-8">
        SPK Smartphone Recommendation System &copy; 2026
    </p>

@endsection