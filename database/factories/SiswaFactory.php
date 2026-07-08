<?php

namespace Database\Factories;

use App\Models\Kelas;
use App\Models\TahunAjaran;
use Illuminate\Database\Eloquent\Factories\Factory;

class SiswaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nis'             => $this->faker->unique()->numerify('2024####'),
            'nama'            => $this->faker->name(),
            'kelas_id'        => Kelas::inRandomOrder()->value('id') ?? Kelas::factory(),
            'tahun_ajaran_id' => TahunAjaran::inRandomOrder()->value('id') ?? TahunAjaran::factory(),
            'nama_ortu'       => $this->faker->name(),
            // Nomor WA format 62 (dipakai untuk WhatsApp Gateway nanti)
            'no_telp_ortu'    => '628' . $this->faker->numerify('##########'),
            'alamat'          => $this->faker->address(),
            'status'          => 'aktif',
            'foto'            => null,
        ];
    }
}
