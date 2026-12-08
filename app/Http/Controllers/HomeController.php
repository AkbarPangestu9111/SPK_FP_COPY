<?php

namespace App\Http\Controllers;

use App\Services\RekomendasiService;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /** Beranda: landing page + riwayat rekomendasi milik pengguna yang login. */
    public function index(RekomendasiService $service)
    {
        $riwayat = Auth::check()
            ? $service->riwayatBeranda((int) Auth::id())
            : ['jenis' => [], 'kustom' => []];

        return view('pages.home', [              // ← DIUBAH di sini
            'riwayatJenis'  => $riwayat['jenis'],
            'riwayatKustom' => $riwayat['kustom'],
        ]);
    }
}