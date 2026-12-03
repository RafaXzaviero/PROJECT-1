@extends('layouts.admin')
@section('title', $item->exists ? 'Edit Program Anggaran' : 'Tambah Program Anggaran')
@section('content')
    <div class="page-head">
        <h1>{{ $item->exists ? 'Edit Program Anggaran' : 'Tambah Program Anggaran' }}</h1>
        <a class="btn light" href="{{ route('admin.anggaran.index') }}">← Kembali</a>
    </div>

    <div class="panel">
        <form method="POST"
              action="{{ $item->exists ? route('admin.anggaran.update', $item) : route('admin.anggaran.store') }}"
              class="f">
            @csrf
            @if ($item->exists)
                @method('PUT')
            @endif

            <div class="row2">
                <div>
                    <label for="tahun">Tahun Anggaran *</label>
                    <input id="tahun" type="number" name="tahun" value="{{ old('tahun', $item->tahun) }}" min="2015" max="2100" required>
                </div>
                <div>
                    <label for="urutan">Urutan Tampil *</label>
                    <input id="urutan" type="number" name="urutan" value="{{ old('urutan', $item->urutan ?? 0) }}" min="0" required>
                </div>
            </div>

            <label for="program">Nama Program *</label>
            <input id="program" type="text" name="program" value="{{ old('program', $item->program) }}" required>

            <div class="row2">
                <div>
                    <label for="pagu">Pagu Anggaran (Rupiah) *</label>
                    <input id="pagu" type="number" name="pagu" value="{{ old('pagu', $item->pagu) }}" min="0" required>
                </div>
                <div>
                    <label for="realisasi">Realisasi Anggaran (Rupiah) *</label>
                    <input id="realisasi" type="number" name="realisasi" value="{{ old('realisasi', $item->realisasi) }}" min="0" required>
                </div>
            </div>

            <div style="margin-top:18px;">
                <button class="btn" type="submit">{{ $item->exists ? 'Simpan Perubahan' : 'Simpan Program' }}</button>
            </div>
        </form>
    </div>
@endsection
