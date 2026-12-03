@extends('layouts.app', ['active' => 'berita'])
@section('title', 'Berita & Kegiatan PPID')
@section('content')
    <div class="panel-header"><h3>Berita, Kegiatan &amp; Regulasi PPID</h3></div>
    <p class="panel-desc">Informasi terkini seputar kegiatan PPID Pelaksana, uji konsekuensi, sosialisasi keterbukaan informasi, dan materi publikasi.</p>

    <div class="year-tabs">
        <a href="{{ route('berita') }}#konten" class="{{ $kategori === '' ? 'active' : '' }}">Semua</a>
        @foreach (\App\Models\Artikel::KATEGORI_LABELS as $key => $label)
            <a href="{{ route('berita', ['kategori' => $key]) }}#konten" class="{{ $kategori === $key ? 'active' : '' }}">{{ $label }}</a>
        @endforeach
    </div>

    <form method="GET" action="{{ route('berita') }}#konten" class="track-search-box" style="margin-bottom:20px;">
        @if ($kategori !== '')
            <input type="hidden" name="kategori" value="{{ $kategori }}">
        @endif
        <input type="text" name="q" value="{{ $q }}" placeholder="Cari judul atau isi berita..." style="text-transform:none;">
        <button type="submit" class="btn-submit" style="margin-top:0;">Cari</button>
    </form>

    <div class="news-grid">
        @forelse ($artikels as $a)
            <article class="news-card">
                <div>
                    @if ($a->gambar_path)
                        <img src="{{ asset('storage/' . $a->gambar_path) }}" alt="{{ $a->judul }}" style="width:100%;height:150px;object-fit:cover;border-radius:8px;margin-bottom:10px;">
                    @endif
                    <div class="news-meta">
                        <span class="pill-badge">{{ \App\Models\Artikel::KATEGORI_LABELS[$a->kategori] ?? $a->kategori }}</span>
                        <span>{{ optional($a->published_at)->locale('id')->translatedFormat('d M Y') }}</span>
                    </div>
                    <h4 style="margin-top:8px;">{{ $a->judul }}</h4>
                    <p style="margin-top:6px;">{{ \Illuminate\Support\Str::limit($a->ringkasan ?: $a->konten, 120) }}</p>
                </div>
                <a href="{{ route('berita.detail', $a->slug) }}#konten" style="font-size:13px;font-weight:700;color:#1D63B8;">Baca selengkapnya →</a>
            </article>
        @empty
            <p class="panel-desc">Belum ada artikel yang cocok.</p>
        @endforelse
    </div>

    @if ($artikels->hasPages())
        <div style="display:flex;justify-content:space-between;margin-top:20px;font-size:14px;">
            <span>@if ($artikels->previousPageUrl())<a href="{{ $artikels->previousPageUrl() }}#konten">← Sebelumnya</a>@endif</span>
            <span>Halaman {{ $artikels->currentPage() }} dari {{ $artikels->lastPage() }}</span>
            <span>@if ($artikels->nextPageUrl())<a href="{{ $artikels->nextPageUrl() }}#konten">Berikutnya →</a>@endif</span>
        </div>
    @endif
@endsection
