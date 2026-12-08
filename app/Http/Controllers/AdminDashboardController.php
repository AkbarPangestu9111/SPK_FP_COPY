<?php

namespace App\Http\Controllers;

use App\Models\Hp;
use App\Models\Kriteria;
use App\Models\Pengguna;
use App\Models\ProsesRekomendasi;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // 1. Ambil total data dari masing-masing tabel
        $totalSmartphone = Hp::count();
        $totalPengguna   = Pengguna::count();
        $totalKriteria   = Kriteria::count();
        $totalRekomendasi = ProsesRekomendasi::count();

        // 2. Ambil 5 riwayat rekomendasi terbaru
        // Kita gunakan relasi 'pengguna' dan 'jenisHp' agar bisa menampilkan nama user & jenis
        $latestRekomendasi = ProsesRekomendasi::with(['pengguna', 'jenisHp'])
            ->orderBy('tanggal', 'desc')
            ->take(5)
            ->get();

        // 3. Data Feedback (Sementara pakai dummy karena tabel feedback belum ada di database)
        $feedbackPositif = 85;
        $feedbackNegatif = 12;
        $totalFeedback   = $feedbackPositif + $feedbackNegatif;

        // Kirim semua variabel ke view dashboard
        return view('admin.dashboard', compact(
            'totalSmartphone',
            'totalPengguna',
            'totalKriteria',
            'totalRekomendasi',
            'latestRekomendasi',
            'feedbackPositif',
            'feedbackNegatif',
            'totalFeedback'
        ));
    }
}