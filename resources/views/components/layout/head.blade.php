<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NadiKarier</title>

    {{-- Terapkan tema sebelum halaman digambar agar tidak berkedip. --}}
    <script>
        try {
            const tema = localStorage.getItem('tema') || 'system';
            const gelap = matchMedia('(prefers-color-scheme: dark)').matches;
            if (tema === 'dark' || (tema === 'system' && gelap)) document.documentElement.classList.add('dark');
        } catch (e) {}
    </script>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <script src="{{ asset('js/tailwind.config.js') }}"></script>
</head>
