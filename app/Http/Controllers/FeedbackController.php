<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use App\Models\ProsesRekomendasi;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function store(Request $request, $idProses)
    {
        $proses = ProsesRekomendasi::where('id_proses', $idProses)
            ->where('id_pengguna', auth()->id())   // hanya pemilik proses
            ->firstOrFail();

        $data = $request->validate([
            'rating' => 'required|in:like,dislike',
            'saran'  => 'nullable|string|max:1000',
        ], [
            'rating.required' => 'Silakan pilih Membantu atau Tidak Membantu.',
        ]);

        Feedback::updateOrCreate(
            ['id_proses' => $proses->id_proses, 'id_pengguna' => auth()->id()],
            ['rating' => $data['rating'], 'saran' => $data['saran'] ?? null]
        );

        return back()->with('feedback_sukses', 'Terima kasih atas penilaianmu!');
    }
}