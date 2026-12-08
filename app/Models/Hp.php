<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Hp extends Model
{
    protected $table = 'hp';
    protected $primaryKey = 'id_hp';
    public $timestamps = false;

    protected $fillable = [
        'id_brand', 
        'id_jenis', 
        'nama_hp', 
        'tahun_rilis', 
        'gambar', 
        'deskripsi'
    ];

    public function brand(): BelongsTo
    {
        return $this->belongsTo(BrandHp::class, 'id_brand', 'id_brand');
    }

    public function jenis(): BelongsTo
    {
        return $this->belongsTo(JenisHp::class, 'id_jenis', 'id_jenis');
    }

    public function nilaiHp()
    {
        return $this->hasMany(NilaiHp::class, 'id_hp', 'id_hp');
    }
}