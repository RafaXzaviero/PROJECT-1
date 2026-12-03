@extends('layouts.admin')
@section('title', $artikel->exists ? 'Edit Artikel' : 'Tulis Artikel')
@section('content')
    <div class="page-head">
        <h1>{{ $artikel->exists ? 'Edit Artikel' : 'Tulis Artikel Baru' }}</h1>
        <a class="btn light" href="{{ route('admin.artikel.index') }}">← Kembali</a>
    </div>

    <div class="panel">
        <form method="POST"
              action="{{ $artikel->exists ? route('admin.artikel.update', $artikel) : route('admin.artikel.store') }}"
              enctype="multipart/form-data"
              class="f">
            @csrf
            @if ($artikel->exists) @method('PUT') @endif

            <div class="row2">
                <div>
                    <label for="kategori">Kategori *</label>
                    <select id="kategori" name="kategori" required>
                        @foreach (\App\Models\Artikel::KATEGORI_LABELS as $k => $lbl)
                            <option value="{{ $k }}" @selected(old('kategori', $artikel->kategori) === $k)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="published_at">Tanggal Publikasi</label>
                    <input id="published_at" type="datetime-local" name="published_at" value="{{ old('published_at', optional($artikel->published_at)->format('Y-m-d\TH:i')) }}">
                </div>
            </div>

            <label for="judul">Judul Artikel *</label>
            <input id="judul" type="text" name="judul" value="{{ old('judul', $artikel->judul) }}" required>

            <label for="slug">Slug URL (opsional, otomatis dari judul)</label>
            <input id="slug" type="text" name="slug" value="{{ old('slug', $artikel->slug) }}">

            <label for="ringkasan">Ringkasan (opsional)</label>
            <textarea id="ringkasan" name="ringkasan" rows="2">{{ old('ringkasan', $artikel->ringkasan) }}</textarea>

            <label for="konten">Isi Konten *</label>
            <textarea id="konten" name="konten" rows="8" required>{{ old('konten', $artikel->konten) }}</textarea>

            <div class="row2">
                <div>
                    <label for="gambar">Gambar Sampul (opsional: JPG/PNG/WEBP, maks 4MB)</label>
                    <input id="gambar" type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp">
                </div>
                <div>
                    <label for="lampiran">Lampiran Dokumen (opsional: PDF/DOC/XLS, maks 10MB)</label>
                    <input id="lampiran" type="file" name="lampiran" accept=".pdf,.doc,.docx,.xls,.xlsx">
                </div>
            </div>

            <label class="chk">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $artikel->is_published ?? true))>
                Publikasikan ke situs publik
            </label>

            <div style="margin-top:18px;">
                <button class="btn" type="submit">Simpan Artikel</button>
            </div>
        </form>
    </div>
@endsection
