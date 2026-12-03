<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 32)->default('operator')->after('password');
            $table->boolean('is_active')->default(true)->after('role');
            $table->timestamp('last_login_at')->nullable()->after('is_active');
            $table->string('last_login_ip', 45)->nullable()->after('last_login_at');
            $table->unsignedSmallInteger('failed_login_attempts')->default(0)->after('last_login_ip');
            $table->timestamp('locked_until')->nullable()->after('failed_login_attempts');
            $table->timestamp('password_changed_at')->nullable()->after('locked_until');

            $table->index(['role', 'is_active']);
        });

        Schema::table('permohonans', function (Blueprint $table) {
            $table->string('tracking_token_hash', 64)->nullable()->unique()->after('reg');
            $table->string('tracking_token_hint', 24)->nullable()->after('tracking_token_hash');
            $table->foreignId('assigned_to')->nullable()->after('sla_date')->constrained('users')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->after('assigned_to')->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->after('created_by')->constrained('users')->nullOnDelete();
            $table->text('catatan_internal')->nullable()->after('updated_by');
            $table->string('response_file_path')->nullable()->after('catatan_internal');
            $table->string('response_file_name')->nullable()->after('response_file_path');
            $table->softDeletes();

            $table->index('status');
            $table->index('sla_date');
            $table->index('email');
            $table->index('kategori');
            $table->index(['status', 'sla_date']);
            $table->index('created_at');
        });

        Schema::table('permohonan_logs', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('permohonan_id')->constrained('users')->nullOnDelete();
            $table->string('status_sebelum')->nullable()->after('user_id');
            $table->string('status_sesudah')->nullable()->after('status_sebelum');
            $table->string('attachment_path')->nullable()->after('description');
            $table->string('attachment_name')->nullable()->after('attachment_path');
            $table->boolean('is_public')->default(true)->after('attachment_name');

            $table->index(['permohonan_id', 'logged_at']);
        });

        Schema::table('dokumens', function (Blueprint $table) {
            $table->string('file_path')->nullable()->after('url');
            $table->string('file_name')->nullable()->after('file_path');
            $table->unsignedBigInteger('file_size')->nullable()->after('file_name');
            $table->boolean('is_active')->default(true)->after('urutan');
            $table->unsignedInteger('download_count')->default(0)->after('is_active');
            $table->foreignId('created_by')->nullable()->after('download_count')->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->after('created_by')->constrained('users')->nullOnDelete();
            $table->softDeletes();

            $table->index(['kategori', 'is_active', 'urutan']);
        });

        Schema::table('anggaran_programs', function (Blueprint $table) {
            $table->foreignId('created_by')->nullable()->after('urutan')->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->after('created_by')->constrained('users')->nullOnDelete();
            $table->softDeletes();

            $table->index(['tahun', 'urutan']);
            $table->index(['tahun', 'program']);
        });
    }

    public function down(): void
    {
        Schema::table('anggaran_programs', function (Blueprint $table) {
            $table->dropIndex(['tahun', 'urutan']);
            $table->dropIndex(['tahun', 'program']);
            $table->dropConstrainedForeignId('created_by');
            $table->dropConstrainedForeignId('updated_by');
            $table->dropSoftDeletes();
        });

        Schema::table('dokumens', function (Blueprint $table) {
            $table->dropIndex(['kategori', 'is_active', 'urutan']);
            $table->dropConstrainedForeignId('created_by');
            $table->dropConstrainedForeignId('updated_by');
            $table->dropSoftDeletes();
            $table->dropColumn(['file_path', 'file_name', 'file_size', 'is_active', 'download_count']);
        });

        Schema::table('permohonan_logs', function (Blueprint $table) {
            $table->dropIndex(['permohonan_id', 'logged_at']);
            $table->dropConstrainedForeignId('user_id');
            $table->dropColumn(['status_sebelum', 'status_sesudah', 'attachment_path', 'attachment_name', 'is_public']);
        });

        Schema::table('permohonans', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['sla_date']);
            $table->dropIndex(['email']);
            $table->dropIndex(['kategori']);
            $table->dropIndex(['status', 'sla_date']);
            $table->dropIndex(['created_at']);
            $table->dropUnique(['tracking_token_hash']);
            $table->dropConstrainedForeignId('assigned_to');
            $table->dropConstrainedForeignId('created_by');
            $table->dropConstrainedForeignId('updated_by');
            $table->dropSoftDeletes();
            $table->dropColumn([
                'tracking_token_hash',
                'tracking_token_hint',
                'catatan_internal',
                'response_file_path',
                'response_file_name',
            ]);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role', 'is_active']);
            $table->dropColumn([
                'role',
                'is_active',
                'last_login_at',
                'last_login_ip',
                'failed_login_attempts',
                'locked_until',
                'password_changed_at',
            ]);
        });
    }
};
