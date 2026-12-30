@extends('layout') @section('isi')
<div><h1 class="text-3xl font-extrabold">Import Master Data</h1><p class="text-slate-500">Impor data dari Excel (.xlsx). Satu sheet untuk satu master, diproses berurutan.</p></div>
<section class="bg-white p-6"><div class="grid gap-4 lg:grid-cols-2"><label class="text-sm font-bold">Master Data<select id="pilihMaster" class="mt-1 w-full font-normal"><option value="semua">Semua sheet ({{ count($master) }} master)</option>@foreach($master as $k => $m)<option value="{{ $k }}">{{ $m['label'] }}</option>@endforeach</select></label>
<div class="flex flex-wrap items-end gap-2 lg:justify-end"><a id="tpl" class="btn2 text-blue-600" href="#">Template Kosong</a><a id="dat" class="btn2" href="#">Data Saat Ini</a></div></div></section>
<section class="rounded-2xl border border-teal-200 bg-teal-50 p-5 text-sm text-teal-900"><b>Urutan impor: Unit Kerja, Pendidikan, Kriteria Jenjang, lalu Perawat.</b> Data dengan kunci yang sama (NIP, nama, atau jenjang asal) akan diperbarui, bukan digandakan. Sheet yang gagal dibatalkan sendiri, sheet lain tetap tersimpan. Sheet yang hanya berisi judul kolom dilewati.
<details class="mt-3"><summary class="cursor-pointer font-bold text-blue-600">Lihat daftar kolom</summary><ul class="mt-2 space-y-2">@foreach($master as $m)<li><b>{{ $m['label'] }}:</b> {{ $m['info'] }}</li>@endforeach</ul></details></section>
<section class="bg-white p-6"><h2 class="text-lg font-extrabold">Impor dari file</h2>
<form method="post" action="{{ route('impor.proses') }}" enctype="multipart/form-data" class="mt-4 grid gap-4 md:grid-cols-[1fr_auto] md:items-end">@csrf<input type="hidden" name="master" id="master" value="semua">
<label class="text-sm font-bold">Berkas .xlsx (maks 20 MB)<input type="file" name="berkas" accept=".xlsx" required class="mt-1 w-full font-normal"></label><button class="btn">Impor</button></form></section>
@if(session('hasil'))<section class="bg-white p-6"><h2 class="mb-4 text-lg font-extrabold">Hasil impor</h2><ul class="space-y-4">@foreach(session('hasil') as $k => $h)
<li><p class="flex flex-wrap items-center gap-3"><b>{{ $master[$k]['label'] }}</b><span class="chip {{ ['ok'=>'ok','gagal'=>'bad','lewat'=>'warn'][$h['status']] }}">{{ ['ok'=>'Berhasil '.$h['jumlah'].' baris','gagal'=>'Gagal, dibatalkan','lewat'=>'Dilewati'][$h['status']] }}</span></p>
@if($h['galat'])<ul class="mt-2 list-disc pl-6 text-sm text-slate-600">@foreach($h['galat'] as $g)<li>{{ $g }}</li>@endforeach</ul>@endif</li>@endforeach</ul></section>@endif
<script>
const dasar=@json(route('impor.unduh'));
const atur=()=>{master.value=pilihMaster.value;tpl.href=dasar+'?master='+pilihMaster.value+'&jenis=template';dat.href=dasar+'?master='+pilihMaster.value+'&jenis=data'};
pilihMaster.onchange=atur;atur();
</script>
@endsection
