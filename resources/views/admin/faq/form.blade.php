@extends('layouts.admin')
@section('title', $faq->exists ? 'Edit FAQ' : 'Tambah FAQ')
@section('content')
    <div class="page-head">
        <h1>{{ $faq->exists ? 'Edit FAQ' : 'Tambah FAQ Baru' }}</h1>
        <a class="btn light" href="{{ route('admin.faq.index') }}">← Kembali</a>
    </div>

    <div class="panel">
        <form method="POST" action="{{ $faq->exists ? route('admin.faq.update', $faq) : route('admin.faq.store') }}" class="f">
            @csrf
            @if ($faq->exists) @method('PUT') @endif

            <div class="row2">
                <div>
                    <label for="kategori">Kategori *</label>
                    <input id="kategori" type="text" name="kategori" value="{{ old('kategori', $faq->kategori) }}" required>
                </div>
                <div>
                    <label for="urutan">Urutan Tampil *</label>
                    <input id="urutan" type="number" name="urutan" value="{{ old('urutan', $faq->urutan ?? 0) }}" min="0" required>
                </div>
            </div>

            <label for="pertanyaan">Pertanyaan *</label>
            <input id="pertanyaan" type="text" name="pertanyaan" value="{{ old('pertanyaan', $faq->pertanyaan) }}" required>

            <label for="jawaban">Jawaban *</label>
            <textarea id="jawaban" name="jawaban" rows="5" required>{{ old('jawaban', $faq->jawaban) }}</textarea>

            <label class="chk">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $faq->is_active ?? true))>
                Tampilkan di halaman FAQ publik
            </label>

            <div style="margin-top:18px;">
                <button class="btn" type="submit">Simpan FAQ</button>
            </div>
        </form>
    </div>
@endsection
