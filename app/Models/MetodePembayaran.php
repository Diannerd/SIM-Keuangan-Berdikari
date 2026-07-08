<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MetodePembayaran extends Model
{
    use HasFactory;

    protected $table = 'metode_pembayaran';

    protected $fillable = ['nama', 'kategori', 'keterangan'];


    // metode_pembayaran (1) → pembayaran (N)
    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class, 'metode_pembayaran_id');
    }
}
