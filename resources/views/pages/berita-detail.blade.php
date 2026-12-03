@extends('layouts.app', ['active' => 'berita'])
@section('title', $artikel->judul)
@section('content')
    <p style="margin-bottom:12px;"><a href="{{ route('berita') }}#konten" style="font-size:13px;font-weight:700;color:#1D63B8;">← Kembali ke daftar berita</a></p>

    <div class="panel-header"><h3>{{ $artikel->judul }}</h3></div>
    <p class="panel-desc" style="margin-bottom:16px;">
        <span class="pill-badge">{{ \App\Models\Artikel::KATEGORI_LABELS[$artikel->kategori] ?? $artikel->kategori }}</span>
        <span style="margin-left:8px;">Dipublikasikan {{ optional($artikel->published_at)->locale('id')->translatedFormat('d F Y') }} · {{ $artikel->views_count }}x dibaca</span>
    </p>

    @if ($artikel->gambar_path)
        <img src="{{ asset('storage/' . $artikel->gambar_path) }}" alt="{{ $artikel->judul }}" style="width:100%;max-height:380px;object-fit:cover;border-radius:12px;margin-bottom:18px;">
    @endif

    <div class="profil-card" style="line-height:1.8;font-size:14.5px;color:#1E293B;">
        {!! nl2br(e($artikel->konten)) !!}
    </div>

    @if ($artikel->lampiran_path)
        <div style="margin-top:16px;padding:14px;background:#EFF6FF;border:1px solid #BFDBFE;border-radius:10px;">
            <strong>Lampiran Artikel:</strong>
            <a href="{{ asset('storage/' . $artikel->lampiran_path) }}" target="_blank" rel="noopener" style="margin-left:8px;font-weight:700;color:#1D63B8;">
                ⬇ {{ $artikel->lampiran_name ?? 'Unduh Lampiran' }}
            </a>
        </div>
    @endif

    @if ($terkait->isNotEmpty())
        <h4 class="sub-title">Artikel Terkait Lainnya</h4>
        <div class="doc-list">
            @foreach ($terkait as $t)
                <div class="doc-item">
                    <div class="doc-info">
                        <span class="doc-badge">{{ optional($t->published_at)->format('d M Y') }}</span>
                        <span class="doc-title">{{ $t->judul }}</span>
                    </div>
                    <a class="doc-action" href="{{ route('berita.detail', $t->slug) }}#konten">Baca →</a>
                </div>
            @endforeach
        </div>
    @endif
@endsection
