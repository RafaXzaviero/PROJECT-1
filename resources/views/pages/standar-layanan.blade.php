@extends('layouts.app', ['active' => 'sop'])
@section('title', 'Standar Layanan & Maklumat PPID')
@section('content')
    <div class="panel-header" id="maklumat"><h3>Maklumat &amp; Standar Layanan PPID</h3></div>
    <p class="panel-desc">Standar operasional prosedur pelayanan permohonan informasi, pengajuan keberatan, fasilitasi sengketa informasi, dan pengaduan masyarakat.</p>

    @if (file_exists(public_path('images/ppid/maklumat-pelayanan.jpeg')))
        <div class="profil-card" style="margin-bottom:22px;text-align:center;">
            <h4 style="margin-bottom:10px;">Maklumat Pelayanan Informasi Publik</h4>
            <img src="{{ asset('images/ppid/maklumat-pelayanan.jpeg') }}" alt="Maklumat Pelayanan PPID Bappeda Jateng" style="max-width:520px;width:100%;height:auto;border-radius:8px;border:1px solid #E2E8F0;">
        </div>
    @endif

    <h4 class="sub-title">Alur Prosedur Layanan (Infografis Resmi)</h4>
    <div class="infografis-grid">
        @if (file_exists(public_path('images/ppid/alur-permohonan-informasi.jpg')))
            <div class="infografis-card">
                <a href="{{ asset('images/ppid/alur-permohonan-informasi.jpg') }}" target="_blank" rel="noopener">
                    <img src="{{ asset('images/ppid/alur-permohonan-informasi.jpg') }}" alt="Tata Cara Permohonan Informasi">
                </a>
                <h5>Tata Cara Permohonan Informasi</h5>
                <a href="{{ route('permohonan') }}#konten" class="doc-action">Ajukan Online →</a>
            </div>
        @endif
        @if (file_exists(public_path('images/ppid/alur-keberatan.jpg')))
            <div class="infografis-card">
                <a href="{{ asset('images/ppid/alur-keberatan.jpg') }}" target="_blank" rel="noopener">
                    <img src="{{ asset('images/ppid/alur-keberatan.jpg') }}" alt="Tata Cara Pengajuan Keberatan">
                </a>
                <h5>Tata Cara Pengajuan Keberatan</h5>
                <a href="{{ route('keberatan') }}#konten" class="doc-action">Ajukan Keberatan →</a>
            </div>
        @endif
        @if (file_exists(public_path('images/ppid/alur-sengketa.jpg')))
            <div class="infografis-card">
                <a href="{{ asset('images/ppid/alur-sengketa.jpg') }}" target="_blank" rel="noopener">
                    <img src="{{ asset('images/ppid/alur-sengketa.jpg') }}" alt="Tata Cara Pengajuan Sengketa">
                </a>
                <h5>Tata Cara Sengketa Informasi</h5>
                <a href="#sengketa" class="doc-action">Lihat Prosedur ↓</a>
            </div>
        @endif
        @if (file_exists(public_path('images/ppid/alur-pengaduan-masyarakat.jpeg')))
            <div class="infografis-card">
                <a href="{{ asset('images/ppid/alur-pengaduan-masyarakat.jpeg') }}" target="_blank" rel="noopener">
                    <img src="{{ asset('images/ppid/alur-pengaduan-masyarakat.jpeg') }}" alt="Alur Pengaduan Masyarakat">
                </a>
                <h5>Alur Pengaduan Masyarakat</h5>
                <a href="{{ route('pengaduan') }}#konten" class="doc-action">Kirim Pengaduan →</a>
            </div>
        @endif
    </div>

    <div class="profil-card" id="sengketa" style="margin:22px 0;">
        <h4>Tata Cara Penyelesaian Sengketa Melalui Komisi Informasi</h4>
        <p style="margin-top:6px;">
            Upaya penyelesaian Sengketa Informasi Publik diajukan kepada Komisi Informasi Pusat atau Komisi Informasi Provinsi Jawa Tengah apabila tanggapan Atasan PPID dalam proses keberatan tidak memuaskan Pemohon Informasi Publik.
        </p>
        <ul class="profil-list" style="margin-top:8px;">
            <li>Diajukan paling lambat <strong>14 hari kerja</strong> setelah diterimanya tanggapan tertulis dari Atasan PPID.</li>
            <li>Komisi Informasi mengupayakan penyelesaian melalui Mediasi dan/atau Ajudikasi nonlitigasi paling lambat <strong>14 hari kerja</strong> setelah permohonan sengketa diterima.</li>
            <li>Proses penyelesaian sengketa diselesaikan paling lambat dalam waktu <strong>100 hari kerja</strong>.</li>
            <li>Putusan Komisi Informasi yang berasal dari kesepakatan Mediasi bersifat final dan mengikat.</li>
        </ul>
    </div>

    <h4 class="sub-title">Dokumen SOP Pelayanan PPID</h4>
    @include('pages._doclist', ['dokumen' => $dokumenSop])

    @if ($dokumenSk->isNotEmpty())
        <h4 class="sub-title">SK &amp; Standar Pelayanan Publik</h4>
        @include('pages._doclist', ['dokumen' => $dokumenSk])
    @endif
@endsection
