<?php

namespace Database\Factories;

use App\Models\AnggaranProgram;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AnggaranProgram>
 */
class AnggaranProgramFactory extends Factory
{
    public function definition(): array
    {
        $pagu = fake()->numberBetween(1_000_000_000, 25_000_000_000);
        $realisasi = fake()->numberBetween(500_000_000, $pagu);

        return [
            'tahun' => now()->year,
            'program' => 'Program '.fake()->words(4, true),
            'pagu' => $pagu,
            'realisasi' => $realisasi,
            'urutan' => fake()->numberBetween(1, 10),
        ];
    }
}
