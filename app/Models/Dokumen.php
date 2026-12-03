<?php

namespace App\Models;

use Database\Factories\DokumenFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Dokumen extends Model
{
    /** @use HasFactory<DokumenFactory> */
    use HasFactory, SoftDeletes;

    public const KATEGORI_LABELS = [
        'dip' => 'Daftar Informasi Publik (DIP)',
        'laporan' => 'Laporan Layanan Informasi',
        'sop' => 'Standar Operasional Prosedur (SOP)',
        'anggaran' => 'Dokumen Anggaran (DPA/LRA/RKA)',
        'sk' => 'SK PPID & Standar Pelayanan',
        'materi' => 'Download Materi & Lain-lain',
    ];

    protected $table = 'dokumens';

    protected $fillable = [
        'kategori',
        'badge',
        'judul',
        'tahun',
        'tombol',
        'url',
        'file_path',
        'file_name',
        'file_size',
        'urutan',
        'is_active',
        'download_count',
        'created_by',
        'updated_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tahun' => 'integer',
            'urutan' => 'integer',
            'file_size' => 'integer',
            'is_active' => 'boolean',
            'download_count' => 'integer',
        ];
    }

    public function scopeKategori(Builder $query, string $kategori): Builder
    {
        return $query->where('kategori', $kategori)
            ->where('is_active', true)
            ->orderBy('urutan')
            ->orderByDesc('tahun');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function getDownloadHrefAttribute(): ?string
    {
        if (! empty($this->file_path)) {
            return route('dokumen.download', $this);
        }

        return $this->url ?: null;
    }
}
