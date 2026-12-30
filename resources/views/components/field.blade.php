@props(['f', 'label', 'p', 'type' => 'text', 'req' => false, 'opts' => null, 'span' => false])
@php($v = old($f, $p->{$f} ?? null))
@php($v = $v instanceof \DateTimeInterface ? $v->format('Y-m-d') : $v)
<label {{ $attributes->class(['min-w-0 text-sm font-bold', 'md:col-span-2' => $span]) }}>{{ $label }}@if($req) *@endif
@if($opts !== null)<select name="{{ $f }}" class="mt-1 w-full min-w-0 font-normal @error($f) err @enderror"><option value="">Pilih</option>@foreach($opts as $o)<option @selected((string) $v === (string) $o)>{{ $o }}</option>@endforeach</select>
@else<input type="{{ $type }}" name="{{ $f }}" value="{{ $v }}" @if($type === 'number') min="0" @endif class="mt-1 w-full min-w-0 font-normal @error($f) err @enderror">@endif
@error($f)<span class="block text-xs font-normal text-red-600">{{ $message }}</span>@enderror</label>
