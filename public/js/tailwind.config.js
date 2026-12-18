/* Menghubungkan token CSS (theme.css) ke utilitas Tailwind, mis. bg-brand, text-mute. */
(() => {
    const token = (nama) => `rgb(var(--${nama}) / <alpha-value>)`;

    tailwind.config = {
        darkMode: 'class',
        theme: {
            extend: {
                colors: {
                    canvas: token('canvas'),
                    page: token('page'),
                    g1: token('g1'),
                    g2: token('g2'),
                    surface: token('surface'),
                    raised: token('raised'),
                    line: token('line'),
                    ink: token('ink'),
                    mute: token('mute'),
                    brand: token('brand'),
                    'brand-ink': token('brand-ink'),
                    side: token('side'),
                    ok: token('ok'),
                    warn: token('warn'),
                    bad: token('bad'),
                    info: token('info'),
                    head: token('head'),
                    'head-ink': token('head-ink'),
                    'on-tone': token('on-tone'),
                },
                fontFamily: {
                    sans: ['Plus Jakarta Sans', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                },
                borderRadius: { md: '.25rem', lg: '.375rem', xl: '.375rem', '2xl': '.5rem', '3xl': '.625rem' },
                boxShadow: { card: 'var(--shadow)' },
            },
        },
    };
})();
