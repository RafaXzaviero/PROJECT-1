<?php

use App\Http\Controllers\Admin\AnggaranController;
use App\Http\Controllers\Admin\ArtikelController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\DipController;
use App\Http\Controllers\Admin\DokumenController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\LayananAdminController;
use App\Http\Controllers\Admin\ProfilController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\SkmPollController;
use App\Http\Controllers\Admin\SmtpController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PermohonanController;
use Illuminate\Support\Facades\Route;

// ---------- Situs publik ----------
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/profil', [PageController::class, 'profil'])->name('profil');
Route::get('/informasi-publik', [PageController::class, 'dip'])->name('dip');
Route::get('/dokumen', [PageController::class, 'dokumen'])->name('dokumen');
Route::get('/anggaran', [PageController::class, 'anggaran'])->name('anggaran');
Route::get('/laporan-layanan', [PageController::class, 'laporan'])->name('laporan');
Route::get('/sop-layanan', [PageController::class, 'sop'])->name('sop');
Route::get('/standar-layanan', [PageController::class, 'standarLayanan'])->name('standar-layanan');
Route::get('/berita', [PageController::class, 'berita'])->name('berita');
Route::get('/berita/{artikel:slug}', [PageController::class, 'beritaDetail'])->name('berita.detail');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/register-pemohon', [PageController::class, 'registerPemohon'])->name('register-pemohon');
Route::get('/dokumen/{dokumen}/unduh', [PageController::class, 'downloadDokumen'])->name('dokumen.download');

// ---------- Tracking Permohonan (Token + SMTP) ----------
Route::get('/tracking', [PageController::class, 'tracking'])
    ->middleware('throttle:30,1')
    ->name('tracking');
Route::post('/tracking/resend-token', [PageController::class, 'resendToken'])
    ->middleware('throttle:3,5')
    ->name('tracking.resend');
Route::get('/tracking/{permohonan}/lampiran', [PageController::class, 'downloadTrackingAttachment'])
    ->middleware('throttle:20,1')
    ->name('tracking.attachment');

