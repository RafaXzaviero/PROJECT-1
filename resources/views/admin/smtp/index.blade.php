@extends('layouts.admin')
@section('title', 'Pengaturan SMTP & Log Email')
@section('content')
    <div class="page-head">
        <h1>Sistem Tracking SMTP &amp; Log Pengiriman Email</h1>
        <span class="badge {{ $setting->is_enabled ? 'green' : 'amber' }}">
            Sumber Aktif: {{ $setting->is_enabled ? 'Database SMTP Dinamis' : '.env (' . strtoupper($envDefaultMailer) . ')' }}
        </span>
    </div>

    <div class="grid2">
        <div class="panel">
            <h2>Konfigurasi SMTP Dinamis</h2>
            <p class="muted" style="margin-bottom:10px;">Aktifkan opsi di bawah untuk menimpa konfigurasi <code>.env</code> secara langsung dari database (kata sandi dienkripsi dengan App Key).</p>
            <form method="POST" action="{{ route('admin.smtp.update') }}" class="f">
                @csrf @method('PUT')

                <label class="chk" style="margin-top:4px;">
                    <input type="checkbox" name="is_enabled" value="1" @checked(old('is_enabled', $setting->is_enabled))>
                    Gunakan pengaturan SMTP dari database (aktifkan override .env)
                </label>

                <div class="row2">
                    <div>
                        <label for="mailer">Driver Mailer *</label>
                        <select id="mailer" name="mailer" required>
                            <option value="smtp" @selected(old('mailer', $setting->mailer) === 'smtp')>SMTP (Kirim Nyata)</option>
                            <option value="log" @selected(old('mailer', $setting->mailer) === 'log')>Log (Simulasi ke storage/logs)</option>
                        </select>
                    </div>
                    <div>
                        <label for="scheme">Enkripsi</label>
                        <select id="scheme" name="scheme">
                            <option value="">Tanpa Enkripsi</option>
                            <option value="tls" @selected(old('scheme', $setting->scheme) === 'tls')>TLS / STARTTLS (Port 587)</option>
                            <option value="ssl" @selected(old('scheme', $setting->scheme) === 'ssl')>SSL / SMTPS (Port 465)</option>
                        </select>
                    </div>
                </div>

                <div class="row2">
                    <div>
                        <label for="host">SMTP Host</label>
                        <input id="host" type="text" name="host" value="{{ old('host', $setting->host) }}" placeholder="smtp.gmail.com / sandbox.smtp.mailtrap.io">
                    </div>
                    <div>
                        <label for="port">Port *</label>
                        <input id="port" type="number" name="port" value="{{ old('port', $setting->port ?? 587) }}" min="1" max="65535" required>
                    </div>
                </div>

                <div class="row2">
                    <div>
                        <label for="username">Username SMTP</label>
                        <input id="username" type="text" name="username" value="{{ old('username', $setting->username) }}" autocomplete="off">
                    </div>
                    <div>
                        <label for="password">Password / App Password SMTP</label>
                        <input id="password" type="password" name="password" placeholder="{{ $setting->password ? '•••••••• (kosongkan jika tidak diubah)' : 'Masukkan password / app password' }}" autocomplete="new-password">
                    </div>
                </div>

                <div class="row2">
                    <div>
                        <label for="from_address">Alamat Pengirim (From Email) *</label>
                        <input id="from_address" type="email" name="from_address" value="{{ old('from_address', $setting->from_address) }}" required>
                    </div>
                    <div>
                        <label for="from_name">Nama Pengirim (From Name) *</label>
                        <input id="from_name" type="text" name="from_name" value="{{ old('from_name', $setting->from_name) }}" required>
                    </div>
                </div>

                <label class="chk">
                    <input type="checkbox" name="notify_on_create" value="1" @checked(old('notify_on_create', $setting->notify_on_create ?? true))>
                    Otomatis kirim email Nomor Registrasi &amp; Token saat permohonan baru masuk
                </label>
                <label class="chk">
                    <input type="checkbox" name="notify_on_status_change" value="1" @checked(old('notify_on_status_change', $setting->notify_on_status_change ?? true))>
                    Otomatis kirim email saat status permohonan diperbarui
                </label>

                <button class="btn" type="submit" style="margin-top:16px;">Simpan Konfigurasi SMTP</button>
            </form>
        </div>

        <div>
            <div class="panel">
                <h2>Uji Kirim Email (Test SMTP)</h2>
                <p class="muted">Kirim email percobaan menggunakan konfigurasi aktif saat ini dan periksa status pengirimannya di tabel log.</p>
                <form method="POST" action="{{ route('admin.smtp.test') }}" class="f">
                    @csrf
                    <label for="test_email">Email Penerima Uji Coba *</label>
                    <input id="test_email" type="email" name="test_email" value="{{ old('test_email', auth()->user()->email) }}" required>
                    <button class="btn warn" type="submit" style="margin-top:12px;">Kirim Email Uji Coba</button>
                </form>
            </div>

            <div class="panel">
                <h2>Ringkasan Pengaturan Cepat (.env)</h2>
                <div class="code-box">
