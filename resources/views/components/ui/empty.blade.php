@props(['i' => 'inbox', 'judul', 'ket' => null])
<div class="flex flex-col items-center gap-2 px-4 py-12 text-center"><span class="grid h-14 w-14 place-items-center rounded-2xl bg-raised text-mute"><x-icon :n="$i" class="h-7 w-7"/></span>
<p class="font-semibold">{{ $judul }}</p>@if($ket)<p class="max-w-sm text-sm text-mute">{{ $ket }}</p>@endif{{ $slot }}</div>
