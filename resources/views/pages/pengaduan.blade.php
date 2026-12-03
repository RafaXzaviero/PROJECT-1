@extends('layouts.app', ['active' => 'pengaduan'])
@section('title', 'Pengaduan Masyarakat & Penyalahgunaan Wewenang')
@section('content')
    <div class="panel-header"><h3>Pengaduan Masyarakat &amp; Penyalahgunaan Wewenang</h3></div>
    <p class="panel-desc">Sampaikan laporan pengaduan terkait pelayanan informasi publik maupun indikasi penyalahgunaan wewenang pejabat/pegawai di lingkungan Bappeda Provinsi Jawa Tengah.</p>

    @if (session('success'))
        <div class="flash ok">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="flash err">Mohon periksa kembali isian formulir pengaduan Anda.</div>
    @endif

    <div class="profil-card" style="margin-bottom:20px;display:flex;gap:16px;align-items:center;flex-wrap:wrap;">
        @if (file_exists(public_path('images/ppid/logo-lapor-gub.png')))
            <img src="{{ asset('images/ppid/logo-lapor-gub.png') }}" alt="LaporGub Jawa Tengah" style="height:48px;width:auto;">
        @endif
        <div style="flex:1;min-width:220px;font-size:13px;">
            <strong>Kanal Resmi Tambahan: LaporGub! Jawa Tengah</strong><br>
            Website: <a href="https://laporgub.jatengprov.go.id" target="_blank" rel="noopener">laporgub.jatengprov.go.id</a> · SMS LaporGub!: <strong>081-129-20200</strong>
        </div>
    </div>

    <div class="form-card" style="margin-bottom:26px;">
        <h4 style="font-size:16px;font-weight:700;margin-bottom:14px;">Formulir Pengaduan Online</h4>
        <form method="POST" action="{{ route('pengaduan.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label>Jenis Pengaduan *</label>
                    <select name="jenis" required>
                        @foreach (\App\Models\Pengaduan::JENIS_LABELS as $k => $lbl)
                            <option value="{{ $k }}" @selected(old('jenis', $jenis) === $k)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Nama Pelapor *</label>
                    <input type="text" name="nama_pelapor" value="{{ old('nama_pelapor') }}" required>
                </div>
                <div class="form-group">
                    <label>Email (opsional)</label>
                    <input type="email" name="email" value="{{ old('email') }}">
                </div>
                <div class="form-group">
                    <label>Telepon / WA (opsional)</label>
                    <input type="text" name="telepon" value="{{ old('telepon') }}">
                </div>
                <div class="form-group full">
                    <label>Pihak / Unit Terlapor (jika ada)</label>
                    <input type="text" name="terlapor" value="{{ old('terlapor') }}">
                </div>
                <div class="form-group full">
                    <label>Uraian Pengaduan *</label>
                    <textarea name="uraian" rows="4" required placeholder="Tuliskan kronologi peristiwa atau keluhan layanan secara jelas...">{{ old('uraian') }}</textarea>
                </div>
                <div class="form-group full">
                    <label>Bukti Pendukung (opsional: PDF/JPG/PNG/DOC, maks 5MB)</label>
                    <input type="file" name="bukti" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                </div>
                <div class="form-group full">
                    <label style="display:flex;align-items:center;gap:8px;font-weight:500;">
                        <input type="checkbox" name="is_anonim" value="1" style="width:auto;" @checked(old('is_anonim'))>
                        Sembunyikan identitas pelapor pada rekap laporan publik (Anonim)
                    </label>
                </div>
            </div>
            <button type="submit" class="btn-submit">Kirim Pengaduan</button>
        </form>
    </div>

    <h4 class="sub-title">Rekap Laporan Pengaduan ({{ $totalPengaduan }} Tercatat)</h4>
    <div class="table-wrap">
        <table class="ppid-table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Tanggal</th>
                    <th>Jenis Pengaduan</th>
                    <th>Ringkasan</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($rekap as $row)
                <tr>
                    <td><strong>{{ $row->kode }}</strong></td>
                    <td>{{ $row->created_at?->locale('id')->translatedFormat('d M Y') }}</td>
                    <td>{{ \App\Models\Pengaduan::JENIS_LABELS[$row->jenis] ?? $row->jenis }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($row->uraian, 90) }}</td>
                    <td><span class="pill-badge">{{ $row->status }}</span></td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align:center;padding:20px;color:#64748B;">NIHIL — Belum ada pengaduan yang tercatat.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
