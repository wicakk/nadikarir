@extends('layout') @section('isi')
<h1 class="text-2xl font-extrabold">{{ $p->nama }}</h1><p class="text-slate-500">{{ $p->nip }}, {{ $p->unit }}</p><a class="font-bold text-teal1" href="{{ route('perawat.edit',$p) }}">Ubah data</a>
@foreach(['Informasi pribadi'=>['Nama'=>$p->nama,'Unit'=>$p->unit],'Pendidikan'=>['Terakhir'=>$p->pendidikan],'Kompetensi'=>['Status'=>$p->kompetensi,'Skor'=>$p->skor],'Portofolio'=>['Logbook'=>'Belum ada data'],'Riwayat karier'=>['Jenjang saat ini'=>$p->jenjang,'Jumlah pengajuan'=>$p->pengajuan->count()]] as $tab=>$isi)
<details name="profil" @if($loop->first) open @endif class="rounded-2xl bg-white p-4 shadow-sm"><summary class="cursor-pointer font-bold">{{ $tab }}</summary><dl class="mt-3 grid gap-3 sm:grid-cols-2">@foreach($isi as $k=>$v)<div><dt class="text-sm text-slate-500">{{ $k }}</dt><dd class="font-bold">{{ $v }}</dd></div>@endforeach</dl></details>@endforeach
@endsection
