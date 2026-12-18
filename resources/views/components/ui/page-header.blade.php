@props(['judul', 'ket' => null])
<div class="flex flex-wrap items-end justify-between gap-3"><div class="min-w-0"><h1 class="text-2xl font-extrabold tracking-tight">{{ $judul }}</h1>@if($ket)<p class="mt-1 text-sm text-mute">{{ $ket }}</p>@endif</div>
@isset($aksi)<div class="flex flex-wrap items-center gap-2">{{ $aksi }}</div>@endisset</div>
