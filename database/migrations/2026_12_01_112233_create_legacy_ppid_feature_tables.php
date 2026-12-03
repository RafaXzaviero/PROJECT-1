<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dip_items', function (Blueprint $table) {
            $table->id();
            $table->string('klasifikasi', 32)->index(); // berkala, serta-merta, setiap-saat, dikecualikan
            $table->string('kode', 24)->nullable();
            $table->string('kelompok')->nullable();
            $table->string('judul');
            $table->text('ringkasan')->nullable();
            $table->string('tahun_pembuatan', 32)->nullable();
            $table->string('jangka_waktu', 64)->nullable();
            $table->string('format_tersedia', 100)->nullable();
            $table->string('pejabat_penguasa', 150)->nullable();
            $table->string('penanggung_jawab', 150)->nullable();
            $table->string('media_url', 500)->nullable();
            $table->string('file_path')->nullable();
            $table->string('file_name')->nullable();
            $table->unsignedInteger('urutan')->default(0);
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();

            $table->index(['klasifikasi', 'is_active', 'urutan']);
        });

        Schema::create('artikels', function (Blueprint $table) {
            $table->id();
            $table->string('kategori', 32)->default('berita')->index(); // berita, regulasi, materi, pengumuman
            $table->string('judul');
            $table->string('slug')->unique();
            $table->text('ringkasan')->nullable();
            $table->longText('konten');
            $table->string('gambar_path')->nullable();
            $table->string('lampiran_path')->nullable();
            $table->string('lampiran_name')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamp('published_at')->nullable();
            $table->unsignedInteger('views_count')->default(0);
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();

            $table->index(['kategori', 'is_published', 'published_at']);
        });

        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('kategori', 64)->default('Umum')->index();
            $table->string('pertanyaan');
            $table->text('jawaban');
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();

            $table->index(['is_active', 'urutan']);
        });

        Schema::create('keberatans', function (Blueprint $table) {
            $table->id();
            $table->string('reg_keberatan', 32)->unique();
            $table->foreignId('permohonan_id')->nullable()->constrained('permohonans')->nullOnDelete();
            $table->string('reg_permohonan', 40)->nullable();
            $table->string('tracking_token_hash', 64)->nullable()->unique();
            $table->string('tracking_token_hint', 24)->nullable();
            $table->string('nama', 150);
            $table->text('nik'); // encrypted
            $table->string('email', 150)->index();
            $table->string('telepon', 40)->nullable();
            $table->string('pekerjaan', 100)->nullable();
            $table->text('alamat')->nullable();
            $table->string('alasan');
            $table->text('kronologi');
            $table->string('status', 64)->default('Diterima - Menunggu Tanggapan')->index();
            $table->text('tanggapan')->nullable();
            $table->date('sla_date')->nullable()->index();
            $table->timestamp('ditanggapi_at')->nullable();
            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('pengaduans', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 32)->unique();
            $table->string('jenis', 40)->default('pengaduan_layanan'); // pengaduan_layanan | penyalahgunaan_wewenang
            $table->string('nama_pelapor', 150);
            $table->string('email', 150)->nullable();
            $table->string('telepon', 40)->nullable();
            $table->string('terlapor', 150)->nullable();
            $table->text('uraian');
            $table->string('bukti_path')->nullable();
            $table->string('bukti_name')->nullable();
            $table->string('status', 48)->default('Diterima')->index();
            $table->text('tindak_lanjut')->nullable();
            $table->boolean('is_anonim')->default(false);
            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();

            $table->index(['jenis', 'status']);
            $table->index('created_at');
        });

        Schema::create('skm_surveys', function (Blueprint $table) {
            $table->id();
            $table->string('nama_responden', 120)->nullable();
            $table->string('usia', 32)->nullable();
            $table->string('jenis_kelamin', 20)->nullable();
            $table->string('pendidikan', 40)->nullable();
            $table->string('pekerjaan', 80)->nullable();
            $table->string('jenis_layanan', 100);
            $table->unsignedTinyInteger('q_persyaratan');
            $table->unsignedTinyInteger('q_prosedur');
            $table->unsignedTinyInteger('q_waktu');
            $table->unsignedTinyInteger('q_biaya');
            $table->unsignedTinyInteger('q_produk');
            $table->unsignedTinyInteger('q_kompetensi');
            $table->unsignedTinyInteger('q_perilaku');
            $table->unsignedTinyInteger('q_sarana');
            $table->unsignedTinyInteger('q_pengaduan');
            $table->text('saran')->nullable();
            $table->string('ip_hash', 64)->nullable()->index();
            $table->timestamps();
        });

        Schema::create('polls', function (Blueprint $table) {
            $table->id();
            $table->string('pertanyaan');
            $table->boolean('is_active')->default(true)->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('poll_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('poll_id')->constrained('polls')->cascadeOnDelete();
            $table->string('label', 150);
            $table->unsignedInteger('votes_count')->default(0);
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->timestamps();

            $table->index(['poll_id', 'urutan']);
        });

        Schema::create('poll_votes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('poll_id')->constrained('polls')->cascadeOnDelete();
            $table->foreignId('poll_option_id')->constrained('poll_options')->cascadeOnDelete();
            $table->string('voter_hash', 64);
            $table->timestamp('created_at')->useCurrent();

            $table->unique(['poll_id', 'voter_hash']);
        });

        Schema::create('kontak_pesans', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 150);
            $table->string('email', 150)->index();
            $table->string('telepon', 40)->nullable();
            $table->string('subjek', 200);
            $table->text('pesan');
            $table->string('status', 24)->default('baru')->index(); // baru, dibaca, dibalas
            $table->text('catatan_admin')->nullable();
            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kontak_pesans');
        Schema::dropIfExists('poll_votes');
        Schema::dropIfExists('poll_options');
        Schema::dropIfExists('polls');
        Schema::dropIfExists('skm_surveys');
        Schema::dropIfExists('pengaduans');
        Schema::dropIfExists('keberatans');
        Schema::dropIfExists('faqs');
        Schema::dropIfExists('artikels');
        Schema::dropIfExists('dip_items');
    }
};
