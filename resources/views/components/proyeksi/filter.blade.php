@props(['tgl', 'units'])
<x-ui.card><form class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4 xl:items-end">
<label class="block text-sm font-medium">Tanggal proyeksi<input type="date" name="tanggal" value="{{ $tgl->format('Y-m-d') }}" class="input mt-1.5 font-normal"></label>
<label class="block text-sm font-medium">Skenario<select name="skenario" class="input mt-1.5 font-normal"><option value="">Sesuai data saat ini</option><option value="lengkap" @selected(request('skenario')==='lengkap')>Semua syarat non-masa kerja dipenuhi</option></select></label>
<label class="block text-sm font-medium">Unit<x-ui.select-unit :units="$units" class="mt-1.5 font-normal" /></label>
<div><x-ui.button i="trend">Simulasikan</x-ui.button></div></form></x-ui.card>
