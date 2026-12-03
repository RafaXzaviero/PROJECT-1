<?php

namespace Tests\Feature;

use App\Mail\PermohonanStatusUpdatedMail;
use App\Mail\PermohonanTeregistrasiMail;
use App\Mail\SmtpTestMail;
use App\Mail\TrackingTokenResetMail;
use App\Models\EmailLog;
use App\Models\Permohonan;
use App\Models\SmtpSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TrackingAndSmtpTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_permohonan_issues_token_and_sends_smtp_registration_email(): void
    {
        Mail::fake();

        $response = $this->post(route('permohonan.store'), [
            'kategori' => 'Perorangan',
            'nama' => 'Siti Aminah',
            'nik' => '3374010101900001',
            'email' => 'siti@example.com',
            'rincian' => 'Dokumen RKPD Jawa Tengah Tahun 2026',
            'tujuan' => 'Penelitian Tesis',
        ]);

        $permohonan = Permohonan::where('email', 'siti@example.com')->firstOrFail();

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertNotNull($permohonan->tracking_token_hash);
        $this->assertNotNull($permohonan->tracking_token_hint);
        $this->assertDatabaseHas('permohonan_logs', [
            'permohonan_id' => $permohonan->id,
            'is_public' => true,
        ]);

        Mail::assertSent(PermohonanTeregistrasiMail::class, function (PermohonanTeregistrasiMail $mail) use ($permohonan): bool {
            return $mail->hasTo('siti@example.com') && $mail->permohonan->id === $permohonan->id;
        });

        $this->assertDatabaseHas('email_logs', [
            'permohonan_id' => $permohonan->id,
            'recipient_email' => 'siti@example.com',
            'type' => 'permohonan_baru',
            'status' => 'sent',
        ]);
    }

    public function test_tracking_requires_valid_token_and_hides_internal_logs(): void
    {
        $token = Permohonan::issueTrackingToken('TK-TEST-1234-5678');
        $permohonan = Permohonan::factory()->create([
            'reg' => 'REG-2026-999',
            'tracking_token_hash' => $token['hash'],
            'tracking_token_hint' => $token['hint'],
            'nama' => 'Pemohon Rahasia',
        ]);

        $permohonan->logs()->create([
            'title' => 'Log Publik Terlihat',
            'description' => 'Sedang diverifikasi petugas.',
            'is_public' => true,
            'logged_at' => now(),
        ]);

        $permohonan->logs()->create([
            'title' => 'Log Internal Rahasia',
            'description' => 'Catatan rahasia admin.',
            'is_public' => false,
            'logged_at' => now(),
        ]);

        // Tanpa token -> gagal
        $this->get(route('tracking', ['kode' => 'REG-2026-999']))
            ->assertOk()
            ->assertDontSee('Pemohon Rahasia')
            ->assertSee('Masukkan Token Tracking');

        // Token salah -> gagal
        $this->get(route('tracking', ['kode' => 'REG-2026-999', 'token' => 'TK-SALAH-0000']))
            ->assertOk()
            ->assertDontSee('Pemohon Rahasia')
            ->assertSee('Verifikasi Gagal');

        // Token benar -> tampil detail & hanya log publik
        $this->get(route('tracking', ['kode' => 'REG-2026-999', 'token' => 'TK-TEST-1234-5678']))
            ->assertOk()
            ->assertSee('Pemohon Rahasia')
            ->assertSee('Log Publik Terlihat')
            ->assertDontSee('Log Internal Rahasia');
    }

    public function test_resend_token_rotates_token_and_emails_applicant(): void
    {
        Mail::fake();

        $oldToken = Permohonan::issueTrackingToken('TK-OLD1-2222-3333');
        $permohonan = Permohonan::factory()->create([
            'reg' => 'REG-2026-777',
            'email' => 'andi@example.com',
            'tracking_token_hash' => $oldToken['hash'],
            'tracking_token_hint' => $oldToken['hint'],
        ]);

        $this->post(route('tracking.resend'), [
            'reg' => 'REG-2026-777',
            'email' => 'andi@example.com',
        ])->assertRedirect();

        $permohonan->refresh();
        $this->assertFalse($permohonan->verifyTrackingToken('TK-OLD1-2222-3333'));

        Mail::assertSent(TrackingTokenResetMail::class, function (TrackingTokenResetMail $mail) use ($permohonan): bool {
            return $mail->hasTo('andi@example.com')
                && $permohonan->verifyTrackingToken($mail->plainToken);
        });

        $this->assertDatabaseHas('email_logs', [
            'permohonan_id' => $permohonan->id,
            'type' => 'reset_token',
            'status' => 'sent',
        ]);
    }

    public function test_admin_status_update_attaches_file_sends_email_and_protects_attachment_with_token(): void
    {
        Mail::fake();
        Storage::fake('local');

        $admin = User::factory()->superAdmin()->create();
        $token = Permohonan::issueTrackingToken('TK-FILE-1111-2222');
        $permohonan = Permohonan::factory()->create([
            'reg' => 'REG-2026-888',
            'email' => 'pemohon@example.com',
            'tracking_token_hash' => $token['hash'],
            'tracking_token_hint' => $token['hint'],
        ]);

        $file = UploadedFile::fake()->create('jawaban-lra.pdf', 200, 'application/pdf');

        $this->actingAs($admin)->post(route('admin.update', $permohonan), [
            'status' => 'Selesai - Informasi Diberikan',
            'title' => 'Dokumen Siap Diunduh',
            'description' => 'Silakan unduh lampiran PDF.',
            'attachment' => $file,
            'is_public' => '1',
            'send_email' => '1',
        ])->assertRedirect(route('admin.show', $permohonan));

        $permohonan->refresh();
        $this->assertSame('Selesai - Informasi Diberikan', $permohonan->status);
        $this->assertNotNull($permohonan->response_file_path);
        Storage::disk('local')->assertExists($permohonan->response_file_path);

        Mail::assertSent(PermohonanStatusUpdatedMail::class);

        // Download attachment tanpa token -> 403
        $this->get(route('tracking.attachment', ['permohonan' => $permohonan, 'token' => 'INVALID']))
            ->assertForbidden();

        // Download attachment dengan token valid -> 200
        $this->get(route('tracking.attachment', ['permohonan' => $permohonan, 'token' => 'TK-FILE-1111-2222']))
            ->assertOk();
    }

    public function test_super_admin_can_configure_encrypted_smtp_and_send_test_email(): void
    {
        Mail::fake();

        $admin = User::factory()->superAdmin()->create(['email' => 'super@bappeda.test']);

        $this->actingAs($admin)->put(route('admin.smtp.update'), [
            'is_enabled' => '1',
            'mailer' => 'smtp',
            'host' => 'smtp.example.org',
            'port' => 587,
            'scheme' => 'tls',
            'username' => 'ppid@example.org',
            'password' => 'SuperSecretSmtpPass!',
            'from_address' => 'ppid@example.org',
            'from_name' => 'PPID Bappeda',
            'notify_on_create' => '1',
            'notify_on_status_change' => '1',
        ])->assertRedirect(route('admin.smtp.index'));

        $setting = SmtpSetting::firstOrFail();
        $this->assertTrue($setting->is_enabled);
        $this->assertSame('SuperSecretSmtpPass!', $setting->password);
        $this->assertNotSame('SuperSecretSmtpPass!', $setting->getRawOriginal('password'));

        $this->actingAs($admin)->post(route('admin.smtp.test'), [
            'test_email' => 'uji@example.org',
        ])->assertRedirect(route('admin.smtp.index'));

        Mail::assertSent(SmtpTestMail::class, fn (SmtpTestMail $mail): bool => $mail->hasTo('uji@example.org'));
        $this->assertDatabaseHas(EmailLog::class, [
            'recipient_email' => 'uji@example.org',
            'type' => 'test_smtp',
            'status' => 'sent',
        ]);
    }
}
