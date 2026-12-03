<?php

namespace App\Models;

use Database\Factories\KeberatanFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Keberatan extends Model
{
    /** @use HasFactory<KeberatanFactory> */
    use HasFactory, SoftDeletes;

    public const ALASAN_OPTIONS = [
        'Penolakan atas permohonan informasi berdasarkan alasan pengecualian',
        'Tidak disediakannya informasi berkala sebagaimana mestinya',
        'Tidak ditanggapinya permohonan informasi dalam jangka waktu yang ditentukan',
        'Permohonan informasi ditanggapi tidak sebagaimana yang diminta',
        'Tidak dipenuhinya permohonan informasi',
        'Pengenaan biaya yang tidak wajar',
        'Penyampaian informasi yang melebihi jangka waktu peraturan',
    ];

    public const STATUSES = [
        'Diterima - Menunggu Tanggapan',
        'Sedang Ditelaah Atasan PPID',
        'Selesai - Keberatan Dikabulkan',
        'Selesai - Keberatan Ditolak',
    ];

    protected $fillable = [
        'reg_keberatan',
        'permohonan_id',
        'reg_permohonan',
        'tracking_token_hash',
        'tracking_token_hint',
        'nama',
        'nik',
        'email',
        'telepon',
        'pekerjaan',
        'alamat',
        'alasan',
        'kronologi',
        'status',
        'tanggapan',
        'sla_date',
        'ditanggapi_at',
        'handled_by',
    ];

    protected $hidden = [
        'tracking_token_hash',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'nik' => 'encrypted',
            'sla_date' => 'date',
            'ditanggapi_at' => 'datetime',
        ];
    }

    public function verifyTrackingToken(string $plainToken): bool
    {
        if (empty($this->tracking_token_hash)) {
            return false;
        }

        $normalized = Permohonan::normalizeToken($plainToken);

        return $normalized !== '' && hash_equals($this->tracking_token_hash, hash('sha256', $normalized));
    }

    public function permohonan(): BelongsTo
    {
        return $this->belongsTo(Permohonan::class);
    }

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }
}
