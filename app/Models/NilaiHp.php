<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NilaiHp extends Model
{
    protected $table = 'nilai_hp';
    public $timestamps = false;
    public $incrementing = false; // Karena primary key-nya gabungan (id_hp, id_kriteria)
    
    protected $fillable = ['id_hp', 'id_kriteria', 'nilai'];

    public function kriteria()
    {
        return $this->belongsTo(Kriteria::class, 'id_kriteria', 'id_kriteria');
    }
}