<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Artikel;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ArtikelController extends Controller
{
    public function index(Request $request): View
    {
        $kategori = (string) $request->query('kategori', '');
        $q = trim((string) $request->query('q', ''));
        $trashed = $request->boolean('trashed');

        $query = $trashed
            ? Artikel::onlyTrashed()->latest('deleted_at')
            : Artikel::query()->latest('published_at');

        if ($kategori !== '' && array_key_exists($kategori, Artikel::KATEGORI_LABELS)) {
            $query->where('kategori', $kategori);
        }
        if ($q !== '') {
            $query->where('judul', 'like', "%{$q}%");
        }

        return view('admin.artikel.index', [
            'items' => $query->paginate(20)->withQueryString(),
            'kategori' => $kategori,
            'q' => $q,
            'trashed' => $trashed,
            'trashedCount' => Artikel::onlyTrashed()->count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.artikel.form', [
            'artikel' => new Artikel([
                'kategori' => 'berita',
                'is_published' => true,
                'published_at' => now(),
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $baseSlug = Str::slug(($data['slug'] ?? null) ?: $data['judul']);
        $slug = $baseSlug;
        $i = 1;
        while (Artikel::withTrashed()->where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-".(++$i);
        }
        $data['slug'] = $slug;

        if ($request->hasFile('gambar')) {
            $data['gambar_path'] = $request->file('gambar')->store('artikel/gambar', 'public');
        }
        if ($request->hasFile('lampiran')) {
            $file = $request->file('lampiran');
            $data['lampiran_path'] = $file->store('artikel/lampiran', 'public');
            $data['lampiran_name'] = $file->getClientOriginalName();
        }

        $data['is_published'] = $request->boolean('is_published', true);
        $data['published_at'] = $data['published_at'] ?? now();
        $data['author_id'] = Auth::id();
        $data['updated_by'] = Auth::id();

        $artikel = Artikel::create($data);
        AuditLogger::log('created', "Membuat artikel: {$artikel->judul}", $artikel);

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil diterbitkan.');
    }

    public function edit(Artikel $artikel): View
    {
        return view('admin.artikel.form', ['artikel' => $artikel]);
    }

    public function update(Request $request, Artikel $artikel): RedirectResponse
    {
        $data = $this->validated($request, $artikel->id);

        if ($request->hasFile('gambar')) {
            if (! empty($artikel->gambar_path)) {
                Storage::disk('public')->delete($artikel->gambar_path);
            }
            $data['gambar_path'] = $request->file('gambar')->store('artikel/gambar', 'public');
        }
        if ($request->hasFile('lampiran')) {
            if (! empty($artikel->lampiran_path)) {
                Storage::disk('public')->delete($artikel->lampiran_path);
            }
            $file = $request->file('lampiran');
            $data['lampiran_path'] = $file->store('artikel/lampiran', 'public');
            $data['lampiran_name'] = $file->getClientOriginalName();
        }

        $data['is_published'] = $request->boolean('is_published', true);
        $data['updated_by'] = Auth::id();

        $artikel->update($data);
        AuditLogger::log('updated', "Memperbarui artikel: {$artikel->judul}", $artikel);

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Artikel $artikel): RedirectResponse
    {
        $judul = $artikel->judul;
        $artikel->delete();
        AuditLogger::log('deleted', "Mengarsipkan artikel: {$judul}", $artikel);

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel dipindahkan ke arsip.');
    }

    public function restore(int $id): RedirectResponse
    {
        $item = Artikel::onlyTrashed()->findOrFail($id);
        $item->restore();
        AuditLogger::log('restored', "Memulihkan artikel: {$item->judul}", $item);

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel dipulihkan.');
    }

    public function forceDelete(int $id): RedirectResponse
    {
        if (! Auth::user()?->hasRole(UserRole::SuperAdmin)) {
            abort(403);
        }

        $item = Artikel::withTrashed()->findOrFail($id);
        if (! empty($item->gambar_path)) {
            Storage::disk('public')->delete($item->gambar_path);
        }
        if (! empty($item->lampiran_path)) {
            Storage::disk('public')->delete($item->lampiran_path);
        }
        AuditLogger::log('force_deleted', "Menghapus permanen artikel: {$item->judul}", $item);
        $item->forceDelete();

        return redirect()->route('admin.artikel.index', ['trashed' => 1])->with('success', 'Artikel dihapus permanen.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'kategori' => ['required', Rule::in(array_keys(Artikel::KATEGORI_LABELS))],
            'judul' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('artikels', 'slug')->ignore($ignoreId)],
            'ringkasan' => ['nullable', 'string', 'max:500'],
            'konten' => ['required', 'string'],
            'published_at' => ['nullable', 'date'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'lampiran' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx', 'max:10240'],
        ]);
    }
}
