@extends('layout') @section('isi')
<div class="flex flex-wrap items-start justify-between gap-3"><div><h1 class="text-3xl font-extrabold">Data Perawat</h1><p class="text-slate-500">Kelola biodata, kepegawaian, dan riwayat karier perawat.</p></div>
<div class="flex flex-wrap gap-2"><a class="btn2" href="{{ route('ekspor','perawat') }}">Ekspor Excel</a><a class="btn inline-flex items-center gap-2" href="{{ route('perawat.create') }}"><x-icon n="plus" class="h-4 w-4"/>Tambah Perawat</a></div></div>
<section class="bg-white"><div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-6">
<nav>@foreach(['biodata'=>'Biodata & Kepegawaian','karier'=>'Kesiapan Karier'] as $k=>$t)<a class="tab" href="{{ request()->fullUrlWithQuery(['tab'=>$k,'page'=>1]) }}" @if($tab===$k) aria-current="page" @endif>{{ $t }}</a>@endforeach</nav><span class="chip">{{ $list->total() }} perawat</span></div>
<form class="grid gap-3 p-6 md:grid-cols-3"><input type="hidden" name="tab" value="{{ $tab }}"><input name="q" value="{{ request('q') }}" placeholder="Cari nama, ID, atau NIP" class="md:col-span-1">
<select name="unit"><option value="">Semua Unit</option>@foreach($units as $u)<option @selected(request('unit')===$u)>{{ $u }}</option>@endforeach</select>
<select name="jenjang"><option value="">Semua Jenjang</option>@foreach([...\App\Models\Perawat::JENJANG, ...\App\Models\Perawat::LAIN] as $j)<option @selected(request('jenjang')===$j)>{{ $j }}</option>@endforeach</select></form>
<div class="overflow-x-auto"><table class="w-full whitespace-nowrap text-left text-sm"><thead><tr>@foreach($tab==='karier' ? ['Nama Perawat','Unit','Jenjang','Skor','Jam pelatihan','Masa kerja terpenuhi','Status'] : ['Nama Perawat','Unit','Pendidikan','Jenjang','Nomor STR & SIP','Aksi'] as $h)<th class="p-4">{{ $h }}</th>@endforeach</tr></thead><tbody>
@forelse($list as $p)@php($av=['bg-violet-100 text-violet-700','bg-teal-100 text-teal-700','bg-blue-100 text-blue-700','bg-amber-100 text-amber-700','bg-pink-100 text-pink-700'][$p->id % 5])
<tr><td class="p-4"><a href="{{ route('perawat.show',$p) }}" class="flex items-center gap-3"><span class="grid h-10 w-10 place-items-center rounded-full text-sm font-bold {{ $av }}">{{ collect(explode(' ',$p->nama))->take(2)->map(fn($x)=>mb_substr($x,0,1))->join('') }}</span><span><b class="block">{{ $p->nama }}@if($p->verifikasi === 'menunggu') <span class="chip warn">Perlu verifikasi</span>@endif</b><span class="text-slate-500">{{ $p->nomor_pegawai ?: $p->nip }}</span></span></a></td><td class="p-4">{{ $p->unit }}</td>
@if($tab==='karier')@php($siap=$p->kriteria() && $p->jatuhTempo()->lte(today()) && $p->syaratOk())@php($tunggu=$p->kriteria() && $p->jatuhTempo()->gt(today()))
<td class="p-4"><span class="chip">{{ $p->jenjang }}</span></td><td class="p-4">{{ $p->skor }}</td><td class="p-4">{{ $p->jam_pelatihan }} jam</td><td class="p-4">{{ $p->kriteria() ? $p->jatuhTempo()->locale('id')->translatedFormat('d M Y') : '-' }}</td><td class="p-4"><span class="chip {{ $siap ? 'ok' : ($tunggu ? '' : 'warn') }}">{{ $siap ? 'Siap diusulkan' : ($tunggu ? 'Menunggu masa kerja' : ($p->kriteria() ? 'Perlu dilengkapi' : ($p->jenjang === 'PK V' ? 'Jenjang tertinggi' : (in_array($p->jenjang, \App\Models\Perawat::LAIN) ? 'Di luar jenjang PK' : 'TMT belum diisi')))) }}</span></td>
@else<td class="p-4">{{ $p->pendidikan }}</td><td class="p-4"><span class="chip">{{ $p->jenjang }}</span></td>
<td class="p-4">@if(($p->str_berlaku || $p->str_seumur_hidup) && $p->sip_berlaku)<span class="font-medium text-green-700">✓ Lengkap</span>@else<span class="font-medium text-amber-700">ⓘ {{ !($p->str_berlaku || $p->str_seumur_hidup) && !$p->sip_berlaku ? 'STR & SIP' : (!$p->sip_berlaku ? 'SIP' : 'STR') }} kosong</span>@endif</td>
<td class="p-4"><a class="font-bold text-blue-600" href="{{ route('perawat.edit',$p) }}">Ubah</a>@if($p->verifikasi === 'menunggu')<form method="post" action="{{ route('perawat.verifikasi',$p) }}" class="ml-3 inline">@csrf<button class="font-bold text-amber-700">Verifikasi</button></form>@endif</td>@endif</tr>
@empty<tr><td colspan="7" class="p-8 text-center text-slate-500">Tidak ada data. Ubah kata kunci atau filter.</td></tr>@endforelse</tbody></table></div></section>
{{ $list->links() }}

