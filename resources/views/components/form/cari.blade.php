@props(['nama' => 'q', 'placeholder' => 'Cari...'])
<label {{ $attributes->class(['relative block']) }}><span class="sr-only">{{ $placeholder }}</span><x-icon n="search" class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-mute"/>
<input type="search" name="{{ $nama }}" value="{{ request($nama) }}" placeholder="{{ $placeholder }}" class="input py-3.5 pl-11 text-base"></label>
