@props(['units'])
<x-ui.card><form class="flex flex-col gap-3 sm:flex-row">
<x-form.cari nama="q" placeholder="Cari nama" class="flex-1" />
<x-ui.select-unit :units="$units" class="sm:w-56" />
<x-ui.button i="search">Cari</x-ui.button></form></x-ui.card>
