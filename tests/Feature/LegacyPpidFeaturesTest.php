<?php

namespace Tests\Feature;

use App\Mail\KeberatanStatusUpdatedMail;
use App\Mail\KeberatanTeregistrasiMail;
use App\Models\Artikel;
use App\Models\DipItem;
use App\Models\Faq;
use App\Models\Keberatan;
use App\Models\Pengaduan;
use App\Models\Permohonan;
use App\Models\Poll;
use App\Models\User;
use Database\Seeders\LegacyPpidSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LegacyPpidFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render_and_register_masks_applicant_names(): void
    {
        $this->seed(LegacyPpidSeeder::class);

        Permohonan::factory()->create([
            'reg' => 'REG-2026-321',
            'nama' => 'Budi Santoso',
        ]);

        $this->get(route('home'))->assertOk()->assertSee('Layanan Utama PPID');
        $this->get(route('profil'))->assertOk()->assertSee('Dasar Hukum PPID');
        $this->get(route('dip'))->assertOk()->assertSee('Menampilkan <strong>1–5</strong>', false)->assertSee('More (Tampilkan 10)');
        $this->get(route('dip', ['per_page' => '10']))->assertOk()->assertSee('Menampilkan <strong>1–10</strong>', false);
        $this->get(route('dip', ['per_page' => 'all']))->assertOk()->assertSee('Ringkas ke 5 Teratas');
        $this->get(route('dokumen'))->assertOk()->assertSee('Laporan Akhir PPID');
        $this->get(route('standar-layanan'))->assertOk()->assertSee('Komisi Informasi');
        $this->get(route('berita'))->assertOk()->assertSee('Uji Konsekuensi');
        $this->get(route('faq'))->assertOk()->assertSee('PPID Pelaksana');

        // Register pemohon must mask full names
        $this->get(route('register-pemohon'))
            ->assertOk()
            ->assertSee('REG-2026-321')
            ->assertSee('B*** S******')
            ->assertDontSee('Budi Santoso');
    }

    public function test_seeded_legacy_content_contains_zero_hacked_casino_keywords(): void
    {
        $this->seed(LegacyPpidSeeder::class);

        $badPattern = '/casino|slot|gacor|judi|togel|sbobet|maxwin|pragmatic|poker|bandar/i';

        foreach (Artikel::all() as $art) {
            $this->assertDoesNotMatchRegularExpression($badPattern, $art->judul.' '.$art->konten);
        }

        foreach (DipItem::all() as $dip) {
            $this->assertDoesNotMatchRegularExpression($badPattern, $dip->judul.' '.$dip->ringkasan);
        }
    }

    public function test_keberatan_submission_token_tracking_and_admin_smtp_response(): void
    {
        Mail::fake();
        $admin = User::factory()->superAdmin()->create();

        $this->post(route('keberatan.store'), [
            'nama' => 'Rina Kusuma',
            'nik' => '3374010101880005',
            'email' => 'rina@example.com',
            'alasan' => Keberatan::ALASAN_OPTIONS[0],
            'kronologi' => 'Permohonan melewati batas waktu 10 hari kerja.',
        ])->assertRedirect();

        $keberatan = Keberatan::where('email', 'rina@example.com')->firstOrFail();

        $sentToken = null;
        Mail::assertSent(KeberatanTeregistrasiMail::class, function (KeberatanTeregistrasiMail $mail) use (&$sentToken, $keberatan): bool {
            $sentToken = $mail->plainToken;

            return $mail->hasTo('rina@example.com') && $mail->keberatan->id === $keberatan->id;
        });

        $this->assertNotNull($sentToken);

        // Wrong token fails
        $this->get(route('keberatan', ['kode' => $keberatan->reg_keberatan, 'token' => 'WRONG-TOKEN']))
            ->assertOk()
            ->assertDontSee('Permohonan melewati batas waktu');

        // Admin responds and sends SMTP update
        $this->actingAs($admin)->put(route('admin.keberatan.update', $keberatan), [
            'status' => 'Selesai - Keberatan Dikabulkan',
            'tanggapan' => 'Informasi akan segera diberikan.',
            'send_email' => '1',
        ])->assertRedirect(route('admin.keberatan.index'));

        Mail::assertSent(KeberatanStatusUpdatedMail::class);

        // Valid token shows response
        $this->get(route('keberatan', ['kode' => $keberatan->reg_keberatan, 'token' => $sentToken]))
            ->assertOk()
            ->assertSee('Informasi akan segera diberikan.');
    }

    public function test_pengaduan_skm_kontak_and_poll_voting_workflows(): void
    {
        Storage::fake('local');
        $admin = User::factory()->superAdmin()->create();

        // Pengaduan with private attachment
        $bukti = UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf');
        $this->post(route('pengaduan.store'), [
            'jenis' => 'pengaduan_layanan',
            'nama_pelapor' => 'Andi',
            'email' => 'andi@example.com',
            'uraian' => 'Loket pelayanan sempat tutup saat jam kerja.',
            'bukti' => $bukti,
        ])->assertRedirect(route('pengaduan'));

        $pengaduan = Pengaduan::firstOrFail();
        Storage::disk('local')->assertExists($pengaduan->bukti_path);
        $this->actingAs($admin)->get(route('admin.pengaduan.bukti', $pengaduan))->assertOk();

        // SKM Survey
        $this->post(route('skm.store'), [
            'nama_responden' => 'Responden Uji',
            'jenis_layanan' => 'Permohonan Informasi Publik',
            'q_persyaratan' => 4,
            'q_prosedur' => 4,
            'q_waktu' => 4,
            'q_biaya' => 4,
            'q_produk' => 4,
            'q_kompetensi' => 4,
            'q_perilaku' => 4,
            'q_sarana' => 4,
            'q_pengaduan' => 4,
            'saran' => 'Sangat membantu.',
        ])->assertRedirect(route('skm'));

        $this->get(route('skm'))->assertOk()->assertSee('100,00')->assertSee('Sangat membantu.');

        // Kontak pesan
        $this->post(route('kontak.store'), [
            'nama' => 'Dewi',
            'email' => 'dewi@example.com',
            'subjek' => 'Permintaan Konsultasi',
            'pesan' => 'Mohon info jadwal layanan tatap muka.',
        ])->assertRedirect(route('kontak'));

        $this->assertDatabaseHas('kontak_pesans', ['email' => 'dewi@example.com', 'status' => 'baru']);

        // Poll voting + duplicate vote guard
        $poll = Poll::create(['pertanyaan' => 'Apakah portal mudah digunakan?', 'is_active' => true]);
        $opt1 = $poll->options()->create(['label' => 'Ya', 'votes_count' => 0, 'urutan' => 1]);
        $poll->options()->create(['label' => 'Tidak', 'votes_count' => 0, 'urutan' => 2]);

        $this->post(route('poll.vote', $poll), ['option_id' => $opt1->id])->assertSessionHas('poll_success');
        $this->assertSame(1, $opt1->fresh()->votes_count);

        $this->post(route('poll.vote', $poll), ['option_id' => $opt1->id])->assertSessionHasErrors('poll');
        $this->assertSame(1, $opt1->fresh()->votes_count);
    }

    public function test_admin_crud_for_dip_artikel_and_faq(): void
    {
        $admin = User::factory()->superAdmin()->create();

        $this->actingAs($admin)->post(route('admin.dip.store'), [
            'klasifikasi' => 'berkala',
            'judul' => 'Dokumen Renstra 2026',
            'urutan' => 1,
            'is_active' => '1',
        ])->assertRedirect();
        $this->assertDatabaseHas('dip_items', ['judul' => 'Dokumen Renstra 2026']);

        $this->actingAs($admin)->post(route('admin.artikel.store'), [
            'kategori' => 'berita',
            'judul' => 'Sosialisasi Keterbukaan Informasi 2026',
            'konten' => 'Kegiatan sosialisasi PPID Bappeda.',
            'is_published' => '1',
        ])->assertRedirect();
        $this->assertDatabaseHas('artikels', ['judul' => 'Sosialisasi Keterbukaan Informasi 2026']);

        $this->actingAs($admin)->post(route('admin.faq.store'), [
            'kategori' => 'Umum',
            'pertanyaan' => 'Bagaimana cara mengajukan keberatan?',
            'jawaban' => 'Gunakan menu Pengajuan Keberatan.',
            'urutan' => 1,
            'is_active' => '1',
        ])->assertRedirect();
        $this->assertDatabaseHas(Faq::class, ['pertanyaan' => 'Bagaimana cara mengajukan keberatan?']);
    }
}
