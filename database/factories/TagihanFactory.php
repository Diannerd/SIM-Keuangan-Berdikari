<?php

namespace Database\Factories;

use App\Models\Siswa;
use App\Models\JenisPembayaran;
use App\Models\TahunAjaran;
use Illuminate\Database\Eloquent\Factories\Factory;

class TagihanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'siswa_id'            => Siswa::inRandomOrder()->value('id') ?? Siswa::factory(),
            'jenis_pembayaran_id' => JenisPembayaran::inRandomOrder()->value('id') ?? JenisPembayaran::factory(),
            'tahun_ajaran_id'     => TahunAjaran::inRandomOrder()->value('id') ?? TahunAjaran::factory(),
            'periode_bulan'       => $this->faker->dateTimeBetween('-6 months', '+1 month')->format('Y-m'),
            'nominal'             => $this->faker->randomElement([150000, 250000, 500000, 750000]),
            'jatuh_tempo'         => $this->faker->dateTimeBetween('-2 months', '+1 month'),
            'status'              => $this->faker->randomElement(['belum_lunas', 'lunas']),
        ];
    }

    // State helper: tagihan yang belum lunas
    public function belumLunas(): static
    {
        return $this->state(fn () => ['status' => 'belum_lunas']);
    }
}
