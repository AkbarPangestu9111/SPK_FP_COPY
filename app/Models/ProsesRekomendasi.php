<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProsesRekomendasi extends Model
{
    protected $table = 'proses_rekomendasi';
    protected $primaryKey = 'id_proses';
    public $timestamps = false;

    // status_konsisten adalah kolom generated: tidak boleh diisi manual.
    protected $fillable = [
        'id_pengguna',
        'tipe_rekomendasi',
        'id_jenis_filter',
        'id_brand_filter',
        'budget_max',
        'lambda_max',
        'ci',
        'cr',
    ];

    protected $casts = [
        'tanggal'          => 'datetime',
        'budget_max'       => 'float',
        'lambda_max'       => 'float',
        'ci'               => 'float',
        'cr'               => 'float',
        'status_konsisten' => 'boolean',
    ];

    /** Label profil kebutuhan: nama jenis HP (tipe jenis) atau "Kustom". */
    public function getProfilLabelAttribute(): string
    {
        return $this->tipe_rekomendasi === 'jenis'
            ? ($this->jenis?->nama_jenis ?? 'Jenis HP')
            : 'Kustom';
    }

    public function jenis(): BelongsTo
    {
        return $this->belongsTo(JenisHp::class, 'id_jenis_filter', 'id_jenis');
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(BrandHp::class, 'id_brand_filter', 'id_brand');
    }

    public function hasil(): HasMany
    {
        return $this->hasMany(HasilRekomendasi::class, 'id_proses', 'id_proses');
    }
        // Relasi ke tabel pengguna
    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    // Relasi ke tabel jenis_hp (untuk tahu ini rekomendasi Gaming/Fotografi/dll)
    public function jenisHp()
    {
        return $this->belongsTo(JenisHp::class, 'id_jenis_filter', 'id_jenis');
    }
}
