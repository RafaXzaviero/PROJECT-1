<?php

namespace App\Models;

use Database\Factories\PermohonanFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Permohonan extends Model
{
    /** @use HasFactory<PermohonanFactory> */
    use HasFactory, SoftDeletes;

    public const KATEGORI = [
        'Perorangan',
        'Kelompok Orang (Kuasa)',
        'Badan Hukum / Organisasi',
    ];

    public const STATUSES = [
        'Diterima - Menunggu Verifikasi',
        'Dalam Verifikasi',
        'Sedang Diproses',
        'Selesai - Informasi Diberikan',
        'Ditolak',
    ];

    protected $fillable = [
        'reg',
        'tracking_token_hash',
        'tracking_token_hint',
        'kategori',
        'nama',
        'nik',
        'email',
        'rincian',
        'tujuan',
        'status',
        'sla_date',
        'assigned_to',
        'created_by',
        'updated_by',
        'catatan_internal',
        'response_file_path',
        'response_file_name',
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
        ];
    }

    /**
     * Generate a random human-readable tracking token and return [plainToken, sha256Hash, hint].
     *
     * @return array{plain: string, hash: string, hint: string}
     */
    public static function issueTrackingToken(?string $fixedPlain = null): array
    {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        if ($fixedPlain !== null) {
            $plain = self::normalizeToken($fixedPlain);
        } else {
            $raw = '';
            for ($i = 0; $i < 12; $i++) {
                $raw .= $alphabet[random_int(0, strlen($alphabet) - 1)];
            }
            $plain = 'TK-'.substr($raw, 0, 4).'-'.substr($raw, 4, 4).'-'.substr($raw, 8, 4);
        }

        $hint = substr($plain, 0, 5).'••••'.substr($plain, -4);

        return [
            'plain' => $plain,
            'hash' => hash('sha256', $plain),
            'hint' => $hint,
        ];
    }

    public static function normalizeToken(string $token): string
    {
        return Str::upper(trim(preg_replace('/\s+/', '', $token) ?? ''));
    }

    public function verifyTrackingToken(string $plainToken): bool
    {
        if (empty($this->tracking_token_hash)) {
            return false;
        }

        $normalized = self::normalizeToken($plainToken);
        if ($normalized === '') {
            return false;
        }

        return hash_equals($this->tracking_token_hash, hash('sha256', $normalized));
    }

    public function logs(): HasMany
    {
        return $this->hasMany(PermohonanLog::class)->orderBy('logged_at');
    }

    public function publicLogs(): HasMany
    {
        return $this->hasMany(PermohonanLog::class)->where('is_public', true)->orderBy('logged_at');
    }

    public function emailLogs(): HasMany
    {
        return $this->hasMany(EmailLog::class)->latest();
    }

    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /** Sudah final (selesai / ditolak)? */
    public function getSelesaiAttribute(): bool
    {
        return str_starts_with($this->status, 'Selesai') || $this->status === 'Ditolak';
    }

    /** Lewat batas waktu 10 hari kerja dan belum final? */
    public function getTerlambatAttribute(): bool
    {
        return ! $this->selesai
            && $this->sla_date !== null
            && $this->sla_date->endOfDay()->isPast();
    }

    /** Kelas warna badge status untuk dashboard admin. */
    public function getBadgeAttribute(): string
    {
        if (str_starts_with($this->status, 'Selesai')) {
            return 'green';
        }
        if ($this->status === 'Ditolak') {
            return 'red';
        }
        if (str_starts_with($this->status, 'Diterima')) {
            return 'amber';
        }

        return 'blue';
    }
}
