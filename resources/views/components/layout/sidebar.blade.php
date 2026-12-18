<div id="tutup-menu" class="fixed inset-0 z-30 hidden bg-black/50 md:hidden"></div>

{{-- Mobile: laci selebar 16rem dengan label. Desktop: rel ikon ramping dengan tooltip. --}}
<aside id="sidebar"
       class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col border-r border-line bg-surface py-6 shadow-xl transition-transform duration-200 md:sticky md:top-0 md:z-20 md:h-screen md:w-20 md:translate-x-0 md:shrink-0 md:shadow-none">

    <a href="{{ route('dashboard') }}" class="mx-4 flex items-center gap-3 md:mx-auto" aria-label="NadiKarier">
        <span class="grid h-11 w-11 place-items-center rounded-2xl bg-brand text-white shadow-md shadow-brand/30">
            <x-icon n="plus" class="h-5 w-5" />
        </span>
        <span class="text-lg font-extrabold md:sr-only">NadiKarier</span>
    </a>

    <nav class="mt-10 flex flex-1 flex-col gap-2 overflow-y-auto px-4 md:items-center md:overflow-visible md:px-0" aria-label="Menu utama">
        @foreach(config('menu') as $items)
            @unless($loop->first)
                <hr class="my-2 border-line md:w-6">
            @endunless

            @foreach($items as $menu)
                <x-layout.menu-item :menu="$menu" />
            @endforeach
        @endforeach
    </nav>

    <span class="mx-4 grid h-11 w-11 place-items-center rounded-full bg-raised text-sm font-bold text-brand-ink md:mx-auto" aria-hidden="true">NK</span>
</aside>
