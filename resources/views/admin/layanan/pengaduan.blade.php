@extends('layouts.admin')
@section('title', 'Kelola Pengaduan Masyarakat')
@section('content')
    <div class="page-head">
        <h1>Kelola Pengaduan Masyarakat &amp; Wewenang</h1>
    </div>

    <div class="panel">
        <form method="GET" action="{{ route('admin.pengaduan.index') }}" class="filters">
            <select name="jenis">
                <option value="">Semua jenis</option>
                @foreach (\App\Models\Pengaduan::JENIS_LABELS as $k => $lbl)
                    <option value="{{ $k }}" @selected($jenis === $k)>{{ $lbl }}</option>
                @endforeach
            </select>
            <button class="btn" type="submit">Filter</button>
        </form>

        <div class="tw">
            <table>
                <thead>
                    <tr>
                        <th>Kode &amp; Tanggal</th>
                        <th>Jenis</th>
                        <th>Pelapor</th>
                        <th>Uraian &amp; Bukti</th>
                        <th>Tindak Lanjut</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($items as $row)
                    <tr>
                        <td><strong>{{ $row->kode }}</strong><div class="muted">{{ $row->created_at?->format('d M Y') }}</div></td>
                        <td><span class="badge blue">{{ \App\Models\Pengaduan::JENIS_LABELS[$row->jenis] ?? $row->jenis }}</span></td>
                        <td>
                            <strong>{{ $row->nama_pelapor }}</strong>
                            @if ($row->is_anonim)<span class="badge gray">Anonim di Publik</span>@endif
                            <div class="muted">{{ $row->email ?? '-' }}</div>
                            @if ($row->terlapor)<div class="muted">Terlapor: {{ $row->terlapor }}</div>@endif
                        </td>
                        <td style="max-width:300px;">
                            <div>{{ $row->uraian }}</div>
                            @if ($row->bukti_path)
                                <a class="btn light sm" style="margin-top:6px;" href="{{ route('admin.pengaduan.bukti', $row) }}">⬇ {{ $row->bukti_name ?? 'Unduh Bukti' }}</a>
                            @endif
                        </td>
                        <td style="min-width:260px;">
                            <form method="POST" action="{{ route('admin.pengaduan.update', $row) }}" class="f">
                                @csrf @method('PUT')
                                <select name="status" required style="margin-bottom:6px;">
                                    @foreach (\App\Models\Pengaduan::STATUSES as $s)
                                        <option value="{{ $s }}" @selected($row->status === $s)>{{ $s }}</option>
                                    @endforeach
                                </select>
                                <textarea name="tindak_lanjut" rows="2" placeholder="Catatan tindak lanjut...">{{ $row->tindak_lanjut }}</textarea>
                                <button type="submit" class="btn sm" style="margin-top:8px;">Simpan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="muted" style="text-align:center;padding:24px;">Belum ada pengaduan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
