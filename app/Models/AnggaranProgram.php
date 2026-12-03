<?php

namespace App\Models;

use Database\Factories\AnggaranProgramFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class AnggaranProgram extends Model
{
    /** @use HasFactory<AnggaranProgramFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'tahun',
        'program',
        'pagu',
        'realisasi',
        'urutan',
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
            'pagu' => 'integer',
            'realisasi' => 'integer',
            'urutan' => 'integer',
        ];
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function getPersenAttribute(): float
    {
        return $this->pagu > 0 ? round($this->realisasi / $this->pagu * 100, 1) : 0;
    }
}
