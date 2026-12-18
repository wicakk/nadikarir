@if ($paginator->hasPages())
<nav role="navigation" aria-label="Halaman" class="flex flex-wrap items-center justify-between gap-3 text-sm">
<p class="text-mute">Menampilkan <b class="text-ink">{{ $paginator->firstItem() }}</b> sampai <b class="text-ink">{{ $paginator->lastItem() }}</b> dari <b class="text-ink">{{ $paginator->total() }}</b> data</p>
<div class="flex flex-wrap items-center gap-1">
@if ($paginator->onFirstPage())
<span aria-disabled="true" class="grid h-10 w-10 place-items-center rounded-xl text-mute/40"><x-icon n="left" class="h-4 w-4"/></span>
@else
<a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya" class="grid h-10 w-10 place-items-center rounded-xl border border-line bg-surface text-mute transition"><x-icon n="left" class="h-4 w-4"/></a>
@endif
@foreach ($elements as $element)
@if (is_string($element))<span class="px-2 text-mute">{{ $element }}</span>@endif
@if (is_array($element))
@foreach ($element as $page => $url)
@if ($page == $paginator->currentPage())
<span aria-current="page" class="grid h-10 min-w-10 place-items-center rounded-xl bg-brand px-3 font-semibold text-white">{{ $page }}</span>
@else
<a href="{{ $url }}" aria-label="Ke halaman {{ $page }}" class="grid h-10 min-w-10 place-items-center rounded-xl border border-line bg-surface px-3 text-mute transition">{{ $page }}</a>
@endif
@endforeach
@endif
@endforeach
@if ($paginator->hasMorePages())
<a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya" class="grid h-10 w-10 place-items-center rounded-xl border border-line bg-surface text-mute transition"><x-icon n="right" class="h-4 w-4"/></a>
@else
<span aria-disabled="true" class="grid h-10 w-10 place-items-center rounded-xl text-mute/40"><x-icon n="right" class="h-4 w-4"/></span>
@endif
</div></nav>
@endif
