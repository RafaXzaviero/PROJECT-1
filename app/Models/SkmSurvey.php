<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SkmSurvey extends Model
{
    public const UNSUR_LABELS = [
        'q_persyaratan' => 'Kesesuaian Persyaratan Pelayanan',
        'q_prosedur' => 'Kemudahan Prosedur Pelayanan',
        'q_waktu' => 'Kecepatan Waktu Pelayanan',
        'q_biaya' => 'Kewajaran Biaya / Tarif (Gratis)',
        'q_produk' => 'Kesesuaian Produk Pelayanan',
        'q_kompetensi' => 'Kompetensi / Kemampuan Petugas',
        'q_perilaku' => 'Perilaku & Kesopanan Petugas',
        'q_sarana' => 'Kualitas Sarana & Prasarana',
        'q_pengaduan' => 'Penanganan Pengaduan, Saran & Masukan',
    ];

    protected $fillable = [
        'nama_responden',
        'usia',
        'jenis_kelamin',
        'pendidikan',
        'pekerjaan',
        'jenis_layanan',
        'q_persyaratan',
        'q_prosedur',
        'q_waktu',
        'q_biaya',
        'q_produk',
        'q_kompetensi',
        'q_perilaku',
        'q_sarana',
        'q_pengaduan',
        'saran',
        'ip_hash',
    ];

    public function getRataRataAttribute(): float
    {
        $fields = array_keys(self::UNSUR_LABELS);
        $sum = 0;
        foreach ($fields as $f) {
            $sum += (int) $this->{$f};
        }

        return round($sum / count($fields), 2);
    }
}
