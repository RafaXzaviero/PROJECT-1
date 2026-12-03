@extends('layouts.app', ['active' => 'permohonan'])
@section('title', 'Registrasi Permohonan Informasi')
@section('content')
    <div class="panel-header"><h3>Formulir Permohonan Informasi Publik</h3></div>
    <p class="panel-desc">Lengkapi formulir di bawah ini untuk memperoleh nomor registrasi pelacakan status layanan secara otomatis.</p>

    @if ($errors->any())
        <div class="flash err">Mohon periksa kembali isian formulir Anda.</div>
    @endif

    <div class="form-card">
        <form method="POST" action="{{ route('permohonan.store') }}">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label>Kategori Pemohon *</label>
                    <select name="kategori" required>
                        @foreach (['Perorangan', 'Kelompok Orang (Kuasa)', 'Badan Hukum / Organisasi'] as $k)
                            <option value="{{ $k }}" @selected(old('kategori') === $k)>{{ $k }}</option>
                        @endforeach
                    </select>
                    @error('kategori')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Nama Lengkap / Lembaga *</label>
                    <input type="text" name="nama" value="{{ old('nama') }}" required placeholder="Contoh: Budi Santoso">
                    @error('nama')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>NIK / Nomor Akta Pengesahan *</label>
                    <input type="text" name="nik" value="{{ old('nik') }}" required placeholder="Masukkan nomor identitas">
                    @error('nik')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Email Aktif *</label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com">
                    @error('email')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group full">
                    <label>Rincian Informasi yang Dibutuhkan *</label>
                    <textarea name="rincian" rows="3" required placeholder="Tuliskan dokumen/data perencanaan yang diminta...">{{ old('rincian') }}</textarea>
                    @error('rincian')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group full">
                    <label>Tujuan Penggunaan Informasi *</label>
                    <input type="text" name="tujuan" value="{{ old('tujuan') }}" required placeholder="Contoh: Penelitian Akademik / Pengawasan Publik">
                    @error('tujuan')<div class="field-error">{{ $message }}</div>@enderror
                </div>
            </div>
            <button type="submit" class="btn-submit">Kirim Permohonan &amp; Dapatkan Kode Tracking</button>
        </form>
    </div>
@endsection
