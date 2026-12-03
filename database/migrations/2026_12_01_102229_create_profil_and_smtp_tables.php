<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profil_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 64)->unique();
            $table->string('label', 120);
            $table->string('type', 32)->default('text'); // text, textarea, list, struktur, kontak
            $table->longText('value')->nullable();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('smtp_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_enabled')->default(false);
            $table->string('mailer', 32)->default('smtp');
            $table->string('host')->nullable();
            $table->unsignedSmallInteger('port')->default(587);
            $table->string('scheme', 16)->nullable(); // tls, ssl, or null
            $table->string('username')->nullable();
            $table->text('password')->nullable(); // encrypted via model cast
            $table->string('from_address')->nullable();
            $table->string('from_name')->nullable();
            $table->boolean('notify_on_create')->default(true);
            $table->boolean('notify_on_status_change')->default(true);
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('smtp_settings');
        Schema::dropIfExists('profil_settings');
    }
};
