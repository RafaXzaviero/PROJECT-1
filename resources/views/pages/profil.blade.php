@extends('layouts.app', ['active' => 'profil'])
@section('title', 'Profil PPID')
@section('content')
@php($p = $profil ?? app(\App\Services\ProfilService::class)->all())
    <div class="panel-header" id="sekilas"><h3>Profil {{ $p['nama'] ?? '' }}</h3></div>
    <p class="panel-desc">{{ $p['tentang'] ?? '' }}</p>

    <h4 class="sub-title" id="dasar-hukum">Dasar Hukum PPID</h4>
    <ul class="profil-list">
        @foreach ($p['dasar_hukum'] ?? [] as $item)
            <li>{{ $item }}</li>
        @endforeach
    </ul>

    <div class="profil-grid" id="visi-misi">
        <div class="profil-card">
            <h4>Visi</h4>
            <p>{{ $p['visi'] ?? '' }}</p>
        </div>
        <div class="profil-card">
            <h4>Misi</h4>
            <ol class="profil-list num">
                @foreach ($p['misi'] ?? [] as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ol>
        </div>
    </div>

    <h4 class="sub-title" id="tugas-fungsi">Tugas &amp; Fungsi</h4>
    <ul class="profil-list">
        @foreach ($p['tugas'] ?? [] as $item)
            <li>{{ $item }}</li>
        @endforeach
    </ul>

    <h4 class="sub-title" id="struktur">Struktur Organisasi PPID</h4>
    <div class="org-grid">
        @foreach ($p['struktur'] ?? [] as $s)
            <div class="org-card">
                <div class="org-role">{{ $s['jabatan'] ?? '' }}</div>
                <div class="org-name">{{ $s['nama'] ?? '' }}</div>
            </div>
        @endforeach
    </div>

    @if (file_exists(public_path('images/ppid/struktur-ppid.jpeg')))
        <div style="margin-top:16px;background:#fff;border:1px solid #E2E8F0;border-radius:12px;padding:14px;">
            <div class="mini-label" style="margin-bottom:8px;">Bagan Struktur Organisasi PPID</div>
            <img src="{{ asset('images/ppid/struktur-ppid.jpeg') }}" alt="Struktur Organisasi PPID Bappeda Jateng" style="width:100%;max-width:720px;height:auto;border-radius:8px;display:block;">
        </div>
    @endif

    <h4 class="sub-title">Sarana &amp; Prasarana Layanan</h4>
    <div class="profil-card">
        <p>PPID Bappeda Provinsi Jawa Tengah menyediakan Ruang Desk Layanan Informasi Publik (4 x 6 m) di lantai dasar Gedung Bappeda Jl. Pemuda No. 127-133 Semarang, dilengkapi komputer akses informasi publik, formulir permohonan, serta layanan konsultasi langsung bebas biaya.</p>
    </div>

    <h4 class="sub-title">Kontak &amp; Alamat</h4>
    <div class="profil-card">
        <dl class="kontak">
            <dt>Alamat</dt><dd>{{ $p['kontak']['alamat'] ?? '' }}</dd>
            <dt>Email</dt><dd>{{ $p['kontak']['email'] ?? '' }}</dd>
            <dt>Telepon</dt><dd>{{ $p['kontak']['telepon'] ?? '' }}</dd>
            <dt>Jam layanan</dt><dd>{{ $p['kontak']['jam'] ?? '' }}</dd>
        </dl>
    </div>
@endsection
