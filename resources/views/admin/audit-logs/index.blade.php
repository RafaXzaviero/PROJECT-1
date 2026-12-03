@extends('layouts.admin')
@section('title', 'Audit Log Keamanan')
@section('content')
    <div class="page-head">
        <h1>Audit Log Aktivitas &amp; Keamanan</h1>
    </div>

    <div class="panel">
        <form method="GET" action="{{ route('admin.audit-logs.index') }}" class="filters">
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari deskripsi, email pengguna, atau IP...">
            <select name="event">
                <option value="">Semua event</option>
                @foreach ($events as $ev)
                    <option value="{{ $ev }}" @selected($event === $ev)>{{ $ev }}</option>
                @endforeach
            </select>
            <button class="btn" type="submit">Filter</button>
            <a class="btn light" href="{{ route('admin.audit-logs.index') }}">Reset</a>
        </form>

        <div class="tw">
            <table>
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Pengguna</th>
                        <th>Event</th>
                        <th>Deskripsi</th>
                        <th>IP Address</th>
                        <th>Perubahan</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($logs as $log)
                    <tr>
                        <td class="muted">{{ $log->created_at?->format('d M Y H:i:s') }}</td>
                        <td>{{ $log->user?->name ?? ($log->user_email ?: 'Sistem/Anonim') }}</td>
                        <td><span class="badge {{ str_contains($log->event, 'fail') || str_contains($log->event, 'lock') || str_contains($log->event, 'delete') ? 'red' : 'blue' }}">{{ $log->event }}</span></td>
                        <td>{{ $log->description }}</td>
                        <td class="muted">{{ $log->ip_address ?? '-' }}</td>
                        <td class="muted" style="max-width:280px;">
                            @if ($log->new_values || $log->old_values)
                                <details>
                                    <summary style="cursor:pointer;">Lihat JSON</summary>
                                    <div class="code-box" style="margin-top:4px;font-size:11px;">
                                        @if ($log->old_values)<div><strong>Lama:</strong> {{ json_encode($log->old_values, JSON_UNESCAPED_UNICODE) }}</div>@endif
                                        @if ($log->new_values)<div><strong>Baru:</strong> {{ json_encode($log->new_values, JSON_UNESCAPED_UNICODE) }}</div>@endif
                                    </div>
                                </details>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="muted" style="text-align:center;padding:28px;">Belum ada log aktivitas.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="pager">
            <span class="muted">Menampilkan {{ $logs->firstItem() ?? 0 }} - {{ $logs->lastItem() ?? 0 }} dari {{ $logs->total() }} entri</span>
            <nav>
                @if ($logs->previousPageUrl())<a class="btn light sm" href="{{ $logs->previousPageUrl() }}">← Sebelumnya</a>@endif
                @if ($logs->nextPageUrl())<a class="btn light sm" href="{{ $logs->nextPageUrl() }}">Berikutnya →</a>@endif
            </nav>
        </div>
    </div>
@endsection
