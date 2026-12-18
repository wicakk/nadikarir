@props(['judul', 'isi', 'buka' => false])
<details name="profil" @if($buka) open @endif class="group rounded-3xl border border-line bg-surface shadow-card">
<summary class="flex cursor-pointer list-none items-center justify-between gap-3 px-5 py-4 font-bold [&::-webkit-details-marker]:hidden">{{ $judul }}<x-icon n="down" class="h-5 w-5 text-mute transition group-open:rotate-180"/></summary>
<dl class="grid gap-4 border-t border-line px-5 py-4 sm:grid-cols-2">@foreach($isi as $k=>$v)<div><dt class="text-sm text-mute">{{ $k }}</dt><dd class="font-semibold">{{ $v }}</dd></div>@endforeach</dl></details>
