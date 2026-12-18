@extends('layout') @section('isi')
<h1 class="text-2xl font-extrabold">{{ $p->exists ? 'Ubah data perawat' : 'Tambah perawat' }}</h1>
<form method="post" action="{{ $p->exists ? route('perawat.update',$p) : route('perawat.store') }}" class="grid gap-4 rounded-2xl bg-white p-6 shadow-sm sm:grid-cols-2">@csrf @if($p->exists) @method('PUT') @endif
@foreach(['nip'=>['NIP','text'],'nama'=>['Nama','text'],'unit'=>['Unit','text'],'pendidikan'=>['Pendidikan','text'],'skor'=>['Skor asesmen','number'],'jam_pelatihan'=>['Jam pelatihan','number'],'tmt_jenjang'=>['TMT jenjang','date'],'str_berlaku'=>['STR berlaku sampai','date'],'sip_berlaku'=>['SIP berlaku sampai','date']] as $f=>[$l,$t])
<label class="text-sm font-medium">{{ $l }}<input type="{{ $t }}" name="{{ $f }}" value="{{ old($f, $t==='date' ? $p->$f?->format('Y-m-d') : $p->$f) }}" class="mt-1 w-full rounded-lg border p-2"></label>@endforeach
@foreach(['jenjang'=>\App\Models\Perawat::JENJANG,'kompetensi'=>['Kompeten','Perlu asesmen','Kedaluwarsa']] as $f=>$o)
<label class="text-sm font-medium">{{ ucfirst($f) }}<select name="{{ $f }}" class="mt-1 w-full rounded-lg border p-2">@foreach($o as $v)<option @selected(old($f,$p->$f)===$v)>{{ $v }}</option>@endforeach</select></label>@endforeach
<label class="text-sm"><input type="checkbox" name="berkas_lengkap" value="1" @checked(old('berkas_lengkap',$p->berkas_lengkap))> Berkas lengkap</label>
<button class="w-fit rounded-lg bg-teal1 px-5 py-2 font-bold text-white sm:col-start-1">Simpan</button></form>
@endsection
