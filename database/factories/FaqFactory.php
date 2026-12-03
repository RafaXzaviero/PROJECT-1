<?php

namespace Database\Factories;

use App\Models\Faq;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Faq>
 */
class FaqFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kategori' => 'Umum',
            'pertanyaan' => fake()->sentence(8).'?',
            'jawaban' => fake()->paragraph(),
            'urutan' => fake()->numberBetween(1, 20),
            'is_active' => true,
        ];
    }
}
