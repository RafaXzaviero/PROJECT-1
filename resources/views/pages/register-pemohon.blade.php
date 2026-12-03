@extends('layouts.app', ['active' => 'register'])
@section('title', 'Register Pemohon Informasi Publik')
@section('content')
    <div class="panel-header"><h3>Register Permohonan Informasi Publik</h3></div>
    <p class="panel-desc">Rekapitulasi transparan permohonan informasi publik yang masuk ke PPID Bappeda Provinsi Jawa Tengah (identitas pribadi pemohon disamarkan sesuai perlindungan data pribadi).</p>

    <div class="stat-grid">
        <div class="stat-card accent">
            <div class="label">Total Permohonan</div>
            <div class="value">{{ $total }}</div>
        </div>
        <div class="stat-card">
            <div class="label">Sedang Diproses</div>
            <div class="value">{{ $proses }}</div>
        </div>
        <div class="stat-card">
            <div class="label">Selesai Diberikan</div>
            <div class="value">{{ $selesai }}</div>
        </div>
    </div>

    <div class="year-tabs">
        <a href="{{ route('register-pemohon') }}#konten" class="{{ $status === '' ? 'active' : '' }}">Semua</a>
        @foreach (\App\Models\Permohonan::STATUSES as $s)
            <a href="{{ route('register-pemohon', ['status' => $s]) }}#konten" class="{{ $status === $s ? 'active' : '' }}">{{ $s }}</a>
        @endforeach
    </div>

    <div class="table-wrap">
        <table class="ppid-table mobile-cards">
            <thead>
                <tr>
                    <th>No. Registrasi</th>
                    <th>Tanggal</th>
                    <th>Pemohon (Disamarkan)</th>
                    <th>Kategori</th>
                    <th>Informasi yang Diminta</th>
                    <th>Tujuan</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($items as $p)
                @php
                    $parts = preg_split('/\s+/', trim($p->nama)) ?: [];
                    $masked = collect($parts)->map(fn ($w) => mb_substr($w, 0, 1) . str_repeat('*', max(2, mb_strlen($w) - 1)))->implode(' ');
                @endphp
                <tr>
                    <td data-label="No. Registrasi"><strong>{{ $p->reg }}</strong></td>
                    <td data-label="Tanggal">{{ $p->created_at?->locale('id')->translatedFormat('d M Y') }}</td>
                    <td data-label="Pemohon">{{ $masked }}</td>
                    <td data-label="Kategori">{{ $p->kategori }}</td>
                    <td data-label="Informasi">{{ \Illuminate\Support\Str::limit($p->rincian, 80) }}</td>
                    <td data-label="Tujuan">{{ $p->tujuan }}</td>
                    <td data-label="Status"><span class="pill-badge">{{ $p->status }}</span></td>
                </tr>
            @empty
                <tr><td colspan="7" style="text-align:center;padding:24px;color:#64748B;">Belum ada register permohonan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
