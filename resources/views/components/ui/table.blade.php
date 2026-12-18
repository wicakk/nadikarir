{{-- Tabel baris-kartu: kepala kolom di bilah lembut, tiap baris berdiri sendiri. Gaya ada di theme.css. --}}
@props(['head' => []])
<div {{ $attributes->class(['overflow-x-auto']) }}>
    <table class="tabel">
        <thead>
            <tr>@foreach($head as $h)<th scope="col">{{ $h }}</th>@endforeach</tr>
        </thead>
        <tbody>{{ $slot }}</tbody>
    </table>
</div>
