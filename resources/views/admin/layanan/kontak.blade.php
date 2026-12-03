@extends('layouts.admin')
@section('title', 'Pesan Kontak Masuk')
@section('content')
    <div class="page-head">
        <h1>Kotak Masuk Pesan Kontak</h1>
    </div>

    <div class="panel">
        <div class="tw">
            <table>
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Pengirim</th>
                        <th>Subjek &amp; Pesan</th>
                        <th>Status &amp; Catatan</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($items as $row)
                    <tr>
                        <td class="muted">{{ $row->created_at?->format('d M Y H:i') }}</td>
                        <td>
                            <strong>{{ $row->nama }}</strong>
                            <div class="muted">{{ $row->email }}</div>
                            @if ($row->telepon)<div class="muted">{{ $row->telepon }}</div>@endif
                        </td>
                        <td style="max-width:340px;">
                            <strong>{{ $row->subjek }}</strong>
                            <div class="muted">{{ $row->pesan }}</div>
                        </td>
                        <td style="min-width:250px;">
                            <form method="POST" action="{{ route('admin.kontak.update', $row) }}" class="f">
                                @csrf @method('PUT')
                                <select name="status" required style="margin-bottom:6px;">
                                    @foreach (['baru', 'dibaca', 'dibalas'] as $s)
                                        <option value="{{ $s }}" @selected($row->status === $s)>{{ ucfirst($s) }}</option>
                                    @endforeach
                                </select>
                                <textarea name="catatan_admin" rows="2" placeholder="Catatan tindak lanjut...">{{ $row->catatan_admin }}</textarea>
                                <button type="submit" class="btn sm" style="margin-top:8px;">Simpan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="muted" style="text-align:center;padding:24px;">Belum ada pesan kontak.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
