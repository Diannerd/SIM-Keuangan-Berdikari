<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas';

    protected $fillable = ['nama_kelas', 'tingkat', 'wali_kelas'];

    // kelas (1) → siswa (N)
    public function siswa()
    {
        return $this->hasMany(Siswa::class, 'kelas_id');
    }
}
