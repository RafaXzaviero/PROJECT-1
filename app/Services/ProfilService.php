<?php

namespace App\Services;

use App\Models\ProfilSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class ProfilService
{
    public const CACHE_KEY = 'ppid_profil_settings_v1';

    /**
     * Retrieve complete PPID profile data from database with fallback to config/profil.php.
     *
     * @return array<string, mixed>
     */
    public function all(): array
    {
        $defaults = config('profil', []);

        if (! Schema::hasTable('profil_settings')) {
            return $defaults;
        }

        $stored = Cache::remember(self::CACHE_KEY, 3600, function (): array {
            $result = [];
            foreach (ProfilSetting::all() as $row) {
                $result[$row->key] = $row->decodedValue();
            }

            return $result;
        });

        return array_replace_recursive($defaults, $stored);
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $all = $this->all();

        return data_get($all, $key, $default);
    }

    public function seedDefaults(?int $userId = null): void
    {
        if (! Schema::hasTable('profil_settings')) {
            return;
        }

        $defaults = config('profil', []);
        $meta = [
            'nama' => ['Nama Instansi / PPID', 'text'],
            'tentang' => ['Tentang PPID', 'textarea'],
            'visi' => ['Visi', 'textarea'],
            'dasar_hukum' => ['Dasar Hukum', 'list'],
            'misi' => ['Misi', 'list'],
            'tugas' => ['Tugas & Fungsi', 'list'],
            'struktur' => ['Struktur PPID', 'struktur'],
            'kontak' => ['Kontak & Alamat', 'kontak'],
        ];

        foreach ($meta as $key => [$label, $type]) {
            $val = $defaults[$key] ?? ($type === 'text' || $type === 'textarea' ? '' : []);
            ProfilSetting::firstOrCreate(
                ['key' => $key],
                [
                    'label' => $label,
                    'type' => $type,
                    'value' => is_array($val) ? json_encode($val, JSON_UNESCAPED_UNICODE) : (string) $val,
                    'updated_by' => $userId,
                ]
            );
        }

        $this->clearCache();
    }

    public function updateKey(string $key, string $label, string $type, mixed $value, ?int $userId = null): void
    {
        $encoded = is_array($value)
            ? json_encode($value, JSON_UNESCAPED_UNICODE)
            : (string) $value;

        ProfilSetting::updateOrCreate(
            ['key' => $key],
            [
                'label' => $label,
                'type' => $type,
                'value' => $encoded,
                'updated_by' => $userId,
            ]
        );

        $this->clearCache();
    }

    public function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
