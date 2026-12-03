@extends('layouts.admin')
@section('title', $user->exists ? 'Edit Pengguna' : 'Tambah Pengguna')
@section('content')
    <div class="page-head">
        <h1>{{ $user->exists ? 'Edit Pengguna Admin' : 'Tambah Pengguna Admin' }}</h1>
        <a class="btn light" href="{{ route('admin.users.index') }}">← Kembali</a>
    </div>

    <div class="panel">
        <form method="POST"
              action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}"
              class="f">
            @csrf
            @if ($user->exists)
                @method('PUT')
            @endif

            <div class="row2">
                <div>
                    <label for="name">Nama Lengkap *</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required>
                </div>
                <div>
                    <label for="email">Email *</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required>
                </div>
            </div>

            <div class="row2">
                <div>
                    <label for="role">Role / Hak Akses *</label>
                    <select id="role" name="role" required>
                        @foreach ($roles as $r)
                            <option value="{{ $r->value }}" @selected(old('role', $user->role?->value) === $r->value)>{{ $r->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="display:flex;align-items:end;padding-bottom:6px;">
                    <label class="chk">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->is_active ?? true))>
                        Akun Aktif (dapat login)
                    </label>
                </div>
            </div>

            <div class="row2">
                <div>
                    <label for="password">Kata Sandi {{ $user->exists ? '(kosongkan jika tidak diubah)' : '*' }}</label>
                    <input id="password" type="password" name="password" {{ $user->exists ? '' : 'required' }} autocomplete="new-password">
                    <div class="muted" style="font-size:12px;">Minimal 8 karakter dengan huruf besar, huruf kecil, angka, dan simbol.</div>
                </div>
                <div>
                    <label for="password_confirmation">Konfirmasi Kata Sandi {{ $user->exists ? '' : '*' }}</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" {{ $user->exists ? '' : 'required' }} autocomplete="new-password">
                </div>
            </div>

            <div style="margin-top:18px;">
                <button class="btn" type="submit">{{ $user->exists ? 'Simpan Perubahan' : 'Buat Akun' }}</button>
            </div>
        </form>
    </div>
@endsection
