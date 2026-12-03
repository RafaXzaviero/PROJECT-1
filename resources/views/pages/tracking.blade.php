@extends('layouts.app', ['active' => 'tracking'])
@section('title', 'Tracking Status Permohonan')
@section('content')
    <div class="panel-header"><h3>Tracking Status Permohonan Informasi</h3></div>
    <p class="panel-desc">Masukkan <strong>Nomor Registrasi</strong> dan <strong>Token Tracking</strong> yang Anda terima melalui email SMTP untuk memantau tahapan penyelesaian secara aman.</p>

    @if (session('success'))
        <div class="flash ok">{{ session('success') }}</div>
    @endif

    <form method="GET" action="{{ route('tracking') }}" class="track-search-box" style="flex-wrap:wrap;gap:8px;">
        <input type="text" name="kode" value="{{ $kode }}" placeholder="Nomor Registrasi (Contoh: REG-2026-001)" required style="flex:1;min-width:200px;">
        <input type="text" name="token" value="{{ $token ?? '' }}" placeholder="Token Tracking (Contoh: TK-DEMO-2026-0001)" required style="flex:1;min-width:220px;">
        <button type="submit" class="btn-submit" style="margin-top:0;">Lacak Status</button>
    </form>
    <p style="font-size:12px; color:#64748B;">
        Kode simulasi siap uji:
        <a href="{{ route('tracking', ['kode' => 'REG-2026-001', 'token' => 'TK-DEMO-2026-0001']) }}#konten" style="color:#1D63B8; font-weight:700;">
            REG-2026-001 (Token: TK-DEMO-2026-0001)
        </a>
    </p>

    <details style="margin-top:12px;font-size:13px;color:#475569;">
        <summary style="cursor:pointer;font-weight:600;color:#1D63B8;">Lupa Token Tracking? Kirim ulang token baru ke email Anda</summary>
        <form method="POST" action="{{ route('tracking.resend') }}" style="margin-top:10px;display:flex;gap:8px;flex-wrap:wrap;background:#F8FAFC;padding:12px;border-radius:8px;border:1px solid #E2E8F0;">
            @csrf
            <input type="text" name="reg" value="{{ $kode }}" placeholder="Nomor Registrasi (REG-...)" required style="flex:1;min-width:170px;padding:8px 10px;border:1px solid #CBD5E1;border-radius:6px;">
            <input type="email" name="email" placeholder="Email terdaftar saat pengajuan" required style="flex:1;min-width:200px;padding:8px 10px;border:1px solid #CBD5E1;border-radius:6px;">
            <button type="submit" class="btn-submit" style="margin-top:0;padding:8px 14px;">Kirim Ulang Token (SMTP)</button>
        </form>
    </details>

    @if (! empty($trackingError))
        <div class="track-result-card" style="background:#FEF2F2; border-color:#FECACA; margin-top:16px;">
            <strong>Verifikasi Gagal</strong>
            <p style="font-size:13px; margin-top:4px;">{{ $trackingError }}</p>
        </div>
    @endif

    @if ($verified && $found)
        <div class="track-result-card" style="margin-top:16px;">
            <div style="display:flex; justify-content:space-between; flex-wrap:wrap; gap:8px; border-bottom:1px solid #BFDBFE; padding-bottom:12px;">
                <div>
                    <span style="font-size:11px; color:#1D63B8; font-weight:700;">NOMOR REGISTRASI</span>
                    <h4 style="font-size:18px; font-weight:800; color:#0F172A;">{{ $found->reg }}</h4>
                </div>
                <div style="text-align:right;">
                    <span style="background:#1D63B8; color:#fff; padding:4px 10px; border-radius:999px; font-size:12px; font-weight:700;">{{ $found->status }}</span>
                    <div style="font-size:11px; color:#475569; margin-top:4px;">
                        Batas Waktu: {{ optional($found->sla_date)->locale('id')->translatedFormat('d F Y') }} (10 Hari Kerja)
                    </div>
                </div>
            </div>
            <div style="margin-top:12px; font-size:13px;">
                <strong>Pemohon:</strong> {{ $found->nama }} ({{ $found->kategori }})<br>
                <strong>Informasi Diminta:</strong> {{ $found->rincian }}
            </div>

            @if ($found->response_file_path)
                <div style="margin-top:12px;padding:10px 12px;background:#ECFDF5;border:1px solid #A7F3D0;border-radius:8px;font-size:13px;">
                    <strong>Dokumen Jawaban Tersedia:</strong>
                    <a href="{{ route('tracking.attachment', ['permohonan' => $found, 'token' => $token]) }}" style="color:#065F46;font-weight:700;margin-left:6px;text-decoration:underline;">
                        ⬇ Unduh {{ $found->response_file_name ?? 'Lampiran Jawaban' }}
                    </a>
                </div>
            @endif

            <div class="timeline">
                @foreach ($found->publicLogs as $log)
                    <div class="timeline-item">
                        <div style="font-size:11px; color:#64748B;">{{ $log->logged_at->locale('id')->translatedFormat('d M Y, H:i') }} WIB</div>
                        <div style="font-size:13px; font-weight:700; color:#0F172A;">{{ $log->title }}</div>
                        @if ($log->description)
                            <div style="font-size:12.5px; color:#334155;">{{ $log->description }}</div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif
@endsection
