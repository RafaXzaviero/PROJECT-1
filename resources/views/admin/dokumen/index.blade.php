@extends('layouts.admin')
@section('title', 'Kelola Dokumen Publik')
@section('content')
    <div class="page-head">
        <h1>{{ $trashed ? 'Arsip Dokumen (Dihapus)' : 'Kelola Dokumen & Informasi Publik' }}</h1>
        <div class="actions">
            @if ($trashed)
                <a class="btn light" href="{{ route('admin.dokumen.index') }}">← Kembali ke Aktif</a>
            @else
                @if ($trashedCount > 0)
                    <a class="btn light" href="{{ route('admin.dokumen.index', ['trashed' => 1]) }}">Arsip ({{ $trashedCount }})</a>
                @endif
                <a class="btn" href="{{ route('admin.dokumen.create') }}">+ Tambah Dokumen</a>
            @endif
        </div>
    </div>

    <div class="panel">
        <form method="GET" action="{{ route('admin.dokumen.index') }}" class="filters">
            @if ($trashed)
                <input type="hidden" name="trashed" value="1">
            @endif
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari judul atau badge dokumen...">
            <select name="kategori">
                <option value="">Semua kategori</option>
                @foreach (\App\Models\Dokumen::KATEGORI_LABELS as $key => $label)
                    <option value="{{ $key }}" @selected($kategori === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <button class="btn" type="submit">Filter</button>
            <a class="btn light" href="{{ route('admin.dokumen.index', $trashed ? ['trashed' => 1] : []) }}">Reset</a>
        </form>

        <div class="tw">
            <table>
                <thead>
                    <tr>
                        <th>Kategori</th>
                        <th>Badge</th>
                        <th>Judul Dokumen</th>
                        <th>Tahun</th>
                        <th>Berkas / URL</th>
                        <th>Status</th>
                        <th>Urutan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($items as $d)
                    <tr>
                        <td><span class="badge blue">{{ strtoupper($d->kategori) }}</span></td>
                        <td><span class="badge gray">{{ $d->badge }}</span></td>
                        <td>
                            <strong>{{ $d->judul }}</strong>
                            @if ($d->download_count > 0)
                                <div class="muted">{{ $d->download_count }}x diunduh</div>
                            @endif
                        </td>
                        <td>{{ $d->tahun ?? '-' }}</td>
                        <td class="muted">
                            @if ($d->file_path)
                                File: {{ $d->file_name ?? basename($d->file_path) }}
                            @elseif ($d->url)
                                URL: {{ \Illuminate\Support\Str::limit($d->url, 40) }}
                            @else
                                Belum ada berkas
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $d->is_active ? 'green' : 'amber' }}">
                                {{ $d->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td>{{ $d->urutan }}</td>
                        <td>
                            <div class="actions">
                                @if (! $trashed)
                                    <a class="btn light sm" href="{{ route('admin.dokumen.edit', $d) }}">Edit</a>
                                    <form method="POST" action="{{ route('admin.dokumen.destroy', $d) }}" onsubmit="return confirm('Arsipkan dokumen ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn danger sm">Arsipkan</button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('admin.dokumen.restore', $d->id) }}">
                                        @csrf
                                        <button type="submit" class="btn sm">Pulihkan</button>
                                    </form>
                                    @if (auth()->user()->isSuperAdmin())
                                        <form method="POST" action="{{ route('admin.dokumen.force-delete', $d->id) }}" onsubmit="return confirm('Hapus permanen dokumen ini beserta file fisiknya?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn danger sm">Hapus Permanen</button>
                                        </form>
                                    @endif
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="muted" style="text-align:center;padding:28px">Belum ada data dokumen.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="pager">
            <span class="muted">Menampilkan {{ $items->firstItem() ?? 0 }} - {{ $items->lastItem() ?? 0 }} dari {{ $items->total() }} data</span>
            <nav>
                @if ($items->previousPageUrl())<a class="btn light sm" href="{{ $items->previousPageUrl() }}">← Sebelumnya</a>@endif
                @if ($items->nextPageUrl())<a class="btn light sm" href="{{ $items->nextPageUrl() }}">Berikutnya →</a>@endif
            </nav>
        </div>
    </div>
@endsection
