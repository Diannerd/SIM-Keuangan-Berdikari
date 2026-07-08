<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\TahunAjaran>
 */
class TahunAjaranFactory extends Factory
{
    public function definition(): array
    {
        $start = $this->faker->numberBetween(2018, date('Y'));
        $end = $start + 1;
        return [
            'nama' => "{$start}/{$end}",
        ];
    }
}
