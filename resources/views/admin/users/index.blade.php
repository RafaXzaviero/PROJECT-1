@extends('layouts.admin')
@section('title', 'Kelola Pengguna & Role')
@section('content')
    <div class="page-head">
        <h1>Manajemen Pengguna Admin &amp; Hak Akses</h1>
        <a class="btn" href="{{ route('admin.users.create') }}">+ Tambah Pengguna</a>
    </div>

    <div class="panel">
        <div class="tw">
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status Akun</th>
                        <th>Login Terakhir</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($users as $item)
                    <tr>
                        <td><strong>{{ $item->name }}</strong></td>
                        <td>{{ $item->email }}</td>
                        <td><span class="badge blue">{{ $item->role?->label() ?? '-' }}</span></td>
                        <td>
                            <span class="badge {{ $item->is_active ? 'green' : 'red' }}">{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                            @if ($item->isLocked())
                                <span class="badge amber">Terkunci s/d {{ $item->locked_until->format('H:i') }}</span>
                            @endif
                        </td>
                        <td class="muted">
                            {{ $item->last_login_at ? $item->last_login_at->locale('id')->translatedFormat('d M Y, H:i') : 'Belum pernah' }}
                            @if ($item->last_login_ip)<div>IP: {{ $item->last_login_ip }}</div>@endif
                        </td>
                        <td>
                            <div class="actions">
                                <a class="btn light sm" href="{{ route('admin.users.edit', $item) }}">Edit</a>
                                @if ($item->isLocked() || $item->failed_login_attempts > 0)
                                    <form method="POST" action="{{ route('admin.users.unlock', $item) }}">
                                        @csrf
                                        <button type="submit" class="btn warn sm">Buka Kunci</button>
                                    </form>
                                @endif
                                @if ($item->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.users.destroy', $item) }}" onsubmit="return confirm('Hapus akun {{ $item->email }}?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn danger sm">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="pager">
            <span class="muted">Total {{ $users->total() }} pengguna</span>
            <nav>
                @if ($users->previousPageUrl())<a class="btn light sm" href="{{ $users->previousPageUrl() }}">← Sebelumnya</a>@endif
                @if ($users->nextPageUrl())<a class="btn light sm" href="{{ $users->nextPageUrl() }}">Berikutnya →</a>@endif
            </nav>
        </div>
    </div>
@endsection
