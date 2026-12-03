<?php

namespace App\Models;

use Database\Factories\PengaduanFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pengaduan extends Model
{
    /** @use HasFactory<PengaduanFactory> */
    use HasFactory, SoftDeletes;

    public const JENIS_LABELS = [
        'pengaduan_layanan' => 'Pengaduan Layanan Masyarakat',
        'penyalahgunaan_wewenang' => 'Pengaduan Penyalahgunaan Wewenang',
    ];

    public const STATUSES = [
        'Diterima',
        'Dalam Verifikasi',
        'Ditindaklanjuti',
        'Selesai',
        'Ditutup',
    ];

    protected $fillable = [
        'kode',
        'jenis',
        'nama_pelapor',
        'email',
        'telepon',
        'terlapor',
        'uraian',
        'bukti_path',
        'bukti_name',
        'status',
        'tindak_lanjut',
        'is_anonim',
        'handled_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_anonim' => 'boolean',
        ];
    }

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }
}
