<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TahunAjaran extends Model
{
    use HasFactory;

    protected $table = 'tahun_ajaran';

    protected $fillable = ['nama', 'tanggal_mulai', 'tanggal_selesai', 'status_aktif'];

    protected $casts = [
        'tanggal_mulai'   => 'date',
        'tanggal_selesai' => 'date',
        'status_aktif'    => 'boolean',
    ];

    // tahun_ajaran (1) → siswa (N)
    public function siswa()
    {
        return $this->hasMany(Siswa::class, 'tahun_ajaran_id');
    }

    // tahun_ajaran (1) → tagihan (N)
    public function tagihan()
    {
        return $this->hasMany(Tagihan::class, 'tahun_ajaran_id');
    }

    // Scope tahun ajaran yang sedang aktif
    public function scopeAktif($query)
    {
        return $query->where('status_aktif', true);
    }
}
