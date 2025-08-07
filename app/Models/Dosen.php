<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    use HasFactory;

    protected $fillable = ['nama', 'nip', 'email', 'alamat', 'prodi', 'tanggal_lahir'];

    // Relasi: 1 dosen memiliki banyak mata kuliah
    public function mataKuliahs()
    {
        return $this->hasMany(MataKuliah::class);
    }
}
