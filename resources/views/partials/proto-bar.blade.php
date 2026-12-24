@php
    $roles = [
        ['Screen map', '/', 'Every screen'],
        ['Customer', '/shop', 'Storefront and account'],
        ['Maker', '/maker', 'Kandy Batik Studio'],
        ['Shipping agent', '/agent', 'Lanka Parcel Agents'],
        ['Transporter', '/driver', 'Kandy Hill Couriers'],
        ['Admin', '/admin', 'Operations · Compliance · Finance'],
        ['CT-0001 replay', '/journey', 'Day by day, all roles'],
    ];
    $path = '/'.ltrim(request()->path(), '/');
    $current = collect($roles)->first(fn ($r) => $r[1] !== '/' && str_starts_with($path, $r[1]))
        ?? (str_starts_with($path, '/account') || str_starts_with($path, '/wholesale') || str_starts_with($path, '/how') || str_starts_with($path, '/sell') || str_starts_with($path, '/login') ? $roles[1] : $roles[0]);
@endphp
<div class="bg-stone-900 text-stone-200 text-xs">
    <div class="mx-auto max-w-[1400px] px-4 h-9 flex items-center gap-3">
        <span class="inline-flex items-center gap-1.5 font-semibold text-saffron-300">
            <span class="h-1.5 w-1.5 rounded-full bg-saffron-400 animate-pulse"></span> Clickable prototype
        </span>
        <span class="hidden md:inline text-stone-400">Sample data · order CT-0001 from D1–D12 · no real payments · today is {{ \App\Support\Demo::TODAY }}</span>
        <div class="ml-auto relative" x-data="{ open: false }" @click.outside="open = false">
            <button @click="open = !open" class="inline-flex items-center gap-2 rounded-md bg-stone-800 hover:bg-stone-700 px-2.5 py-1">
                <span class="text-stone-400">Viewing as</span> <span class="font-semibold text-white">{{ $current[0] }}</span>
                <svg class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor"><path d="M5.5 7.5 10 12l4.5-4.5"/></svg>
            </button>
            <div x-show="open" x-cloak x-transition class="absolute right-0 mt-1 w-64 rounded-lg bg-white text-stone-700 shadow-xl ring-1 ring-black/5 z-50 py-1">
                @foreach ($roles as $r)
                    <a href="{{ $r[1] }}" class="flex flex-col px-3 py-2 hover:bg-stone-50 {{ $r[0] === $current[0] ? 'bg-brand-50' : '' }}">
                        <span class="font-semibold text-sm">{{ $r[0] }}</span>
                        <span class="text-stone-500">{{ $r[2] }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
