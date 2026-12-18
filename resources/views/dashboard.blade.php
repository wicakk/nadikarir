@extends('layout') @section('isi')
@php
$data = ['total' => $total, 'tahun' => $tahun, 'proyeksi' => $proyeksi, 'habis' => $habis, 'lewat' => $lewat, 'kosong' => $kosong,
  'siap' => $a ? count($a['layak']) : 0, 'lengkapi' => $a['lengkapi'] ?? 0, 'tunggu' => $a['tunggu'] ?? 0,
  'jenjang' => array_map(fn ($j) => ['n' => $j, 'v' => $a['jenjang'][$j] ?? 0], \App\Models\Perawat::JENJANG)];
$kartu = [['Total Perawat', $total, 'users', 'violet'], ['Siap Diusulkan', $data['siap'], 'check', 'teal'], ['Perlu Dilengkapi', $data['lengkapi'], 'clip', 'amber'], ['Menunggu Masa Kerja', $data['tunggu'], 'clock', 'blue']];
@endphp
<div class="flex flex-wrap items-start justify-between gap-3"><div><h1 class="text-3xl font-extrabold">Dashboard Karier</h1><p class="text-slate-500">Pantau distribusi dan kesiapan kenaikan jenjang perawat.</p></div>
<a class="btn inline-flex items-center gap-2" href="{{ route('perawat.create') }}"><x-icon n="plus" class="h-4 w-4"/>Tambah Perawat</a></div>
@if(!$a)<p class="rounded-xl bg-amber-100 p-3">Layanan Rust tidak aktif. Jalankan <code>bash layanan.sh start</code>.</p>@endif
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">@foreach($kartu as [$t,$n,$i,$w])
<section class="bg-white p-6"><p class="flex items-center gap-3 font-bold"><span class="grid h-12 w-12 place-items-center rounded-2xl bg-{{ $w }}-100 text-{{ $w }}-600"><x-icon :n="$i" class="h-6 w-6"/></span>{{ $t }}</p>
<div class="mt-4 flex items-end justify-between"><p><b class="text-4xl" data-hitung="{{ $n }}">{{ $n }}</b> <span class="text-slate-500">perawat</span></p><span class="flex items-end gap-1 text-{{ $w }}-500" aria-hidden="true">@foreach([22,34,28,16,6] as $h)<i class="w-1.5 rounded-sm bg-current" style="height:{{ $h }}px;opacity:{{ .4 + $loop->index * .15 }}"></i>@endforeach</span></div></section>@endforeach</div>
<div class="flex flex-wrap items-center gap-x-6 gap-y-2 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm"><span class="grid h-10 w-10 place-items-center rounded-xl bg-amber-100 text-amber-600"><x-icon n="bell" class="h-5 w-5"/></span><b class="text-amber-800">STR &amp; SIP</b>
<span><b>{{ $habis }}</b> dokumen akan habis dalam 90 hari</span><span class="text-red-700"><b>{{ $lewat }}</b> kedaluwarsa</span><span><b>{{ $kosong }}</b> belum lengkap</span><a class="ml-auto font-bold text-blue-600" href="{{ route('strsip') }}">Lihat rincian</a></div>
<div class="grid gap-4 xl:grid-cols-5">
<section class="min-w-0 bg-white p-6 xl:col-span-3"><div class="flex flex-wrap items-center justify-between gap-3"><h2 class="text-lg font-extrabold">Proyeksi Kenaikan Jenjang</h2><form><select name="tahun" aria-label="Tahun" onchange="this.form.submit()">@foreach(range(now()->year, now()->year + 3) as $y)<option @selected($y === $tahun)>{{ $y }}</option>@endforeach</select></form></div>
<p class="mt-3 flex flex-wrap gap-4 text-sm"><span><span class="text-blue-600">●</span> Masa kerja terpenuhi</span><span><span class="text-teal-500">●</span> Semua syarat terpenuhi</span></p><div class="relative mt-3 h-72"><canvas id="garis"></canvas></div></section>
<section class="min-w-0 bg-white p-6 xl:col-span-2"><h2 class="text-lg font-extrabold">Distribusi Jenjang</h2><div class="mt-6 flex flex-wrap items-center justify-center gap-6">
<div class="relative h-48 w-48"><canvas id="donat"></canvas><span class="absolute inset-0 grid place-content-center text-center"><b class="text-4xl">{{ $total }}</b><span class="text-slate-500">Perawat</span></span></div><ul id="legenda" class="min-w-40 flex-1 space-y-3 text-sm"></ul></div></section></div>
<script>
const D=@json($data),W=['#6246e9','#3fb8a4','#4f8df5','#f5b04c','#dd7fb0'],pct=n=>D.total?(n/D.total*100).toFixed(1).replace('.',','):'0';
legenda.innerHTML=D.jenjang.map((j,i)=>`<li class="flex items-center gap-3"><span style="color:${W[i]}">●</span><span class="flex-1">${j.n}</span><b>${j.v}</b><span class="w-14 text-right text-slate-500">${pct(j.v)}%</span></li>`).join('');
new Chart(donat,{type:'doughnut',data:{labels:D.jenjang.map(j=>j.n),datasets:[{data:D.jenjang.map(j=>j.v),backgroundColor:W,borderWidth:3,borderColor:'#fff',hoverOffset:6}]},options:{maintainAspectRatio:false,cutout:'68%',animation:{duration:1100},plugins:{legend:{display:false}}}});
const ds=(l,d,c)=>({label:l,data:d,borderColor:c,backgroundColor:c+'1a',fill:true,tension:.45,pointRadius:4,pointBackgroundColor:'#fff',pointBorderWidth:2,pointHoverRadius:6});
new Chart(garis,{type:'line',data:{labels:'Jan Feb Mar Apr Mei Jun Jul Agu Sep Okt Nov Des'.split(' '),datasets:[ds('Masa kerja terpenuhi',D.proyeksi[0],'#6246e9'),ds('Semua syarat terpenuhi',D.proyeksi[1],'#3fb8a4')]},
 options:{maintainAspectRatio:false,animation:{duration:1100},interaction:{mode:'index',intersect:false},scales:{y:{beginAtZero:true,ticks:{precision:0},grid:{color:'#eceef5',borderDash:[4,4]}},x:{grid:{display:false}}},plugins:{legend:{display:false}}}});
</script>
@endsection
