<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\JenisPembayaran>
 */
class JenisPembayaranFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama' => $this->faker->randomElement(['SPP', 'Seragam', 'Ujian', 'Buku', 'Kegiatan']),
        ];
    }
}
