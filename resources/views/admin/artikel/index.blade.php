@extends('layouts.admin')
@section('title', 'Kelola Berita & Artikel PPID')
@section('content')
    <div class="page-head">
        <h1>{{ $trashed ? 'Arsip Artikel' : 'Kelola Berita, Kegiatan & Regulasi' }}</h1>
        <div class="actions">
            @if ($trashed)
                <a class="btn light" href="{{ route('admin.artikel.index') }}">← Kembali</a>
            @else
                @if ($trashedCount > 0)
                    <a class="btn light" href="{{ route('admin.artikel.index', ['trashed' => 1]) }}">Arsip ({{ $trashedCount }})</a>
                @endif
                <a class="btn" href="{{ route('admin.artikel.create') }}">+ Tulis Artikel</a>
            @endif
        </div>
    </div>

    <div class="panel">
        <form method="GET" action="{{ route('admin.artikel.index') }}" class="filters">
            @if ($trashed)<input type="hidden" name="trashed" value="1">@endif
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari judul artikel...">
            <select name="kategori">
                <option value="">Semua kategori</option>
                @foreach (\App\Models\Artikel::KATEGORI_LABELS as $k => $lbl)
                    <option value="{{ $k }}" @selected($kategori === $k)>{{ $lbl }}</option>
                @endforeach
            </select>
            <button class="btn" type="submit">Filter</button>
        </form>

        <div class="tw">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Kategori</th>
                        <th>Judul</th>
                        <th>Status</th>
                        <th>Dibaca</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($items as $a)
                    <tr>
                        <td class="muted">{{ optional($a->published_at)->format('d M Y') }}</td>
                        <td><span class="badge blue">{{ \App\Models\Artikel::KATEGORI_LABELS[$a->kategori] ?? $a->kategori }}</span></td>
                        <td><strong>{{ $a->judul }}</strong><div class="muted">{{ $a->slug }}</div></td>
                        <td><span class="badge {{ $a->is_published ? 'green' : 'amber' }}">{{ $a->is_published ? 'Terbit' : 'Draft' }}</span></td>
                        <td class="muted">{{ $a->views_count }}x</td>
                        <td>
                            <div class="actions">
                                @if (! $trashed)
                                    <a class="btn light sm" href="{{ route('admin.artikel.edit', $a) }}">Edit</a>
                                    <form method="POST" action="{{ route('admin.artikel.destroy', $a) }}" onsubmit="return confirm('Arsipkan artikel ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn danger sm">Arsipkan</button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('admin.artikel.restore', $a->id) }}">@csrf<button type="submit" class="btn sm">Pulihkan</button></form>
                                    @if (auth()->user()->isSuperAdmin())
                                        <form method="POST" action="{{ route('admin.artikel.force-delete', $a->id) }}" onsubmit="return confirm('Hapus permanen?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn danger sm">Hapus Permanen</button>
                                        </form>
                                    @endif
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="muted" style="text-align:center;padding:24px;">Belum ada artikel.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="pager">
            <span class="muted">Total {{ $items->total() }} artikel</span>
            <nav>
                @if ($items->previousPageUrl())<a class="btn light sm" href="{{ $items->previousPageUrl() }}">← Sebelumnya</a>@endif
                @if ($items->nextPageUrl())<a class="btn light sm" href="{{ $items->nextPageUrl() }}">Berikutnya →</a>@endif
            </nav>
        </div>
    </div>
@endsection
