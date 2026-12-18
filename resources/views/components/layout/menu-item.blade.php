@props(['menu'])

@php($aktif = request()->routeIs($menu['aktif']))

<a href="{{ route($menu['rute']) }}"
   @if($aktif) aria-current="page" @endif
   @class([
       'group relative flex items-center gap-3 rounded-2xl px-3.5 py-3 text-sm font-medium transition',
       'md:h-11 md:w-11 md:justify-center md:rounded-lg md:p-0',
       'bg-brand text-white shadow-md shadow-brand/30' => $aktif,
       'text-mute' => ! $aktif,
   ])>
    <x-icon :n="$menu['ikon']" class="h-5 w-5 shrink-0" />
    <span class="md:sr-only">{{ $menu['label'] }}</span>

    <span aria-hidden="true"
          class="pointer-events-none absolute left-full z-50 ml-3 hidden whitespace-nowrap rounded-lg bg-ink px-2.5 py-1.5 text-xs font-medium text-surface md:group-hover:block">
        {{ $menu['label'] }}
    </span>
</a>
