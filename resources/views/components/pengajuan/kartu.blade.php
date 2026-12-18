@props(['a'])

@php($selesai = $a->tahap >= 5)

<x-ui.card>
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div class="min-w-0">
            <h2 class="font-bold">{{ $a->perawat->nama }}</h2>
            <p class="mt-1 text-sm text-mute">{{ $a->alasan }}</p>
        </div>

        @if($selesai)
            <x-ui.badge t="ok">Selesai</x-ui.badge>
        @else
            <x-ui.badge t="warn">Tahap {{ $a->tahap + 1 }} dari 5</x-ui.badge>
        @endif
    </div>

    <ol class="my-5 grid gap-3 md:grid-cols-5">
        @foreach($a::TAHAP as $i => $nama)
            <x-pengajuan.langkah :no="$i + 1" :nama="$nama"
                                 :selesai="$i < $a->tahap" :berjalan="$i == $a->tahap" />
        @endforeach
    </ol>

    @unless($selesai)
        <form method="post" action="{{ route('pengajuan.setujui', $a) }}">
            @csrf
            @method('PATCH')
            <x-ui.button v="soft" i="check">Setujui tahap ini</x-ui.button>
        </form>
    @endunless
</x-ui.card>