Route::get('/permohonan', [PermohonanController::class, 'create'])->name('permohonan');
Route::post('/permohonan', [PermohonanController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('permohonan.store');

// ---------- Layanan Interaktif PPID (Keberatan, Pengaduan, SKM, Kontak, Polling) ----------
Route::get('/keberatan', [LayananController::class, 'keberatan'])->middleware('throttle:30,1')->name('keberatan');
Route::post('/keberatan', [LayananController::class, 'storeKeberatan'])->middleware('throttle:5,1')->name('keberatan.store');

Route::get('/pengaduan', [LayananController::class, 'pengaduan'])->name('pengaduan');
Route::post('/pengaduan', [LayananController::class, 'storePengaduan'])->middleware('throttle:5,1')->name('pengaduan.store');

Route::get('/survey-kepuasan', [LayananController::class, 'skm'])->name('skm');
Route::post('/survey-kepuasan', [LayananController::class, 'storeSkm'])->middleware('throttle:10,1')->name('skm.store');

Route::get('/kontak', [LayananController::class, 'kontak'])->name('kontak');
Route::post('/kontak', [LayananController::class, 'storeKontak'])->middleware('throttle:5,1')->name('kontak.store');

Route::post('/polling/{poll}/vote', [LayananController::class, 'votePoll'])->middleware('throttle:15,1')->name('poll.vote');

// ---------- Admin Auth ----------
Route::get('/admin/login', [AdminController::class, 'showLogin'])->name('login');
Route::post('/admin/login', [AdminController::class, 'login'])
    ->middleware('throttle:10,1')
    ->name('admin.login');

// ---------- Admin Panel ----------
Route::middleware(['auth', 'active'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/export', [AdminController::class, 'export'])->name('export');
    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');

    // Profil akun & ganti kata sandi sendiri
    Route::get('/akun', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/akun', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/akun/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Permohonan: baca untuk semua role, tulis untuk Super Admin & Operator
    Route::middleware('role:super_admin,operator')->group(function (): void {
        Route::get('/permohonan/buat', [AdminController::class, 'create'])->name('permohonan.create');
        Route::post('/permohonan', [AdminController::class, 'store'])->name('permohonan.store');
        Route::post('/permohonan/{permohonan}', [AdminController::class, 'update'])->name('update');
        Route::put('/permohonan/{permohonan}/detail', [AdminController::class, 'updateDetails'])->name('permohonan.details');
        Route::post('/permohonan/{permohonan}/reset-token', [AdminController::class, 'resetToken'])->name('permohonan.reset-token');
        Route::post('/permohonan/{permohonan}/resend-email/{emailLog}', [AdminController::class, 'resendEmail'])->name('permohonan.resend-email');
        Route::delete('/permohonan/{permohonan}', [AdminController::class, 'destroy'])->name('permohonan.destroy');
        Route::post('/permohonan/{id}/restore', [AdminController::class, 'restore'])->name('permohonan.restore');
    });

    Route::get('/permohonan/{permohonan}', [AdminController::class, 'show'])->name('show');
    Route::get('/permohonan/{permohonan}/lampiran', [AdminController::class, 'downloadResponse'])->name('permohonan.download-response');

    // CRUD Konten Dinamis & Layanan -> Super Admin & Operator
    Route::middleware('role:super_admin,operator')->group(function (): void {
        Route::resource('dokumen', DokumenController::class)->except(['show'])->parameters(['dokumen' => 'dokumen']);
        Route::post('/dokumen/{id}/restore', [DokumenController::class, 'restore'])->name('dokumen.restore');

        Route::resource('dip', DipController::class)->except(['show'])->parameters(['dip' => 'dip']);
        Route::post('/dip/{id}/restore', [DipController::class, 'restore'])->name('dip.restore');

        Route::resource('artikel', ArtikelController::class)->except(['show'])->parameters(['artikel' => 'artikel']);
        Route::post('/artikel/{id}/restore', [ArtikelController::class, 'restore'])->name('artikel.restore');

        Route::resource('faq', FaqController::class)->except(['show'])->parameters(['faq' => 'faq']);

        Route::resource('anggaran', AnggaranController::class)->except(['show'])->parameters(['anggaran' => 'anggaran']);
        Route::post('/anggaran/{id}/restore', [AnggaranController::class, 'restore'])->name('anggaran.restore');

        Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
        Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');

        Route::get('/keberatan', [LayananAdminController::class, 'keberatanIndex'])->name('keberatan.index');
        Route::put('/keberatan/{keberatan}', [LayananAdminController::class, 'keberatanUpdate'])->name('keberatan.update');

        Route::get('/pengaduan', [LayananAdminController::class, 'pengaduanIndex'])->name('pengaduan.index');
        Route::put('/pengaduan/{pengaduan}', [LayananAdminController::class, 'pengaduanUpdate'])->name('pengaduan.update');
        Route::get('/pengaduan/{pengaduan}/bukti', [LayananAdminController::class, 'pengaduanBukti'])->name('pengaduan.bukti');

        Route::get('/kontak-pesan', [LayananAdminController::class, 'kontakIndex'])->name('kontak.index');
        Route::put('/kontak-pesan/{pesan}', [LayananAdminController::class, 'kontakUpdate'])->name('kontak.update');

        Route::get('/skm-polling', [SkmPollController::class, 'index'])->name('skm-poll.index');
        Route::post('/polling', [SkmPollController::class, 'storePoll'])->name('poll.store');
        Route::post('/polling/{poll}/activate', [SkmPollController::class, 'activatePoll'])->name('poll.activate');
        Route::delete('/polling/{poll}', [SkmPollController::class, 'destroyPoll'])->name('poll.destroy');
    });

    // Audit Log -> Super Admin & Reviewer
    Route::middleware('role:super_admin,reviewer')->group(function (): void {
        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
    });

    // Pengaturan Keamanan, User, SMTP & Force Delete -> Super Admin Only
    Route::middleware('role:super_admin')->group(function (): void {
        Route::delete('/permohonan/{id}/force', [AdminController::class, 'forceDelete'])->name('permohonan.force-delete');
        Route::delete('/dokumen/{id}/force', [DokumenController::class, 'forceDelete'])->name('dokumen.force-delete');
        Route::delete('/dip/{id}/force', [DipController::class, 'forceDelete'])->name('dip.force-delete');
        Route::delete('/artikel/{id}/force', [ArtikelController::class, 'forceDelete'])->name('artikel.force-delete');
        Route::delete('/anggaran/{id}/force', [AnggaranController::class, 'forceDelete'])->name('anggaran.force-delete');

        Route::get('/smtp', [SmtpController::class, 'index'])->name('smtp.index');
        Route::put('/smtp', [SmtpController::class, 'update'])->name('smtp.update');
        Route::post('/smtp/test', [SmtpController::class, 'test'])->name('smtp.test');

        Route::resource('users', UserController::class)->except(['show']);
        Route::post('/users/{user}/unlock', [UserController::class, 'unlock'])->name('users.unlock');
    });
});
