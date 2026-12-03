@extends('layouts.admin')
@section('title', 'Kelola Anggaran & Realisasi')
@section('content')
    <div class="page-head">
        <h1>{{ $trashed ? 'Arsip Program Anggaran' : 'Kelola Anggaran & Realisasi Program' }}</h1>
        <div class="actions">
            @if ($trashed)
                <a class="btn light" href="{{ route('admin.anggaran.index') }}">← Kembali ke Aktif</a>
            @else
                @if ($trashedCount > 0)
                    <a class="btn light" href="{{ route('admin.anggaran.index', ['trashed' => 1]) }}">Arsip ({{ $trashedCount }})</a>
                @endif
                <a class="btn" href="{{ route('admin.anggaran.create') }}">+ Tambah Program</a>
            @endif
        </div>
    </div>

    @if (! $trashed)
        <div class="cards">
            <div class="card"><div class="l">Total Pagu (Filter)</div><div class="v" style="font-size:20px;">Rp {{ number_format($totalPagu, 0, ',', '.') }}</div></div>
            <div class="card"><div class="l">Total Realisasi</div><div class="v" style="font-size:20px;">Rp {{ number_format($totalRealisasi, 0, ',', '.') }}</div></div>
            <div class="card"><div class="l">Sisa Anggaran</div><div class="v" style="font-size:20px;">Rp {{ number_format($totalPagu - $totalRealisasi, 0, ',', '.') }}</div></div>
            <div class="card"><div class="l">Serapan</div><div class="v" style="font-size:20px;">{{ number_format($persen, 1, ',', '.') }}%</div></div>
        </div>
    @endif

    <div class="panel">
        <form method="GET" action="{{ route('admin.anggaran.index') }}" class="filters">
            @if ($trashed)
                <input type="hidden" name="trashed" value="1">
            @endif
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama program...">
            <select name="tahun">
                <option value="">Semua tahun</option>
                @foreach ($tahunList as $th)
                    <option value="{{ $th }}" @selected($tahun === (int) $th)>TA {{ $th }}</option>
                @endforeach
            </select>
            <button class="btn" type="submit">Filter</button>
            <a class="btn light" href="{{ route('admin.anggaran.index', $trashed ? ['trashed' => 1] : []) }}">Reset</a>
        </form>

        <div class="tw">
            <table>
                <thead>
                    <tr>
                        <th>Tahun</th>
                        <th>Nama Program</th>
                        <th>Pagu (Rp)</th>
                        <th>Realisasi (Rp)</th>
                        <th>Serapan</th>
                        <th>Urutan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td><strong>TA {{ $item->tahun }}</strong></td>
                        <td>{{ $item->program }}</td>
                        <td>Rp {{ number_format($item->pagu, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($item->realisasi, 0, ',', '.') }}</td>
                        <td><span class="badge blue">{{ number_format($item->persen, 1, ',', '.') }}%</span></td>
                        <td>{{ $item->urutan }}</td>
                        <td>
                            <div class="actions">
                                @if (! $trashed)
                                    <a class="btn light sm" href="{{ route('admin.anggaran.edit', $item) }}">Edit</a>
                                    <form method="POST" action="{{ route('admin.anggaran.destroy', $item) }}" onsubmit="return confirm('Arsipkan program anggaran ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn danger sm">Arsipkan</button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('admin.anggaran.restore', $item->id) }}">
                                        @csrf
                                        <button type="submit" class="btn sm">Pulihkan</button>
                                    </form>
                                    @if (auth()->user()->isSuperAdmin())
                                        <form method="POST" action="{{ route('admin.anggaran.force-delete', $item->id) }}" onsubmit="return confirm('Hapus permanen program anggaran ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn danger sm">Hapus Permanen</button>
                                        </form>
                                    @endif
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="muted" style="text-align:center;padding:28px">Belum ada data program anggaran.</td></tr>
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
