@props(['p', 'f', 'label', 'tipe' => 'text', 'opsi' => null, 'wajib' => false, 'span' => false, 'pilih' => true, 'def' => null, 'min' => null, 'max' => null])
@php
    $nilai = old($f, ($x = $p->$f) instanceof \Carbon\Carbon ? $x->format('Y-m-d') : $x);
    if ($nilai === null) $nilai = $def;
    if ($opsi !== null) $opsi = collect($opsi)->push($nilai)->filter()->unique()->values();
    $kelas = 'mt-1.5 w-full font-normal'.($errors->has($f) ? ' !border-red-400' : '');
@endphp
<label @class(['block text-sm font-semibold', 'sm:col-span-2' => $span])>
    {{ $label }}@if($wajib) <span class="text-red-500">*</span>@endif
    @if($opsi !== null)
    <select name="{{ $f }}" class="{{ $kelas }}" @required($wajib)>
        @if($pilih)<option value="">Pilih</option>@endif
        @foreach($opsi as $o)
        <option value="{{ $o }}" @selected($nilai === $o)>{{ $o }}</option>
        @endforeach
    </select>
    @else
    <input type="{{ $tipe }}"
        name="{{ $f }}"
        value="{{ $nilai }}"
        class="{{ $kelas }}"
        @if($min !== null) min="{{ $min }}" @endif
        @if($max !== null) max="{{ $max }}" @endif
        @required($wajib)>
    @endif
    @error($f)<span class="mt-1 block text-xs font-medium text-red-600">{{ $message }}</span>@enderror
</label>
