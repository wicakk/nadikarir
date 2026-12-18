@props(['list'])

<x-ui.table :head="['Perawat', 'Unit', 'Skor asesmen', 'Jam pelatihan', 'Jenjang', 'Kompetensi', 'Aksi']">
    @forelse($list as $p)
        @php
            $k = $p->kriteria();
            $ke = array_search($p->jenjang, \App\Models\Perawat::JENJANG) + 1;
        @endphp
        <tr>
            <td>
                <div class="flex items-center gap-3">
                    <button type="button" data-buka="detail-{{ $p->id }}" aria-expanded="false" aria-controls="detail-{{ $p->id }}" aria-label="Detail dokumen {{ $p->nama }}" class="grid h-7 w-7 place-items-center rounded-md text-mute aria-expanded:rotate-180">
                        <x-icon n="down" class="h-4 w-4" />
                    </button>
                    <div>
                        <b class="block">{{ $p->nama }}</b>
                        <span class="text-xs text-mute">{{ $p->nip }}</span>
                    </div>
                </div>
            </td>
            <td>{{ $p->unit }}</td>
            <td><x-ui.meter :nilai="(int) $p->skor" :target="$k?->nilai" /></td>
            <td><x-ui.meter :nilai="(int) $p->jam_pelatihan" :target="$k?->jam" satuan="jam" /></td>
            <td>
                <div class="relative h-11 w-11" title="{{ $p->jenjang }}">
                    <svg viewBox="0 0 36 36" class="h-full w-full -rotate-90" aria-hidden="true">
                        <circle cx="18" cy="18" r="15.9" fill="none" stroke-width="3" style="stroke: rgb(var(--line))" />
                        <circle cx="18" cy="18" r="15.9" fill="none" stroke-width="3" pathLength="5" stroke-dasharray="{{ $ke }} 5" style="stroke: rgb(var(--brand))" />
                    </svg>
                    <span class="absolute inset-0 grid place-items-center text-xs font-bold text-brand-ink">{{ $ke }}/5</span>
                </div>
            </td>
            <td><x-ui.status jenis="kompetensi" :nilai="$p->kompetensi" /></td>
            <td><x-ui.button :href="route('perawat.show', $p)" v="soft">Lihat profil</x-ui.button></td>
        </tr>
        <tr id="detail-{{ $p->id }}" class="detail hidden">
            <td colspan="7">
                <dl class="flex flex-wrap gap-x-12 gap-y-3 pl-10">
                    @foreach(['STR' => $p->str_berlaku, 'SIP' => $p->sip_berlaku] as $jenis => $tgl)
                        <div class="flex items-center gap-3">
                            <dt class="font-bold">{{ $jenis }}</dt>
                            <dd>{{ $tgl?->format('d-m-Y') ?? '-' }}</dd>
                            <dd><x-ui.status jenis="dokumen" :nilai="! $tgl ? 'kosong' : ($tgl->lt(today()) ? 'lewat' : ($tgl->lte(today()->addDays(90)) ? 'habis' : 'berlaku'))" /></dd>
                        </div>
                    @endforeach
                    <div class="flex items-center gap-3"><dt class="font-bold">Berkas</dt><dd>{{ $p->berkas_lengkap ? 'Lengkap' : 'Belum lengkap' }}</dd></div>
                </dl>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="7">
                <x-ui.empty i="users" judul="Tidak ada data" ket="Ubah kata kunci atau unit." />
            </td>
        </tr>
    @endforelse
</x-ui.table>
