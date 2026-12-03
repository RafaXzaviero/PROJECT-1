<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\AnggaranProgram;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AnggaranController extends Controller
{
    public function index(Request $request): View
    {
        $tahunList = AnggaranProgram::query()->select('tahun')->distinct()->orderByDesc('tahun')->pluck('tahun');
        $tahun = $request->filled('tahun') ? (int) $request->query('tahun') : null;
        $q = trim((string) $request->query('q', ''));
        $trashed = $request->boolean('trashed');

        $query = $trashed
            ? AnggaranProgram::onlyTrashed()->latest('deleted_at')
            : AnggaranProgram::query()->orderByDesc('tahun')->orderBy('urutan');

        if ($tahun !== null) {
            $query->where('tahun', $tahun);
        }
        if ($q !== '') {
            $query->where('program', 'like', "%{$q}%");
        }

        $items = $query->paginate(20)->withQueryString();
        $summaryRows = (clone $query)->get();
        $totalPagu = $summaryRows->sum('pagu');
        $totalRealisasi = $summaryRows->sum('realisasi');

        return view('admin.anggaran.index', [
            'items' => $items,
            'tahunList' => $tahunList,
            'tahun' => $tahun,
            'q' => $q,
            'trashed' => $trashed,
            'trashedCount' => AnggaranProgram::onlyTrashed()->count(),
            'totalPagu' => $totalPagu,
            'totalRealisasi' => $totalRealisasi,
            'persen' => $totalPagu > 0 ? round($totalRealisasi / $totalPagu * 100, 1) : 0,
        ]);
    }

    public function create(): View
    {
        return view('admin.anggaran.form', [
            'item' => new AnggaranProgram(['tahun' => now()->year, 'pagu' => 0, 'realisasi' => 0, 'urutan' => 0]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        $item = AnggaranProgram::create($data);
        AuditLogger::log('created', "Menambahkan program anggaran TA {$item->tahun}: {$item->program}", $item, null, $data);

        return redirect()->route('admin.anggaran.index', ['tahun' => $item->tahun])
            ->with('success', "Program anggaran TA {$item->tahun} berhasil ditambahkan.");
    }

    public function edit(AnggaranProgram $anggaran): View
    {
        return view('admin.anggaran.form', ['item' => $anggaran]);
    }

    public function update(Request $request, AnggaranProgram $anggaran): RedirectResponse
    {
        $data = $this->validated($request, $anggaran->id);
        $old = $anggaran->only(['tahun', 'program', 'pagu', 'realisasi', 'urutan']);
        $data['updated_by'] = Auth::id();

        $anggaran->update($data);
        AuditLogger::log('updated', "Memperbarui program anggaran TA {$anggaran->tahun}: {$anggaran->program}", $anggaran, $old, $data);

        return redirect()->route('admin.anggaran.index', ['tahun' => $anggaran->tahun])
            ->with('success', 'Data program anggaran berhasil diperbarui.');
    }

    public function destroy(AnggaranProgram $anggaran): RedirectResponse
    {
        $label = "TA {$anggaran->tahun} - {$anggaran->program}";
        $anggaran->delete();

        AuditLogger::log('deleted', "Mengarsipkan program anggaran: {$label}", $anggaran);

        return redirect()->route('admin.anggaran.index')->with('success', "Program anggaran \"{$label}\" dipindahkan ke arsip.");
    }

    public function restore(int $id): RedirectResponse
    {
        $item = AnggaranProgram::onlyTrashed()->findOrFail($id);
        $item->restore();

        AuditLogger::log('restored', "Memulihkan program anggaran TA {$item->tahun}: {$item->program}", $item);

        return redirect()->route('admin.anggaran.index')->with('success', 'Program anggaran berhasil dipulihkan.');
    }

    public function forceDelete(int $id): RedirectResponse
    {
        if (! Auth::user()?->hasRole(UserRole::SuperAdmin)) {
            abort(403);
        }

        $item = AnggaranProgram::withTrashed()->findOrFail($id);
        $label = "TA {$item->tahun} - {$item->program}";

        AuditLogger::log('force_deleted', "Menghapus permanen program anggaran: {$label}", $item);
        $item->forceDelete();

        return redirect()->route('admin.anggaran.index', ['trashed' => 1])->with('success', 'Program anggaran dihapus permanen.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?int $ignoreId = null): array
    {
        $tahun = (int) $request->input('tahun');

        return $request->validate([
            'tahun' => ['required', 'integer', 'min:2015', 'max:2100'],
            'program' => [
                'required',
                'string',
                'max:255',
                Rule::unique('anggaran_programs', 'program')
                    ->where(fn ($q) => $q->where('tahun', $tahun)->whereNull('deleted_at'))
                    ->ignore($ignoreId),
            ],
            'pagu' => ['required', 'integer', 'min:0'],
            'realisasi' => ['required', 'integer', 'min:0', 'lte:pagu'],
            'urutan' => ['required', 'integer', 'min:0', 'max:65535'],
        ], [
            'realisasi.lte' => 'Realisasi tidak boleh melebihi pagu anggaran.',
            'program.unique' => 'Nama program pada tahun anggaran tersebut sudah ada.',
        ]);
    }
}
