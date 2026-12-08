<?php

namespace App\Http\Controllers;

use App\Models\Feedback;

class AdminFeedbackController extends Controller
{
    public function index()
    {
        $feedbacks = Feedback::with('pengguna')
            ->latest('created_at')
            ->get();

        // Ubah ke format yang dipakai script di view
        $feedbackData = $feedbacks->map(fn ($fb) => [
            'id'         => $fb->id_feedback,
            'date'       => $fb->created_at->format('Y-m-d'),
            'user'       => $fb->pengguna->nama ?? 'Pengguna dihapus',
            'email'      => $fb->pengguna->email ?? '-',
            'rating'     => $fb->rating === 'like' ? 'yes' : 'no',
            'suggestion' => $fb->saran ?: '(Tidak ada saran)',
        ])->values();

        return view('admin.feedback-pengguna', [
            'feedbackData'  => $feedbackData,
            'total'         => $feedbacks->count(),
            'membantu'      => $feedbacks->where('rating', 'like')->count(),
            'tidakMembantu' => $feedbacks->where('rating', 'dislike')->count(),
        ]);
    }
}   