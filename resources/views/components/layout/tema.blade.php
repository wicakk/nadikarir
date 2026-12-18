<div class="relative" id="tema-wrap">
<button type="button" id="tema-btn" aria-haspopup="menu" aria-expanded="false" aria-label="Pilih tema tampilan" class="grid h-10 w-10 place-items-center rounded-full text-mute transition">
<x-icon n="sun" class="h-5 w-5 dark:hidden"/><x-icon n="moon" class="hidden h-5 w-5 dark:block"/></button>
<div id="tema-menu" role="menu" class="absolute right-0 top-12 z-50 hidden w-44 rounded-2xl border border-line bg-surface p-2 shadow-xl">
@foreach([['light','Terang','sun'],['dark','Gelap','moon'],['system','Sistem','monitor']] as [$k,$t,$i])
<button type="button" role="menuitemradio" data-tema="{{ $k }}" aria-checked="false" class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm text-mute transition aria-checked:bg-brand/15 aria-checked:font-semibold aria-checked:text-brand-ink"><x-icon :n="$i" class="h-4 w-4"/>{{ $t }}</button>
@endforeach
</div></div>
