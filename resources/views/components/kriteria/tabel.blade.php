@props(['list'])
<form method="post" action="{{ route('kriteria.simpan') }}" class="space-y-5">@csrf @method('PUT')
<x-ui.table :head="['Jenjang','Masa minimal (bulan)','Nilai minimal','Pelatihan minimal (jam)','Wajib lulus asesmen']">
@foreach($list as $k)
<tr class="transition"><td class="font-bold">{{ $k->dari }} <x-icon n="arrow" class="mx-1 inline h-4 w-4 text-mute"/><span class="text-brand-ink">{{ $k->ke }}</span></td>
@foreach(['bulan','nilai','jam'] as $f)<td><input type="number" required class="input w-28" name="k[{{ $k->id }}][{{ $f }}]" value="{{ $k->$f }}" aria-label="{{ $f }} {{ $k->dari }}"></td>@endforeach
<td><input type="checkbox" class="h-5 w-5 rounded accent-brand" name="k[{{ $k->id }}][asesmen]" value="1" aria-label="Wajib lulus asesmen {{ $k->dari }}" @checked($k->asesmen)></td></tr>
@endforeach
</x-ui.table>
<x-ui.button i="check">Simpan kriteria</x-ui.button></form>
