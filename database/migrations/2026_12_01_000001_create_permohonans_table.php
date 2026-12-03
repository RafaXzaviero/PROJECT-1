<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permohonans', function (Blueprint $table) {
            $table->id();
            $table->string('reg')->unique();
            $table->string('kategori');
            $table->string('nama');
            $table->text('nik');            // dienkripsi lewat cast 'encrypted' di model
            $table->string('email');
            $table->text('rincian');
            $table->string('tujuan');
            $table->string('status')->default('Diterima - Menunggu Verifikasi');
            $table->date('sla_date')->nullable();
            $table->timestamps();
        });

        Schema::create('permohonan_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('permohonan_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->timestamp('logged_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permohonan_logs');
        Schema::dropIfExists('permohonans');
    }
};
