@extends('layouts.admin')
@section('title', 'Tambah Permohonan')
@section('content')
    <div class="page-head">
        <h1>Tambah Permohonan Manual</h1>
        <a class="btn light" href="{{ route('admin.dashboard') }}">← Kembali</a>
    </div>

    <div class="panel">
        <form method="POST" action="{{ route('admin.permohonan.store') }}" class="f">
            @csrf
            <div class="row2">
                <div>
                    <label for="kategori">Kategori Pemohon *</label>
                    <select id="kategori" name="kategori" required>
                        @foreach (\App\Models\Permohonan::KATEGORI as $k)
                            <option value="{{ $k }}" @selected(old('kategori') === $k)>{{ $k }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="nama">Nama Lengkap / Lembaga *</label>
                    <input id="nama" type="text" name="nama" value="{{ old('nama') }}" required>
                </div>
            </div>

            <div class="row2">
                <div>
                    <label for="nik">NIK / Nomor Akta Pengesahan *</label>
                    <input id="nik" type="text" name="nik" value="{{ old('nik') }}" required>
                </div>
                <div>
                    <label for="email">Email Pemohon *</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required>
                </div>
            </div>

            <label for="rincian">Rincian Informasi yang Dibutuhkan *</label>
            <textarea id="rincian" name="rincian" rows="3" required>{{ old('rincian') }}</textarea>

            <div class="row2">
                <div>
                    <label for="tujuan">Tujuan Penggunaan Informasi *</label>
                    <input id="tujuan" type="text" name="tujuan" value="{{ old('tujuan') }}" required>
                </div>
                <div>
                    <label for="status">Status Awal *</label>
                    <select id="status" name="status" required>
                        @foreach (\App\Models\Permohonan::STATUSES as $s)
                            <option value="{{ $s }}" @selected(old('status', 'Diterima - Menunggu Verifikasi') === $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="row2">
                <div>
                    <label for="sla_date">Batas Waktu SLA (opsional, default 10 hari kerja)</label>
                    <input id="sla_date" type="date" name="sla_date" value="{{ old('sla_date') }}">
                </div>
                <div>
                    <label for="assigned_to">Petugas Penanggung Jawab</label>
                    <select id="assigned_to" name="assigned_to">
                        <option value="">-- Belum ditugaskan --</option>
                        @foreach ($officers as $officer)
                            <option value="{{ $officer->id }}" @selected((int) old('assigned_to') === $officer->id)>{{ $officer->name }} ({{ $officer->role->label() }})</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <label for="catatan_internal">Catatan Internal Admin (tidak tampil di publik)</label>
            <textarea id="catatan_internal" name="catatan_internal" rows="2">{{ old('catatan_internal') }}</textarea>

            <label class="chk">
                <input type="checkbox" name="send_email" value="1" @checked(old('send_email', true))>
                Kirim Nomor Registrasi &amp; Token Tracking ke email pemohon via SMTP
            </label>

            <div style="margin-top:18px;">
                <button class="btn" type="submit">Simpan &amp; Terbitkan Token Tracking</button>
            </div>
        </form>
    </div>
@endsection
