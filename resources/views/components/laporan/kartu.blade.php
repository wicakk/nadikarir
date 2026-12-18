@props(['jenis', 'judul'])
<x-ui.card><div class="flex items-center gap-4">
<span class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-brand/15 text-brand-ink"><x-icon n="file" class="h-6 w-6"/></span>
<b class="min-w-0 flex-1">{{ $judul }}</b>
<x-ui.button :href="route('ekspor', $jenis)" v="soft" i="download">Unduh Excel</x-ui.button></div></x-ui.card>
