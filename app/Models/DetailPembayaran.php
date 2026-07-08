<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DetailPembayaran extends Pivot
{
    use HasFactory;

    protected $table = 'detail_pembayaran';

    public $incrementing = true; // pivot ini punya id auto-increment

    protected $fillable = ['pembayaran_id', 'jenis_pembayaran_id', 'jumlah'];

    protected $casts = [
        'jumlah' => 'decimal:2',
    ];

    public function pembayaran()
    {
        return $this->belongsTo(Pembayaran::class, 'pembayaran_id');
    }

    public function jenisPembayaran()
    {
        return $this->belongsTo(JenisPembayaran::class, 'jenis_pembayaran_id');
    }
}
