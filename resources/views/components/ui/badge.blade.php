@props(['t' => 'neutral'])
@php($warna = ['ok' => 'bg-ok/15 text-ok', 'warn' => 'bg-warn/15 text-warn', 'bad' => 'bg-bad/15 text-bad', 'info' => 'bg-info/15 text-info', 'brand' => 'bg-brand/15 text-brand-ink', 'neutral' => 'bg-raised text-mute'][$t] ?? 'bg-raised text-mute')
<span {{ $attributes->class(['inline-flex items-center gap-1.5 rounded-md px-2.5 py-1 text-xs font-semibold', $warna]) }}><span class="h-1.5 w-1.5 rounded-full bg-current" aria-hidden="true"></span>{{ $slot }}</span>
