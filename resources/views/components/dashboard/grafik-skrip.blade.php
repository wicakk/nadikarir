@props(['proyeksi'])

<script>
    // Grafik gelombang: seri 1 diberi gelembung pada bulan puncak.
    const seri = [[@json($proyeksi[0]), '--brand'], [@json($proyeksi[1]), '--info']];
    const maks = Math.max(4, Math.ceil(Math.max(...seri[0][0]) / 4) * 4);
    const x = i => 40 + i * 50;
    const y = v => 230 - v / maks * 190;
    const bulan = 'Jan Feb Mar Apr Mei Jun Jul Agu Sep Okt Nov Des'.split(' ');
    const warna = n => `rgb(var(${n}))`;

    let s = `<defs><linearGradient id="gelembung" x1="0" y1="0" x2="0" y2="1">
        <stop offset="0" style="stop-color:${warna('--brand')}"/>
        <stop offset="1" style="stop-color:${warna('--brand')};stop-opacity:.05"/></linearGradient></defs>`;

    s += [0, 1, 2, 3, 4].map(k => k * maks / 4).map(v =>
        `<line x1="35" x2="595" y1="${y(v)}" y2="${y(v)}" style="stroke:rgb(var(--line))" stroke-dasharray="4"/>
         <text x="8" y="${y(v) + 4}" style="fill:rgb(var(--mute))">${v}</text>`).join('');

    s += bulan.map((b, i) =>
        `<text x="${x(i)}" y="258" text-anchor="middle" style="fill:rgb(var(--mute))">${b}</text>`).join('');

    seri.forEach(([d, c], k) => {
        const path = d.map((v, i) => i
            ? `C${x(i - 1) + 25},${y(d[i - 1])} ${x(i) - 25},${y(v)} ${x(i)},${y(v)}`
            : `M${x(0)},${y(v)}`).join('');

        if (k === 0) s += `<path d="${path}V230H40Z" style="fill:${warna(c)}" opacity=".08"/>`;
        s += `<path d="${path}" fill="none" style="stroke:${warna(c)}" stroke-width="${k === 0 ? 3 : 2.5}" stroke-linecap="round"/>`;
        s += d.map((v, i) =>
            `<circle cx="${x(i)}" cy="${y(v)}" r="4.5" style="fill:rgb(var(--surface));stroke:${warna(c)}" stroke-width="2">
                <title>${bulan[i]}: ${v} perawat</title></circle>`).join('');
    });

    const puncak = seri[0][0].indexOf(Math.max(...seri[0][0]));
    const nilai = seri[0][0][puncak];
    if (nilai > 0) {
        const cx = x(puncak), cy = y(nilai);
        s += `<rect x="${cx - 20}" y="${cy - 56}" width="40" height="${56}" rx="6" fill="url(#gelembung)"/>
              <text x="${cx}" y="${cy - 36}" text-anchor="middle" style="fill:#fff;font-weight:700;font-size:13px">${nilai}</text>
              <circle cx="${cx}" cy="${cy}" r="9" style="fill:${warna('--brand')}" opacity=".25"/>
              <circle cx="${cx}" cy="${cy}" r="5" style="fill:${warna('--brand')}"/>`;
    }

    document.getElementById('grafik').innerHTML = s;
</script>
