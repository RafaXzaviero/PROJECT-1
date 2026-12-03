<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\EmailLog;
use App\Models\Permohonan;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\PermohonanService;
use App\Services\TrackingNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminController extends Controller
{
    private const MAX_FAILED_LOGINS = 5;

    private const LOCKOUT_MINUTES = 15;

    public function showLogin(): View|RedirectResponse
    {
        return Auth::check() ? redirect()->route('admin.dashboard') : view('admin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if ($user !== null && $user->isLocked()) {
            $minutes = max(1, (int) now()->diffInMinutes($user->locked_until, false));
            AuditLogger::log('login_locked', "Percobaan login saat akun terkunci: {$user->email}", $user, null, null, $user, $request);

            return back()
                ->withErrors(['email' => "Akun dikunci sementara karena terlalu banyak percobaan gagal. Coba lagi dalam {$minutes} menit."])
                ->onlyInput('email');
        }

        if ($user !== null && ! $user->is_active) {
            AuditLogger::log('login_failed', "Percobaan login oleh akun nonaktif: {$user->email}", $user, null, null, $user, $request);

            return back()
                ->withErrors(['email' => 'Akun Anda sedang dinonaktifkan. Hubungi Super Admin.'])
                ->onlyInput('email');
        }

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            /** @var User $loggedIn */
            $loggedIn = Auth::user();
            $loggedIn->update([
                'failed_login_attempts' => 0,
                'locked_until' => null,
                'last_login_at' => now(),
                'last_login_ip' => $request->ip(),
            ]);

            AuditLogger::log('login_success', "Login berhasil: {$loggedIn->email}", $loggedIn, null, null, $loggedIn, $request);

            return redirect()->intended(route('admin.dashboard'));
        }

        if ($user !== null) {
            $attempts = $user->failed_login_attempts + 1;
            $updates = ['failed_login_attempts' => $attempts];
            if ($attempts >= self::MAX_FAILED_LOGINS) {
                $updates['locked_until'] = now()->addMinutes(self::LOCKOUT_MINUTES);
                AuditLogger::log('login_locked', "Akun dikunci {$attempts}x gagal login: {$user->email}", $user, null, null, $user, $request);
            } else {
                AuditLogger::log('login_failed', "Login gagal ({$attempts}x): {$user->email}", $user, null, null, $user, $request);
            }
            $user->update($updates);
        } else {
            AuditLogger::log('login_failed', "Login gagal untuk email tidak terdaftar: {$credentials['email']}", null, null, null, null, $request);
        }

        return back()->withErrors(['email' => 'Email atau kata sandi salah.'])->onlyInput('email');
    }

    public function logout(Request $request): RedirectResponse
    {
        $user = Auth::user();
        if ($user instanceof User) {
            AuditLogger::log('logout', "Logout: {$user->email}", $user, null, null, $user, $request);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function dashboard(Request $request): View
    {
        $query = $this->buildFilteredQuery($request);

        $counts = Permohonan::query()
            ->select('status', DB::raw('count(*) as c'))
            ->groupBy('status')
            ->pluck('c', 'status');

        $overdueCount = Permohonan::query()
            ->whereNotIn('status', ['Selesai - Informasi Diberikan', 'Ditolak'])
            ->whereNotNull('sla_date')
            ->whereDate('sla_date', '<', now()->toDateString())
            ->count();

        $trashedCount = Permohonan::onlyTrashed()->count();

        $stats = [
            'total' => $counts->sum(),
            'menunggu' => $counts['Diterima - Menunggu Verifikasi'] ?? 0,
            'proses' => ($counts['Dalam Verifikasi'] ?? 0) + ($counts['Sedang Diproses'] ?? 0),
            'selesai' => $counts['Selesai - Informasi Diberikan'] ?? 0,
            'ditolak' => $counts['Ditolak'] ?? 0,
            'terlambat' => $overdueCount,
            'trashed' => $trashedCount,
        ];

        return view('admin.dashboard', [
            'items' => $query->with('assignedUser')->paginate(15)->withQueryString(),
            'stats' => $stats,
            'q' => trim((string) $request->query('q', '')),
            'status' => (string) $request->query('status', ''),
            'kategori' => (string) $request->query('kategori', ''),
            'sla' => (string) $request->query('sla', ''),
            'trashed' => $request->boolean('trashed'),
        ]);
    }

    public function create(): View
    {
        $officers = User::where('is_active', true)->orderBy('name')->get();

        return view('admin.permohonan.create', [
            'officers' => $officers,
        ]);
    }

    public function store(Request $request, PermohonanService $service): RedirectResponse
    {
        $data = $request->validate([
            'kategori' => ['required', Rule::in(Permohonan::KATEGORI)],
            'nama' => ['required', 'string', 'max:150'],
            'nik' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:150'],
            'rincian' => ['required', 'string', 'max:3000'],
            'tujuan' => ['required', 'string', 'max:255'],
            'status' => ['required', Rule::in(Permohonan::STATUSES)],
            'sla_date' => ['nullable', 'date'],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'catatan_internal' => ['nullable', 'string', 'max:2000'],
            'send_email' => ['nullable', 'boolean'],
        ]);

        $result = $service->createWithTracking(
            data: $data,
            createdByUserId: Auth::id(),
            sendEmail: $request->boolean('send_email', true),
            sourceNote: 'Permohonan didaftarkan melalui Panel Admin PPID.',
        );

        $p = $result['permohonan'];
        AuditLogger::log('created', "Membuat permohonan manual {$p->reg}", $p, null, ['reg' => $p->reg, 'status' => $p->status]);

        $msg = "Permohonan {$p->reg} berhasil dibuat. Token tracking: {$result['plain_token']}";
        if ($result['email_log'] !== null) {
            $msg .= $result['email_log']->status === 'sent'
                ? ' (Email SMTP terkirim ke pemohon).'
                : " (Email status: {$result['email_log']->status}).";
        }

        return redirect()->route('admin.show', $p)->with('success', $msg);
    }

    public function show(Permohonan $permohonan): View
    {
        $permohonan->load(['logs.user', 'assignedUser', 'createdBy', 'updatedBy', 'emailLogs']);
        $officers = User::where('is_active', true)->orderBy('name')->get();

        return view('admin.show', [
            'p' => $permohonan,
            'officers' => $officers,
        ]);
    }

    public function update(Request $request, Permohonan $permohonan, TrackingNotificationService $notifier): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(Permohonan::STATUSES)],
            'title' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1500'],
            'is_public' => ['nullable', 'boolean'],
            'send_email' => ['nullable', 'boolean'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,zip', 'max:10240'],
        ]);

        $oldStatus = $permohonan->status;
        $isPublic = $request->boolean('is_public', true);
        $storedPath = null;
        $storedName = null;

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $storedPath = $file->store("permohonan_responses/{$permohonan->id}", 'local');
            $storedName = $file->getClientOriginalName();
        }

        $log = DB::transaction(function () use ($permohonan, $data, $oldStatus, $isPublic, $storedPath, $storedName) {
            $updatePayload = [
                'status' => $data['status'],
                'updated_by' => Auth::id(),
            ];

            if ($storedPath !== null) {
                if (! empty($permohonan->response_file_path)) {
                    Storage::disk('local')->delete($permohonan->response_file_path);
                }
                $updatePayload['response_file_path'] = $storedPath;
                $updatePayload['response_file_name'] = $storedName;
            }

            $permohonan->update($updatePayload);

            return $permohonan->logs()->create([
                'user_id' => Auth::id(),
                'status_sebelum' => $oldStatus,
                'status_sesudah' => $data['status'],
                'title' => $data['title'] ?: $data['status'],
                'description' => $data['description'] ?? null,
                'attachment_path' => $storedPath,
                'attachment_name' => $storedName,
                'is_public' => $isPublic,
                'logged_at' => now(),
            ]);
        });

        AuditLogger::log(
            'updated',
            "Memperbarui status {$permohonan->reg}: {$oldStatus} → {$data['status']}",
            $permohonan,
            ['status' => $oldStatus],
            ['status' => $data['status'], 'log_title' => $log->title, 'is_public' => $isPublic],
        );

        $emailMsg = '';
        if ($isPublic && $request->boolean('send_email', true)) {
            $emailLog = $notifier->sendStatusUpdatedEmail($permohonan, $log, forceSend: true);
            $emailMsg = $emailLog->status === 'sent'
                ? ' Notifikasi SMTP berhasil dikirim ke pemohon.'
                : " Notifikasi SMTP gagal dikirim ({$emailLog->error_message}).";
        }

        return redirect()
            ->route('admin.show', $permohonan)
            ->with('success', 'Status diperbarui dan tercatat di riwayat tracking.'.$emailMsg);
    }

    public function updateDetails(Request $request, Permohonan $permohonan): RedirectResponse
    {
        $data = $request->validate([
            'kategori' => ['required', Rule::in(Permohonan::KATEGORI)],
            'nama' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'rincian' => ['required', 'string', 'max:3000'],
            'tujuan' => ['required', 'string', 'max:255'],
            'sla_date' => ['nullable', 'date'],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'catatan_internal' => ['nullable', 'string', 'max:2000'],
        ]);

        $old = $permohonan->only(array_keys($data));
        $permohonan->update($data + ['updated_by' => Auth::id()]);

        AuditLogger::log(
            'updated',
            "Mengubah detail permohonan {$permohonan->reg}",
            $permohonan,
            $old,
            $data,
        );

        return redirect()
            ->route('admin.show', $permohonan)
            ->with('success', 'Data detail permohonan berhasil diperbarui.');
    }

    public function resetToken(Permohonan $permohonan, TrackingNotificationService $notifier): RedirectResponse
    {
        $tokenData = Permohonan::issueTrackingToken();

        DB::transaction(function () use ($permohonan, $tokenData): void {
            $permohonan->update([
                'tracking_token_hash' => $tokenData['hash'],
                'tracking_token_hint' => $tokenData['hint'],
                'updated_by' => Auth::id(),
            ]);

            $permohonan->logs()->create([
                'user_id' => Auth::id(),
                'status_sebelum' => $permohonan->status,
                'status_sesudah' => $permohonan->status,
                'title' => 'Token Tracking Diterbitkan Ulang',
                'description' => 'Admin menerbitkan ulang token tracking dan mengirimkannya ke email pemohon.',
                'is_public' => false,
                'logged_at' => now(),
            ]);
        });

        AuditLogger::log('token_reset', "Reset token tracking {$permohonan->reg}", $permohonan);

        $emailLog = $notifier->sendTokenResetEmail($permohonan, $tokenData['plain']);
        $msg = "Token tracking baru untuk {$permohonan->reg}: {$tokenData['plain']}";
        $msg .= $emailLog->status === 'sent'
            ? ' (Terkirim ke email pemohon via SMTP).'
            : " (Gagal kirim SMTP: {$emailLog->error_message}).";

        return redirect()->route('admin.show', $permohonan)->with('success', $msg);
    }

    public function resendEmail(Permohonan $permohonan, EmailLog $emailLog, TrackingNotificationService $notifier): RedirectResponse
    {
        if ($emailLog->permohonan_id !== $permohonan->id) {
            abort(404);
        }

        $latestLog = $permohonan->publicLogs()->latest('logged_at')->first();
        if ($latestLog === null) {
            return redirect()->route('admin.show', $permohonan)->withErrors(['email' => 'Tidak ada log publik untuk dikirim ulang.']);
        }

        $newLog = $notifier->sendStatusUpdatedEmail($permohonan, $latestLog, forceSend: true);

        return redirect()->route('admin.show', $permohonan)->with(
            'success',
            $newLog->status === 'sent'
                ? 'Email tracking berhasil dikirim ulang via SMTP.'
                : "Pengiriman ulang gagal: {$newLog->error_message}"
        );
    }

    public function downloadResponse(Permohonan $permohonan): BinaryFileResponse
    {
        if (empty($permohonan->response_file_path) || ! Storage::disk('local')->exists($permohonan->response_file_path)) {
            abort(404, 'Lampiran jawaban tidak ditemukan.');
        }

        return response()->download(
            Storage::disk('local')->path($permohonan->response_file_path),
            $permohonan->response_file_name ?: basename($permohonan->response_file_path)
        );
    }

    public function destroy(Permohonan $permohonan): RedirectResponse
    {
        $reg = $permohonan->reg;
        $permohonan->delete();

        AuditLogger::log('deleted', "Mengarsipkan (soft delete) permohonan {$reg}", $permohonan);

        return redirect()->route('admin.dashboard')->with('success', "Permohonan {$reg} dipindahkan ke arsip.");
    }

    public function restore(int $id): RedirectResponse
    {
        $permohonan = Permohonan::onlyTrashed()->findOrFail($id);
        $permohonan->restore();

        AuditLogger::log('restored', "Memulihkan permohonan {$permohonan->reg}", $permohonan);

        return redirect()->route('admin.dashboard')->with('success', "Permohonan {$permohonan->reg} berhasil dipulihkan.");
    }

    public function forceDelete(int $id): RedirectResponse
    {
        if (! Auth::user()?->hasRole(UserRole::SuperAdmin)) {
            abort(403, 'Hanya Super Admin yang dapat menghapus permanen.');
        }

        $permohonan = Permohonan::withTrashed()->findOrFail($id);
        $reg = $permohonan->reg;

        foreach ($permohonan->logs as $log) {
            if (! empty($log->attachment_path)) {
                Storage::disk('local')->delete($log->attachment_path);
            }
        }
        if (! empty($permohonan->response_file_path)) {
            Storage::disk('local')->delete($permohonan->response_file_path);
        }

        AuditLogger::log('force_deleted', "Menghapus permanen permohonan {$reg}", $permohonan, ['reg' => $reg, 'email' => $permohonan->email]);
        $permohonan->forceDelete();

        return redirect()->route('admin.dashboard', ['trashed' => 1])->with('success', "Permohonan {$reg} dihapus permanen.");
    }

    public function export(Request $request): StreamedResponse
    {
        $rows = $this->buildFilteredQuery($request)->get();

        AuditLogger::log('export_csv', "Mengekspor {$rows->count()} data permohonan ke CSV");

        $safe = fn ($v) => (is_string($v) && preg_match('/^[=+\-@\t\r]/', $v)) ? "'".$v : $v;

        return response()->streamDownload(function () use ($rows, $safe): void {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['No. Registrasi', 'Tanggal', 'Kategori', 'Nama', 'Email', 'Rincian', 'Tujuan', 'Status', 'Batas Waktu', 'Petugas'], ',', '"', '\\');
            foreach ($rows as $r) {
                fputcsv($out, [
                    $r->reg,
                    $r->created_at?->format('Y-m-d H:i'),
                    $safe($r->kategori),
                    $safe($r->nama),
                    $safe($r->email),
                    $safe($r->rincian),
                    $safe($r->tujuan),
                    $r->status,
                    $r->sla_date?->format('Y-m-d'),
                    $safe($r->assignedUser?->name ?? '-'),
                ], ',', '"', '\\');
            }
            fclose($out);
        }, 'permohonan-'.now()->format('Ymd-His').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function buildFilteredQuery(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');
        $kategori = (string) $request->query('kategori', '');
        $sla = (string) $request->query('sla', '');
        $trashed = $request->boolean('trashed');

        $query = $trashed ? Permohonan::onlyTrashed()->latest('deleted_at') : Permohonan::query()->latest();

        if ($q !== '') {
            $query->where(function ($w) use ($q): void {
                $w->where('reg', 'like', "%{$q}%")
                    ->orWhere('nama', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('rincian', 'like', "%{$q}%");
            });
        }
        if ($status !== '' && in_array($status, Permohonan::STATUSES, true)) {
            $query->where('status', $status);
        }
        if ($kategori !== '' && in_array($kategori, Permohonan::KATEGORI, true)) {
            $query->where('kategori', $kategori);
        }
        if ($sla === 'terlambat') {
            $query->whereNotIn('status', ['Selesai - Informasi Diberikan', 'Ditolak'])
                ->whereNotNull('sla_date')
                ->whereDate('sla_date', '<', now()->toDateString());
        }

        return $query;
    }
}
