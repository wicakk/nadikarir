@props(['p', 'units'])
@php
    use App\Models\{Pengajuan, Perawat};
    $edit = $p->exists;
    $tutup = route('perawat.index');
    // Tab yang berisi kesalahan validasi dibuka lebih dulu.
    $kolomTab = [
        'biodata' => ['nama', 'nip', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'telepon', 'email', 'nomor_pegawai', 'status_kepegawaian', 'unit', 'jabatan', 'tanggal_mulai', 'pendidikan', 'no_str', 'str_berlaku', 'no_sip', 'sip_berlaku'],
        'karier' => ['jenjang', 'kompetensi', 'skor', 'jam_pelatihan', 'tmt_jenjang'],
    ];
    $aktif = collect($kolomTab)->search(fn ($ks) => collect($ks)->contains(fn ($k) => $errors->has($k))) ?: 'biodata';
    $unit = collect(Perawat::UNIT)->merge($units)->unique()->sort()->values();
@endphp
<div id="modalPerawat" class="fixed inset-0 z-[60] overflow-y-auto bg-slate-900/40 p-4 backdrop-blur-sm sm:py-12" role="dialog" aria-modal="true" aria-labelledby="judulModal">
<form method="post"
    action="{{ $edit ? route('perawat.update', $p) : route('perawat.store') }}"
    class="mx-auto w-full max-w-xl rounded-3xl bg-white shadow-2xl ring-1 ring-slate-200">
    @csrf
    @if($edit) @method('PUT') @endif

    <div class="flex items-center justify-between px-6 py-4">
        <h2 id="judulModal" class="font-bold">{{ $edit ? 'Ubah Data Perawat' : 'Tambah Perawat' }}</h2>
        <a href="{{ $tutup }}" aria-label="Tutup" class="grid h-8 w-8 place-items-center rounded-lg text-slate-500 hover:bg-slate-100">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
        </a>
    </div>

    <nav class="mx-6 border-y border-slate-100" aria-label="Bagian formulir">
        @foreach(['biodata' => 'Biodata', 'karier' => 'Data karier', 'riwayat' => 'Riwayat'] as $k => $t)
        <a href="#{{ $k }}" class="tab" data-tab="{{ $k }}" @if($aktif === $k) aria-current="page" @endif>{{ $t }}</a>
        @endforeach
    </nav>

    <div class="px-6 py-5">

        {{-- BIODATA --}}
        <div data-panel="biodata" @if($aktif !== 'biodata') hidden @endif>
            <div class="space-y-6">
                <p class="rounded-xl bg-blue-50 px-4 py-3 text-sm text-slate-700">Kolom bertanda <span class="text-red-500">*</span> wajib diisi.</p>

                <div>
                    <h3 class="mb-3 font-bold">Identitas perawat</h3>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <x-perawat.kolom :p="$p" f="nama" label="Nama lengkap" wajib/>
                        <x-perawat.kolom :p="$p" f="nip" label="ID perawat" wajib/>
                        <x-perawat.kolom :p="$p" f="jenis_kelamin" label="Jenis kelamin" :opsi="Perawat::JENIS_KELAMIN"/>
                        <x-perawat.kolom :p="$p" f="tempat_lahir" label="Tempat lahir"/>
                        <x-perawat.kolom :p="$p" f="tanggal_lahir" label="Tanggal lahir" tipe="date"/>
                        <x-perawat.kolom :p="$p" f="telepon" label="No. telepon" tipe="tel"/>
                        <x-perawat.kolom :p="$p" f="email" label="Email" tipe="email" span/>
                    </div>
                </div>

                <div>
                    <h3 class="mb-3 font-bold">Kepegawaian</h3>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <x-perawat.kolom :p="$p" f="nomor_pegawai" label="NIP / Nomor pegawai"/>
                        <x-perawat.kolom :p="$p" f="status_kepegawaian" label="Status kepegawaian" :opsi="Perawat::STATUS"/>
                        <x-perawat.kolom :p="$p" f="unit" label="Unit kerja" :opsi="$unit" wajib/>
                        <x-perawat.kolom :p="$p" f="jabatan" label="Jabatan" :opsi="Perawat::JABATAN"/>
                        <x-perawat.kolom :p="$p" f="tanggal_mulai" label="Tanggal mulai bekerja" tipe="date" wajib/>
                        <x-perawat.kolom :p="$p" f="pendidikan" label="Pendidikan terakhir" :opsi="Perawat::PENDIDIKAN" wajib/>
                    </div>
                </div>

                <div>
                    <h3 class="mb-3 font-bold">Masa berlaku dokumen</h3>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <x-perawat.kolom :p="$p" f="no_str" label="Nomor STR"/>
                        <x-perawat.kolom :p="$p" f="str_berlaku" label="STR berlaku sampai" tipe="date"/>
                        <label class="flex items-center gap-2 text-sm font-semibold sm:col-span-2">
                            <input type="checkbox" name="str_seumur_hidup" value="1" class="h-4 w-4 accent-blue-600" @checked(old('str_seumur_hidup', $p->str_seumur_hidup))>
                            STR seumur hidup
                        </label>
                        <x-perawat.kolom :p="$p" f="no_sip" label="Nomor SIP"/>
                        <x-perawat.kolom :p="$p" f="sip_berlaku" label="SIP berlaku sampai" tipe="date"/>
                        <p class="text-sm text-slate-500 sm:col-span-2">Kosongkan tanggal jika belum diketahui. Pilih STR seumur hidup jika sesuai.</p>
                    </div>
                    <a href="#karier" data-tab="karier" class="mt-4 inline-block font-bold text-blue-600">Lanjut ke data karier</a>
                </div>
            </div>
        </div>

        {{-- DATA KARIER --}}
        <div data-panel="karier" @if($aktif !== 'karier') hidden @endif>
            <div class="space-y-6">
                <p class="rounded-xl bg-blue-50 px-4 py-3 text-sm text-slate-700">Data ini dipakai untuk menghitung kesiapan kenaikan jenjang.</p>
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-perawat.kolom :p="$p" f="jenjang" label="Jenjang klinis" :opsi="Perawat::JENJANG" :pilih="false" wajib/>
                    <x-perawat.kolom :p="$p" f="kompetensi" label="Status kompetensi" :opsi="['Kompeten', 'Perlu asesmen', 'Kedaluwarsa']" :pilih="false" wajib/>
                    <x-perawat.kolom :p="$p" f="skor" label="Skor asesmen (0-100)" tipe="number" :min="0" :max="100" :def="0"/>
                    <x-perawat.kolom :p="$p" f="jam_pelatihan" label="Jam pelatihan" tipe="number" :min="0" :max="1000" :def="0"/>
                    <x-perawat.kolom :p="$p" f="tmt_jenjang" label="TMT jenjang" tipe="date" span/>
                    <p class="-mt-2 text-sm text-slate-500 sm:col-span-2">Kosongkan untuk memakai tanggal mulai bekerja.</p>
                    <label class="flex items-center gap-3 rounded-xl border border-slate-200 p-4 text-sm sm:col-span-2">
                        <input type="checkbox" name="berkas_lengkap" value="1" class="h-5 w-5 accent-blue-600" @checked(old('berkas_lengkap', $p->berkas_lengkap))>
                        <span><b class="block">Berkas lengkap</b><span class="text-slate-500">Centang bila seluruh berkas persyaratan sudah diterima.</span></span>
                    </label>
                </div>
            </div>
        </div>

        {{-- RIWAYAT --}}
        <div data-panel="riwayat" hidden>
            <div class="space-y-4">
                @if($edit)
                <dl class="grid gap-4 sm:grid-cols-2">
                    <div><dt class="text-sm text-slate-500">Jenjang saat ini</dt><dd class="font-bold">{{ $p->jenjang }}</dd></div>
                    <div><dt class="text-sm text-slate-500">TMT jenjang</dt><dd class="font-bold">{{ $p->tmt_jenjang?->locale('id')->translatedFormat('d M Y') ?? '-' }}</dd></div>
                </dl>
                <h3 class="font-bold">Riwayat pengajuan kenaikan jenjang</h3>
                @forelse($p->pengajuan->sortByDesc('id') as $a)
                <div class="rounded-xl border border-slate-200 p-4 text-sm">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span @class(['chip', 'ok' => $a->tahap >= 5])>{{ Pengajuan::TAHAP[$a->tahap] ?? 'Selesai' }}</span>
                        <span class="text-slate-500">{{ $a->created_at->locale('id')->translatedFormat('d M Y') }}</span>
                    </div>
                    <p class="mt-2 text-slate-600">{{ $a->alasan }}</p>
                </div>
                @empty
                <p class="rounded-xl border border-dashed border-slate-300 p-6 text-center text-sm text-slate-500">Belum ada pengajuan.</p>
                @endforelse
                @else
                <p class="rounded-xl border border-dashed border-slate-300 p-6 text-center text-sm text-slate-500">Riwayat karier muncul setelah data perawat disimpan.</p>
                @endif
            </div>
        </div>
    </div>

    <div class="flex justify-end gap-2 border-t border-slate-100 px-6 py-4">
        <a class="btn2" href="{{ $tutup }}">Batal</a>
        <button class="btn">{{ $edit ? 'Simpan Perubahan' : 'Simpan Perawat' }}</button>
    </div>
