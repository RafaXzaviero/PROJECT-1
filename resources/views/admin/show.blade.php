@extends('layouts.admin')
@section('title', $p->reg)
@section('content')
    <div class="page-head">
        <div>
            <p style="margin-bottom:6px"><a href="{{ route('admin.dashboard') }}">← Kembali ke daftar</a></p>
            <h1>{{ $p->reg }} <span class="badge {{ $p->badge }}" style="vertical-align:middle;margin-left:6px">{{ $p->status }}</span></h1>
        </div>
        @if (auth()->user()->canManageContent())
            <div class="actions">
                <form method="POST" action="{{ route('admin.permohonan.reset-token', $p) }}" onsubmit="return confirm('Terbitkan token tracking baru dan kirim via SMTP ke {{ $p->email }}? Token lama tidak akan berlaku lagi.')">
                    @csrf
                    <button type="submit" class="btn warn">Reset &amp; Kirim Token Baru (SMTP)</button>
                </form>
                <form method="POST" action="{{ route('admin.permohonan.destroy', $p) }}" onsubmit="return confirm('Pindahkan permohonan {{ $p->reg }} ke arsip?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn danger">Arsipkan</button>
                </form>
            </div>
        @endif
    </div>

    <div class="grid2">
        <div>
            <div class="panel">
                <h2>Data Permohonan</h2>
                <dl>
                    <dt>Tanggal masuk</dt><dd>{{ $p->created_at->locale('id')->translatedFormat('d F Y, H:i') }} WIB</dd>
                    <dt>Token Tracking</dt><dd><code>{{ $p->tracking_token_hint ?? 'Belum ada' }}</code></dd>
                    <dt>Batas waktu (SLA)</dt>
                    <dd>{{ optional($p->sla_date)->locale('id')->translatedFormat('d F Y') }}
                        @if ($p->terlambat)<span class="late"> — Terlambat</span>@endif</dd>
                    <dt>Petugas</dt><dd>{{ $p->assignedUser?->name ?? 'Belum ditugaskan' }}</dd>
                    <dt>Kategori</dt><dd>{{ $p->kategori }}</dd>
                    <dt>Nama / Lembaga</dt><dd>{{ $p->nama }}</dd>
                    <dt>NIK / No. Akta</dt><dd>{{ $p->nik }}</dd>
                    <dt>Email</dt><dd><a href="mailto:{{ $p->email }}">{{ $p->email }}</a></dd>
                    <dt>Rincian informasi</dt><dd>{!! nl2br(e($p->rincian)) !!}</dd>
                    <dt>Tujuan</dt><dd>{{ $p->tujuan }}</dd>
                    @if ($p->catatan_internal)
                        <dt>Catatan Internal</dt><dd>{!! nl2br(e($p->catatan_internal)) !!}</dd>
                    @endif
                    @if ($p->response_file_path)
                        <dt>Lampiran Jawaban</dt>
                        <dd><a class="btn light sm" href="{{ route('admin.permohonan.download-response', $p) }}">⬇ {{ $p->response_file_name ?? 'Unduh Lampiran' }}</a></dd>
                    @endif
                </dl>
            </div>

            <div class="panel">
                <h2>Riwayat Tracking &amp; Log</h2>
                <div class="tl" style="margin-top:14px">
                    @foreach ($p->logs as $log)
                        <div class="it">
                            <div class="muted">
                                {{ $log->logged_at->locale('id')->translatedFormat('d M Y, H:i') }} WIB
                                @if ($log->user) · oleh <strong>{{ $log->user->name }}</strong> @endif
                                @if (! $log->is_public) <span class="badge gray">Internal</span> @endif
                            </div>
                            <div><strong>{{ $log->title }}</strong></div>
                            @if ($log->description)<div class="muted">{{ $log->description }}</div>@endif
                            @if ($log->attachment_name)<div class="muted">Lampiran: {{ $log->attachment_name }}</div>@endif
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="panel">
                <h2>Log Pengiriman Email (SMTP)</h2>
                <div class="tw">
                    <table>
                        <thead>
                            <tr><th>Waktu</th><th>Jenis</th><th>Status</th><th>Detail</th><th></th></tr>
                        </thead>
                        <tbody>
                        @forelse ($p->emailLogs as $elog)
                            <tr>
                                <td class="muted">{{ $elog->created_at->format('d M Y H:i') }}</td>
                                <td>{{ $elog->type }}</td>
                                <td>
                                    <span class="badge {{ $elog->status === 'sent' ? 'green' : ($elog->status === 'failed' ? 'red' : 'amber') }}">{{ $elog->status }}</span>
                                </td>
                                <td class="muted">{{ $elog->error_message ?: ($elog->mailer . ' · terkirim') }}</td>
                                <td>
                                    @if (auth()->user()->canManageContent() && $elog->type === 'update_status' && $elog->status === 'failed')
                                        <form method="POST" action="{{ route('admin.permohonan.resend-email', [$p, $elog]) }}">
                                            @csrf
                                            <button type="submit" class="btn light sm">Kirim Ulang</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="muted">Belum ada catatan pengiriman email.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @if (auth()->user()->canManageContent())
            <div>
                <div class="panel">
                    <h2>Perbarui Status &amp; Kirim Notifikasi</h2>
                    <p class="muted">Perubahan publik otomatis tampil di halaman tracking pemohon dan dikirim via SMTP.</p>
                    <form method="POST" action="{{ route('admin.update', $p) }}" enctype="multipart/form-data" class="f">
                        @csrf
                        <label for="status">Status baru</label>
                        <select id="status" name="status" required>
                            @foreach (\App\Models\Permohonan::STATUSES as $s)
                                <option value="{{ $s }}" @selected(old('status', $p->status) === $s)>{{ $s }}</option>
                            @endforeach
                        </select>

                        <label for="title">Judul catatan (opsional)</label>
                        <input id="title" type="text" name="title" value="{{ old('title') }}" placeholder="Contoh: Verifikasi dokumen selesai">

                        <label for="description">Keterangan untuk pemohon (opsional)</label>
                        <textarea id="description" name="description" rows="3" placeholder="Contoh: Salinan dokumen terlampir pada portal tracking.">{{ old('description') }}</textarea>

                        <label for="attachment">Lampiran File Jawaban (opsional: PDF/DOC/XLS/ZIP, maks 10MB)</label>
                        <input id="attachment" type="file" name="attachment" accept=".pdf,.doc,.docx,.xls,.xlsx,.zip">

                        <label class="chk">
                            <input type="checkbox" name="is_public" value="1" checked>
                            Tampilkan di halaman tracking publik pemohon
                        </label>
                        <label class="chk">
                            <input type="checkbox" name="send_email" value="1" checked>
                            Kirim notifikasi update status via Email (SMTP)
                        </label>

                        <button class="btn" type="submit" style="margin-top:16px">Simpan &amp; Perbarui Tracking</button>
                    </form>
                </div>

                <div class="panel">
                    <h2>Edit Detail, Penugasan &amp; SLA</h2>
                    <form method="POST" action="{{ route('admin.permohonan.details', $p) }}" class="f">
                        @csrf @method('PUT')
                        <label for="d_kategori">Kategori</label>
                        <select id="d_kategori" name="kategori" required>
                            @foreach (\App\Models\Permohonan::KATEGORI as $k)
                                <option value="{{ $k }}" @selected(old('kategori', $p->kategori) === $k)>{{ $k }}</option>
                            @endforeach
                        </select>

                        <div class="row2">
                            <div>
                                <label for="d_nama">Nama</label>
                                <input id="d_nama" type="text" name="nama" value="{{ old('nama', $p->nama) }}" required>
                            </div>
                            <div>
                                <label for="d_email">Email</label>
                                <input id="d_email" type="email" name="email" value="{{ old('email', $p->email) }}" required>
                            </div>
                        </div>

                        <label for="d_rincian">Rincian Informasi</label>
                        <textarea id="d_rincian" name="rincian" rows="3" required>{{ old('rincian', $p->rincian) }}</textarea>

                        <label for="d_tujuan">Tujuan</label>
                        <input id="d_tujuan" type="text" name="tujuan" value="{{ old('tujuan', $p->tujuan) }}" required>

                        <div class="row2">
                            <div>
                                <label for="d_sla">Batas Waktu SLA</label>
                                <input id="d_sla" type="date" name="sla_date" value="{{ old('sla_date', optional($p->sla_date)->format('Y-m-d')) }}">
                            </div>
                            <div>
                                <label for="d_assigned">Petugas Penanggung Jawab</label>
                                <select id="d_assigned" name="assigned_to">
                                    <option value="">-- Belum ditugaskan --</option>
                                    @foreach ($officers as $officer)
                                        <option value="{{ $officer->id }}" @selected((int) old('assigned_to', $p->assigned_to) === $officer->id)>{{ $officer->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <label for="d_internal">Catatan Internal</label>
                        <textarea id="d_internal" name="catatan_internal" rows="2">{{ old('catatan_internal', $p->catatan_internal) }}</textarea>

                        <button class="btn light" type="submit" style="margin-top:14px">Simpan Detail</button>
                    </form>
                </div>
            </div>
        @endif
    </div>
@endsection
