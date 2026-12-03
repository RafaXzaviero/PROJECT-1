<?php

namespace App\Services;

use App\Models\SmtpSetting;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;

class SmtpConfigService
{
    public function current(): ?SmtpSetting
    {
        if (! Schema::hasTable('smtp_settings')) {
            return null;
        }

        return SmtpSetting::query()->first();
    }

    /**
     * Apply dynamic SMTP configuration from database if enabled, otherwise use .env defaults.
     *
     * @return array{mailer: string, from_address: string, from_name: string, notify_on_create: bool, notify_on_status_change: bool, source: string}
     */
    public function applyRuntimeConfig(): array
    {
        $setting = $this->current();

        if ($setting !== null && $setting->is_enabled) {
            $mailer = $setting->mailer ?: 'smtp';
            Config::set('mail.default', $mailer);

            if ($mailer === 'smtp') {
                Config::set('mail.mailers.smtp.host', $setting->host ?: config('mail.mailers.smtp.host'));
                Config::set('mail.mailers.smtp.port', $setting->port ?: 587);
                Config::set('mail.mailers.smtp.scheme', $setting->scheme ?: null);
                Config::set('mail.mailers.smtp.username', $setting->username);
                Config::set('mail.mailers.smtp.password', $setting->password);
            }

            if (! empty($setting->from_address)) {
                Config::set('mail.from.address', $setting->from_address);
            }
            if (! empty($setting->from_name)) {
                Config::set('mail.from.name', $setting->from_name);
            }

            Mail::forgetMailers();

            return [
                'mailer' => $mailer,
                'from_address' => (string) config('mail.from.address'),
                'from_name' => (string) config('mail.from.name'),
                'notify_on_create' => $setting->notify_on_create,
                'notify_on_status_change' => $setting->notify_on_status_change,
                'source' => 'database',
            ];
        }

        return [
            'mailer' => (string) config('mail.default', 'log'),
            'from_address' => (string) config('mail.from.address'),
            'from_name' => (string) config('mail.from.name'),
            'notify_on_create' => $setting ? $setting->notify_on_create : true,
            'notify_on_status_change' => $setting ? $setting->notify_on_status_change : true,
            'source' => 'env',
        ];
    }
}
