@props(['layak'])
<x-ui.card judul="Buat pengajuan baru"><form method="post" action="{{ route('pengajuan.store') }}" class="grid gap-4">@csrf
<select name="perawat_id" required aria-label="Perawat" class="input"><option value="">Pilih perawat yang memenuhi syarat</option>@foreach($layak as $p)<option value="{{ $p->id }}">{{ $p->nama }} ({{ $p->jenjang }})</option>@endforeach</select>
<textarea name="alasan" required maxlength="500" rows="3" placeholder="Alasan pengajuan" aria-label="Alasan pengajuan" class="input">{{ old('alasan') }}</textarea>
<div><x-ui.button i="arrow">Kirim pengajuan</x-ui.button></div></form></x-ui.card>
