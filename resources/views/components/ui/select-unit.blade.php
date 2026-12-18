@props(['units'])
<select name="unit" aria-label="Unit" {{ $attributes->class(['input']) }}><option value="">Semua unit</option>@foreach($units as $u)<option @selected(request('unit')===$u)>{{ $u }}</option>@endforeach</select>
