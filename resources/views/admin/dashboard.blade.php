@extends('layouts.admin')
@section('title', 'Dashboard Permohonan')
@section('content')
    <div class="page-head">
        <h1>{{ $trashed ? 'Arsip Permohonan (Dihapus)' : 'Permohonan Informasi Publik' }}</h1>
        <div class="actions">
            @if ($trashed)
                <a class="btn light" href="{{ route('admin.dashboard') }}">← Kembali ke Aktif</a>
            @else
                @if ($stats['trashed'] > 0)
                    <a class="btn light" href="{{ route('admin.dashboard', ['trashed' => 1]) }}">Arsip ({{ $stats['trashed'] }})</a>
                @endif
                @if (auth()->user()->canManageContent())
                    <a class="btn" href="{{ route('admin.permohonan.create') }}">+ Tambah Permohonan</a>
                @endif
            @endif
        </div>
    </div>

    @if (! $trashed)
        <div class="cards">
            <div class="card"><div class="l">Total</div><div class="v">{{ $stats['total'] }}</div></div>
            <div class="card"><div class="l">Menunggu</div><div class="v">{{ $stats['menunggu'] }}</div></div>
            <div class="card"><div class="l">Diproses</div><div class="v">{{ $stats['proses'] }}</div></div>
            <div class="card"><div class="l">Selesai</div><div class="v">{{ $stats['selesai'] }}</div></div>
            <div class="card"><div class="l">Ditolak</div><div class="v">{{ $stats['ditolak'] }}</div></div>
            <div class="card"><div class="l">Terlambat SLA</div><div class="v {{ $stats['terlambat'] > 0 ? 'red' : '' }}">{{ $stats['terlambat'] }}</div></div>
        </div>
    @endif

    <div class="panel">
        <form method="GET" action="{{ route('admin.dashboard') }}" class="filters">
            @if ($trashed)
                <input type="hidden" name="trashed" value="1">
            @endif
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari no. registrasi, nama, email, atau rincian...">
            <select name="status">
                <option value="">Semua status</option>
                @foreach (\App\Models\Permohonan::STATUSES as $s)
                    <option value="{{ $s }}" @selected($status === $s)>{{ $s }}</option>
                @endforeach
            </select>
            <select name="kategori">
                <option value="">Semua kategori</option>
                @foreach (\App\Models\Permohonan::KATEGORI as $k)
                    <option value="{{ $k }}" @selected($kategori === $k)>{{ $k }}</option>
                @endforeach
            </select>
            <select name="sla">
                <option value="">Semua SLA</option>
                <option value="terlambat" @selected($sla === 'terlambat')>Melewati SLA</option>
            </select>
            <button class="btn" type="submit">Filter</button>
            <a class="btn light" href="{{ route('admin.dashboard', $trashed ? ['trashed' => 1] : []) }}">Reset</a>
            @if (! $trashed)
                <a class="btn light" href="{{ route('admin.export', request()->query()) }}">⬇ Ekspor CSV</a>
            @endif
        </form>

        <div class="tw">
            <table>
                <thead>
                    <tr>
                        <th>No. Registrasi</th>
                        <th>Tanggal</th>
                        <th>Pemohon</th>
                        <th>Informasi diminta</th>
                        <th>Petugas</th>
                        <th>Status</th>
                        <th>Batas waktu</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($items as $p)
                    <tr>
                        <td>
                            <strong>{{ $p->reg }}</strong>
                            @if ($p->tracking_token_hint)
                                <div class="muted" style="font-size:11.5px;">Token: {{ $p->tracking_token_hint }}</div>
                            @endif
                        </td>
                        <td class="muted">{{ $p->created_at->locale('id')->translatedFormat('d M Y, H:i') }}</td>
                        <td>{{ $p->nama }}<div class="muted">{{ $p->kategori }}</div></td>
                        <td>{{ \Illuminate\Support\Str::limit($p->rincian, 60) }}</td>
                        <td class="muted">{{ $p->assignedUser?->name ?? '-' }}</td>
                        <td><span class="badge {{ $p->badge }}">{{ $p->status }}</span></td>
                        <td>
                            {{ optional($p->sla_date)->locale('id')->translatedFormat('d M Y') }}
                            @if ($p->terlambat)<div class="late">Terlambat</div>@endif
                        </td>
                        <td>
                            <div class="actions">
                                @if (! $trashed)
                                    <a class="btn light sm" href="{{ route('admin.show', $p) }}">Detail →</a>
                                @else
                                    @if (auth()->user()->canManageContent())
                                        <form method="POST" action="{{ route('admin.permohonan.restore', $p->id) }}">
                                            @csrf
                                            <button type="submit" class="btn sm">Pulihkan</button>
                                        </form>
                                    @endif
                                    @if (auth()->user()->isSuperAdmin())
                                        <form method="POST" action="{{ route('admin.permohonan.force-delete', $p->id) }}" onsubmit="return confirm('Hapus permanen permohonan {{ $p->reg }}? Tindakan ini tidak bisa dibatalkan.')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn danger sm">Hapus Permanen</button>
                                        </form>
                                    @endif
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="muted" style="text-align:center;padding:30px">Belum ada permohonan yang cocok.</td></tr>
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
