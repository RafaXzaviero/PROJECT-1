<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\DipItem;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DipController extends Controller
{
    public function index(Request $request): View
    {
        $klasifikasi = (string) $request->query('klasifikasi', '');
        $q = trim((string) $request->query('q', ''));
        $trashed = $request->boolean('trashed');

        $query = $trashed
            ? DipItem::onlyTrashed()->latest('deleted_at')
            : DipItem::query()->orderBy('klasifikasi')->orderBy('urutan');

        if ($klasifikasi !== '' && array_key_exists($klasifikasi, DipItem::KLASIFIKASI_LABELS)) {
            $query->where('klasifikasi', $klasifikasi);
        }
        if ($q !== '') {
            $query->where(function ($w) use ($q): void {
                $w->where('judul', 'like', "%{$q}%")
                    ->orWhere('ringkasan', 'like', "%{$q}%")
                    ->orWhere('kelompok', 'like', "%{$q}%");
            });
        }

        return view('admin.dip.index', [
            'items' => $query->paginate(20)->withQueryString(),
            'klasifikasi' => $klasifikasi,
            'q' => $q,
            'trashed' => $trashed,
            'trashedCount' => DipItem::onlyTrashed()->count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.dip.form', [
            'item' => new DipItem(['is_active' => true, 'urutan' => 0, 'klasifikasi' => 'berkala']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $data['file_path'] = $file->store('dip', 'public');
            $data['file_name'] = $file->getClientOriginalName();
        }
        $data['is_active'] = $request->boolean('is_active', true);
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        $item = DipItem::create($data);
        AuditLogger::log('created', "Menambahkan item DIP ({$item->klasifikasi}): {$item->judul}", $item);

        return redirect()->route('admin.dip.index', ['klasifikasi' => $item->klasifikasi])
            ->with('success', 'Item Daftar Informasi Publik berhasil ditambahkan.');
    }

    public function edit(DipItem $dip): View
    {
        return view('admin.dip.form', ['item' => $dip]);
    }

    public function update(Request $request, DipItem $dip): RedirectResponse
    {
        $data = $this->validated($request);
        $old = $dip->only(['klasifikasi', 'judul', 'tahun_pembuatan', 'is_active']);

        if ($request->hasFile('file')) {
            if (! empty($dip->file_path)) {
                Storage::disk('public')->delete($dip->file_path);
            }
            $file = $request->file('file');
            $data['file_path'] = $file->store('dip', 'public');
            $data['file_name'] = $file->getClientOriginalName();
        }
        $data['is_active'] = $request->boolean('is_active', true);
        $data['updated_by'] = Auth::id();

        $dip->update($data);
        AuditLogger::log('updated', "Memperbarui item DIP: {$dip->judul}", $dip, $old, $dip->only(['klasifikasi', 'judul', 'tahun_pembuatan', 'is_active']));

        return redirect()->route('admin.dip.index', ['klasifikasi' => $dip->klasifikasi])
            ->with('success', 'Item DIP berhasil diperbarui.');
    }

    public function destroy(DipItem $dip): RedirectResponse
    {
        $judul = $dip->judul;
        $dip->delete();
        AuditLogger::log('deleted', "Mengarsipkan item DIP: {$judul}", $dip);

        return redirect()->route('admin.dip.index')->with('success', 'Item DIP dipindahkan ke arsip.');
    }

    public function restore(int $id): RedirectResponse
    {
        $item = DipItem::onlyTrashed()->findOrFail($id);
        $item->restore();
        AuditLogger::log('restored', "Memulihkan item DIP: {$item->judul}", $item);

        return redirect()->route('admin.dip.index')->with('success', 'Item DIP berhasil dipulihkan.');
    }

    public function forceDelete(int $id): RedirectResponse
    {
        if (! Auth::user()?->hasRole(UserRole::SuperAdmin)) {
            abort(403);
        }

        $item = DipItem::withTrashed()->findOrFail($id);
        if (! empty($item->file_path)) {
            Storage::disk('public')->delete($item->file_path);
        }
        AuditLogger::log('force_deleted', "Menghapus permanen item DIP: {$item->judul}", $item);
        $item->forceDelete();

        return redirect()->route('admin.dip.index', ['trashed' => 1])->with('success', 'Item DIP dihapus permanen.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'klasifikasi' => ['required', Rule::in(array_keys(DipItem::KLASIFIKASI_LABELS))],
            'kode' => ['nullable', 'string', 'max:24'],
            'kelompok' => ['nullable', 'string', 'max:255'],
            'judul' => ['required', 'string', 'max:255'],
            'ringkasan' => ['nullable', 'string', 'max:3000'],
            'tahun_pembuatan' => ['nullable', 'string', 'max:32'],
            'jangka_waktu' => ['nullable', 'string', 'max:64'],
            'format_tersedia' => ['nullable', 'string', 'max:100'],
            'pejabat_penguasa' => ['nullable', 'string', 'max:150'],
            'penanggung_jawab' => ['nullable', 'string', 'max:150'],
            'media_url' => ['nullable', 'url', 'max:500'],
            'urutan' => ['required', 'integer', 'min:0'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx', 'max:10240'],
        ]);
    }
}
