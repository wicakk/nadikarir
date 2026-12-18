@props(['t' => 'info'])
@php([$warna, $ikon] = ['ok' => ['border-ok/30 bg-ok/10', 'ok'], 'bad' => ['border-bad/30 bg-bad/10', 'alert'], 'warn' => ['border-warn/30 bg-warn/10', 'alert'], 'info' => ['border-info/30 bg-info/10', 'inbox']][$t] ?? ['border-line bg-raised', 'inbox'])
<div {{ $attributes->class(['flex items-start gap-3 rounded-2xl border p-4 text-sm', $warna]) }}>
<x-icon :n="$ikon" class="mt-0.5 h-5 w-5 shrink-0 text-{{ $t }}"/><div class="min-w-0">{{ $slot }}</div></div>
