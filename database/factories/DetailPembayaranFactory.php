<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\DetailPembayaran>
 */
class DetailPembayaranFactory extends Factory
{
    public function definition(): array
    {
        return [
            'pembayaran_id' => \App\Models\Pembayaran::inRandomOrder()->value('id') ?? \App\Models\Pembayaran::factory(),
            'jenis_pembayaran_id' => \App\Models\JenisPembayaran::inRandomOrder()->value('id') ?? \App\Models\JenisPembayaran::factory(),
            'jumlah' => $this->faker->numberBetween(1,3),
        ];
    }
}
