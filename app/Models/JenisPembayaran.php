<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class JenisPembayaran extends Model
{
    use HasFactory;

    protected $table = 'jenis_pembayaran';

    protected $fillable = ['nama', 'nominal_default', 'tipe', 'keterangan'];

    protected $casts = [
        'nominal_default' => 'decimal:2',
    ];

    // jenis_pembayaran (1) → tagihan (N)
    public function tagihan()
    {
        return $this->hasMany(Tagihan::class, 'jenis_pembayaran_id');
    }

    // pembayaran ↔ jenis_pembayaran (M:N via detail_pembayaran)
    public function pembayaran()
    {
        return $this->belongsToMany(Pembayaran::class, 'detail_pembayaran')
                    ->withPivot('jumlah')
                    ->withTimestamps();
    }
}
