<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Dokumen;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DokumenController extends Controller
{
    public function index(Request $request): View
    {
        $kategori = (string) $request->query('kategori', '');
        $q = trim((string) $request->query('q', ''));
        $trashed = $request->boolean('trashed');

        $query = $trashed
            ? Dokumen::onlyTrashed()->latest('deleted_at')
            : Dokumen::query()->orderBy('kategori')->orderBy('urutan')->orderByDesc('tahun');

        if ($kategori !== '' && array_key_exists($kategori, Dokumen::KATEGORI_LABELS)) {
            $query->where('kategori', $kategori);
        }
        if ($q !== '') {
            $query->where(function ($w) use ($q): void {
                $w->where('judul', 'like', "%{$q}%")
                    ->orWhere('badge', 'like', "%{$q}%");
            });
        }

        return view('admin.dokumen.index', [
            'items' => $query->paginate(20)->withQueryString(),
            'kategori' => $kategori,
            'q' => $q,
            'trashed' => $trashed,
            'trashedCount' => Dokumen::onlyTrashed()->count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.dokumen.form', [
            'dokumen' => new Dokumen(['is_active' => true, 'tombol' => '⬇ Unduh Dokumen', 'urutan' => 0]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $data['file_path'] = $file->store('dokumen', 'public');
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_size'] = $file->getSize();
        }

        $data['is_active'] = $request->boolean('is_active', true);
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        $dokumen = Dokumen::create($data);
        AuditLogger::log('created', "Menambahkan dokumen: {$dokumen->judul}", $dokumen, null, $dokumen->only(['kategori', 'badge', 'judul', 'tahun', 'is_active']));

        return redirect()->route('admin.dokumen.index', ['kategori' => $dokumen->kategori])
            ->with('success', "Dokumen \"{$dokumen->judul}\" berhasil ditambahkan.");
    }

    public function edit(Dokumen $dokumen): View
    {
        return view('admin.dokumen.form', ['dokumen' => $dokumen]);
    }

    public function update(Request $request, Dokumen $dokumen): RedirectResponse
    {
        $data = $this->validated($request);
        $old = $dokumen->only(['kategori', 'badge', 'judul', 'tahun', 'url', 'is_active', 'urutan']);

        if ($request->boolean('remove_file') && ! empty($dokumen->file_path)) {
            Storage::disk('public')->delete($dokumen->file_path);
            $data['file_path'] = null;
            $data['file_name'] = null;
            $data['file_size'] = null;
        }

        if ($request->hasFile('file')) {
            if (! empty($dokumen->file_path)) {
                Storage::disk('public')->delete($dokumen->file_path);
            }
            $file = $request->file('file');
            $data['file_path'] = $file->store('dokumen', 'public');
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_size'] = $file->getSize();
        }

        $data['is_active'] = $request->boolean('is_active', true);
        $data['updated_by'] = Auth::id();

        $dokumen->update($data);
        AuditLogger::log('updated', "Memperbarui dokumen: {$dokumen->judul}", $dokumen, $old, $dokumen->only(['kategori', 'badge', 'judul', 'tahun', 'url', 'is_active', 'urutan']));

        return redirect()->route('admin.dokumen.index', ['kategori' => $dokumen->kategori])
            ->with('success', "Dokumen \"{$dokumen->judul}\" berhasil diperbarui.");
    }

    public function destroy(Dokumen $dokumen): RedirectResponse
    {
        $judul = $dokumen->judul;
        $dokumen->delete();

        AuditLogger::log('deleted', "Mengarsipkan dokumen: {$judul}", $dokumen);

        return redirect()->route('admin.dokumen.index')->with('success', "Dokumen \"{$judul}\" dipindahkan ke arsip.");
    }

    public function restore(int $id): RedirectResponse
    {
        $dokumen = Dokumen::onlyTrashed()->findOrFail($id);
        $dokumen->restore();

        AuditLogger::log('restored', "Memulihkan dokumen: {$dokumen->judul}", $dokumen);

        return redirect()->route('admin.dokumen.index')->with('success', "Dokumen \"{$dokumen->judul}\" berhasil dipulihkan.");
    }

    public function forceDelete(int $id): RedirectResponse
    {
        if (! Auth::user()?->hasRole(UserRole::SuperAdmin)) {
            abort(403);
        }

        $dokumen = Dokumen::withTrashed()->findOrFail($id);
        $judul = $dokumen->judul;

        if (! empty($dokumen->file_path)) {
            Storage::disk('public')->delete($dokumen->file_path);
        }

        AuditLogger::log('force_deleted', "Menghapus permanen dokumen: {$judul}", $dokumen);
        $dokumen->forceDelete();

        return redirect()->route('admin.dokumen.index', ['trashed' => 1])->with('success', "Dokumen \"{$judul}\" dihapus permanen.");
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'kategori' => ['required', Rule::in(array_keys(Dokumen::KATEGORI_LABELS))],
            'badge' => ['required', 'string', 'max:40'],
            'judul' => ['required', 'string', 'max:255'],
            'tahun' => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'tombol' => ['required', 'string', 'max:60'],
            'url' => ['nullable', 'string', 'max:500'],
            'urutan' => ['required', 'integer', 'min:0', 'max:65535'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx', 'max:10240'],
        ]);
    }
}
