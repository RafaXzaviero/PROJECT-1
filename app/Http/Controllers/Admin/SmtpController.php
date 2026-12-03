<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmailLog;
use App\Models\SmtpSetting;
use App\Services\AuditLogger;
use App\Services\SmtpConfigService;
use App\Services\TrackingNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SmtpController extends Controller
{
    public function index(Request $request, SmtpConfigService $smtpService): View
    {
        $setting = $smtpService->current() ?? new SmtpSetting([
            'is_enabled' => false,
            'mailer' => config('mail.default', 'smtp'),
            'host' => config('mail.mailers.smtp.host', 'smtp.gmail.com'),
            'port' => (int) config('mail.mailers.smtp.port', 587),
            'scheme' => config('mail.mailers.smtp.scheme', 'tls'),
            'username' => config('mail.mailers.smtp.username'),
            'from_address' => config('mail.from.address'),
            'from_name' => config('mail.from.name'),
            'notify_on_create' => true,
            'notify_on_status_change' => true,
        ]);

        $statusFilter = (string) $request->query('status', '');
        $logsQuery = EmailLog::query()->with(['permohonan', 'user'])->latest();
        if (in_array($statusFilter, ['sent', 'failed', 'skipped'], true)) {
            $logsQuery->where('status', $statusFilter);
        }

        return view('admin.smtp.index', [
            'setting' => $setting,
            'logs' => $logsQuery->paginate(20)->withQueryString(),
            'statusFilter' => $statusFilter,
            'envDefaultMailer' => config('mail.default'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'is_enabled' => ['nullable', 'boolean'],
            'mailer' => ['required', Rule::in(['smtp', 'log'])],
            'host' => ['nullable', 'string', 'max:255'],
            'port' => ['required', 'integer', 'min:1', 'max:65535'],
            'scheme' => ['nullable', Rule::in(['tls', 'ssl'])],
            'username' => ['nullable', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'max:255'],
            'from_address' => ['required', 'email', 'max:255'],
            'from_name' => ['required', 'string', 'max:150'],
            'notify_on_create' => ['nullable', 'boolean'],
            'notify_on_status_change' => ['nullable', 'boolean'],
        ]);

        $setting = SmtpSetting::query()->first() ?? new SmtpSetting;

        $payload = [
            'is_enabled' => $request->boolean('is_enabled'),
            'mailer' => $data['mailer'],
            'host' => $data['host'] ?: null,
            'port' => $data['port'],
            'scheme' => $data['scheme'] ?: null,
            'username' => $data['username'] ?: null,
            'from_address' => $data['from_address'],
            'from_name' => $data['from_name'],
            'notify_on_create' => $request->boolean('notify_on_create'),
            'notify_on_status_change' => $request->boolean('notify_on_status_change'),
            'updated_by' => Auth::id(),
        ];

        if (! empty($data['password'])) {
            $payload['password'] = $data['password'];
        }

        $setting->fill($payload)->save();

        AuditLogger::log('smtp_updated', 'Memperbarui konfigurasi SMTP Tracking', $setting, null, [
            'is_enabled' => $setting->is_enabled,
            'mailer' => $setting->mailer,
            'host' => $setting->host,
            'port' => $setting->port,
            'scheme' => $setting->scheme,
            'from_address' => $setting->from_address,
        ]);

        return redirect()->route('admin.smtp.index')
            ->with('success', 'Konfigurasi SMTP berhasil disimpan.');
    }

    public function test(Request $request, TrackingNotificationService $notifier): RedirectResponse
    {
        $data = $request->validate([
            'test_email' => ['required', 'email', 'max:255'],
        ]);

        $emailLog = $notifier->sendTestEmail($data['test_email'], Auth::user());

        AuditLogger::log('smtp_tested', "Uji kirim SMTP ke {$data['test_email']} ({$emailLog->status})");

        if ($emailLog->status === 'sent') {
            return redirect()->route('admin.smtp.index')
                ->with('success', "Uji kirim SMTP ke {$data['test_email']} berhasil dikirim (mailer: {$emailLog->mailer}).");
        }

        return redirect()->route('admin.smtp.index')
            ->withErrors(['test_email' => "Uji kirim SMTP gagal: {$emailLog->error_message}"]);
    }
}
