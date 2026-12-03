<?php

namespace Database\Factories;

use App\Models\Keberatan;
use App\Models\Permohonan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Keberatan>
 */
class KeberatanFactory extends Factory
{
    public function definition(): array
    {
        $token = Permohonan::issueTrackingToken();

        return [
            'reg_keberatan' => 'KEB-'.now()->year.'-'.str_pad((string) fake()->unique()->numberBetween(1, 9999), 3, '0', STR_PAD_LEFT),
            'tracking_token_hash' => $token['hash'],
            'tracking_token_hint' => $token['hint'],
            'nama' => fake()->name(),
            'nik' => (string) fake()->numerify('3374############'),
            'email' => fake()->safeEmail(),
            'alasan' => fake()->randomElement(Keberatan::ALASAN_OPTIONS),
            'kronologi' => fake()->paragraph(),
            'status' => 'Diterima - Menunggu Tanggapan',
            'sla_date' => now()->addWeekdays(30)->toDateString(),
        ];
    }
}
