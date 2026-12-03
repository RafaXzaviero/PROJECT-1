<?php

namespace Database\Factories;

use App\Models\Artikel;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Artikel>
 */
class ArtikelFactory extends Factory
{
    public function definition(): array
    {
        $judul = fake()->sentence(6);

        return [
            'kategori' => fake()->randomElement(array_keys(Artikel::KATEGORI_LABELS)),
            'judul' => $judul,
            'slug' => Str::slug($judul).'-'.fake()->unique()->numberBetween(100, 99999),
            'ringkasan' => fake()->sentence(16),
            'konten' => fake()->paragraphs(3, true),
            'is_published' => true,
            'published_at' => now(),
        ];
    }
}
