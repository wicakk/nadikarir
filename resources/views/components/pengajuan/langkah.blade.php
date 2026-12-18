@props(['no', 'nama', 'selesai' => false, 'berjalan' => false])

<li class="flex items-center gap-3 md:flex-col md:items-start">
    <span @class([
        'grid h-9 w-9 shrink-0 place-items-center rounded-full text-sm font-bold',
        'bg-ok text-on-tone' => $selesai,
        'bg-brand text-white ring-4 ring-brand/25' => $berjalan,
        'bg-raised text-mute' => ! $selesai && ! $berjalan,
    ])>
        @if($selesai) <x-icon n="check" class="h-4 w-4" /> @else {{ $no }} @endif
    </span>

    <span @class(['text-sm', 'font-bold' => $berjalan, 'text-mute' => ! $selesai && ! $berjalan])>{{ $nama }}</span>
</li>
