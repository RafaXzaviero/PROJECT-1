<?php

namespace Database\Factories;

use App\Models\Permohonan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Permohonan>
 */
class PermohonanFactory extends Factory
{
    public function definition(): array
    {
        $token = Permohonan::issueTrackingToken();

        return [
            'reg' => 'REG-'.now()->year.'-'.str_pad((string) fake()->unique()->numberBetween(100, 99999), 5, '0', STR_PAD_LEFT),
            'tracking_token_hash' => $token['hash'],
            'tracking_token_hint' => $token['hint'],
            'kategori' => fake()->randomElement(Permohonan::KATEGORI),
            'nama' => fake()->name(),
            'nik' => (string) fake()->numerify('3374############'),
            'email' => fake()->safeEmail(),
            'rincian' => fake()->sentence(10),
            'tujuan' => fake()->sentence(4),
            'status' => 'Diterima - Menunggu Verifikasi',
            'sla_date' => now()->addWeekdays(10)->toDateString(),
        ];
    }
}
