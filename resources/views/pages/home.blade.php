@extends('layouts.app', ['active' => 'home'])
@section('title', 'Beranda PPID')
@section('content')
    @include('pages._profil_ringkas')

    <div class="stat-grid" style="margin-bottom:24px;">
        <div class="stat-card accent">
            <div class="label">Item Informasi Publik (DIP)</div>
            <div class="value">{{ $totalDip }}</div>
            <div class="sub">Berkala, Serta-Merta, Setiap Saat</div>
        </div>
        <div class="stat-card">
            <div class="label">Total Permohonan</div>
            <div class="value">{{ $totalPermohonan }}</div>
            <div class="sub">Teregistrasi di Sistem PPID</div>
        </div>
        <div class="stat-card">
            <div class="label">Permohonan Selesai</div>
            <div class="value">{{ $totalSelesai }}</div>
            <div class="sub">Informasi Diberikan</div>
        </div>
    </div>

    <div class="panel-header"><h3>Layanan Utama PPID Bappeda Jawa Tengah</h3></div>
    <p class="panel-desc">Akses layanan keterbukaan informasi publik secara cepat, transparan, dan terintegrasi.</p>

    <div class="quick-grid">
        <a class="quick-card" href="{{ route('permohonan') }}#konten">
            <div class="q-ico">📝</div>
            <h4>Permohonan Informasi</h4>
            <p>Ajukan permohonan data perencanaan pembangunan dan dapatkan kode registrasi + token via SMTP.</p>
        </a>
        <a class="quick-card" href="{{ route('tracking') }}#konten">
            <div class="q-ico">🔍</div>
            <h4>Tracking Status (Token)</h4>
            <p>Pantau progres permohonan informasi Anda secara real-time dengan verifikasi token rahasia.</p>
        </a>
        <a class="quick-card" href="{{ route('dip') }}#konten">
            <div class="q-ico">📂</div>
            <h4>Daftar Informasi Publik</h4>
            <p>Jelajahi tabel DIP Berkala, Serta-Merta, Setiap Saat, dan Informasi yang Dikecualikan.</p>
        </a>
        <a class="quick-card" href="{{ route('keberatan') }}#konten">
            <div class="q-ico">⚖️</div>
            <h4>Pengajuan Keberatan</h4>
            <p>Ajukan keberatan tertulis kepada Atasan PPID apabila layanan informasi belum sesuai.</p>
        </a>
        <a class="quick-card" href="{{ route('pengaduan') }}#konten">
            <div class="q-ico">📢</div>
            <h4>Pengaduan Masyarakat</h4>
            <p>Sampaikan pengaduan layanan atau penyalahgunaan wewenang secara aman dan terpantau.</p>
        </a>
        <a class="quick-card" href="{{ route('skm') }}#konten">
            <div class="q-ico">⭐</div>
            <h4>Survey Kepuasan (SKM)</h4>
            <p>Berikan penilaian atas kualitas layanan PPID untuk peningkatan mutu berkelanjutan.</p>
        </a>
    </div>

    <div class="panel-header"><h3>Dokumen &amp; Regulasi Terbaru</h3></div>
    @include('pages._doclist', ['dokumen' => $dokumenUnggulan])
    <p style="margin:12px 0 28px;"><a href="{{ route('dokumen') }}#konten" style="font-weight:700;color:#1D63B8;">Lihat semua dokumen PPID →</a></p>

    <div class="panel-header"><h3>Berita &amp; Kegiatan PPID</h3></div>
    <div class="news-grid">
        @forelse ($beritaTerbaru as $b)
            <article class="news-card">
                <div>
                    <div class="news-meta">
                        <span class="pill-badge">{{ \App\Models\Artikel::KATEGORI_LABELS[$b->kategori] ?? $b->kategori }}</span>
                        <span>{{ optional($b->published_at)->locale('id')->translatedFormat('d M Y') }}</span>
                    </div>
                    <h4 style="margin-top:8px;">{{ $b->judul }}</h4>
                    <p style="margin-top:6px;">{{ \Illuminate\Support\Str::limit($b->ringkasan ?: $b->konten, 110) }}</p>
                </div>
                <a href="{{ route('berita.detail', $b->slug) }}#konten" style="font-size:13px;font-weight:700;color:#1D63B8;">Baca selengkapnya →</a>
            </article>
        @empty
            <p class="panel-desc">Belum ada berita yang dipublikasikan.</p>
        @endforelse
    </div>
    <p style="margin-top:14px;"><a href="{{ route('berita') }}#konten" style="font-weight:700;color:#1D63B8;">Lihat semua berita &amp; kegiatan →</a></p>
@endsection
