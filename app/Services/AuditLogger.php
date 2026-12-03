<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuditLogger
{
    /**
     * Sensitive attribute keys that must never be stored in plain text inside audit logs.
     *
     * @var array<int, string>
     */
    private const REDACTED_KEYS = [
        'password',
        'remember_token',
        'nik',
        'tracking_token_hash',
        'current_password',
        'new_password',
    ];

    /**
     * Record an audit log entry.
     *
     * @param  array<string, mixed>|null  $oldValues
     * @param  array<string, mixed>|null  $newValues
     */
    public static function log(
        string $event,
        string $description,
        ?Model $subject = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?User $actor = null,
        ?Request $request = null,
    ): AuditLog {
        $user = $actor ?? Auth::user();
        $req = $request ?? (app()->bound('request') ? request() : null);

        return AuditLog::create([
            'user_id' => $user?->id,
            'user_email' => $user?->email,
            'event' => $event,
            'auditable_type' => $subject ? $subject::class : null,
            'auditable_id' => $subject?->getKey(),
            'description' => $description,
            'old_values' => self::sanitize($oldValues),
            'new_values' => self::sanitize($newValues),
            'ip_address' => $req?->ip(),
            'user_agent' => $req ? mb_substr((string) $req->userAgent(), 0, 500) : null,
            'created_at' => now(),
        ]);
    }

    /**
     * @param  array<string, mixed>|null  $values
     * @return array<string, mixed>|null
     */
    private static function sanitize(?array $values): ?array
    {
        if ($values === null) {
            return null;
        }

        $clean = [];
        foreach ($values as $key => $val) {
            if (in_array($key, self::REDACTED_KEYS, true)) {
                $clean[$key] = '[REDACTED]';
            } else {
                $clean[$key] = $val;
            }
        }

        return $clean;
    }
}
