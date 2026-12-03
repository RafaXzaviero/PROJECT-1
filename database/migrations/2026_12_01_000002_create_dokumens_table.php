<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumens', function (Blueprint $table) {
            $table->id();
            $table->string('kategori')->index();   // laporan | dip | sop | anggaran
            $table->string('badge');
            $table->string('judul');
            $table->unsignedSmallInteger('tahun')->nullable();
            $table->string('tombol')->default('⬇ Unduh Dokumen');
            $table->string('url')->nullable();     // isi dengan link file/PDF; kosong = "belum tersedia"
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumens');
    }
};
