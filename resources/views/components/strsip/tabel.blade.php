@props(['list'])

<x-ui.table :head="['Perawat / Unit', 'Dokumen', 'Berlaku sampai', 'Sisa waktu', 'Status', 'Aksi']">
    @forelse($list as $d)
        <tr>
            <td>
                <b>{{ $d->p->nama }}</b><br>
                <span class="text-mute">{{ $d->p->nip }}, {{ $d->p->unit }}</span>
            </td>
            <td><x-ui.badge t="brand">{{ $d->jenis }}</x-ui.badge></td>
            <td>{{ $d->tgl?->format('d-m-Y') ?? '-' }}</td>
            <td>
                @if($d->tgl)
                    @php($sisa = (int) today()->diffInDays($d->tgl))
                    @if($sisa < 0)
                        <span class="font-semibold text-bad">Lewat {{ abs($sisa) }} hari</span>
                    @else
                        <x-ui.meter :nilai="$sisa" :target="365" satuan="hari" :warna="['lewat' => 'bg-bad', 'habis' => 'bg-warn'][$d->status] ?? 'bg-ok'" />
                    @endif
                @else
                    <span class="text-mute">Belum diisi</span>
                @endif
            </td>
            <td><x-ui.status jenis="dokumen" :nilai="$d->status" /></td>
            <td>
                <a href="{{ route('perawat.edit', $d->p) }}" class="inline-flex items-center gap-1.5 font-semibold text-brand-ink">
                    <x-icon n="edit" class="h-4 w-4" /> Perbarui
                </a>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="6">
                <x-ui.empty i="shield" judul="Tidak ada dokumen" ket="Tidak ada dokumen pada filter ini." />
            </td>
        </tr>
    @endforelse
</x-ui.table>
