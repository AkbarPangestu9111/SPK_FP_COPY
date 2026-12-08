<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HasilRekomendasi extends Model
{
    protected $table = 'hasil_rekomendasi';
    protected $primaryKey = 'id_hasil';
    public $timestamps = false;

    protected $guarded = [];

    protected $casts = [
        'nilai_preferensi' => 'float',
        'peringkat'        => 'integer',
    ];

    public function hp(): BelongsTo
    {
        return $this->belongsTo(Hp::class, 'id_hp', 'id_hp');
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriHasil::class, 'id_kategori', 'id_kategori');
    }

    public function proses(): BelongsTo
    {
        return $this->belongsTo(ProsesRekomendasi::class, 'id_proses', 'id_proses');
    }
}
