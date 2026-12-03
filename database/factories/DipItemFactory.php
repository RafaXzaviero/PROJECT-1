<?php

namespace Database\Factories;

use App\Models\DipItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DipItem>
 */
class DipItemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'klasifikasi' => fake()->randomElement(array_keys(DipItem::KLASIFIKASI_LABELS)),
            'kode' => 'a',
            'kelompok' => 'Informasi Publik Daerah',
            'judul' => fake()->sentence(5),
            'ringkasan' => fake()->sentence(12),
            'tahun_pembuatan' => (string) now()->year,
            'jangka_waktu' => '5 Tahun',
            'format_tersedia' => 'Softcopy & Hardcopy',
            'pejabat_penguasa' => 'Sekretaris Bappeda',
            'penanggung_jawab' => 'PPID Pelaksana',
            'urutan' => fake()->numberBetween(1, 50),
            'is_active' => true,
        ];
    }
}
