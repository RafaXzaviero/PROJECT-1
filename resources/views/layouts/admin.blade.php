<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Admin PPID Bappeda Jateng</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
@php($u = auth()->user())
    <header class="topbar">
        <div class="brand">PPID BAPPEDA <small>Panel Admin ({{ $u->role?->label() ?? 'Admin' }})</small></div>
        <nav>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard', 'admin.show', 'admin.permohonan.*') ? 'active' : '' }}">Permohonan</a>
            @if ($u->canManageContent())
                <a href="{{ route('admin.dip.index') }}" class="{{ request()->routeIs('admin.dip.*') ? 'active' : '' }}">DIP</a>
                <a href="{{ route('admin.dokumen.index') }}" class="{{ request()->routeIs('admin.dokumen.*') ? 'active' : '' }}">Dokumen</a>
                <a href="{{ route('admin.artikel.index') }}" class="{{ request()->routeIs('admin.artikel.*') ? 'active' : '' }}">Berita</a>
                <a href="{{ route('admin.anggaran.index') }}" class="{{ request()->routeIs('admin.anggaran.*') ? 'active' : '' }}">Anggaran</a>
                <a href="{{ route('admin.keberatan.index') }}" class="{{ request()->routeIs('admin.keberatan.*') ? 'active' : '' }}">Keberatan</a>
                <a href="{{ route('admin.pengaduan.index') }}" class="{{ request()->routeIs('admin.pengaduan.*') ? 'active' : '' }}">Pengaduan</a>
                <a href="{{ route('admin.skm-poll.index') }}" class="{{ request()->routeIs('admin.skm-poll.*') ? 'active' : '' }}">SKM &amp; Poll</a>
                <a href="{{ route('admin.faq.index') }}" class="{{ request()->routeIs('admin.faq.*') ? 'active' : '' }}">FAQ</a>
                <a href="{{ route('admin.kontak.index') }}" class="{{ request()->routeIs('admin.kontak.*') ? 'active' : '' }}">Pesan</a>
                <a href="{{ route('admin.profil.edit') }}" class="{{ request()->routeIs('admin.profil.*') ? 'active' : '' }}">Profil</a>
            @endif
            @if ($u->isSuperAdmin())
                <a href="{{ route('admin.smtp.index') }}" class="{{ request()->routeIs('admin.smtp.*') ? 'active' : '' }}">SMTP</a>
                <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">Pengguna</a>
            @endif
            @if ($u->hasRole(\App\Enums\UserRole::SuperAdmin, \App\Enums\UserRole::Reviewer))
                <a href="{{ route('admin.audit-logs.index') }}" class="{{ request()->routeIs('admin.audit-logs.*') ? 'active' : '' }}">Audit Log</a>
            @endif
            <a href="{{ route('admin.profile.edit') }}" class="{{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">Akun</a>
            <a href="{{ route('home') }}" target="_blank" rel="noopener">Situs ↗</a>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit">Keluar</button>
            </form>
        </nav>
    </header>
    <div class="wrap">
        @if (session('success'))
            <div class="flash">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="flash err-box">
                <strong>Terjadi kesalahan:</strong>
                <ul style="margin:4px 0 0 18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </div>
</body>
</html>
