@props(['href' => null, 'v' => 'primary', 'i' => null])
@php
$warna = ['primary' => 'bg-brand text-white shadow-md shadow-brand/30', 'soft' => 'bg-brand/15 text-brand-ink', 'ghost' => 'border border-line bg-surface text-ink', 'ok' => 'bg-ok text-on-tone'][$v] ?? '';
$kelas = 'inline-flex items-center justify-center gap-2 rounded-lg px-5 py-2.5 text-sm font-semibold transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand '.$warna;
@endphp
@if($href)
<a href="{{ $href }}" {{ $attributes->merge(['class' => $kelas]) }}>@if($i)<x-icon :n="$i" class="h-4 w-4"/>@endif{{ $slot }}</a>
@else
<button {{ $attributes->merge(['class' => $kelas, 'type' => 'submit']) }}>@if($i)<x-icon :n="$i" class="h-4 w-4"/>@endif{{ $slot }}</button>
@endif
