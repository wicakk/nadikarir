{{-- Bar pagination untuk semua daftar. Didaftarkan di AppServiceProvider. --}}
@if($paginator->total() > 0)
    @php($kotak = 'grid h-9 min-w-9 place-items-center rounded-lg border px-3 text-sm font-semibold')
    <nav aria-label="Halaman" class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-line bg-surface px-5 py-3">
        <p class="text-sm text-mute">Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} data</p>

        <div class="flex flex-wrap items-center gap-1.5">
            @if($paginator->onFirstPage())
                <span class="{{ $kotak }} border-line text-mute opacity-50">Sebelumnya</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="{{ $kotak }} border-line text-ink">Sebelumnya</a>
            @endif

            @foreach($elements as $elemen)
                @if(is_string($elemen))
                    <span class="px-1 text-mute">{{ $elemen }}</span>
                @else
                    @foreach($elemen as $no => $url)
                        @if($no == $paginator->currentPage())
                            <span aria-current="page" class="{{ $kotak }} border-brand bg-brand text-white">{{ $no }}</span>
                        @else
                            <a href="{{ $url }}" class="{{ $kotak }} border-line text-ink">{{ $no }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="{{ $kotak }} border-line text-ink">Berikutnya</a>
            @else
                <span class="{{ $kotak }} border-line text-mute opacity-50">Berikutnya</span>
            @endif
        </div>
    </nav>
@endif
