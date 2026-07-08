<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Kelas>
 */
class KelasFactory extends Factory
{
    public function definition(): array
    {
        $tingkat = $this->faker->randomElement([10, 11, 12]);
        return [
            'nama_kelas' => $tingkat . ' ' . $this->faker->randomElement(['A','B','C','D']),
            'tingkat'    => $tingkat,
            'wali_kelas' => $this->faker->name(),
        ];
    }
}
