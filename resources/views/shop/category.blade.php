@extends('layouts.shop', ['title' => $d['name']])

@php
    $list = collect($demo['products'])->filter(fn ($p) => $p['dept'] === $slug && in_array($p['status'], ['Live', 'Coming soon']));
    $makers = $list->pluck('maker')->unique();
    $restricted = collect(array_keys($d['subs']))->filter(fn ($s) => \App\Support\Catalog::restriction($slug, $s));
    $allRestricted = $restricted->count() === count($d['subs']);
@endphp

@section('content')
<section class="relative overflow-hidden bg-stone-900 text-white">
    <x-art :pattern="$d['pattern']" class="absolute inset-0 opacity-60"/>
    <div class="relative mx-auto max-w-7xl px-4 py-14">
        <nav class="text-xs text-white/70"><a href="/shop" class="hover:underline">Home</a> / <a href="/shop/categories" class="hover:underline">Categories</a> / <span class="text-white">{{ $d['name'] }}</span></nav>
        <h1 class="mt-3 font-display text-4xl md:text-5xl font-semibold drop-shadow">{{ $d['name'] }}</h1>
        <p class="mt-2 max-w-xl text-white/90 drop-shadow">{{ $d['blurb'] }}</p>
        <p class="mt-3 text-sm text-white/80">{{ $list->count() }} products · {{ $makers->count() }} {{ Str::plural('seller', $makers->count()) }}</p>
    </div>
</section>

<div class="mx-auto max-w-7xl px-4 py-10" x-data="{ sub: @js(request('c')), sort: 'featured' }">
    @if ($restricted->isNotEmpty())
        <div class="mb-6 flex gap-3 rounded-xl p-4 text-sm ring-1 {{ $allRestricted ? 'bg-amber-50 text-amber-900 ring-amber-200' : 'bg-stone-50 text-stone-700 ring-stone-200' }}">
            <x-icon name="alert" class="h-5 w-5 shrink-0"/>
            <div>
                <p class="font-semibold">{{ $allRestricted ? 'This department is coming soon' : $restricted->join(', ', ' and ').' coming soon' }}</p>
                <p>{{ \App\Support\Catalog::restriction($slug, $restricted->first()) }} You can browse these products now; we’ll open sales once the permits are in place.</p>
            </div>
        </div>
    @endif

    <div class="flex flex-wrap items-center gap-2">
        <button @click="sub = null" class="rounded-full px-4 py-1.5 text-sm ring-1" :class="!sub ? 'bg-brand-700 text-white ring-brand-700' : 'bg-white ring-stone-300 hover:ring-brand-400'">All <span class="opacity-70">{{ $list->count() }}</span></button>
        @foreach (array_keys($d['subs']) as $sub)
            <button @click="sub = @js($sub)" class="rounded-full px-4 py-1.5 text-sm ring-1" :class="sub === @js($sub) ? 'bg-brand-700 text-white ring-brand-700' : 'bg-white ring-stone-300 hover:ring-brand-400'">
                {{ $sub }} <span class="opacity-70">{{ $list->where('category', $sub)->count() }}</span>
                @if (\App\Support\Catalog::restriction($slug, $sub))<span class="ml-1 rounded bg-stone-800 px-1 text-[9px] text-white">SOON</span>@endif
            </button>
        @endforeach
        <select x-model="sort" class="ml-auto rounded-lg border-0 py-1.5 pl-3 pr-8 text-sm ring-1 ring-stone-300"><option value="featured">Featured</option><option value="low">Price: low to high</option><option value="high">Price: high to low</option></select>
    </div>

    <div class="mt-8 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach ($list as $pslug => $p)
            <div x-show="!sub || sub === @js($p['category'])" :style="'order:' + (sort === 'low' ? {{ (int) ($p['price'] * 100) }} : sort === 'high' ? {{ 100000 - (int) ($p['price'] * 100) }} : {{ $loop->index }})">
                @include('partials.product-card', ['slug' => $pslug])
            </div>
        @endforeach
    </div>

    <section class="mt-16">
        <h2 class="font-display text-2xl font-semibold">Sellers in {{ $d['name'] }}</h2>
        <div class="mt-5 grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach ($makers as $mslug)
                @php $m = $demo['makers'][$mslug]; @endphp
                <a href="/shop/maker/{{ $mslug }}" class="flex items-center gap-3 rounded-xl bg-white p-3 ring-1 ring-stone-200 hover:ring-brand-400">
                    <x-art :pattern="$m['pattern']" class="h-12 w-12 rounded-lg shrink-0"/>
                    <div class="min-w-0"><p class="truncate font-medium text-sm">{{ $m['name'] }}</p><p class="text-xs text-stone-500">{{ $m['district'] }} · ★ {{ $m['rating'] }}</p></div>
                </a>
            @endforeach
        </div>
    </section>

    <section class="mt-16">
        <h2 class="font-display text-2xl font-semibold">More departments</h2>
        <div class="mt-5 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
            @foreach (collect($demo['departments'])->except($slug)->take(6) as $dslug => $dep)
                <a href="/shop/category/{{ $dslug }}" class="group"><x-art :pattern="$dep['pattern']" class="aspect-[4/3] rounded-xl ring-1 ring-stone-200 group-hover:ring-brand-400"/><p class="mt-2 text-sm font-medium group-hover:text-brand-700">{{ $dep['name'] }}</p></a>
            @endforeach
        </div>
    </section>
</div>
@endsection