@if($buka)
@php
    // Data lama menyimpan NIP asli di kolom `nip`; tampilkan di kolom "NIP / Nomor pegawai" bila masih kosong (hanya tampilan, tersimpan saat form disimpan).
    if ($p->exists && ! $p->nomor_pegawai && preg_match('/^\d{8,}$/', (string) $p->nip)) $p->nomor_pegawai = $p->nip;
@endphp
<div class="fixed inset-0 z-[60] flex items-start justify-center overflow-y-auto bg-slate-900/50 p-4 backdrop-blur-sm sm:items-center" role="dialog" aria-modal="true" aria-labelledby="judulModal">
<div class="w-full max-w-2xl rounded-2xl bg-white shadow-2xl">
<div class="flex items-center justify-between px-6 py-4"><h2 id="judulModal" class="text-lg font-extrabold">{{ $p->exists ? 'Ubah Perawat' : 'Tambah Perawat' }}@if($p->exists)<span class="text-sm font-normal text-slate-500"> · {{ $p->nomor_pegawai ?: $p->nip }}</span>@endif</h2><a href="{{ route('perawat.index') }}" class="text-2xl leading-none text-slate-500" aria-label="Tutup">×</a></div>
<form method="post" action="{{ $p->exists ? route('perawat.update', $p) : route('perawat.store') }}">@csrf @if($p->exists) @method('PUT') @endif
<div class="border-b border-slate-100 px-6"><button type="button" class="tab" data-tab="biodata">Biodata</button><button type="button" class="tab" data-tab="karier">Data karier</button><button type="button" class="tab" data-tab="riwayat">Riwayat</button></div>
<div class="max-h-[62vh] overflow-y-auto overflow-x-hidden px-6 py-5">
<div data-panel="biodata"><p class="mb-5 rounded-xl bg-blue-50 p-3 text-sm text-slate-700">Isi data dengan benar. Kolom bertanda * wajib diisi.</p>
<h3 class="mb-3 font-bold">Identitas perawat</h3><div class="grid gap-4 md:grid-cols-2">
<x-field f="nama" label="Nama lengkap" :p="$p" req/>
<x-field f="jenis_kelamin" label="Jenis kelamin" :p="$p" :opts="['Laki-laki','Perempuan']"/><x-field f="tempat_lahir" label="Tempat lahir" :p="$p"/>
<x-field f="tanggal_lahir" label="Tanggal lahir" type="date" :p="$p"/><x-field f="telepon" label="No. telepon" type="tel" :p="$p"/><x-field f="email" label="Email" type="email" :p="$p" span/></div>
<h3 class="mb-3 mt-6 font-bold">Kepegawaian</h3><div class="grid gap-4 md:grid-cols-2">
<x-field f="nomor_pegawai" label="NIP / Nomor pegawai" :p="$p"/><x-field f="status_kepegawaian" label="Status kepegawaian" :p="$p" :opts="\App\Models\Perawat::STATUS"/>
<x-field f="unit" label="Unit kerja" :p="$p" :opts="$unitMaster"/><x-field f="jabatan" label="Jabatan" :p="$p" :opts="\App\Models\Perawat::JABATAN"/>
<x-field f="tanggal_mulai" label="Tanggal mulai bekerja" type="date" :p="$p"/><x-field f="pendidikan" label="Pendidikan terakhir" :p="$p" :opts="$pendMaster"/></div>
<h3 class="mb-3 mt-6 font-bold">Masa berlaku dokumen</h3><div class="grid gap-4 md:grid-cols-2">
<x-field f="nomor_str" label="Nomor STR" :p="$p"/><x-field id="wrapStr" f="str_berlaku" label="STR berlaku sampai" type="date" :p="$p"/>
<label class="flex items-center gap-2 text-sm font-bold md:col-start-2"><input type="checkbox" name="str_seumur_hidup" value="1" @checked(old('str_seumur_hidup', $p->str_seumur_hidup))> STR seumur hidup</label>
<x-field f="nomor_sip" label="Nomor SIP" :p="$p"/><x-field f="sip_berlaku" label="SIP berlaku sampai" type="date" :p="$p"/></div>
<p class="mt-3 text-sm text-slate-500">Kosongkan tanggal jika belum diketahui. Pilih STR seumur hidup jika sesuai.</p><a href="#" data-ke="karier" class="mt-3 inline-block font-bold text-blue-600">Lanjut ke data karier</a></div>
<div data-panel="karier" hidden><div class="grid gap-4 md:grid-cols-2">
<x-field f="jenjang" label="Jenjang saat ini" :p="$p" :opts="[...\App\Models\Perawat::JENJANG, ...\App\Models\Perawat::LAIN]"/><x-field f="kompetensi" label="Status kompetensi" :p="$p" :opts="['Kompeten','Perlu asesmen','Kedaluwarsa']"/>
<x-field f="skor" label="Skor asesmen (0–100)" type="number" :p="$p"/><x-field f="jam_pelatihan" label="Jam pelatihan" type="number" :p="$p"/>
<x-field f="tmt_jenjang" label="TMT jenjang" type="date" :p="$p"/>
<label class="flex items-center gap-2 text-sm font-bold md:self-end md:pb-2"><input type="checkbox" name="berkas_lengkap" value="1" @checked(old('berkas_lengkap', $p->berkas_lengkap))> Berkas lengkap</label></div></div>
<div data-panel="riwayat" hidden>@if($p->exists && $p->pengajuan->count())<ul class="divide-y">@foreach($p->pengajuan as $a)<li class="flex justify-between gap-3 py-3 text-sm"><span>Pengajuan kenaikan jenjang</span><span><span class="chip {{ $a->tahap >= 5 ? 'ok' : '' }}">{{ \App\Models\Pengajuan::TAHAP[$a->tahap] ?? 'Selesai' }}</span> <span class="text-slate-500">{{ $a->created_at->format('d/m/Y') }}</span></span></li>@endforeach</ul>
@else<p class="py-8 text-center text-slate-500">{{ $p->exists ? 'Belum ada riwayat pengajuan.' : 'Riwayat karier akan muncul setelah perawat disimpan.' }}</p>@endif</div></div>
<div class="flex justify-end gap-3 border-t border-slate-100 px-6 py-4"><a href="{{ route('perawat.index') }}" class="btn2">Batal</a><button class="btn">Simpan Perawat</button></div></form></div></div>
<script>
(()=>{const tabs=[...document.querySelectorAll('[data-tab]')],panels=[...document.querySelectorAll('[data-panel]')];
const buka=n=>{tabs.forEach(t=>{const on=t.dataset.tab===n;t.toggleAttribute('aria-current',on)});panels.forEach(p=>p.hidden=p.dataset.panel!==n)};
tabs.forEach(t=>t.onclick=()=>buka(t.dataset.tab));document.querySelectorAll('[data-ke]').forEach(a=>a.onclick=e=>{e.preventDefault();buka(a.dataset.ke)});
const e=document.querySelector('[data-panel] .err');buka(e?e.closest('[data-panel]').dataset.panel:'biodata');
addEventListener('keydown',x=>{if(x.key==='Escape'&&!document.getElementById('pal').classList.contains('flex'))location.href=@json(route('perawat.index'))});
const s=document.querySelector('[name=str_seumur_hidup]'),t=document.querySelector('[name=str_berlaku]'),w=document.getElementById('wrapStr'),u=()=>{w.hidden=s.checked;t.disabled=s.checked};s.onchange=u;u();})();
</script>
@endif
@endsection