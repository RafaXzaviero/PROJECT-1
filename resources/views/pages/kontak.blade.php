@extends('layouts.app', ['active' => 'kontak'])
@section('title', 'Kontak & Sekretariat PPID')
@section('content')
@php($p = $profil ?? app(\App\Services\ProfilService::class)->all())
    <div class="panel-header"><h3>Kontak &amp; Sekretariat PPID Bappeda Jawa Tengah</h3></div>
    <p class="panel-desc">Apabila terdapat kritik, saran, atau pertanyaan seputar layanan informasi publik PPID Bappeda Provinsi Jawa Tengah, silakan hubungi kami.</p>

    @if (session('success'))
        <div class="flash ok">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="flash err">Mohon periksa kembali isian formulir pesan Anda.</div>
    @endif

    <div class="profil-grid" style="margin-top:0;margin-bottom:24px;">
        <div class="profil-card">
            <h4>Sekretariat PPID Bappeda Jateng</h4>
            <dl class="kontak" style="margin-top:10px;">
                <dt>Alamat</dt><dd>{{ $p['kontak']['alamat'] ?? 'Jl. Pemuda No. 127-133, Semarang 50132' }}</dd>
                <dt>Telepon / Fax</dt><dd>{{ $p['kontak']['telepon'] ?? '(024) 351 5591 / Fax. (024) 354 6802' }}</dd>
                <dt>Email</dt><dd>{{ $p['kontak']['email'] ?? 'ppid.bappeda@jatengprov.go.id' }}</dd>
                <dt>Jam Layanan</dt><dd>{{ $p['kontak']['jam'] ?? 'Senin - Jumat' }}</dd>
            </dl>
        </div>
        <div class="profil-card">
            <h4>Lokasi Kantor</h4>
            <p style="margin-bottom:10px;">Gedung Bappeda Provinsi Jawa Tengah, Jl. Pemuda No. 127 - 133, Sekayu, Kec. Semarang Tengah, Kota Semarang, Jawa Tengah 50132.</p>
            <a class="btn-submit" style="margin-top:4px;padding:8px 14px;font-size:13px;" href="https://maps.google.com/?q=Bappeda+Provinsi+Jawa+Tengah+Jl+Pemuda+127+Semarang" target="_blank" rel="noopener">Buka di Google Maps ↗</a>
        </div>
    </div>

    <div class="form-card">
        <h4 style="font-size:16px;font-weight:700;margin-bottom:14px;">Kirim Pesan ke Sekretariat PPID</h4>
        <form method="POST" action="{{ route('kontak.store') }}">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label>Nama Lengkap *</label>
                    <input type="text" name="nama" value="{{ old('nama') }}" required>
                </div>
                <div class="form-group">
                    <label>Email Aktif *</label>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                </div>
                <div class="form-group">
                    <label>Nomor Telepon / WA</label>
                    <input type="text" name="telepon" value="{{ old('telepon') }}">
                </div>
                <div class="form-group">
                    <label>Subjek *</label>
                    <input type="text" name="subjek" value="{{ old('subjek') }}" required>
                </div>
                <div class="form-group full">
                    <label>Pesan / Pertanyaan *</label>
                    <textarea name="pesan" rows="4" required>{{ old('pesan') }}</textarea>
                </div>
            </div>
            <button type="submit" class="btn-submit">Kirim Pesan</button>
        </form>
    </div>
@endsection
