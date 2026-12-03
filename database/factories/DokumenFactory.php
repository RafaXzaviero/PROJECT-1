<?php

namespace Database\Factories;

use App\Models\Dokumen;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Dokumen>
 */
class DokumenFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kategori' => fake()->randomElement(array_keys(Dokumen::KATEGORI_LABELS)),
            'badge' => 'PDF',
            'judul' => fake()->sentence(6),
            'tahun' => now()->year,
            'tombol' => '⬇ Unduh Dokumen',
            'url' => null,
            'urutan' => fake()->numberBetween(1, 20),
            'is_active' => true,
        ];
    }
}
