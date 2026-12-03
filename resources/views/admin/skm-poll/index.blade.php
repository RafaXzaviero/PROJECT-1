@extends('layouts.admin')
@section('title', 'Rekap SKM & Kelola Polling')
@section('content')
    <div class="page-head">
        <h1>Survey Kepuasan Masyarakat (SKM) &amp; Jajak Pendapat</h1>
    </div>

    <div class="cards">
        <div class="card"><div class="l">Total Responden SKM</div><div class="v">{{ $totalResponden }}</div></div>
        <div class="card"><div class="l">Nilai IKM</div><div class="v">{{ number_format($ikmScore, 2, ',', '.') }}</div></div>
    </div>

    <div class="grid2">
        <div class="panel">
            <h2>Rekap Unsur SKM</h2>
            <table>
                <thead><tr><th>Unsur Pelayanan</th><th>Rata-rata</th><th>Konversi</th></tr></thead>
                <tbody>
                @foreach ($unsurStats as $stat)
                    <tr>
                        <td>{{ $stat['label'] }}</td>
                        <td><strong>{{ number_format($stat['avg'], 2) }}</strong></td>
                        <td><span class="badge blue">{{ $stat['konversi'] }}</span></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <div class="panel">
            <h2>Buat Jajak Pendapat (Polling Sidebar)</h2>
            <form method="POST" action="{{ route('admin.poll.store') }}" class="f">
                @csrf
                <label for="pertanyaan">Pertanyaan Polling *</label>
                <input id="pertanyaan" type="text" name="pertanyaan" required placeholder="Contoh: Bagaimana kualitas layanan PPID?">

                <label>Pilihan Jawaban (minimal 2) *</label>
                <input type="text" name="options[]" required placeholder="Pilihan 1 (mis. Sangat Baik)" style="margin-bottom:6px;">
                <input type="text" name="options[]" required placeholder="Pilihan 2 (mis. Baik)" style="margin-bottom:6px;">
                <input type="text" name="options[]" placeholder="Pilihan 3 (opsional)" style="margin-bottom:6px;">

                <label class="chk">
                    <input type="checkbox" name="is_active" value="1" checked>
                    Langsung aktifkan di sidebar situs
                </label>

                <button type="submit" class="btn" style="margin-top:12px;">Buat Jajak Pendapat</button>
            </form>
        </div>
    </div>

    <div class="panel">
        <h2>Daftar Jajak Pendapat</h2>
        <div class="tw">
            <table>
                <thead><tr><th>Pertanyaan</th><th>Hasil Suara</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                @foreach ($polls as $poll)
                    <tr>
                        <td><strong>{{ $poll->pertanyaan }}</strong></td>
                        <td>
                            @foreach ($poll->options as $opt)
                                <div>{{ $opt->label }}: <strong>{{ $opt->votes_count }}</strong></div>
                            @endforeach
                        </td>
                        <td><span class="badge {{ $poll->is_active ? 'green' : 'gray' }}">{{ $poll->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td>
                            <div class="actions">
                                @if (! $poll->is_active)
                                    <form method="POST" action="{{ route('admin.poll.activate', $poll) }}">@csrf<button type="submit" class="btn sm">Aktifkan</button></form>
                                @endif
                                <form method="POST" action="{{ route('admin.poll.destroy', $poll) }}" onsubmit="return confirm('Hapus polling ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn danger sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
