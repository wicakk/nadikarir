@props(['status', 'batas', 'units'])
<x-ui.card><form class="flex flex-col gap-3 sm:flex-row"><input type="hidden" name="status" value="{{ $status }}"><input type="hidden" name="batas" value="{{ $batas }}">
<x-form.cari nama="q" placeholder="Cari nama atau NIP" class="flex-1" />
<select name="jenis" aria-label="Jenis dokumen" class="input sm:w-48"><option value="">Semua dokumen</option>@foreach(['STR','SIP'] as $j)<option @selected(request('jenis')===$j)>{{ $j }}</option>@endforeach</select>
<x-ui.select-unit :units="$units" class="sm:w-56" /><x-ui.button>Terapkan</x-ui.button></form></x-ui.card>
