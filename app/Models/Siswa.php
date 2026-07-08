<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswa';

    protected $fillable = [
        'nis', 'nama', 'kelas_id', 'tahun_ajaran_id',
        'nama_ortu', 'no_telp_ortu', 'alamat', 'status', 'foto',
    ];

    // siswa (N) → kelas (1)
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    // siswa (N) → tahun_ajaran (1)
    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id');
    }

    // siswa (1) → tagihan (N)
    public function tagihan()
    {
        return $this->hasMany(Tagihan::class, 'siswa_id');
    }

    // siswa (1) → pembayaran (N)
    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class, 'siswa_id');
    }

    // Search helper (dipakai di SiswaController)
    public function scopeSearch($query, $term)
    {
        return $query->when($term, function ($q) use ($term) {
            $q->where('nama', 'like', "%{$term}%")
              ->orWhere('nis', 'like', "%{$term}%");
        });
    }
}
