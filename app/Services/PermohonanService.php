<?php

namespace App\Services;

use App\Models\EmailLog;
use App\Models\Permohonan;
use Illuminate\Support\Facades\DB;

class PermohonanService
{
    public function __construct(
        private TrackingNotificationService $notifier,
    ) {}

    /**
     * Create a new Permohonan with collision-safe registration number, tracking token,
     * initial timeline log, and optional SMTP notification.
     *
     * @param  array<string, mixed>  $data
     * @return array{permohonan: Permohonan, plain_token: string, email_log: ?EmailLog}
     */
    public function createWithTracking(
        array $data,
        ?int $createdByUserId = null,
        bool $sendEmail = true,
        string $sourceNote = 'Permohonan masuk ke sistem PPID Bappeda Provinsi Jawa Tengah.',
    ): array {
        $tokenData = Permohonan::issueTrackingToken();

        $permohonan = DB::transaction(function () use ($data, $tokenData, $createdByUserId, $sourceNote): Permohonan {
            $now = now();
            $prefix = 'REG-'.$now->year.'-';

            $existingRegs = Permohonan::withTrashed()
                ->where('reg', 'like', $prefix.'%')
                ->lockForUpdate()
                ->pluck('reg');

            $maxNumber = 0;
            $prefixLen = strlen($prefix);
            foreach ($existingRegs as $reg) {
                $num = (int) substr((string) $reg, $prefixLen);
                if ($num > $maxNumber) {
                    $maxNumber = $num;
                }
            }

            $nextReg = $prefix.str_pad((string) ($maxNumber + 1), 3, '0', STR_PAD_LEFT);

            $permohonan = Permohonan::create([
                'reg' => $nextReg,
                'tracking_token_hash' => $tokenData['hash'],
                'tracking_token_hint' => $tokenData['hint'],
                'kategori' => $data['kategori'],
                'nama' => $data['nama'],
                'nik' => $data['nik'],
                'email' => $data['email'],
                'rincian' => $data['rincian'],
                'tujuan' => $data['tujuan'],
                'status' => $data['status'] ?? 'Diterima - Menunggu Verifikasi',
                'sla_date' => $data['sla_date'] ?? $now->copy()->addWeekdays(10)->toDateString(),
                'assigned_to' => $data['assigned_to'] ?? null,
                'catatan_internal' => $data['catatan_internal'] ?? null,
                'created_by' => $createdByUserId,
                'updated_by' => $createdByUserId,
            ]);

            $permohonan->logs()->create([
                'user_id' => $createdByUserId,
                'status_sebelum' => null,
                'status_sesudah' => $permohonan->status,
                'title' => 'Permohonan Diterima & Diregistrasi',
                'description' => $sourceNote,
                'is_public' => true,
                'logged_at' => $now,
            ]);

            return $permohonan;
        });

        $emailLog = $sendEmail
            ? $this->notifier->sendRegistrationEmail($permohonan, $tokenData['plain'])
            : null;

        return [
            'permohonan' => $permohonan,
            'plain_token' => $tokenData['plain'],
            'email_log' => $emailLog,
        ];
    }
}
