@extends('layouts.app', ['active' => 'dip'])
@section('title', 'Daftar Informasi Publik (DIP)')
@section('content')
    <div class="panel-header"><h3>Daftar Informasi Publik (DIP)</h3></div>
    <p class="panel-desc">Klasifikasi informasi publik yang disediakan dan dimutakhirkan oleh Bappeda Provinsi Jawa Tengah sesuai UU Nomor 14 Tahun 2008 dan PERKI Nomor 1 Tahun 2021.</p>

    <div class="year-tabs">
        <a href="{{ route('dip', ['per_page' => $perPage]) }}#konten" class="{{ $klasifikasi === '' ? 'active' : '' }}">Semua Klasifikasi</a>
        @foreach (\App\Models\DipItem::KLASIFIKASI_LABELS as $key => $label)
            <a href="{{ route('dip', ['klasifikasi' => $key, 'per_page' => $perPage]) }}#konten" class="{{ $klasifikasi === $key ? 'active' : '' }}">{{ $label }}</a>
        @endforeach
    </div>

    <form method="GET" action="{{ route('dip') }}#konten" class="track-search-box" style="margin-bottom:14px;">
        @if ($klasifikasi !== '')
            <input type="hidden" name="klasifikasi" value="{{ $klasifikasi }}">
        @endif
        <input type="hidden" name="per_page" value="{{ $perPage }}">
        <input type="text" name="q" value="{{ $q }}" placeholder="Cari jenis informasi, ringkasan, atau unit penguasa..." style="text-transform:none;">
        <button type="submit" class="btn-submit" style="margin-top:0;">Cari DIP</button>
    </form>

    <div class="dip-controls">
        <span>
            Menampilkan <strong>{{ $dipItems->firstItem() ?? 0 }}–{{ $dipItems->lastItem() ?? 0 }}</strong> dari <strong>{{ $totalDip }}</strong> item informasi
        </span>
        <div class="dip-perpage">
            <span>Tampilkan:</span>
            @foreach (['5' => '5', '10' => '10', '25' => '25', 'all' => 'Semua'] as $val => $lbl)
                <a href="{{ route('dip', array_filter(['klasifikasi' => $klasifikasi ?: null, 'q' => $q ?: null, 'per_page' => $val])) }}#konten"
                   class="{{ $perPage === (string) $val ? 'active' : '' }}">{{ $lbl }}</a>
            @endforeach
        </div>
    </div>

    <div class="table-wrap">
        <table class="ppid-table mobile-cards">
            <thead>
                <tr>
                    <th style="width:46px;">No</th>
                    <th style="width:24%;">Informasi &amp; Klasifikasi</th>
                    <th>Ringkasan Isi Informasi</th>
                    <th style="width:22%;">Detail &amp; Penanggung Jawab</th>
                    <th style="width:88px;">Akses</th>
                </tr>
            </thead>
            <tbody>
            @php($lastGroup = null)
            @forelse ($dipItems as $item)
                @php($cleanJudul = trim(preg_replace('/\s+/', ' ', (string) $item->judul) ?? ''))
                @php($cleanRingkasan = trim(preg_replace('/\s+/', ' ', (string) $item->ringkasan) ?? ''))
                @if ($item->kelompok && $item->kelompok !== $lastGroup)
                    @php($lastGroup = $item->kelompok)
                    <tr class="group-row">
                        <td colspan="5">{{ $item->kelompok }}</td>
                    </tr>
                @endif
                <tr>
                    <td data-label="No">{{ $item->kode ?: $loop->iteration }}</td>
                    <td data-label="Informasi">
                        <span class="pill-badge" style="margin-bottom:5px;">{{ \App\Models\DipItem::KLASIFIKASI_LABELS[$item->klasifikasi] ?? $item->klasifikasi }}</span>
                        <div style="font-weight:700;color:#0F172A;">{{ $cleanJudul }}</div>
                    </td>
                    <td data-label="Ringkasan">
                        @if (mb_strlen($cleanRingkasan) > 140)
                            <span>{{ \Illuminate\Support\Str::limit($cleanRingkasan, 140) }}</span>
                            <details class="dip-detail-toggle">
                                <summary>Baca selengkapnya ▾</summary>
                                <div style="margin-top:6px;color:#334155;font-size:12.5px;">{!! nl2br(e($item->ringkasan)) !!}</div>
                            </details>
                        @else
                            {{ $cleanRingkasan ?: '-' }}
                        @endif
                    </td>
                    <td data-label="Detail & PJ" style="font-size:12px;color:#475569;">
                        @if ($item->tahun_pembuatan || $item->jangka_waktu)
                            <div><strong>Tahun:</strong> {{ $item->tahun_pembuatan ?? '-' }} · <strong>Simpan:</strong> {{ $item->jangka_waktu ?? '-' }}</div>
                        @endif
                        @if ($item->format_tersedia)
                            <div><strong>Format:</strong> {{ trim(preg_replace('/\s+/', ' ', $item->format_tersedia) ?? '') }}</div>
                        @endif
                        @if ($item->pejabat_penguasa)
                            <div><strong>Penguasa:</strong> {{ trim(preg_replace('/\s+/', ' ', $item->pejabat_penguasa) ?? '') }}</div>
                        @endif
                        @if ($item->penanggung_jawab)
                            <div><strong>PJ:</strong> {{ trim(preg_replace('/\s+/', ' ', $item->penanggung_jawab) ?? '') }}</div>
                        @endif
                    </td>
                    <td data-label="Akses" style="white-space:nowrap;">
                        @if ($item->file_path)
                            <a class="doc-action" href="{{ asset('storage/' . $item->file_path) }}" target="_blank" rel="noopener">⬇ Unduh</a>
                        @elseif ($item->media_url)
                            <a class="doc-action" href="{{ $item->media_url }}" target="_blank" rel="noopener">Akses ↗</a>
                        @else
                            <a class="doc-action" href="{{ route('permohonan') }}#konten">Ajukan →</a>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align:center;padding:24px;color:#64748B;">Belum ada data DIP yang cocok.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="dip-more-bar">
        <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
            @if ($perPage !== 'all' && $totalDip > $dipItems->count())
                @php($nextStep = $perPage === '5' ? '10' : ($perPage === '10' ? '25' : 'all'))
                <a class="btn-more" href="{{ route('dip', array_filter(['klasifikasi' => $klasifikasi ?: null, 'q' => $q ?: null, 'per_page' => $nextStep])) }}#konten">
                    More ({{ $nextStep === 'all' ? 'Tampilkan Semua ' . $totalDip : 'Tampilkan ' . $nextStep }}) ↓
                </a>
                @if ($nextStep !== 'all')
                    <a class="doc-action" href="{{ route('dip', array_filter(['klasifikasi' => $klasifikasi ?: null, 'q' => $q ?: null, 'per_page' => 'all'])) }}#konten">
                        Lihat Semua ({{ $totalDip }})
                    </a>
                @endif
            @elseif ($perPage === 'all' && $totalDip > 5)
                <a class="btn-more" href="{{ route('dip', array_filter(['klasifikasi' => $klasifikasi ?: null, 'q' => $q ?: null, 'per_page' => '5'])) }}#konten">
                    Ringkas ke 5 Teratas ↑
                </a>
            @endif
        </div>

        @if ($dipItems->hasPages())
            <div style="display:flex;gap:10px;align-items:center;font-size:13px;">
                @if ($dipItems->previousPageUrl())
                    <a class="doc-action" href="{{ $dipItems->previousPageUrl() }}#konten">← Sebelumnya</a>
                @endif
                <span style="color:#64748B;">Hal {{ $dipItems->currentPage() }} / {{ $dipItems->lastPage() }}</span>
                @if ($dipItems->nextPageUrl())
                    <a class="doc-action" href="{{ $dipItems->nextPageUrl() }}#konten">Berikutnya →</a>
                @endif
            </div>
        @endif
    </div>

    <h4 class="sub-title">Dokumen PDF Daftar Informasi Publik</h4>
    @include('pages._doclist')
@endsection
