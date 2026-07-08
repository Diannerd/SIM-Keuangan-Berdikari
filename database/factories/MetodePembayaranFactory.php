<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\MetodePembayaran>
 */
class MetodePembayaranFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama' => $this->faker->randomElement(['Cash', 'Transfer Bank', 'OVO', 'GoPay', 'QRIS']),
            'kategori' => $this->faker->randomElement(['Cash', 'Bank', 'Digital']),
            'keterangan' => $this->faker->sentence(),
        ];
    }
}
