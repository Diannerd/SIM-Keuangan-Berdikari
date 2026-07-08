<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Buat akun admin & petugas default untuk development/testing.
     *
     * Jalankan: php artisan db:seed --class=UserSeeder
     * Atau ikut DatabaseSeeder: php artisan db:seed
     */
    public function run(): void
    {
        // ── ADMIN default ───────────────────────────────────
        User::updateOrCreate(
            ['email' => 'admin@berdikari.sch.id'],
            [
                'name'     => 'Administrator',
                'email'    => 'admin@berdikari.sch.id',
                'password' => Hash::make('Admin@1234'),
                'role'     => 'admin',
                'no_telp'  => '081234567890',
            ]
        );

        // ── PETUGAS / BENDAHARA default ─────────────────────
        User::updateOrCreate(
            ['email' => 'bendahara@berdikari.sch.id'],
            [
                'name'     => 'Bendahara Sekolah',
                'email'    => 'bendahara@berdikari.sch.id',
                'password' => Hash::make('Petugas@1234'),
                'role'     => 'petugas',
                'no_telp'  => '089876543210',
            ]
        );

        $this->command->info('✓ Akun default berhasil dibuat:');
        $this->command->table(
            ['Role', 'Email', 'Password'],
            [
                ['Admin',   'admin@berdikari.sch.id',      'Admin@1234'],
                ['Petugas', 'bendahara@berdikari.sch.id', 'Petugas@1234'],
            ]
        );
    }
}
