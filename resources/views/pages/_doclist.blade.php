<div class="doc-list">
    @forelse ($dokumen as $d)
        @php($href = $d->download_href)
        <div class="doc-item">
            <div class="doc-info">
                <span class="doc-badge">{{ $d->badge }}</span>
                <span class="doc-title">{{ $d->judul }}</span>
            </div>
            @if ($href)
                <a class="doc-action" href="{{ $href }}" @if (str_starts_with($href, 'http')) target="_blank" rel="noopener" @endif>{{ $d->tombol }}</a>
            @else
                <span class="doc-action disabled" title="Berkas belum diunggah">Belum tersedia</span>
            @endif
        </div>
    @empty
        <p class="panel-desc">Belum ada dokumen.</p>
    @endforelse
</div>
