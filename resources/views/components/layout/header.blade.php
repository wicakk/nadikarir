<header class="flex items-center justify-end gap-1 text-mute">
    <button type="button" id="buka-menu" class="mr-auto grid h-10 w-10 place-items-center rounded-full md:hidden" aria-label="Buka menu">
        <x-icon n="menu" class="h-5 w-5" />
    </button>

    <p class="mr-2 hidden items-center gap-2 text-sm font-semibold text-ink sm:flex">
        <x-icon n="calendar" class="h-4 w-4 text-mute" />
        {{ now()->locale('id')->translatedFormat('d F Y') }}
    </p>

    <x-layout.tema />

    <a href="{{ route('strsip') }}" class="grid h-10 w-10 place-items-center rounded-full" aria-label="Pengingat STR dan SIP">
        <x-icon n="bell" class="h-5 w-5" />
    </a>
</header>
