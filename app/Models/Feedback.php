<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    protected $table = 'feedback';
    protected $primaryKey = 'id_feedback';

    // tabel hanya punya created_at, tanpa updated_at
    const UPDATED_AT = null;

    protected $fillable = ['id_proses', 'id_pengguna', 'rating', 'saran'];

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    public function proses()
    {
        return $this->belongsTo(ProsesRekomendasi::class, 'id_proses', 'id_proses');
    }
}