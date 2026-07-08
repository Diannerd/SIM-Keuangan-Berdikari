<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';

    protected $fillable = [
        'siswa_id', 'user_id', 'metode_pembayaran_id',
        'no_kwitansi', 'tanggal_bayar', 'total_bayar',
        'bukti_bayar', 'qr_code', 'status',
    ];

    protected $casts = [
        'tanggal_bayar' => 'date',
        'total_bayar'   => 'decimal:2',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    // pembayaran (N) → users (1) [petugas yang menginput]
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function metodePembayaran()
    {
        return $this->belongsTo(MetodePembayaran::class, 'metode_pembayaran_id');
    }

    // pembayaran ↔ jenis_pembayaran (M:N via detail_pembayaran)
    public function jenisPembayaran()
    {
        return $this->belongsToMany(JenisPembayaran::class, 'detail_pembayaran')
                    ->withPivot('jumlah')
                    ->withTimestamps();
    }

    // Akses baris pivot langsung bila perlu
    public function detailPembayaran()
    {
        return $this->hasMany(DetailPembayaran::class, 'pembayaran_id');
    }

    public function scopeTerverifikasi($query)
    {
        return $query->where('status', 'terverifikasi');
    }
}
