@extends('layouts.admin')
@section('title', 'Akun Saya & Keamanan')
@section('content')
    <div class="page-head">
        <h1>Profil Akun &amp; Keamanan Sandi</h1>
    </div>

    <div class="grid-eq">
        <div class="panel">
            <h2>Informasi Akun</h2>
            <form method="POST" action="{{ route('admin.profile.update') }}" class="f">
                @csrf @method('PUT')
                <label for="name">Nama Lengkap *</label>
                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required>

                <label for="email">Email *</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required>

                <p class="muted" style="margin-top:12px;">
                    Role: <strong>{{ $user->role?->label() }}</strong><br>
                    Login terakhir: {{ $user->last_login_at ? $user->last_login_at->locale('id')->translatedFormat('d M Y, H:i') . ' WIB' : '-' }}
                    ({{ $user->last_login_ip ?? '-' }})
                </p>

                <button class="btn" type="submit" style="margin-top:16px;">Simpan Profil</button>
            </form>
        </div>

        <div class="panel">
            <h2>Ubah Kata Sandi</h2>
            <form method="POST" action="{{ route('admin.profile.password') }}" class="f">
                @csrf @method('PUT')
                <label for="current_password">Kata Sandi Saat Ini *</label>
                <input id="current_password" type="password" name="current_password" required autocomplete="current-password">

                <label for="password">Kata Sandi Baru *</label>
                <input id="password" type="password" name="password" required autocomplete="new-password">
                <div class="muted" style="font-size:12px;">Minimal 8 karakter dengan huruf besar, huruf kecil, angka, dan simbol.</div>

                <label for="password_confirmation">Konfirmasi Kata Sandi Baru *</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">

                <button class="btn warn" type="submit" style="margin-top:16px;">Perbarui Kata Sandi</button>
            </form>
        </div>
    </div>
@endsection
