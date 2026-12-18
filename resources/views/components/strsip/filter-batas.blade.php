@props(['batas'])
<div class="flex flex-wrap items-center gap-3"><span class="text-sm text-mute">Batas pengingat</span>
<div class="inline-flex rounded-xl border border-line bg-surface p-1" role="group" aria-label="Batas pengingat">@foreach([30,60,90,180] as $b)<a aria-pressed="{{ $b===$batas ? 'true' : 'false' }}" @class(['rounded-lg px-4 py-2 text-sm font-semibold transition','bg-brand text-white shadow-sm'=>$b===$batas,'text-mute'=>$b!==$batas]) href="{{ request()->fullUrlWithQuery(['batas'=>$b,'page'=>1]) }}">{{ $b }} hari</a>@endforeach</div></div>
