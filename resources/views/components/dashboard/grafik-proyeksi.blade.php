@props(['tahun'])

<x-ui.card judul="Proyeksi Kenaikan Jenjang" ket="Jumlah perawat yang memenuhi syarat tiap bulan." class="min-w-0">
    <x-slot:aksi>
        <form>
            <select name="tahun" aria-label="Tahun" onchange="this.form.submit()" class="input w-auto py-2">
                @foreach(range(now()->year, now()->year + 3) as $y)
                    <option @selected($y === $tahun)>{{ $y }}</option>
                @endforeach
            </select>
        </form>
    </x-slot:aksi>

    <p class="mb-2 flex flex-wrap gap-x-5 gap-y-1 text-sm text-mute">
        <span class="flex items-center gap-2"><i class="h-2.5 w-2.5 rounded-full bg-brand"></i>Masa kerja terpenuhi</span>
        <span class="flex items-center gap-2"><i class="h-2.5 w-2.5 rounded-full bg-info"></i>Semua syarat terpenuhi</span>
    </p>

    <svg id="grafik" viewBox="0 0 600 270" class="w-full text-xs" role="img" aria-label="Proyeksi bulanan"></svg>
</x-ui.card>
