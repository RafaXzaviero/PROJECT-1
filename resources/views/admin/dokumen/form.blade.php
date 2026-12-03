@extends('layouts.admin')
@section('title', $dokumen->exists ? 'Edit Dokumen' : 'Tambah Dokumen')
@section('content')
    <div class="page-head">
        <h1>{{ $dokumen->exists ? 'Edit Dokumen Publik' : 'Tambah Dokumen Publik' }}</h1>
        <a class="btn light" href="{{ route('admin.dokumen.index') }}">← Kembali</a>
    </div>

    <div class="panel">
        <form method="POST"
              action="{{ $dokumen->exists ? route('admin.dokumen.update', $dokumen) : route('admin.dokumen.store') }}"
              enctype="multipart/form-data"
              class="f">
            @csrf
            @if ($dokumen->exists)
                @method('PUT')
            @endif

            <div class="row2">
                <div>
                    <label for="kategori">Kategori *</label>
                    <select id="kategori" name="kategori" required>
                        @foreach (\App\Models\Dokumen::KATEGORI_LABELS as $key => $label)
                            <option value="{{ $key }}" @selected(old('kategori', $dokumen->kategori) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="badge">Label Badge * (contoh: BERKALA, PDF, DPA, SOP-PPID-01)</label>
                    <input id="badge" type="text" name="badge" value="{{ old('badge', $dokumen->badge) }}" required>
                </div>
            </div>

            <label for="judul">Judul Dokumen *</label>
            <input id="judul" type="text" name="judul" value="{{ old('judul', $dokumen->judul) }}" required>

            <div class="row2">
                <div>
                    <label for="tahun">Tahun (opsional)</label>
                    <input id="tahun" type="number" name="tahun" value="{{ old('tahun', $dokumen->tahun) }}" min="2000" max="2100">
                </div>
                <div>
                    <label for="urutan">Urutan Tampil *</label>
                    <input id="urutan" type="number" name="urutan" value="{{ old('urutan', $dokumen->urutan ?? 0) }}" min="0" required>
                </div>
            </div>

            <div class="row2">
                <div>
                    <label for="tombol">Teks Tombol *</label>
                    <input id="tombol" type="text" name="tombol" value="{{ old('tombol', $dokumen->tombol ?? '⬇ Unduh Dokumen') }}" required>
                </div>
                <div>
                    <label for="url">URL Eksternal / Internal (opsional jika unggah file)</label>
                    <input id="url" type="text" name="url" value="{{ old('url', $dokumen->url) }}" placeholder="https://... atau /anggaran">
                </div>
            </div>

            <label for="file">Unggah Berkas (PDF/DOC/DOCX/XLS/XLSX, maks 10MB)</label>
            <input id="file" type="file" name="file" accept=".pdf,.doc,.docx,.xls,.xlsx">
            @if ($dokumen->file_path)
                <div class="muted" style="margin-top:6px;">
                    Berkas terunggah saat ini: <strong>{{ $dokumen->file_name ?? basename($dokumen->file_path) }}</strong>
                    ({{ number_format(($dokumen->file_size ?? 0) / 1024, 1) }} KB)
                </div>
                <label class="chk">
                    <input type="checkbox" name="remove_file" value="1">
                    Hapus berkas terunggah saat ini
                </label>
            @endif

            <label class="chk">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $dokumen->is_active ?? true))>
                Tampilkan di halaman publik (Aktif)
            </label>

            <div style="margin-top:18px;">
                <button class="btn" type="submit">{{ $dokumen->exists ? 'Simpan Perubahan' : 'Simpan Dokumen' }}</button>
            </div>
        </form>
    </div>
@endsection
