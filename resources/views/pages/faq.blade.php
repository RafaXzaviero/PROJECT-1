@extends('layouts.app', ['active' => 'faq'])
@section('title', 'Pertanyaan & Jawaban (FAQ)')
@section('content')
    <div class="panel-header"><h3>Pertanyaan &amp; Jawaban (FAQ)</h3></div>
    <p class="panel-desc">Daftar pertanyaan yang paling sering diajukan seputar layanan keterbukaan informasi publik PPID Bappeda Provinsi Jawa Tengah.</p>

    @forelse ($faqGroups as $kategori => $items)
        <h4 class="sub-title">{{ $kategori }}</h4>
        @foreach ($items as $faq)
            <details class="faq-item" @if ($loop->parent->first && $loop->first) open @endif>
                <summary>{{ $faq->pertanyaan }}</summary>
                <div class="faq-body">{!! nl2br(e($faq->jawaban)) !!}</div>
            </details>
        @endforeach
    @empty
        <p class="panel-desc">Belum ada data FAQ.</p>
    @endforelse
@endsection
