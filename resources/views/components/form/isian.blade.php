@props(['p', 'nama', 'label', 'tipe' => 'text'])
<label class="block text-sm font-medium">{{ $label }}<input type="{{ $tipe }}" name="{{ $nama }}" value="{{ old($nama, $tipe==='date' ? $p->$nama?->format('Y-m-d') : $p->$nama) }}" class="input mt-1.5 font-normal"></label>
