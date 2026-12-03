<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\AnggaranProgram;
use App\Models\Dokumen;
use App\Models\Permohonan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminSecurityAndCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_security_headers_are_applied_to_responses(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    public function test_login_locks_account_after_five_failed_attempts_and_logs_audit(): void
    {
        $user = User::factory()->superAdmin()->create([
            'email' => 'locked@bappeda.test',
            'password' => Hash::make('RightPass#2026'),
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('admin.login'), [
                'email' => 'locked@bappeda.test',
                'password' => 'WrongPass#123',
            ]);
        }

        $user->refresh();
        $this->assertTrue($user->isLocked());
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $user->id,
            'event' => 'login_locked',
        ]);

        // Even with right password, locked account cannot login
        $this->post(route('admin.login'), [
            'email' => 'locked@bappeda.test',
            'password' => 'RightPass#2026',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_inactive_user_is_logged_out_by_middleware(): void
    {
        $user = User::factory()->inactive()->create();

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_role_based_access_control_enforces_permissions(): void
    {
        $operator = User::factory()->create(['role' => UserRole::Operator]);
        $reviewer = User::factory()->reviewer()->create();
        $super = User::factory()->superAdmin()->create();

        // Operator cannot access Users, SMTP, or Audit Logs
        $this->actingAs($operator)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($operator)->get(route('admin.smtp.index'))->assertForbidden();
        $this->actingAs($operator)->get(route('admin.audit-logs.index'))->assertForbidden();

        // Operator CAN access Dokumen & Anggaran & Profil
        $this->actingAs($operator)->get(route('admin.dokumen.index'))->assertOk();
        $this->actingAs($operator)->get(route('admin.anggaran.index'))->assertOk();
        $this->actingAs($operator)->get(route('admin.profil.edit'))->assertOk();

        // Reviewer CAN view Dashboard & Audit Logs, CANNOT create/edit Dokumen
        $this->actingAs($reviewer)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($reviewer)->get(route('admin.audit-logs.index'))->assertOk();
        $this->actingAs($reviewer)->get(route('admin.dokumen.create'))->assertForbidden();

        // SuperAdmin CAN access Users & SMTP & Audit Logs
        $this->actingAs($super)->get(route('admin.users.index'))->assertOk();
        $this->actingAs($super)->get(route('admin.smtp.index'))->assertOk();
        $this->actingAs($super)->get(route('admin.audit-logs.index'))->assertOk();
    }

    public function test_dokumen_crud_with_upload_soft_delete_restore_and_public_download(): void
    {
        Storage::fake('public');
        $admin = User::factory()->superAdmin()->create();
        $pdf = UploadedFile::fake()->create('laporan-2026.pdf', 120, 'application/pdf');

        $this->actingAs($admin)->post(route('admin.dokumen.store'), [
            'kategori' => 'laporan',
            'badge' => 'PDF',
            'judul' => 'Laporan PPID 2026 Uji',
            'tahun' => 2026,
            'tombol' => '⬇ Unduh Dokumen',
            'urutan' => 1,
            'is_active' => '1',
            'file' => $pdf,
        ])->assertRedirect();

        $dokumen = Dokumen::where('judul', 'Laporan PPID 2026 Uji')->firstOrFail();
        Storage::disk('public')->assertExists($dokumen->file_path);

        // Public page & download
        $this->get(route('laporan'))->assertOk()->assertSee('Laporan PPID 2026 Uji');
        $this->get(route('dokumen.download', $dokumen))->assertOk();
        $this->assertSame(1, $dokumen->fresh()->download_count);

        // Soft delete hides from public
        $this->actingAs($admin)->delete(route('admin.dokumen.destroy', $dokumen))->assertRedirect();
        $this->assertSoftDeleted($dokumen);
        $this->get(route('laporan'))->assertDontSee('Laporan PPID 2026 Uji');

        // Restore brings it back
        $this->actingAs($admin)->post(route('admin.dokumen.restore', $dokumen->id))->assertRedirect();
        $this->assertNotSoftDeleted($dokumen);
        $this->get(route('laporan'))->assertSee('Laporan PPID 2026 Uji');

        // Force delete removes file
        $path = $dokumen->file_path;
        $this->actingAs($admin)->delete(route('admin.dokumen.force-delete', $dokumen->id))->assertRedirect();
        $this->assertModelMissing($dokumen);
        Storage::disk('public')->assertMissing($path);
    }

    public function test_anggaran_crud_and_integrity_validation(): void
    {
        $admin = User::factory()->superAdmin()->create();

        // Realisasi > pagu harus gagal
        $this->actingAs($admin)->post(route('admin.anggaran.store'), [
            'tahun' => 2026,
            'program' => 'Program Uji Integritas',
            'pagu' => 1000000,
            'realisasi' => 2000000,
            'urutan' => 1,
        ])->assertSessionHasErrors('realisasi');

        // Data valid berhasil
        $this->actingAs($admin)->post(route('admin.anggaran.store'), [
            'tahun' => 2026,
            'program' => 'Program Uji Integritas',
            'pagu' => 5000000,
            'realisasi' => 2500000,
            'urutan' => 1,
        ])->assertRedirect();

        // Duplikat nama program di tahun sama harus gagal
        $this->actingAs($admin)->post(route('admin.anggaran.store'), [
            'tahun' => 2026,
            'program' => 'Program Uji Integritas',
            'pagu' => 1000000,
            'realisasi' => 500000,
            'urutan' => 2,
        ])->assertSessionHasErrors('program');

        $item = AnggaranProgram::where('program', 'Program Uji Integritas')->firstOrFail();
        $this->get(route('anggaran', ['tahun' => 2026]))->assertOk()->assertSee('Program Uji Integritas');

        $this->actingAs($admin)->delete(route('admin.anggaran.destroy', $item))->assertRedirect();
        $this->assertSoftDeleted($item);
    }

    public function test_dynamic_profil_updates_public_page_and_protects_last_super_admin(): void
    {
        $super = User::factory()->superAdmin()->create();

        $this->actingAs($super)->put(route('admin.profil.update'), [
            'nama' => 'PPID Bappeda Dinamis Test',
            'tentang' => 'Deskripsi dinamis dari database.',
            'visi' => 'Visi transparan terbaru.',
            'dasar_hukum_text' => "UU 14/2008\nPP 61/2010",
            'misi_text' => "Misi Satu\nMisi Dua",
            'tugas_text' => 'Tugas Utama PPID',
            'struktur_jabatan' => ['Atasan PPID'],
            'struktur_nama' => ['Kepala Bappeda'],
            'kontak_alamat' => 'Jl. Pemuda No. 127',
            'kontak_email' => 'ppid@jatengprov.go.id',
            'kontak_telepon' => '024-3515591',
            'kontak_jam' => 'Senin - Jumat 08:00 - 15:30',
        ])->assertRedirect(route('admin.profil.edit'));

        $this->get(route('profil'))
            ->assertOk()
            ->assertSee('PPID Bappeda Dinamis Test')
            ->assertSee('Visi transparan terbaru.')
            ->assertSee('ppid@jatengprov.go.id');

        // Tidak boleh menghapus atau menonaktifkan diri sendiri / satu-satunya super admin
        $this->actingAs($super)->delete(route('admin.users.destroy', $super))
            ->assertSessionHasErrors('user');

        $this->actingAs($super)->put(route('admin.users.update', $super), [
            'name' => $super->name,
            'email' => $super->email,
            'role' => UserRole::Operator->value,
            'is_active' => '1',
        ])->assertSessionHasErrors('role');
    }

    public function test_permohonan_soft_delete_restore_and_force_delete(): void
    {
        $super = User::factory()->superAdmin()->create();
        $permohonan = Permohonan::factory()->create(['reg' => 'REG-2026-555']);

        $this->actingAs($super)->delete(route('admin.permohonan.destroy', $permohonan))->assertRedirect();
        $this->assertSoftDeleted($permohonan);

        $this->actingAs($super)->post(route('admin.permohonan.restore', $permohonan->id))->assertRedirect();
        $this->assertNotSoftDeleted($permohonan);

        $this->actingAs($super)->delete(route('admin.permohonan.force-delete', $permohonan->id))->assertRedirect();
        $this->assertModelMissing($permohonan);
    }
}
