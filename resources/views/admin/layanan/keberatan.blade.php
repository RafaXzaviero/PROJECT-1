@extends('layouts.admin')
@section('title', 'Kelola Pengajuan Keberatan')
@section('content')
    <div class="page-head">
        <h1>Kelola Pengajuan Keberatan Informasi</h1>
    </div>

    <div class="panel">
        <form method="GET" action="{{ route('admin.keberatan.index') }}" class="filters">
            <select name="status">
                <option value="">Semua status</option>
                @foreach (\App\Models\Keberatan::STATUSES as $s)
                    <option value="{{ $s }}" @selected($status === $s)>{{ $s }}</option>
                @endforeach
            </select>
            <button class="btn" type="submit">Filter</button>
            <a class="btn light" href="{{ route('admin.keberatan.index') }}">Reset</a>
        </form>

        <div class="tw">
            <table>
                <thead>
                    <tr>
                        <th>No. Keberatan</th>
                        <th>Pemohon</th>
                        <th>Alasan &amp; Kronologi</th>
                        <th>SLA (30 Hari)</th>
                        <th>Tanggapan &amp; Update Status</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($items as $k)
                    <tr>
                        <td>
                            <strong>{{ $k->reg_keberatan }}</strong>
                            @if ($k->reg_permohonan)<div class="muted">Ref: {{ $k->reg_permohonan }}</div>@endif
                            @if ($k->tracking_token_hint)<div class="muted" style="font-size:11px;">Token: {{ $k->tracking_token_hint }}</div>@endif
                        </td>
                        <td>
                            <strong>{{ $k->nama }}</strong>
                            <div class="muted">{{ $k->email }}</div>
                            @if ($k->telepon)<div class="muted">{{ $k->telepon }}</div>@endif
                        </td>
                        <td style="max-width:300px;">
                            <strong>{{ $k->alasan }}</strong>
                            <div class="muted">{{ $k->kronologi }}</div>
                        </td>
                        <td class="muted">{{ optional($k->sla_date)->locale('id')->translatedFormat('d M Y') }}</td>
                        <td style="min-width:280px;">
                            <form method="POST" action="{{ route('admin.keberatan.update', $k) }}" class="f">
                                @csrf @method('PUT')
                                <select name="status" required style="margin-bottom:6px;">
                                    @foreach (\App\Models\Keberatan::STATUSES as $s)
                                        <option value="{{ $s }}" @selected($k->status === $s)>{{ $s }}</option>
                                    @endforeach
                                </select>
                                <textarea name="tanggapan" rows="2" placeholder="Tanggapan Atasan PPID...">{{ $k->tanggapan }}</textarea>
                                <label class="chk" style="margin-top:6px;">
                                    <input type="checkbox" name="send_email" value="1" checked>
                                    Kirim notifikasi SMTP
                                </label>
                                <button type="submit" class="btn sm" style="margin-top:8px;">Simpan Tanggapan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="muted" style="text-align:center;padding:24px;">Belum ada pengajuan keberatan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
