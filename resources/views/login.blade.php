<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Masuk · NadiKarier</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com/3.4.17"></script>
<script>tailwind.config={theme:{extend:{fontFamily:{sans:['Inter','sans-serif']}}}}</script>
<style>
@verbatim
.tekstur{position:relative;isolation:isolate}.tekstur::after{content:"";position:absolute;inset:0;border-radius:inherit;pointer-events:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='120' height='120'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.85' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='120' height='120' filter='url(%23n)' opacity='.35'/%3E%3C/svg%3E");mix-blend-mode:multiply;opacity:.55}
@endverbatim
</style>
</head>
<body class="min-h-screen bg-white p-4 font-sans text-slate-900 antialiased lg:p-6">
<div class="mx-auto grid min-h-[calc(100vh-2rem)] max-w-7xl items-center gap-8 lg:min-h-[calc(100vh-3rem)] lg:grid-cols-2">

  {{-- Panel ilustrasi --}}
  <aside class="hidden h-full items-center justify-center rounded-3xl bg-[#f4f4f9] p-10 lg:flex">
    <div class="tekstur aspect-square w-full max-w-xl overflow-hidden rounded-[2rem] bg-gradient-to-br from-violet-100 via-sky-100 to-white shadow-lg shadow-violet-200/40">
        <img src="{{ asset('images/depan.png') }}" alt="Ilustrasi login" class="h-full w-full object-cover">
    </div>
  </aside>

  {{-- Form --}}
  <main class="mx-auto w-full max-w-md px-2 py-6">
    <div class="mb-6 flex items-center gap-3">
      <svg class="h-12 w-12 text-[#6246e9]" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M9 2h6v7h7v6h-7v7H9v-7H2V9h7z"/></svg>
      <span class="text-3xl font-extrabold">Nadi<span class="text-[#6246e9]">Karier</span></span>
    </div>

    <h1 class="text-3xl font-medium text-slate-700">Welcome to NadiKarier!</h1>
    <p class="mb-8 mt-6 text-slate-500">Masukkan Email atau NIP dan Password</p>

    @if($errors->any())
      <p role="alert" class="mb-4 rounded-xl bg-red-50 p-3 text-sm text-red-700">{{ $errors->first() }}</p>
    @endif

    <form method="post" action="{{ route('masuk') }}" class="space-y-5">
      @csrf

      <label class="block text-sm font-medium text-slate-600">Email atau NIP
        <input type="text" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
          class="mt-2 w-full rounded-xl border border-slate-200 p-3.5 text-base font-normal text-slate-900 outline-none transition focus:border-[#6246e9] focus:ring-2 focus:ring-violet-200">
      </label>

      <label class="block text-sm font-medium text-slate-600">Password
        <div class="relative mt-2">
          <input id="password" type="password" name="password" required autocomplete="current-password"
            class="w-full rounded-xl border border-slate-200 p-3.5 pr-12 text-base font-normal text-slate-900 outline-none transition focus:border-[#6246e9] focus:ring-2 focus:ring-violet-200">
          <button type="button" id="togglePassword" aria-label="Tampilkan password"
            class="absolute inset-y-0 right-0 grid w-12 place-items-center text-slate-400 hover:text-slate-600">
            <svg id="iconEyeOff" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.6 10.6a2 2 0 002.8 2.8M9.9 5.1A9.8 9.8 0 0112 5c5 0 9 4.5 10 7a11.6 11.6 0 01-3.2 4.3M6.6 6.6A11.5 11.5 0 002 12c1 2.5 5 7 10 7a9.7 9.7 0 004.1-.9"/></svg>
            <svg id="iconEye" class="hidden h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2 12c1-2.5 5-7 10-7s9 4.5 10 7c-1 2.5-5 7-10 7S3 14.5 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
          </button>
        </div>
      </label>

      {{-- Verifikasi keamanan --}}
      <div>
        <div class="mb-2 flex items-center justify-between text-sm">
          <span class="font-medium text-slate-600">Verifikasi Keamanan</span>
          <span class="text-slate-400">Hitung soal di bawah</span>
        </div>
        <div class="flex overflow-hidden rounded-xl border border-slate-200 focus-within:border-[#6246e9] focus-within:ring-2 focus-within:ring-violet-200">
          <div class="flex items-center bg-slate-50 px-4 font-semibold tracking-wide text-slate-700">{{ $captchaQuestion ?? '6 + 2 = ?' }}</div>
          <button type="button" onclick="location.reload()" aria-label="Ganti soal"
            class="grid w-11 place-items-center border-x border-slate-200 text-slate-400 hover:text-slate-600">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h5M20 20v-5h-5M5.6 15A8 8 0 0018.9 17M18.4 9A8 8 0 005.1 7"/></svg>
          </button>
          <input type="text" name="captcha" inputmode="numeric" autocomplete="off" required placeholder="Jawaban"
            class="min-w-0 flex-1 p-3.5 text-center font-semibold tracking-widest outline-none placeholder:font-semibold placeholder:text-slate-300">
        </div>
      </div>

      <label class="flex items-center gap-2 text-sm text-slate-600">
        <input type="checkbox" name="ingat" value="1" class="rounded border-slate-300 text-[#6246e9] focus:ring-[#6246e9]"> Ingat saya
      </label>

      <button class="w-full rounded-xl bg-[#6246e9] py-3.5 text-lg font-semibold text-white shadow-lg shadow-violet-300/50 transition hover:brightness-110">Masuk</button>
    </form>
  </main>
</div>

<script>
  const pw = document.getElementById('password');
  document.getElementById('togglePassword').addEventListener('click', () => {
    const show = pw.type === 'password';
    pw.type = show ? 'text' : 'password';
    document.getElementById('iconEye').classList.toggle('hidden', !show);
    document.getElementById('iconEyeOff').classList.toggle('hidden', show);
  });
</script>
</body>
</html>