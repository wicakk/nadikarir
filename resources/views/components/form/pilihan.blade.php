@props(['p', 'nama', 'opsi'])
<label class="block text-sm font-medium">{{ ucfirst($nama) }}<select name="{{ $nama }}" class="input mt-1.5 font-normal">@foreach($opsi as $v)<option @selected(old($nama,$p->$nama)===$v)>{{ $v }}</option>@endforeach</select></label>
