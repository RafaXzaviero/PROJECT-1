@extends('layouts.admin')
@section('title', 'Kelola Daftar Informasi Publik (DIP)')
@section('content')
    <div class="page-head">
        <h1>{{ $trashed ? 'Arsip Item DIP' : 'Daftar Informasi Publik (DIP) Terstruktur' }}</h1>
        <div class="actions">
            @if ($trashed)
                <a class="btn light" href="{{ route('admin.dip.index') }}">← Kembali ke Aktif</a>
            @else
                @if ($trashedCount > 0)
                    <a class="btn light" href="{{ route('admin.dip.index', ['trashed' => 1]) }}">Arsip ({{ $trashedCount }})</a>
                @endif
                <a class="btn" href="{{ route('admin.dip.create') }}">+ Tambah Item DIP</a>
            @endif
        </div>
    </div>

    <div class="panel">
        <form method="GET" action="{{ route('admin.dip.index') }}" class="filters">
            @if ($trashed)<input type="hidden" name="trashed" value="1">@endif
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari judul, kelompok, atau ringkasan...">
            <select name="klasifikasi">
                <option value="">Semua klasifikasi</option>
                @foreach (\App\Models\DipItem::KLASIFIKASI_LABELS as $k => $lbl)
                    <option value="{{ $k }}" @selected($klasifikasi === $k)>{{ $lbl }}</option>
                @endforeach
            </select>
            <button class="btn" type="submit">Filter</button>
            <a class="btn light" href="{{ route('admin.dip.index', $trashed ? ['trashed' => 1] : []) }}">Reset</a>
        </form>

        <div class="tw">
            <table>
                <thead>
                    <tr>
                        <th>Klasifikasi</th>
                        <th>Kode / Kelompok</th>
                        <th>Jenis Informasi</th>
                        <th>Tahun / Jangka</th>
                        <th>Pejabat Penguasa</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td><span class="badge blue">{{ \App\Models\DipItem::KLASIFIKASI_LABELS[$item->klasifikasi] ?? $item->klasifikasi }}</span></td>
                        <td class="muted"><strong>{{ $item->kode ?: '-' }}</strong><br>{{ $item->kelompok }}</td>
                        <td><strong>{{ $item->judul }}</strong><div class="muted">{{ \Illuminate\Support\Str::limit($item->ringkasan, 75) }}</div></td>
                        <td class="muted">{{ $item->tahun_pembuatan ?? '-' }}<br>{{ $item->jangka_waktu ?? '-' }}</td>
                        <td class="muted">{{ $item->pejabat_penguasa ?? '-' }}</td>
                        <td><span class="badge {{ $item->is_active ? 'green' : 'amber' }}">{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td>
                            <div class="actions">
                                @if (! $trashed)
                                    <a class="btn light sm" href="{{ route('admin.dip.edit', $item) }}">Edit</a>
                                    <form method="POST" action="{{ route('admin.dip.destroy', $item) }}" onsubmit="return confirm('Arsipkan item DIP ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn danger sm">Arsipkan</button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('admin.dip.restore', $item->id) }}">@csrf<button type="submit" class="btn sm">Pulihkan</button></form>
                                    @if (auth()->user()->isSuperAdmin())
                                        <form method="POST" action="{{ route('admin.dip.force-delete', $item->id) }}" onsubmit="return confirm('Hapus permanen?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn danger sm">Hapus Permanen</button>
                                        </form>
                                    @endif
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="muted" style="text-align:center;padding:24px;">Belum ada item DIP.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="pager">
            <span class="muted">Menampilkan {{ $items->firstItem() ?? 0 }} - {{ $items->lastItem() ?? 0 }} dari {{ $items->total() }} item</span>
            <nav>
                @if ($items->previousPageUrl())<a class="btn light sm" href="{{ $items->previousPageUrl() }}">← Sebelumnya</a>@endif
                @if ($items->nextPageUrl())<a class="btn light sm" href="{{ $items->nextPageUrl() }}">Berikutnya →</a>@endif
            </nav>
        </div>
    </div>
@endsection
