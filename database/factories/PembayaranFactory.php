<?php

namespace Database\Factories;

use App\Models\Siswa;
use App\Models\User;
use App\Models\MetodePembayaran;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PembayaranFactory extends Factory
{
    public function definition(): array
    {
        $tanggal = $this->faker->dateTimeBetween('-6 months', 'now');

        return [
            'siswa_id'             => Siswa::inRandomOrder()->value('id') ?? Siswa::factory(),
            'user_id'              => User::inRandomOrder()->value('id') ?? User::factory(),
            'metode_pembayaran_id' => MetodePembayaran::inRandomOrder()->value('id') ?? MetodePembayaran::factory(),
            'no_kwitansi'          => 'KW-' . date('Ymd', $tanggal->getTimestamp()) . '-' . strtoupper(Str::random(4)),
            'tanggal_bayar'        => $tanggal,
            'total_bayar'          => $this->faker->randomElement([150000, 250000, 500000, 750000]),
            'bukti_bayar'          => null,
            'qr_code'              => null,
            'status'               => $this->faker->randomElement(['terverifikasi', 'terverifikasi', 'pending']),
        ];
    }
}
