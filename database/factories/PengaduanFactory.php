<?php

namespace Database\Factories;

use App\Models\Pengaduan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pengaduan>
 */
class PengaduanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kode' => 'ADU-'.now()->year.'-'.str_pad((string) fake()->unique()->numberBetween(1, 9999), 3, '0', STR_PAD_LEFT),
            'jenis' => fake()->randomElement(array_keys(Pengaduan::JENIS_LABELS)),
            'nama_pelapor' => fake()->name(),
            'email' => fake()->safeEmail(),
            'uraian' => fake()->paragraph(),
            'status' => 'Diterima',
            'is_anonim' => false,
        ];
    }
}
