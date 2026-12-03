<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Keberatan;
use App\Models\KontakPesan;
use App\Models\Pengaduan;
use App\Services\AuditLogger;
use App\Services\TrackingNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class LayananAdminController extends Controller
{
    public function keberatanIndex(Request $request): View
    {
        $status = (string) $request->query('status', '');
        $query = Keberatan::query()->latest();
        if ($status !== '' && in_array($status, Keberatan::STATUSES, true)) {
            $query->where('status', $status);
        }

        return view('admin.layanan.keberatan', [
            'items' => $query->paginate(15)->withQueryString(),
            'status' => $status,
        ]);
    }

    public function keberatanUpdate(Request $request, Keberatan $keberatan, TrackingNotificationService $notifier): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(Keberatan::STATUSES)],
            'tanggapan' => ['nullable', 'string', 'max:3000'],
            'send_email' => ['nullable', 'boolean'],
        ]);

        $old = $keberatan->status;
        $keberatan->update([
            'status' => $data['status'],
            'tanggapan' => $data['tanggapan'] ?? $keberatan->tanggapan,
            'ditanggapi_at' => now(),
            'handled_by' => Auth::id(),
        ]);

        AuditLogger::log('updated', "Memperbarui keberatan {$keberatan->reg_keberatan}: {$old} → {$data['status']}", $keberatan);

        if ($request->boolean('send_email', true)) {
            $notifier->sendKeberatanStatusEmail($keberatan);
        }

        return redirect()->route('admin.keberatan.index')->with('success', "Status keberatan {$keberatan->reg_keberatan} diperbarui.");
    }

    public function pengaduanIndex(Request $request): View
    {
        $jenis = (string) $request->query('jenis', '');
        $query = Pengaduan::query()->latest();
        if ($jenis !== '' && array_key_exists($jenis, Pengaduan::JENIS_LABELS)) {
            $query->where('jenis', $jenis);
        }

        return view('admin.layanan.pengaduan', [
            'items' => $query->paginate(15)->withQueryString(),
            'jenis' => $jenis,
        ]);
    }

    public function pengaduanUpdate(Request $request, Pengaduan $pengaduan): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(Pengaduan::STATUSES)],
            'tindak_lanjut' => ['nullable', 'string', 'max:3000'],
        ]);

        $pengaduan->update([
            'status' => $data['status'],
            'tindak_lanjut' => $data['tindak_lanjut'] ?? $pengaduan->tindak_lanjut,
            'handled_by' => Auth::id(),
        ]);

        AuditLogger::log('updated', "Memperbarui pengaduan {$pengaduan->kode}: {$data['status']}", $pengaduan);

        return redirect()->route('admin.pengaduan.index')->with('success', "Pengaduan {$pengaduan->kode} diperbarui.");
    }

    public function pengaduanBukti(Pengaduan $pengaduan): BinaryFileResponse
    {
        if (empty($pengaduan->bukti_path) || ! Storage::disk('local')->exists($pengaduan->bukti_path)) {
            abort(404);
        }

        return response()->download(
            Storage::disk('local')->path($pengaduan->bukti_path),
            $pengaduan->bukti_name ?: basename($pengaduan->bukti_path)
        );
    }

    public function kontakIndex(): View
    {
        return view('admin.layanan.kontak', [
            'items' => KontakPesan::query()->latest()->paginate(20),
        ]);
    }

    public function kontakUpdate(Request $request, KontakPesan $pesan): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['baru', 'dibaca', 'dibalas'])],
            'catatan_admin' => ['nullable', 'string', 'max:2000'],
        ]);

        $pesan->update([
            'status' => $data['status'],
            'catatan_admin' => $data['catatan_admin'] ?? $pesan->catatan_admin,
            'handled_by' => Auth::id(),
        ]);

        AuditLogger::log('updated', "Memperbarui pesan kontak dari {$pesan->email} ({$data['status']})", $pesan);

        return redirect()->route('admin.kontak.index')->with('success', 'Status pesan kontak diperbarui.');
    }
}
