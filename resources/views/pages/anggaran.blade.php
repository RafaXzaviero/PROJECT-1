@extends('layouts.app', ['active' => 'anggaran'])
@section('title', 'Anggaran')
@section('content')
@php
    $rp = fn ($v) => 'Rp ' . number_format($v, 0, ',', '.');
    $miliar = fn ($v) => 'Rp ' . number_format($v / 1_000_000_000, 2, ',', '.') . ' M';
@endphp
    <div class="panel-header"><h3>Anggaran Bappeda Provinsi Jawa Tengah</h3></div>
    <p class="panel-desc">Ringkasan pagu dan realisasi anggaran per program, serta dokumen DPA, LRA, dan RKA sebagai bentuk keterbukaan informasi keuangan.</p>

    <div class="year-tabs">
        @foreach ($tahunList as $th)
            <a href="{{ route('anggaran', ['tahun' => $th]) }}#konten" class="{{ $th === $tahun ? 'active' : '' }}">TA {{ $th }}</a>
        @endforeach
    </div>

    <div class="stat-grid">
        <div class="stat-card accent">
            <div class="label">Total Pagu</div>
            <div class="value">{{ $miliar($pagu) }}</div>
            <div class="sub">{{ $rp($pagu) }}</div>
        </div>
        <div class="stat-card">
            <div class="label">Realisasi</div>
            <div class="value">{{ $miliar($realisasi) }}</div>
            <div class="sub">{{ $rp($realisasi) }}</div>
        </div>
        <div class="stat-card">
            <div class="label">Sisa Anggaran</div>
            <div class="value">{{ $miliar($sisa) }}</div>
            <div class="sub">{{ $rp($sisa) }}</div>
        </div>
        <div class="stat-card">
            <div class="label">Serapan</div>
            <div class="value">{{ number_format($persen, 1, ',', '.') }}%</div>
            <div class="sub">Realisasi / Pagu</div>
        </div>
    </div>

    <h4 class="sub-title">Realisasi per Program</h4>
    @forelse ($programs as $p)
        <div class="prog-card">
            <div class="prog-top">
                <span>{{ $p->program }}</span>
                <span class="pct">{{ number_format($p->persen, 1, ',', '.') }}%</span>
            </div>
            <div class="bar"><span style="width: {{ min(100, $p->persen) }}%"></span></div>
            <div class="prog-nums">
                <span>Pagu: <strong>{{ $rp($p->pagu) }}</strong></span>
                <span>Realisasi: <strong>{{ $rp($p->realisasi) }}</strong></span>
            </div>
        </div>
    @empty
        <p class="panel-desc">Belum ada data anggaran untuk tahun ini.</p>
    @endforelse

    <h4 class="sub-title">Dokumen Anggaran</h4>
    @include('pages._doclist')

    <p class="note">* Data anggaran dan dokumen terkait dikelola secara dinamis melalui Panel Admin PPID.</p>
@endsection
