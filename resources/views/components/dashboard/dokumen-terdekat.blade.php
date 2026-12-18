@props(['list'])

<section>
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h2 class="text-lg font-bold">Dokumen terdekat jatuh tempo</h2>
            <p class="text-sm text-mute">Lima STR atau SIP dengan masa berlaku paling dekat.</p>
        </div>
        <x-ui.button :href="route('strsip')" v="ghost">Semua dokumen</x-ui.button>
    </div>

    <x-ui.table class="mt-2" :head="['Perawat', 'Dokumen', 'Berlaku sampai', 'Sisa waktu', 'Status', 'Aksi']">
        @forelse($list as $d)
            @php
                $sisa = (int) today()->diffInDays($d->tgl, false);
                $status = $sisa < 0 ? 'lewat' : ($sisa <= 90 ? 'habis' : 'berlaku');
            @endphp
            <tr>
                <td>
                    <b class="block">{{ $d->p->nama }}</b>
                    <span class="text-xs text-mute">{{ $d->p->nip }}, {{ $d->p->unit }}</span>
                </td>
                <td><x-ui.badge t="brand">{{ $d->jenis }}</x-ui.badge></td>
                <td>{{ $d->tgl->format('d-m-Y') }}</td>
                <td>
                    @if($sisa < 0)
                        <span class="font-semibold text-bad">Lewat {{ abs($sisa) }} hari</span>
                    @else
                        <x-ui.meter :nilai="$sisa" :target="365" satuan="hari" :warna="$status === 'habis' ? 'bg-warn' : 'bg-ok'" />
                    @endif
                </td>
                <td><x-ui.status jenis="dokumen" :nilai="$status" /></td>
                <td><x-ui.button :href="route('perawat.edit', $d->p)" v="soft">Perbarui</x-ui.button></td>
            </tr>
        @empty
            <tr><td colspan="6"><x-ui.empty i="shield" judul="Belum ada tanggal dokumen" ket="Isi masa berlaku STR dan SIP pada data perawat." /></td></tr>
        @endforelse
    </x-ui.table>
</section>
