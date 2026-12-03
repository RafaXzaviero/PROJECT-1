@extends('layouts.admin')
@section('title', $item->exists ? 'Edit Item DIP' : 'Tambah Item DIP')
@section('content')
    <div class="page-head">
        <h1>{{ $item->exists ? 'Edit Item DIP' : 'Tambah Item DIP' }}</h1>
        <a class="btn light" href="{{ route('admin.dip.index') }}">← Kembali</a>
    </div>

    <div class="panel">
        <form method="POST"
              action="{{ $item->exists ? route('admin.dip.update', $item) : route('admin.dip.store') }}"
              enctype="multipart/form-data"
              class="f">
            @csrf
            @if ($item->exists) @method('PUT') @endif

            <div class="row2">
                <div>
                    <label for="klasifikasi">Klasifikasi Informasi *</label>
                    <select id="klasifikasi" name="klasifikasi" required>
                        @foreach (\App\Models\DipItem::KLASIFIKASI_LABELS as $k => $lbl)
                            <option value="{{ $k }}" @selected(old('klasifikasi', $item->klasifikasi) === $k)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="kode">Kode / Huruf (opsional, mis. a, b, 1)</label>
                    <input id="kode" type="text" name="kode" value="{{ old('kode', $item->kode) }}">
                </div>
            </div>

            <div class="row2">
                <div>
                    <label for="kelompok">Kelompok Informasi (opsional)</label>
                    <input id="kelompok" type="text" name="kelompok" value="{{ old('kelompok', $item->kelompok) }}" placeholder="Mis. Informasi tentang Profil BAPPEDA">
                </div>
                <div>
                    <label for="urutan">Urutan Tampil *</label>
                    <input id="urutan" type="number" name="urutan" value="{{ old('urutan', $item->urutan ?? 0) }}" min="0" required>
                </div>
            </div>

            <label for="judul">Judul / Jenis Informasi *</label>
            <input id="judul" type="text" name="judul" value="{{ old('judul', $item->judul) }}" required>

            <label for="ringkasan">Ringkasan Isi Informasi</label>
            <textarea id="ringkasan" name="ringkasan" rows="3">{{ old('ringkasan', $item->ringkasan) }}</textarea>

            <div class="row2">
                <div>
                    <label for="tahun_pembuatan">Tahun Pembuatan</label>
                    <input id="tahun_pembuatan" type="text" name="tahun_pembuatan" value="{{ old('tahun_pembuatan', $item->tahun_pembuatan) }}">
                </div>
                <div>
                    <label for="jangka_waktu">Jangka Waktu Penyimpanan</label>
                    <input id="jangka_waktu" type="text" name="jangka_waktu" value="{{ old('jangka_waktu', $item->jangka_waktu) }}" placeholder="Mis. 5 Tahun">
                </div>
            </div>

            <div class="row2">
                <div>
                    <label for="format_tersedia">Format Informasi Tersedia</label>
                    <input id="format_tersedia" type="text" name="format_tersedia" value="{{ old('format_tersedia', $item->format_tersedia) }}" placeholder="Softcopy & Hardcopy">
                </div>
                <div>
                    <label for="pejabat_penguasa">Pejabat yang Menguasai Informasi</label>
                    <input id="pejabat_penguasa" type="text" name="pejabat_penguasa" value="{{ old('pejabat_penguasa', $item->pejabat_penguasa) }}">
                </div>
            </div>

            <div class="row2">
                <div>
                    <label for="penanggung_jawab">Penanggung Jawab Pembuatan</label>
                    <input id="penanggung_jawab" type="text" name="penanggung_jawab" value="{{ old('penanggung_jawab', $item->penanggung_jawab) }}">
                </div>
                <div>
                    <label for="media_url">URL Media / Dokumen (opsional)</label>
                    <input id="media_url" type="url" name="media_url" value="{{ old('media_url', $item->media_url) }}">
                </div>
            </div>

            <label for="file">Unggah Berkas (opsional: PDF/DOC/XLS, maks 10MB)</label>
            <input id="file" type="file" name="file" accept=".pdf,.doc,.docx,.xls,.xlsx">
            @if ($item->file_path)
                <div class="muted" style="margin-top:4px;">Berkas saat ini: {{ $item->file_name ?? basename($item->file_path) }}</div>
            @endif

            <label class="chk">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $item->is_active ?? true))>
                Tampilkan di situs publik (Aktif)
            </label>

            <div style="margin-top:18px;">
                <button class="btn" type="submit">Simpan Item DIP</button>
            </div>
        </form>
    </div>
@endsection
