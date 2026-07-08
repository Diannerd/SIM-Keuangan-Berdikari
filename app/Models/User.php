<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Activitylog\Traits\CausesActivity;

class User extends Authenticatable
{
    use HasFactory, Notifiable, CausesActivity;

    /**
     * Kolom yang boleh diisi massal (mass assignment).
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',        // 'admin' atau 'petugas'
        'no_telp',
        'foto',
    ];

    /**
     * Kolom yang disembunyikan saat serialisasi (JSON/array).
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Cast kolom ke tipe data tertentu.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    /* ══════════════════════════════════════════════════
     |  ROLE HELPER METHODS
     |  Pemakaian di Blade: @if(auth()->user()->isAdmin())
     * ══════════════════════════════════════════════════ */

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isPetugas(): bool
    {
        return $this->role === 'petugas';
    }

    /* ══════════════════════════════════════════════════
     |  RELASI
     * ══════════════════════════════════════════════════ */

    public function pembayaran()
    {
        return $this->hasMany(\App\Models\Pembayaran::class);
    }

    public function activityLogs()
    {
        return $this->hasMany(\App\Models\ActivityLog::class);
    }
}
