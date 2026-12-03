@extends('layouts.app', ['active' => 'skm'])
@section('title', 'Survey Kepuasan Masyarakat (SKM)')
@section('content')
    <div class="panel-header"><h3>Survey Kepuasan Masyarakat (SKM) PPID</h3></div>
    <p class="panel-desc">Penilaian kualitas layanan informasi publik berdasarkan 9 unsur pelayanan publik PermenPANRB Nomor 14 Tahun 2017.</p>

    @if (session('success'))
        <div class="flash ok">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="flash err">Mohon lengkapi seluruh unsur penilaian SKM.</div>
    @endif

    <div class="stat-grid" style="margin-bottom:20px;">
        <div class="stat-card accent">
            <div class="label">Nilai IKM</div>
            <div class="value">{{ number_format($ikmScore, 2, ',', '.') }}</div>
            <div class="sub">Skala 25 - 100</div>
        </div>
        <div class="stat-card">
            <div class="label">Mutu Pelayanan</div>
            <div class="value" style="font-size:18px;">{{ $mutu }}</div>
            <div class="sub">Kategori Kinerja Unit</div>
        </div>
        <div class="stat-card">
            <div class="label">Total Responden</div>
            <div class="value">{{ $totalResponden }}</div>
            <div class="sub">Partisipasi Publik</div>
        </div>
    </div>

    <div class="profil-card" style="margin-bottom:24px;">
        <h4 style="margin-bottom:12px;">Capaian per Unsur Pelayanan</h4>
        @foreach ($unsurStats as $stat)
            <div class="poll-bar-wrap">
                <div class="poll-bar-head">
                    <span>{{ $stat['label'] }}</span>
                    <strong>{{ number_format($stat['avg'], 2) }} / 4.00 ({{ $stat['konversi'] }})</strong>
                </div>
                <div class="poll-bar"><span style="width: {{ min(100, $stat['konversi']) }}%"></span></div>
            </div>
        @endforeach
    </div>

    <div class="form-card" style="margin-bottom:24px;">
        <h4 style="font-size:16px;font-weight:700;margin-bottom:14px;">Isi Kuesioner Survey Kepuasan Masyarakat</h4>
        <form method="POST" action="{{ route('skm.store') }}">
            @csrf
            <div class="form-grid" style="margin-bottom:16px;">
                <div class="form-group">
                    <label>Nama Responden (opsional)</label>
                    <input type="text" name="nama_responden" value="{{ old('nama_responden') }}" placeholder="Boleh dikosongkan">
                </div>
                <div class="form-group">
                    <label>Jenis Layanan yang Diterima *</label>
                    <select name="jenis_layanan" required>
                        <option value="Permohonan Informasi Publik">Permohonan Informasi Publik</option>
                        <option value="Akses Informasi DIP Online">Akses Informasi DIP Online</option>
                        <option value="Konsultasi & Pengaduan">Konsultasi &amp; Pengaduan</option>
                        <option value="Pengajuan Keberatan">Pengajuan Keberatan</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Jenis Kelamin</label>
                    <select name="jenis_kelamin">
                        <option value="">-- Pilih --</option>
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Pendidikan Terakhir</label>
                    <select name="pendidikan">
                        <option value="">-- Pilih --</option>
                        @foreach (['SMA/SMK', 'D3', 'S1', 'S2', 'S3', 'Lainnya'] as $edu)
                            <option value="{{ $edu }}">{{ $edu }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div style="display:flex;flex-direction:column;gap:12px;">
                @foreach (\App\Models\SkmSurvey::UNSUR_LABELS as $col => $label)
                    <div style="background:#fff;border:1px solid #E2E8F0;border-radius:8px;padding:12px 14px;">
                        <div style="font-size:13.5px;font-weight:700;color:#0F172A;margin-bottom:8px;">{{ $loop->iteration }}. {{ $label }} *</div>
                        <div style="display:flex;gap:16px;flex-wrap:wrap;font-size:13px;">
                            @foreach ([4 => '4 - Sangat Baik', 3 => '3 - Baik', 2 => '2 - Kurang Baik', 1 => '1 - Tidak Baik'] as $val => $txt)
                                <label style="display:inline-flex;align-items:center;gap:6px;cursor:pointer;">
                                    <input type="radio" name="{{ $col }}" value="{{ $val }}" @checked((int) old($col, 4) === $val) required>
                                    <span>{{ $txt }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="form-group full" style="margin-top:14px;">
                <label>Saran &amp; Masukan Perbaikan Layanan</label>
                <textarea name="saran" rows="3" placeholder="Tuliskan saran Anda...">{{ old('saran') }}</textarea>
            </div>

            <button type="submit" class="btn-submit">Kirim Penilaian SKM</button>
        </form>
    </div>

    @if ($saranTerbaru->isNotEmpty())
        <h4 class="sub-title">Masukan Responden Terbaru</h4>
        <div class="doc-list">
            @foreach ($saranTerbaru as $s)
                <div class="doc-item" style="flex-direction:column;align-items:flex-start;gap:4px;">
                    <div style="font-size:12px;color:#64748B;">{{ $s->jenis_layanan }} · Skor {{ $s->rata_rata }}/4</div>
                    <div style="font-size:13.5px;color:#1E293B;">"{{ $s->saran }}"</div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
