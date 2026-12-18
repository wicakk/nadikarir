@props(['kini', 'tgl', 'siap'])
<div class="grid gap-5 sm:grid-cols-3">
<x-ui.stat label="Siap hari ini" :nilai="$kini" i="ok" t="ok" />
<x-ui.stat :label="'Siap pada '.$tgl->format('d-m-Y')" :nilai="$siap->count()" i="calendar" t="brand" />
<x-ui.stat label="Selisih kandidat" :nilai="($siap->count() - $kini) > 0 ? '+'.($siap->count() - $kini) : ($siap->count() - $kini)" i="trend" t="info" />
</div>
