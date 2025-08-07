<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Mahasiswa extends Model
{

    use HasFactory;
    protected $fillable = ['nama', 'nim', 'email', 'alamat', 'jurusan', 'tanggal_lahir'];

        public function nilai()
{
    return $this->hasMany(Nilai::class);
}
}

