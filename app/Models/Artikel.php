<?php

namespace App\Models;

use Database\Factories\ArtikelFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Artikel extends Model
{
    /** @use HasFactory<ArtikelFactory> */
    use HasFactory, SoftDeletes;

    public const KATEGORI_LABELS = [
        'berita' => 'Berita & Kegiatan',
        'regulasi' => 'Regulasi & SOP',
        'materi' => 'Download Materi',
        'pengumuman' => 'Pengumuman',
    ];

    protected $fillable = [
        'kategori',
        'judul',
        'slug',
        'ringkasan',
        'konten',
        'gambar_path',
        'lampiran_path',
        'lampiran_name',
        'is_published',
        'published_at',
        'views_count',
        'author_id',
        'updated_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
            'views_count' => 'integer',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderByDesc('published_at');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
