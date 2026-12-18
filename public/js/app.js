/* Perilaku antarmuka: tema terang/gelap, drawer sidebar, pencarian menu. */
(()=>{
const root=document.documentElement,mq=matchMedia('(prefers-color-scheme: dark)'),$=s=>document.querySelector(s),$$=s=>[...document.querySelectorAll(s)];
const baca=()=>{try{return localStorage.getItem('tema')||'system'}catch(e){return 'system'}};
const terap=()=>{const t=baca();root.classList.toggle('dark',t==='dark'||(t==='system'&&mq.matches));
 root.style.colorScheme=root.classList.contains('dark')?'dark':'light';
 $$('[data-tema]').forEach(b=>b.setAttribute('aria-checked',String(b.dataset.tema===t)))};
terap();mq.addEventListener('change',terap);

const btn=$('#tema-btn'),menu=$('#tema-menu');
const tutup=()=>{menu.classList.add('hidden');btn.setAttribute('aria-expanded','false')};
btn.addEventListener('click',()=>{const buka=menu.classList.toggle('hidden')===false;btn.setAttribute('aria-expanded',String(buka))});
$$('[data-tema]').forEach(b=>b.addEventListener('click',()=>{try{localStorage.setItem('tema',b.dataset.tema)}catch(e){}terap();tutup()}));
document.addEventListener('click',e=>{if(!$('#tema-wrap').contains(e.target))tutup()});

const sb=$('#sidebar'),tp=$('#tutup-menu');
const bukaSb=()=>{sb.classList.remove('-translate-x-full');tp.classList.remove('hidden')};
const tutupSb=()=>{sb.classList.add('-translate-x-full');tp.classList.add('hidden')};
$('#buka-menu')?.addEventListener('click',bukaSb);tp.addEventListener('click',tutupSb);
document.addEventListener('keydown',e=>{if(e.key==='Escape'){tutup();tutupSb()}});

$$('[data-buka]').forEach(b=>b.addEventListener('click',()=>{const buka=document.getElementById(b.dataset.buka).classList.toggle('hidden')===false;b.setAttribute('aria-expanded',String(buka))}));

$('#cari-menu')?.addEventListener('input',e=>{const q=e.target.value.trim().toLowerCase();let ada=0;
 $$('[data-menu]').forEach(a=>{const cocok=a.textContent.toLowerCase().includes(q);a.classList.toggle('hidden',!cocok);ada+=cocok});
 $$('[data-grup]').forEach(g=>g.classList.toggle('hidden',!g.querySelector('[data-menu]:not(.hidden)')));
 $('#menu-kosong').classList.toggle('hidden',ada>0)});
})();