MAIL_MAILER=smtp<br>
MAIL_HOST=smtp.gmail.com<br>
MAIL_PORT=587<br>
MAIL_SCHEME=tls<br>
MAIL_USERNAME=ppid@instansi.go.id<br>
MAIL_PASSWORD=app-password-16-digit<br>
MAIL_FROM_ADDRESS="ppid@instansi.go.id"<br>
MAIL_FROM_NAME="PPID Bappeda Jateng"
                </div>
            </div>
        </div>
    </div>

    <div class="panel">
        <div class="page-head" style="margin-bottom:10px;">
            <h2>Riwayat Pengiriman Email Tracking</h2>
            <form method="GET" action="{{ route('admin.smtp.index') }}" class="filters" style="margin-bottom:0;">
                <select name="status">
                    <option value="">Semua status</option>
                    <option value="sent" @selected($statusFilter === 'sent')>Sent</option>
                    <option value="failed" @selected($statusFilter === 'failed')>Failed</option>
                    <option value="skipped" @selected($statusFilter === 'skipped')>Skipped</option>
                </select>
                <button class="btn sm" type="submit">Filter</button>
            </form>
        </div>
        <div class="tw">
            <table>
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Penerima</th>
                        <th>Subjek</th>
                        <th>Jenis</th>
                        <th>Mailer</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($logs as $log)
                    <tr>
                        <td class="muted">{{ $log->created_at->format('d M Y H:i:s') }}</td>
                        <td>
                            {{ $log->recipient_email }}
                            @if ($log->permohonan)
                                <div class="muted"><a href="{{ route('admin.show', $log->permohonan) }}">{{ $log->permohonan->reg }}</a></div>
                            @endif
                        </td>
                        <td>{{ $log->subject }}</td>
                        <td><span class="badge gray">{{ $log->type }}</span></td>
                        <td class="muted">{{ $log->mailer }}</td>
                        <td><span class="badge {{ $log->status === 'sent' ? 'green' : ($log->status === 'failed' ? 'red' : 'amber') }}">{{ $log->status }}</span></td>
                        <td class="muted">{{ $log->error_message ?: 'OK' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="muted" style="text-align:center;padding:24px;">Belum ada log pengiriman email.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="pager">
            <span class="muted">Menampilkan {{ $logs->firstItem() ?? 0 }} - {{ $logs->lastItem() ?? 0 }} dari {{ $logs->total() }} log</span>
            <nav>
                @if ($logs->previousPageUrl())<a class="btn light sm" href="{{ $logs->previousPageUrl() }}">← Sebelumnya</a>@endif
                @if ($logs->nextPageUrl())<a class="btn light sm" href="{{ $logs->nextPageUrl() }}">Berikutnya →</a>@endif
            </nav>
        </div>
    </div>
@endsection
