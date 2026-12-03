@extends('layouts.app', ['active' => 'keberatan'])
@section('title', 'Pengajuan Keberatan Informasi')
@section('content')
    <div class="panel-header"><h3>Pengajuan &amp; Tracking Keberatan Informasi Publik</h3></div>
    <p class="panel-desc">Pemohon berhak mengajukan keberatan tertulis kepada Atasan PPID paling lambat 30 hari kerja sejak ditemukannya alasan keberatan sesuai UU Nomor 14 Tahun 2008 Pasal 35.</p>

    @if (session('success'))
        <div class="flash ok">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="flash err">Mohon periksa kembali isian formulir keberatan Anda.</div>
    @endif

    <div class="profil-card" style="margin-bottom:22px;">
        <h4 style="margin-bottom:10px;">Lacak Status Keberatan</h4>
        <form method="GET" action="{{ route('keberatan') }}#konten" class="track-search-box" style="flex-wrap:wrap;gap:8px;margin-bottom:0;">
            <input type="text" name="kode" value="{{ $kode }}" placeholder="No. Keberatan (KEB-2026-...)" required style="flex:1;min-width:190px;">
            <input type="text" name="token" value="{{ $token }}" placeholder="Token Tracking Keberatan" required style="flex:1;min-width:210px;">
            <button type="submit" class="btn-submit" style="margin-top:0;">Lacak Keberatan</button>
        </form>

        @if (! empty($trackingError))
            <div class="track-result-card" style="background:#FEF2F2;border-color:#FECACA;margin-top:12px;">
                <strong>{{ $trackingError }}</strong>
            </div>
        @endif

        @if ($verified && $found)
            <div class="track-result-card" style="margin-top:12px;">
                <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px;">
                    <div>
                        <strong>{{ $found->reg_keberatan }}</strong>
                        @if ($found->reg_permohonan)
                            <div style="font-size:12px;color:#475569;">Terkait Permohonan: {{ $found->reg_permohonan }}</div>
                        @endif
                    </div>
                    <span class="pill-badge">{{ $found->status }}</span>
                </div>
                <div style="margin-top:10px;font-size:13px;">
                    <strong>Pemohon:</strong> {{ $found->nama }}<br>
                    <strong>Alasan:</strong> {{ $found->alasan }}<br>
                    <strong>Batas Tanggapan (30 Hari Kerja):</strong> {{ optional($found->sla_date)->locale('id')->translatedFormat('d F Y') }}
                    @if ($found->tanggapan)
                        <div style="margin-top:10px;padding:10px;background:#fff;border-radius:8px;border:1px solid #BFDBFE;">
                            <strong>Tanggapan Atasan PPID:</strong><br>{!! nl2br(e($found->tanggapan)) !!}
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </div>

    <div class="form-card">
        <h4 style="font-size:16px;font-weight:700;margin-bottom:14px;">Formulir Pengajuan Keberatan Online</h4>
        <form method="POST" action="{{ route('keberatan.store') }}">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label>Nomor Registrasi Permohonan Terkait (opsional)</label>
                    <input type="text" name="reg_permohonan" value="{{ old('reg_permohonan') }}" placeholder="Contoh: REG-2026-001">
                </div>
                <div class="form-group">
                    <label>Nama Lengkap Pemohon *</label>
                    <input type="text" name="nama" value="{{ old('nama') }}" required>
                </div>
                <div class="form-group">
                    <label>NIK / Identitas *</label>
                    <input type="text" name="nik" value="{{ old('nik') }}" required>
                </div>
                <div class="form-group">
                    <label>Email Aktif (untuk Token &amp; Tanggapan SMTP) *</label>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                </div>
                <div class="form-group">
                    <label>Nomor Telepon / HP</label>
                    <input type="text" name="telepon" value="{{ old('telepon') }}">
                </div>
                <div class="form-group">
                    <label>Pekerjaan</label>
                    <input type="text" name="pekerjaan" value="{{ old('pekerjaan') }}">
                </div>
                <div class="form-group full">
                    <label>Alamat Lengkap</label>
                    <input type="text" name="alamat" value="{{ old('alamat') }}">
                </div>
                <div class="form-group full">
                    <label>Alasan Pengajuan Keberatan *</label>
                    <select name="alasan" required>
                        @foreach (\App\Models\Keberatan::ALASAN_OPTIONS as $opt)
                            <option value="{{ $opt }}" @selected(old('alasan') === $opt)>{{ $opt }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group full">
                    <label>Uraian / Kronologi Keberatan *</label>
                    <textarea name="kronologi" rows="4" required placeholder="Jelaskan kronologi keberatan Anda...">{{ old('kronologi') }}</textarea>
                </div>
            </div>
            <button type="submit" class="btn-submit">Kirim Pengajuan Keberatan</button>
        </form>
    </div>
@endsection
