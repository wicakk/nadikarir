@extends('layout') @section('isi')
<h1 class="text-2xl font-extrabold">Pengajuan Kenaikan Jenjang</h1>
<a class="btn" href="{{ route('ekspor','pengajuan') }}">Ekspor Excel</a>
<form method="post" action="{{ route('pengajuan.store') }}" class="grid gap-3 rounded-2xl bg-white p-5 shadow-sm">@csrf
<select name="perawat_id" required class="rounded-lg border p-2"><option value="">Pilih perawat yang memenuhi syarat</option>@foreach($layak as $p)<option value="{{ $p->id }}">{{ $p->nama }} ({{ $p->jenjang }})</option>@endforeach</select>
<textarea name="alasan" required maxlength="500" placeholder="Alasan pengajuan" class="rounded-lg border p-2">{{ old('alasan') }}</textarea>
<button class="w-fit rounded-lg bg-teal1 px-5 py-2 font-bold text-white">Kirim pengajuan</button></form>
@foreach($list as $a)<section class="rounded-2xl bg-white p-5 shadow-sm"><h2 class="font-bold">{{ $a->perawat->nama }}</h2><p class="text-sm">{{ $a->alasan }}</p>
<ol class="my-3 grid gap-2 md:grid-cols-5">@foreach($a::TAHAP as $i=>$t)<li class="border-t-4 pt-1 text-sm {{ $i < $a->tahap ? 'border-teal1' : ($i == $a->tahap ? 'border-navy font-bold' : 'border-slate-200 text-slate-400') }}">{{ $t }}</li>@endforeach</ol>
@if($a->tahap < 5)<form method="post" action="{{ route('pengajuan.setujui',$a) }}">@csrf @method('PATCH')<button class="rounded-lg border px-4 py-1.5 text-sm font-bold">Setujui tahap ini</button></form>@else<p class="font-bold text-teal1">Selesai</p>@endif</section>@endforeach
{{ $list->links() }}
@endsection
