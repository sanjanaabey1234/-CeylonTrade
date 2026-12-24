<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Prototype' }} · Ceylon Trade Marketplace</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'ui-sans-serif', 'system-ui'], display: ['Fraunces', 'Georgia', 'serif'] },
                    colors: {
                        brand: { 50:'#effaf6',100:'#d8f3ea',200:'#b3e6d5',300:'#80d2ba',400:'#4bb79a',500:'#279c80',600:'#197d68',700:'#166455',800:'#155046',900:'#13423b',950:'#0a2622' },
                        saffron: { 50:'#fff8eb',100:'#feeac7',200:'#fdd28a',300:'#fbb44d',400:'#f99a24',500:'#e3760b',600:'#c45606',700:'#a23b09',800:'#842f0e',900:'#6d280f' },
                    },
                },
            },
        };
    </script>
    <script>
        // Prototype storage: bulk cart and quotation requests live in this browser only.
        function readStore(key) {
            try { const v = JSON.parse(localStorage.getItem(key)); return Array.isArray(v) ? v : []; } catch { return []; }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        @media (min-width: 1024px) { nav[x-cloak] { display: block !important; } }
        body { background: #fbfaf6; }
        h1, h2 { text-wrap: balance; letter-spacing: -.015em; }
        :focus-visible { outline: 2px solid #197d68; outline-offset: 2px; }
        /* The arch of a Kandyan doorway: used wherever a photo leads somewhere. */
        .arch { border-radius: 10rem 10rem 1.25rem 1.25rem; }
        .rail { display: flex; align-items: flex-start; scroll-padding-inline: 1rem; overflow-x: auto; scroll-snap-type: x proximity; scrollbar-width: thin; scrollbar-color: #cfc8b8 transparent; padding-bottom: .75rem; }
        .rail > * { scroll-snap-align: start; flex: none; }
        @media (prefers-reduced-motion: no-preference) {
            @view-transition { navigation: auto; }
            .photo { transition: transform .6s cubic-bezier(.2,.7,.2,1); }
            .group:hover .photo { transform: scale(1.06); }
            @supports (animation-timeline: view()) {
                .rise { animation: rise linear both; animation-timeline: view(); animation-range: entry 0% entry 45%; }
                @keyframes rise { from { opacity: .35; transform: translateY(28px); } }
            }
        }
        .tnum { font-variant-numeric: tabular-nums; }
        .scroll-thin::-webkit-scrollbar { height: 6px; width: 6px; }
        .scroll-thin::-webkit-scrollbar-thumb { background: #d6d3d1; border-radius: 9999px; }
    </style>
</head>
<body class="min-h-full text-stone-800 font-sans antialiased">
    @include('partials.proto-bar')
    @yield('body')
    @include('partials.toast')
</body>
</html>