</form>
</div>
<script>
(() => {
    const m = document.getElementById('modalPerawat'), tutup = @json($tutup);
    const tab = [...m.querySelectorAll('nav [data-tab]')], panel = [...m.querySelectorAll('[data-panel]')];
    const buka = n => {
        tab.forEach(t => t.dataset.tab === n ? t.setAttribute('aria-current', 'page') : t.removeAttribute('aria-current'));
        panel.forEach(x => x.hidden = x.dataset.panel !== n);
    };
    m.querySelectorAll('[data-tab]').forEach(t => t.addEventListener('click', e => { e.preventDefault(); buka(t.dataset.tab); }));
    m.addEventListener('invalid', e => { const x = e.target.closest('[data-panel]'); if (x) buka(x.dataset.panel); }, true);
    const cb = m.querySelector('[name=str_seumur_hidup]'), str = m.querySelector('[name=str_berlaku]');
    const atur = () => { str.disabled = cb.checked; };
    cb.addEventListener('change', atur); atur();
    m.addEventListener('mousedown', e => { if (e.target === m) location.href = tutup; });
    addEventListener('keydown', e => { if (e.key === 'Escape' && document.getElementById('pal').classList.contains('hidden')) location.href = tutup; });
    document.body.style.overflow = 'hidden';
    m.querySelector('[name=nama]')?.focus();
})();
</script>
