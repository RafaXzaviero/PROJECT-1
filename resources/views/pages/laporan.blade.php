@extends('layouts.app', ['active' => 'laporan'])
@section('title', 'Laporan Layanan Informasi')
@section('content')
    <div class="panel-header"><h3>Laporan Layanan Informasi PPID</h3></div>
    <p class="panel-desc">Laporan tahunan pengelolaan dan pelayanan informasi publik di lingkungan Bappeda Provinsi Jawa Tengah sebagai wujud akuntabilitas kinerja.</p>
    @include('pages._doclist')
@endsection
