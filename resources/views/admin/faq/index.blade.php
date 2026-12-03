@extends('layouts.admin')
@section('title', 'Kelola FAQ')
@section('content')
    <div class="page-head">
        <h1>Kelola Pertanyaan &amp; Jawaban (FAQ)</h1>
        <a class="btn" href="{{ route('admin.faq.create') }}">+ Tambah FAQ</a>
    </div>

    <div class="panel">
        <div class="tw">
            <table>
                <thead>
                    <tr>
                        <th>Urutan</th>
                        <th>Kategori</th>
                        <th>Pertanyaan &amp; Jawaban</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($items as $faq)
                    <tr>
                        <td>{{ $faq->urutan }}</td>
                        <td><span class="badge blue">{{ $faq->kategori }}</span></td>
                        <td><strong>{{ $faq->pertanyaan }}</strong><div class="muted">{{ \Illuminate\Support\Str::limit($faq->jawaban, 100) }}</div></td>
                        <td><span class="badge {{ $faq->is_active ? 'green' : 'amber' }}">{{ $faq->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td>
                            <div class="actions">
                                <a class="btn light sm" href="{{ route('admin.faq.edit', $faq) }}">Edit</a>
                                <form method="POST" action="{{ route('admin.faq.destroy', $faq) }}" onsubmit="return confirm('Hapus FAQ ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn danger sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="muted" style="text-align:center;padding:24px;">Belum ada FAQ.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
