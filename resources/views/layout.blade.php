<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>NadiKarier</title>
<meta name="claude:search" content="Pratinjau dashboard NadiKarier, manajemen karier perawat: navigasi atas, kartu donat status, kartu tenggat, tabel pengajuan, data contoh.">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com/3.4.17"></script>
<script>tailwind.config={theme:{extend:{colors:{navy:'#14172f',blue:{50:'#f4f2ff',100:'#ebe7ff',200:'#d6cffd',300:'#b6a9fb',400:'#8f7df4',500:'#7258ee',600:'#6246e9',700:'#5237cf',800:'#432fa8',900:'#2e2178'},sky:{50:'#e8f7f4',100:'#d0f0ea',300:'#7fd6c6',400:'#3fb8a4',800:'#1f6f60'}},fontFamily:{sans:['Inter','sans-serif']}}}}</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.js"></script>
<style>body{background:#fff}
@keyframes melayang{to{transform:translate(6vw,4vw) scale(1.15)}}@keyframes kilau{to{background-position:-220% 0}}@keyframes muncul{from{opacity:0;filter:blur(8px)}}
main h1{background:linear-gradient(90deg,#432fa8,#6246e9,#3fb8a4);-webkit-background-clip:text;background-clip:text;color:transparent}
main section{position:relative;overflow:hidden;background:#fff}
main section::before{content:"";position:absolute;inset:0;pointer-events:none;opacity:0;transition:opacity .3s;background:radial-gradient(340px circle at var(--x,50%) var(--y,0),#7258ee29,transparent 60%)}
main section:hover::before{opacity:1}
button,summary,select,[role=button],a[href]{cursor:pointer}
header a:hover,header button:hover:not(#cariBtn){background-image:linear-gradient(135deg,#f4f2ff,#d6cffd)!important;border-color:#b6a9fb!important}
.btn:hover{background-image:linear-gradient(110deg,#432fa8,#3fb8a4)!important;animation:none;box-shadow:0 10px 24px -10px #6246e9aa}
main button:not(.btn):hover{background-image:linear-gradient(110deg,#f4f2ff,#d6cffd)}
main td a:hover,main a.font-bold:not(.btn):hover{background-image:linear-gradient(90deg,#5237cf,#3fb8a4);-webkit-background-clip:text;background-clip:text;color:transparent}
.menu:hover{background-image:linear-gradient(90deg,#e2e8f0,#fff)}.menu[aria-current]:hover{background:#0f172a}
.pal-i:hover,.pal-i[aria-selected=true]{background-image:linear-gradient(90deg,#ebe7ff,#fff)}
main .overflow-x-auto{border:1px solid #e8edf5;border-radius:16px;background:#fff}
main table{border-collapse:separate;border-spacing:0;width:100%}
main thead th{position:sticky;top:0;background:#f8fafc;color:#64748b;font-size:12px;letter-spacing:.06em;text-transform:uppercase;font-weight:600;border-bottom:1px solid #e8edf5;user-select:none}
main th.urut{cursor:pointer;transition:color .2s}main th.urut:hover{color:#5237cf}
main th[aria-sort=ascending]::after{content:" ▲";color:#6246e9}main th[aria-sort=descending]::after{content:" ▼";color:#6246e9}
main tbody tr{transition:background .2s}main tbody tr:nth-child(even){background-color:#fbfcfe}
main tbody tr:hover{background-image:linear-gradient(90deg,#f4f2ff,#fff 70%)}main tbody tr:hover td:first-child{box-shadow:inset 3px 0 #6246e9}
main tbody td{border-bottom:1px solid #f1f5f9}main tbody tr:last-child td{border-bottom:0}
#cariBtn{border:1px solid transparent!important;background-image:linear-gradient(#fff,#fff),linear-gradient(110deg,#d6cffd 30%,#6246e9 50%,#d6cffd 70%)!important;background-origin:border-box;background-clip:padding-box,border-box;background-size:auto,220% 100%;animation:kilau 3.5s linear infinite}
#palkotak{animation:pop .28s cubic-bezier(.2,.9,.3,1.15)}@keyframes pop{from{opacity:0;transform:translateY(-14px) scale(.96)}}
#muat{transition:opacity .5s,visibility .5s;animation:hilang .01s 4s forwards}#muat.selesai{opacity:0;visibility:hidden}@keyframes hilang{to{opacity:0;visibility:hidden}}
@keyframes geser{0%{transform:translateX(-100%)}100%{transform:translateX(300%)}}@keyframes melompat{0%,100%{transform:translateY(0)}50%{transform:translateY(-10px)}}
#bar{position:fixed;left:0;top:0;z-index:110;height:3px;width:0;background:linear-gradient(90deg,#8f7df4,#5237cf);transition:width 8s cubic-bezier(.1,.7,.2,1)}
kbd{border:1px solid #cbd5e1;border-radius:6px;padding:1px 6px;font-size:11px;background:#fff}
.pal-i[aria-selected=true]{background:#ebe7ff}
.menu{display:flex;align-items:center;gap:12px;white-space:nowrap;border-radius:12px;padding:11px 14px;font-size:14px;font-weight:500;color:#475569;transition:all .2s}.menu:hover{background:#f1f5f9;color:#0f172a;transform:translateX(3px)}.menu[aria-current]{background:#0f172a;color:#fff;font-weight:600}
@media(min-width:1024px){.mini #sisi{width:5rem!important}.mini .lbl{display:none}.mini .menu{justify-content:center}}
main section,main form.card{border-radius:16px;border:1px solid #e8edf5;box-shadow:0 1px 2px #0f172a0a}
main table th{background:#f1f6fd;color:#475569;font-weight:700}main tbody tr:hover{background:#f8fbff}
main input:not([type=checkbox]),main select,main textarea{border:1px solid #dbe3ef;border-radius:10px;padding:8px 12px;background:#fff}
.btn{display:inline-block;background:linear-gradient(110deg,#5237cf 30%,#3fb8a4 50%,#5237cf 70%) 0 0/220% 100%;animation:kilau 3.5s linear infinite;color:#fff;font-weight:700;border-radius:10px;padding:10px 18px;transition:transform .15s,filter .15s}.btn:hover{filter:brightness(1.1);transform:translateY(-1px)}
.chip{display:inline-block;border-radius:999px;background:#ebe7ff;color:#5237cf;padding:3px 12px;font-size:12px;font-weight:700}
.chip.ok{background:#dcfce7;color:#166534}.chip.warn{background:#fef3c7;color:#92400e}.chip.bad{background:#fee2e2;color:#991b1b}
@keyframes naik{from{opacity:0;transform:translateY(16px)}}
main section,main form.card,main h1{animation:naik .6s cubic-bezier(.2,.7,.2,1) backwards}
main div>section:nth-child(2){animation-delay:.08s}main div>section:nth-child(3){animation-delay:.16s}
main section{transition:transform .25s,box-shadow .25s}main section:hover{transform:translateY(-2px);box-shadow:0 14px 28px -18px #6246e977}
@media(max-width:640px){main table,main thead,main tbody,main tr,main td{display:block;width:100%;white-space:normal!important}main thead{display:none}
 main tr{margin:10px 0;border:1px solid #e5eaf3;border-radius:14px;padding:6px 12px;background:#fff}
 main td{display:flex;justify-content:space-between;gap:12px;border:0!important;padding:8px 0!important;text-align:right}
 main td::before{content:attr(data-label);color:#64748b;font-weight:600;text-align:left}
 main form select,main form input:not([type=checkbox]),main form .btn,main form button{width:100%}}
@media(prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}}body{background:#f7f8fc}main section{border-radius:20px}
.menu[aria-current]{background:#f0edff!important;color:#6246e9;box-shadow:none}.menu[aria-current]:hover{background-image:none}
.btn{background:#6246e9!important;animation:none;box-shadow:0 8px 18px -8px #6246e9aa}.btn:hover{background-image:linear-gradient(110deg,#5237cf,#7258ee)!important}
.btn2{display:inline-block;border:1px solid #e3e5ee;background:#fff;border-radius:12px;padding:10px 16px;font-weight:700}
#cariBtn{animation:none;background-image:none!important;border:0!important;background:transparent}
main h1{background:none;color:#14172f;-webkit-text-fill-color:#14172f}
main thead th{text-transform:none;letter-spacing:0;font-size:13px;font-weight:600;color:#475569;background:#fafbfe}main tbody tr:nth-child(even){background-color:transparent}
.tab{display:inline-block;padding:16px 2px;margin-right:28px;font-weight:700;color:#475569;border-bottom:3px solid transparent}.tab[aria-current]{color:#6246e9;border-color:#6246e9}
.seg{display:inline-flex;gap:4px;background:#f0f0f7;border-radius:14px;padding:4px}.seg a{padding:8px 16px;border-radius:10px;font-weight:600;color:#475569}.seg a.on{background:#fff;color:#6246e9;box-shadow:0 1px 3px #0001}
.err{border-color:#dc2626!important}
@verbatim
.tekstur{position:relative;isolation:isolate}.tekstur::after{content:"";position:absolute;inset:0;border-radius:inherit;pointer-events:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='120' height='120'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.85' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='120' height='120' filter='url(%23n)' opacity='.35'/%3E%3C/svg%3E");mix-blend-mode:multiply;opacity:.55}
@endverbatim
</style></head>
<body class="text-navy antialiased lg:flex"><i id="bar"></i>
<div id="muat" class="fixed inset-0 z-[100] grid place-items-center bg-white" role="status" aria-label="Memuat"><div class="text-center">
<div class="tekstur mx-auto mb-5 grid h-16 w-16 place-items-center rounded-2xl bg-gradient-to-br from-blue-600 to-sky-400 text-3xl font-extrabold text-white shadow-xl shadow-blue-500/30" style="animation:melompat 1.1s ease-in-out infinite">+</div>
<p class="text-xl font-bold tracking-tight">Nadi<span class="text-blue-600">Karier</span></p>
<div class="mx-auto mt-5 h-1.5 w-48 overflow-hidden rounded-full bg-blue-100"><i class="block h-full w-1/3 rounded-full bg-gradient-to-r from-blue-600 to-sky-400" style="animation:geser 1.1s ease-in-out infinite"></i></div>
<p class="mt-3 text-sm text-slate-500">Menyiapkan data karier</p></div></div>
<div id="tirai" class="fixed inset-0 z-30 hidden bg-slate-900/40 lg:hidden"></div>
<aside id="sisi" class="fixed inset-y-0 left-0 z-40 flex w-72 -translate-x-full flex-col border-r border-slate-200 bg-white p-5 transition-all duration-300 lg:sticky lg:top-0 lg:h-screen lg:w-64 lg:translate-x-0">
<div class="mb-8 flex items-center gap-3 px-1"><svg class="h-9 w-9 shrink-0 text-blue-600" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M9 2h6v7h7v6h-7v7H9v-7H2V9h7z"/></svg><span class="lbl text-2xl font-extrabold tracking-tight">Nadi<span class="text-blue-600">Karier</span></span></div>
<nav class="flex-1 space-y-6 overflow-y-auto">
{{-- NAV --}}
@foreach([['Menu utama',[['profil','Profil Saya','user','profil'],['dashboard','Dashboard','grid','dashboard'],['perawat.index','Data Perawat','users','perawat'],['strsip','STR & SIP','bell','strsip'],['proyeksi','Proyeksi Karier','trend','proyeksi'],['laporan','Laporan','file','laporan'],['pengajuan','Pengajuan Karier','clip','pengajuan']]],['Master Data',[['master|unit','Unit Kerja','db','master'],['master|pendidikan','Pendidikan','db','master'],['kriteria','Kriteria Jenjang','sliders','kriteria'],['impor','Impor Data','file','impor']]],['Akun & Akses',[['pengguna','Pengguna','user','pengguna'],['akses','Peran & Akses','shield','pengguna']]]] as [$g,$items])
@php($tampil = array_filter($items, fn ($x) => auth()->user()->bisa($x[3]) && ($x[3] !== 'profil' || auth()->user()->mandiri())))
@if($tampil)<div><p class="lbl mb-2 px-3 text-xs font-bold uppercase tracking-widest text-slate-400">{{ $g }}</p>
@foreach($tampil as [$r,$t,$i,$m])<a class="menu" href="{{ str_contains($r, '|') ? route('master', explode('|', $r)[1]) : route($r) }}" title="{{ $t }}"><x-icon :n="$i" class="h-5 w-5 shrink-0"/><span class="lbl">{{ $t }}</span></a>@endforeach</div>@endif
@endforeach
{{-- /NAV --}}
</nav>
<div class="lbl mt-4 overflow-hidden rounded-2xl bg-blue-50 p-4"><p class="flex items-center gap-2 font-bold text-blue-600"><x-icon n="file" class="h-5 w-5"/>Data Langsung</p><p class="mt-1 text-sm text-slate-600">Terhubung ke database</p>
<div class="tekstur mt-3"><svg viewBox="0 0 200 80" class="block w-full" aria-hidden="true"><rect x="70" y="14" width="60" height="66" rx="4" fill="#6246e9"/><rect x="18" y="42" width="52" height="38" fill="#b6a9fb"/><rect x="130" y="38" width="52" height="42" fill="#b6a9fb"/><path d="M96 22h8v20h-8zM88 29h24v7H88z" fill="#fff"/><g fill="#fff" opacity=".85"><rect x="80" y="52" width="9" height="7"/><rect x="95" y="52" width="9" height="7"/><rect x="110" y="52" width="9" height="7"/></g></svg></div></div>
</aside>
<div class="min-w-0 flex-1">
<header class="sticky top-0 z-20 flex items-center gap-3 border-b border-slate-200 bg-white px-4 py-4 md:px-8">
<button id="menuBtn" class="grid h-10 w-10 shrink-0 place-items-center rounded-xl border border-slate-200 lg:hidden" aria-label="Buka menu"><x-icon n="menu" class="h-5 w-5"/></button>
<button id="kecilBtn" class="hidden h-10 w-10 shrink-0 place-items-center rounded-xl text-slate-500 lg:grid" aria-label="Ciutkan sidebar"><x-icon n="menu" class="h-5 w-5"/></button>
<span class="hidden h-8 w-px bg-slate-200 lg:block"></span>
<nav aria-label="Breadcrumb" class="hidden min-w-0 items-center gap-2 text-slate-500 sm:flex">Manajemen Keperawatan <span>›</span><b id="judulHal" class="truncate text-slate-900"></b></nav>
<button id="cariBtn" class="ml-auto flex items-center gap-2 rounded-xl px-3 py-2.5 text-sm text-slate-500" aria-label="Cari"><x-icon n="search" class="h-4 w-4"/><span class="hidden sm:inline">Cari</span><kbd class="hidden md:inline">Ctrl K</kbd></button>
<span class="hidden items-center gap-2 text-slate-600 md:flex"><x-icon n="clock" class="h-4 w-4"/>{{ now()->locale('id')->translatedFormat('d F Y') }}</span><span class="hidden h-8 w-px bg-slate-200 md:block"></span>
<details class="relative"><summary class="flex cursor-pointer list-none items-center gap-3"><span class="tekstur grid h-11 w-11 place-items-center rounded-full bg-blue-100 font-bold text-blue-700">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 2)) }}</span><span class="hidden text-left leading-tight sm:block"><b class="block">{{ auth()->user()->name }}</b><span class="text-sm text-slate-500">{{ \App\Models\Akses::ROLE[auth()->user()->role] ?? auth()->user()->role }}</span></span></summary>
<form method="post" action="{{ route('keluar') }}" class="absolute right-0 mt-2 w-44 rounded-xl border border-slate-200 bg-white p-2 shadow-xl">@csrf<button class="w-full rounded-lg px-3 py-2 text-left font-semibold text-red-600 hover:bg-red-50">Keluar</button></form></details>
</header>
<script>document.querySelectorAll('a.menu').forEach(a=>{const p=new URL(a.href,location.href).pathname;if(p===location.pathname||(p!=='/'&&location.pathname.startsWith(p+'/')))a.setAttribute('aria-current','page')})</script>
<div id="pal" class="fixed inset-0 z-50 hidden items-start justify-center bg-slate-900/40 p-4 pt-16 backdrop-blur-md sm:pt-24" role="dialog" aria-label="Pencarian"><div id="palkotak" class="w-full max-w-2xl overflow-hidden rounded-3xl bg-white shadow-2xl ring-1 ring-slate-200">
<div class="flex items-center gap-3 border-b border-slate-100 px-5"><x-icon n="search" class="h-5 w-5 shrink-0 text-blue-600"/><input id="palq" autocomplete="off" placeholder="Ketik nama, NIP, unit, atau halaman" class="w-full py-5 text-base outline-none"><span id="palspin" class="hidden h-5 w-5 shrink-0 animate-spin rounded-full border-2 border-blue-600 border-t-transparent"></span><kbd>Esc</kbd></div>
<ul id="palr" class="max-h-96 overflow-y-auto py-2"></ul>
<div class="flex flex-wrap gap-4 border-t border-slate-100 bg-slate-50 px-5 py-3 text-xs text-slate-500"><span><kbd>↑</kbd> <kbd>↓</kbd> pilih</span><span><kbd>Enter</kbd> buka</span><span><kbd>Esc</kbd> tutup</span></div></div></div>
<main class="mx-auto w-full max-w-6xl space-y-4 p-4 md:p-8">
@if(session('ok'))<p role="status" class="rounded-lg bg-sky-50 p-3 text-sky-800">{{ session('ok') }}</p>@endif
@if($errors->any())<p role="alert" class="rounded-lg bg-red-50 p-3 text-red-700">{{ $errors->first() }}</p>@endif
@yield('isi')</main>
</div>
<script>
document.querySelectorAll('main table').forEach(t=>{const h=[...t.querySelectorAll('th')].map(x=>x.textContent.trim());t.querySelectorAll('tr').forEach(r=>[...r.children].forEach((c,i)=>{if(c.tagName==='TD'&&h[i])c.dataset.label=h[i]}))});
document.querySelectorAll('main section').forEach(s=>s.addEventListener('pointermove',e=>{const r=s.getBoundingClientRect();s.style.setProperty('--x',e.clientX-r.left+'px');s.style.setProperty('--y',e.clientY-r.top+'px')}));
document.querySelectorAll('[data-ketik]').forEach(el=>{el.innerHTML=el.textContent.split(' ').map((w,i)=>`<span style="display:inline-block;animation:muncul .6s ${i*.12}s both">${w}&nbsp;</span>`).join('')});
document.querySelectorAll('main form').forEach(f=>{const q=f.querySelector('input[name=q]');if(!q)return;let t;q.oninput=()=>{clearTimeout(t);t=setTimeout(()=>f.submit(),450)};f.querySelectorAll('select').forEach(s=>s.onchange=()=>f.submit());if(location.search.includes('q=')){q.focus();q.setSelectionRange(q.value.length,q.value.length)}});
const halaman=[...document.querySelectorAll('a.menu')].map(a=>({t:a.textContent.trim(),s:'Halaman',u:a.href}));let hasil=[],pilih=0,tmr;
const tandai=(el,t,q)=>{const i=q?t.toLowerCase().indexOf(q):-1;if(i<0){el.textContent=t;return}el.append(t.slice(0,i));const m=document.createElement('mark');m.className='rounded bg-blue-100 px-0.5 text-blue-800';m.textContent=t.slice(i,i+q.length);el.append(m,t.slice(i+q.length))};
const tampil=()=>{const q=palq.value.trim().toLowerCase();palr.replaceChildren();
 if(!hasil.length){const li=document.createElement('li');li.className='p-8 text-center text-slate-500';li.textContent='Tidak ditemukan. Coba kata kunci lain.';palr.append(li);return}
 let grup='';hasil.forEach((h,i)=>{if(h.g!==grup){grup=h.g;const hd=document.createElement('li');hd.className='px-5 pb-1 pt-3 text-xs font-bold uppercase tracking-wider text-slate-400';hd.textContent=grup;palr.append(hd)}
  const li=document.createElement('li'),a=document.createElement('a'),ic=document.createElement('span'),w=document.createElement('span'),b=document.createElement('b'),s=document.createElement('span');
  li.className='pal-i mx-2 rounded-xl';li.setAttribute('aria-selected',i===pilih);a.href=h.u;a.className='flex items-center gap-3 px-3 py-3';
  ic.className='grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-blue-100 font-bold text-blue-700';ic.textContent=h.g==='Perawat'?h.t[0]:'→';
  w.className='min-w-0 flex-1';b.className='block truncate';tandai(b,h.t,q);s.className='block truncate text-sm text-slate-500';s.textContent=h.s;
  w.append(b,s);a.append(ic,w);li.append(a);palr.append(li)});
 const p=palr.querySelector('[aria-selected=true]');if(p)p.scrollIntoView({block:'nearest'})};
const cari=async()=>{const q=palq.value.trim().toLowerCase();hasil=halaman.filter(h=>h.t.toLowerCase().includes(q)).map(h=>({...h,g:q?'Halaman':'Pintasan',s:'Buka halaman'}));pilih=0;tampil();if(q.length>1){palspin.classList.remove('hidden');try{const r=await fetch('{{ route('cari') }}?q='+encodeURIComponent(q),{headers:{Accept:'application/json'}});const j=await r.json();if(palq.value.trim().toLowerCase()===q){hasil=j.map(x=>({t:x.t,s:x.s,u:x.u,g:'Perawat'})).concat(hasil);tampil()}}catch(e){}palspin.classList.add('hidden')}};
const buka=o=>{pal.classList.toggle('hidden',!o);pal.classList.toggle('flex',o);if(o){palq.value='';cari();palq.focus()}};
cariBtn.onclick=()=>buka(true);pal.onclick=e=>{if(e.target===pal)buka(false)};
palq.oninput=()=>{clearTimeout(tmr);tmr=setTimeout(cari,200)};
addEventListener('keydown',e=>{if((e.ctrlKey||e.metaKey)&&e.key.toLowerCase()==='k'){e.preventDefault();buka(true)}else if(e.key==='Escape')buka(false);else if(!pal.classList.contains('hidden')){if(e.key==='ArrowDown'){pilih=Math.min(hasil.length-1,pilih+1);tampil();e.preventDefault()}if(e.key==='ArrowUp'){pilih=Math.max(0,pilih-1);tampil();e.preventDefault()}if(e.key==='Enter'&&hasil[pilih])location.href=hasil[pilih].u}});
document.querySelectorAll('main table').forEach(t=>{if(t.querySelector('input'))return;const hs=[...t.querySelectorAll('thead th')];hs.forEach((h,i)=>{if(h.textContent.trim()==='Aksi')return;h.classList.add('urut');h.tabIndex=0;
 const go=()=>{const naik=h.getAttribute('aria-sort')!=='ascending';hs.forEach(x=>x.removeAttribute('aria-sort'));h.setAttribute('aria-sort',naik?'ascending':'descending');const tb=t.tBodies[0],rows=[...tb.rows];
  rows.sort((a,b)=>(naik?1:-1)*(a.cells[i]?.textContent.trim()||'').localeCompare(b.cells[i]?.textContent.trim()||'','id',{numeric:true}));rows.forEach(x=>tb.append(x))};
 h.onclick=go;h.onkeydown=e=>{if(e.key==='Enter')go()}})});
const laci=o=>{sisi.classList.toggle('-translate-x-full',!o);tirai.classList.toggle('hidden',!o)};
const selesai=()=>setTimeout(()=>muat.classList.add('selesai'),500);
document.readyState==='complete'?selesai():addEventListener('load',selesai);
addEventListener('pageshow',e=>{if(e.persisted){muat.classList.add('selesai');bar.style.width='0'}});
const mulai=()=>{bar.style.width='85%'};
document.addEventListener('click',e=>{const a=e.target.closest('a[href]');if(a&&a.origin===location.origin&&!a.target&&!e.ctrlKey&&!e.metaKey&&!e.shiftKey&&(a.pathname!==location.pathname||a.search!==location.search))mulai()});
document.addEventListener('submit',mulai);
menuBtn.onclick=()=>laci(true);tirai.onclick=()=>laci(false);sisi.querySelectorAll('a').forEach(a=>a.addEventListener('click',()=>laci(false)));
try{if(localStorage.mini==='1')document.documentElement.classList.add('mini')}catch(e){}
kecilBtn.onclick=()=>{const m=document.documentElement.classList.toggle('mini');try{localStorage.mini=m?'1':'0'}catch(e){}};
judulHal.textContent=(document.querySelector('a.menu[aria-current]')||{textContent:''}).textContent.trim();
if(!matchMedia('(prefers-reduced-motion: reduce)').matches)document.querySelectorAll('[data-hitung]').forEach(el=>{const n=+el.dataset.hitung;let t0;const f=t=>{t0??=t;const k=Math.min(1,(t-t0)/900);el.textContent=Math.round(n*(1-(1-k)**3));if(k<1)requestAnimationFrame(f)};requestAnimationFrame(f)})
</script></body></html>
