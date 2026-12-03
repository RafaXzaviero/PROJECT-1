@extends('layouts.app', ['active' => 'dokumen'])
@section('title', 'Dokumen & Regulasi PPID')
@section('content')
    <div class="panel-header"><h3>Dokumen, SK, SOP &amp; Materi PPID</h3></div>
    <p class="panel-desc">Kumpulan dokumen resmi pelayanan informasi publik, Surat Keputusan PPID, Standar Pelayanan Publik, laporan berkala, dan materi sosialisasi.</p>

    <div class="year-tabs">
        <a href="{{ route('dokumen') }}#konten" class="{{ $kategori === '' ? 'active' : '' }}">Semua Kategori</a>
        @foreach (\App\Models\Dokumen::KATEGORI_LABELS as $key => $label)
            <a href="{{ route('dokumen', ['kategori' => $key]) }}#konten" class="{{ $kategori === $key ? 'active' : '' }}">{{ $label }}</a>
        @endforeach
    </div>

    @include('pages._doclist')
@endsection
