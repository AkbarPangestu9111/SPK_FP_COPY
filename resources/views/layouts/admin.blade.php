<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') | SPK Smartphone</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body class="bg-slate-50 text-slate-800 antialiased">
<div class="min-h-screen flex">

    {{-- SIDEBAR --}}
    <aside class="hidden w-64 shrink-0 border-r border-slate-200 bg-white lg:flex lg:flex-col">
        <div class="flex h-20 items-center gap-3 border-b border-slate-200 px-6">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-white">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m9-9H3" /></svg>
            </div>
            <div>
                <h1 class="text-base font-bold text-slate-800">SPK Smartphone</h1>
                <p class="text-xs text-slate-500">Admin Panel</p>
            </div>
        </div>

        <nav class="flex-1 space-y-1 px-4 py-6 overflow-y-auto">
            <a href="{{ url('/') }}" class="flex items-center gap-3 rounded-lg px-3 py-3 mb-5 text-sm font-semibold text-blue-700 bg-blue-50 border border-blue-200 transition hover:bg-blue-100">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                Kembali ke Beranda
            </a>

            <p class="mb-3 px-3 text-xs font-semibold uppercase tracking-wider text-slate-400">Menu Utama</p>

            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-600 hover:bg-slate-100' }}">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13h8V3H3v10zm10 8h8V11h-8v10zM3 21h8v-6H3v6zm10-12h8V3h-8v6z" /></svg>
                Dashboard
            </a>

            <a href="{{ route('admin.smartphone') }}" class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium transition {{ request()->routeIs('admin.smartphone') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-600 hover:bg-slate-100' }}">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="6" y="2" width="12" height="20" rx="2" /><path stroke-linecap="round" d="M11 18h2" /></svg>
                Manajemen Smartphone
            </a>

            <a href="{{ route('admin.kriteria') }}" class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium transition {{ request()->routeIs('admin.kriteria') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-600 hover:bg-slate-100' }}">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 8h6m-6 4h6" /></svg>
                Manajemen Kriteria
            </a>

            {{-- LINK PROFIL AHP DIPERBAIKI --}}
            <a href="{{ route('admin.profil-ahp') }}" class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium transition {{ request()->routeIs('admin.profil-ahp') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-600 hover:bg-slate-100' }}">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                Profil & Bobot AHP
            </a>

            {{-- LINK RIWAYAT --}}
            <a href="{{ route('admin.riwayat') }}" class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium transition {{ request()->routeIs('admin.riwayat*') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-600 hover:bg-slate-100' }}">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                Riwayat Rekomendasi
            </a>

            {{-- LINK FEEDBACK DIPERBAIKI --}}
            <a href="{{ route('admin.feedback') }}" class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium transition {{ request()->routeIs('admin.feedback') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-600 hover:bg-slate-100' }}">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 8h10M7 12h6m-9 8l3-3h10a3 3 0 003-3V6a3 3 0 00-3-3H4a3 3 0 00-3 3v14z" /></svg>
                Feedback Pengguna
            </a>

        </nav>

        <div class="border-t border-slate-200 p-4">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium text-red-600 transition hover:bg-red-50 text-left">
                    <span>&gt;]</span> Logout
                </button>
            </form>
        </div>
    </aside>

    {{-- MAIN CONTENT --}}
    <main class="min-w-0 flex-1 flex flex-col">
        {{-- TOPBAR --}}
        <header class="h-20 bg-white border-b border-slate-200 flex items-center justify-between px-8 shrink-0">
            <div>
                <h2 class="text-xl font-bold text-slate-800">@yield('header_title', 'Dashboard')</h2>
                <p class="text-sm text-slate-500">@yield('header_subtitle', 'Ringkasan aktivitas sistem')</p>
            </div>

            <div class="flex items-center gap-3">
                <div class="text-right">
                    <p class="text-sm font-semibold text-slate-800">{{ auth()->user()->nama ?? 'Administrator' }}</p>
                    <p class="text-xs text-slate-500 capitalize">{{ auth()->user()->role ?? 'Admin' }}</p>
                </div>
                <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center font-bold">
                    {{ substr(auth()->user()->nama ?? 'A', 0, 1) }}
                </div>
            </div>
        </header>

        {{-- ISI HALAMAN --}}
        <div class="p-8 flex-1 overflow-y-auto">
            @yield('content')
        </div>
    </main>

</div>
@stack('scripts')
</body>
</html>