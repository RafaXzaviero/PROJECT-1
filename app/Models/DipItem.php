<?php

namespace App\Models;

use Database\Factories\DipItemFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class DipItem extends Model
{
    /** @use HasFactory<DipItemFactory> */
    use HasFactory, SoftDeletes;

    public const KLASIFIKASI_LABELS = [
        'berkala' => 'Informasi Berkala',
        'serta-merta' => 'Informasi Serta Merta',
        'setiap-saat' => 'Informasi Setiap Saat',
        'dikecualikan' => 'Informasi yang Dikecualikan',
    ];

    protected $fillable = [
        'klasifikasi',
        'kode',
        'kelompok',
        'judul',
        'ringkasan',
        'tahun_pembuatan',
        'jangka_waktu',
        'format_tersedia',
        'pejabat_penguasa',
        'penanggung_jawab',
        'media_url',
        'file_path',
        'file_name',
        'urutan',
        'is_active',
        'created_by',
        'updated_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'urutan' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function scopeKlasifikasi(Builder $query, string $klasifikasi): Builder
    {
        return $query->where('klasifikasi', $klasifikasi)
            ->where('is_active', true)
            ->orderBy('urutan');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
