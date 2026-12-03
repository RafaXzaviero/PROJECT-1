<?php

namespace App\Services;

use App\Mail\KeberatanStatusUpdatedMail;
use App\Mail\KeberatanTeregistrasiMail;
use App\Mail\PermohonanStatusUpdatedMail;
use App\Mail\PermohonanTeregistrasiMail;
use App\Mail\SmtpTestMail;
use App\Mail\TrackingTokenResetMail;
use App\Models\EmailLog;
use App\Models\Keberatan;
use App\Models\Permohonan;
use App\Models\PermohonanLog;
use App\Models\User;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Throwable;

class TrackingNotificationService
{
    public function __construct(
        private SmtpConfigService $smtpConfig,
    ) {}

    public function sendRegistrationEmail(Permohonan $permohonan, string $plainToken): EmailLog
    {
        $cfg = $this->smtpConfig->applyRuntimeConfig();
        $mailable = new PermohonanTeregistrasiMail($permohonan, $plainToken);

        if (! $cfg['notify_on_create']) {
            return $this->logSkipped(
                $permohonan,
                $permohonan->email,
                "[PPID Bappeda Jateng] Konfirmasi Permohonan {$permohonan->reg}",
                'permohonan_baru',
                $cfg['mailer'],
                'Notifikasi pembuatan permohonan dinonaktifkan pada pengaturan SMTP.'
            );
        }

        return $this->deliver(
            mailable: $mailable,
            recipientEmail: $permohonan->email,
            subject: "[PPID Bappeda Jateng] Konfirmasi Permohonan {$permohonan->reg}",
            type: 'permohonan_baru',
            mailer: $cfg['mailer'],
            permohonan: $permohonan,
            meta: ['reg' => $permohonan->reg],
        );
    }

    public function sendStatusUpdatedEmail(Permohonan $permohonan, PermohonanLog $log, bool $forceSend = false): EmailLog
    {
        $cfg = $this->smtpConfig->applyRuntimeConfig();
        $mailable = new PermohonanStatusUpdatedMail($permohonan, $log);
        $subject = "[PPID Bappeda Jateng] Update Status {$permohonan->reg}: {$permohonan->status}";

        if (! $forceSend && ! $cfg['notify_on_status_change']) {
            return $this->logSkipped(
                $permohonan,
                $permohonan->email,
                $subject,
                'update_status',
                $cfg['mailer'],
                'Notifikasi perubahan status dinonaktifkan pada pengaturan SMTP.'
            );
        }

        return $this->deliver(
            mailable: $mailable,
            recipientEmail: $permohonan->email,
            subject: $subject,
            type: 'update_status',
            mailer: $cfg['mailer'],
            permohonan: $permohonan,
            meta: ['reg' => $permohonan->reg, 'status' => $permohonan->status, 'log_id' => $log->id],
        );
    }

    public function sendTokenResetEmail(Permohonan $permohonan, string $plainToken): EmailLog
    {
        $cfg = $this->smtpConfig->applyRuntimeConfig();
        $mailable = new TrackingTokenResetMail($permohonan, $plainToken);

        return $this->deliver(
            mailable: $mailable,
            recipientEmail: $permohonan->email,
            subject: "[PPID Bappeda Jateng] Token Tracking Baru {$permohonan->reg}",
            type: 'reset_token',
            mailer: $cfg['mailer'],
            permohonan: $permohonan,
            meta: ['reg' => $permohonan->reg],
        );
    }

    public function sendTestEmail(string $recipientEmail, ?User $actor = null): EmailLog
    {
        $cfg = $this->smtpConfig->applyRuntimeConfig();
        $actorName = $actor?->name ?? Auth::user()?->name ?? 'System';
        $mailable = new SmtpTestMail($actorName, $cfg['source']);

        return $this->deliver(
            mailable: $mailable,
            recipientEmail: $recipientEmail,
            subject: '[PPID Bappeda Jateng] Uji Konfigurasi SMTP Tracking',
            type: 'test_smtp',
            mailer: $cfg['mailer'],
            permohonan: null,
            actor: $actor,
            meta: ['source' => $cfg['source'], 'host' => config('mail.mailers.smtp.host')],
        );
    }

    public function sendKeberatanRegistrationEmail(Keberatan $keberatan, string $plainToken): EmailLog
    {
        $cfg = $this->smtpConfig->applyRuntimeConfig();

        return $this->deliver(
            mailable: new KeberatanTeregistrasiMail($keberatan, $plainToken),
            recipientEmail: $keberatan->email,
            subject: "[PPID Bappeda Jateng] Konfirmasi Pengajuan Keberatan {$keberatan->reg_keberatan}",
            type: 'keberatan_baru',
            mailer: $cfg['mailer'],
            permohonan: $keberatan->permohonan,
            meta: ['reg_keberatan' => $keberatan->reg_keberatan],
        );
    }

    public function sendKeberatanStatusEmail(Keberatan $keberatan): EmailLog
    {
        $cfg = $this->smtpConfig->applyRuntimeConfig();

        return $this->deliver(
            mailable: new KeberatanStatusUpdatedMail($keberatan),
            recipientEmail: $keberatan->email,
            subject: "[PPID Bappeda Jateng] Tanggapan Keberatan {$keberatan->reg_keberatan}: {$keberatan->status}",
            type: 'keberatan_update',
            mailer: $cfg['mailer'],
            permohonan: $keberatan->permohonan,
            meta: ['reg_keberatan' => $keberatan->reg_keberatan, 'status' => $keberatan->status],
        );
    }

    /**
     * @param  array<string, mixed>  $meta
     */
    private function deliver(
        Mailable $mailable,
        string $recipientEmail,
        string $subject,
        string $type,
        string $mailer,
        ?Permohonan $permohonan = null,
        ?User $actor = null,
        array $meta = [],
    ): EmailLog {
        $user = $actor ?? Auth::user();

        try {
            Mail::to($recipientEmail)->send($mailable);

            return EmailLog::create([
                'permohonan_id' => $permohonan?->id,
                'user_id' => $user?->id,
                'recipient_email' => $recipientEmail,
                'subject' => $subject,
                'type' => $type,
                'mailer' => $mailer,
                'status' => 'sent',
                'meta' => $meta,
                'sent_at' => now(),
            ]);
        } catch (Throwable $e) {
            return EmailLog::create([
                'permohonan_id' => $permohonan?->id,
                'user_id' => $user?->id,
                'recipient_email' => $recipientEmail,
                'subject' => $subject,
                'type' => $type,
                'mailer' => $mailer,
                'status' => 'failed',
                'error_message' => mb_substr($e->getMessage(), 0, 2000),
                'meta' => $meta,
            ]);
        }
    }

    private function logSkipped(
        ?Permohonan $permohonan,
        string $recipientEmail,
        string $subject,
        string $type,
        string $mailer,
        string $reason,
    ): EmailLog {
        return EmailLog::create([
            'permohonan_id' => $permohonan?->id,
            'user_id' => Auth::id(),
            'recipient_email' => $recipientEmail,
            'subject' => $subject,
            'type' => $type,
            'mailer' => $mailer,
            'status' => 'skipped',
            'error_message' => $reason,
        ]);
    }
}
