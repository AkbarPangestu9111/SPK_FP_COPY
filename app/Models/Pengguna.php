<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pengguna extends Authenticatable
{
    use Notifiable;

    protected $table = 'pengguna';
    protected $primaryKey = 'id_pengguna';
    public $timestamps = false;

    protected $fillable = [
        'nama',
        'email',
        'password_hash',
        'role',
    ];

    protected $hidden = [
        'password_hash',
    ];

    // Beri tahu Laravel bahwa password ada di kolom 'password_hash'
    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    // Beri tahu Laravel nama kolom untuk auto-rehash
    public function getAuthPasswordName()
    {
        return 'password_hash';
    }

    // Matikan fitur remember_token karena tidak ada di database
    public function getRememberTokenName()
    {
        return null; 
    }
}