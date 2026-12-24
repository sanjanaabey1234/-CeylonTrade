@extends('layouts.shop', ['title' => $d['name']])

@php
    $list = collect($demo['products'])->filter(fn ($p) => $p['dept'] === $slug && in_array($p['status'], ['Live', 'Coming soon']));
    $makers = $list->pluck('maker')->unique();
    $restricted = collect(array_keys($d['subs']))->filter(fn ($s) => \App\Support\Catalog::restriction($slug, $s));
    $allRestricted = $restricted->count() === count($d['subs']);
@endphp

@section('content')
<section class="overflow-hidden bg-[#f2eadb]">
    <div class="mx-auto grid max-w-7xl items-end gap-8 px-4 pt-8 md:grid-cols-[1fr_auto]">
        <div class="pb-8 md:pb-12">
            <nav class="text-xs text-stone-600"><a href="/shop" class="hover:underline">Home</a> / <a href="/shop/categories" class="hover:underline">Categories</a> / <span class="text-stone-900">{{ $d['name'] }}</span></nav>
            <h1 class="mt-4 font-display text-4xl font-semibold text-brand-950 md:text-6xl">{{ $d['name'] }}</h1>
            <p class="mt-3 max-w-lg text-lg text-stone-700">{{ $d['blurb'] }}</p>
            <p class="mt-3 text-sm text-stone-600">{{ $list->count() }} products from {{ $makers->count() }} {{ Str::plural('seller', $makers->count()) }}</p>
        </div>
        <div class="hidden items-end gap-4 md:flex">
            @foreach (array_slice(array_keys($d['subs']), 0, 3) as $sub)
                <x-art :photo="\App\Support\ProductPhotos::path($slug, $sub, 2)" :eager="true" class="w-36 rounded-t-full lg:w-44 {{ ['h-44 lg:h-52', 'h-56 lg:h-72', 'h-48 lg:h-60'][$loop->index] }}"/>
            @endforeach
        </div>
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

    <div class="rail -mx-4 gap-3 px-4 pt-1 sm:gap-4" role="group" aria-label="Subcategories" tabindex="0">
        <button type="button" @click="sub = null" :aria-pressed="!sub" class="group w-24 text-center sm:w-28">
            <x-art :photo="$d['photo']" class="arch aspect-[4/5] w-full transition" x-bind:class="!sub ? 'ring-[3px] ring-brand-700' : 'ring-1 ring-stone-200'"/>
            <span class="mt-2 block text-xs font-semibold leading-tight sm:text-sm" :class="!sub && 'text-brand-800'">All</span><span class="text-xs text-stone-500 tnum">{{ $list->count() }}</span>
        </button>
        @foreach (array_keys($d['subs']) as $sub)
            <button type="button" @click="sub = @js($sub)" :aria-pressed="sub === @js($sub)" class="group w-24 text-center sm:w-28">
                <x-art :photo="\App\Support\ProductPhotos::path($slug, $sub)" class="arch aspect-[4/5] w-full transition" x-bind:class="sub === {{ \Illuminate\Support\Js::from($sub) }} ? 'ring-[3px] ring-brand-700' : 'ring-1 ring-stone-200'"/>
                <span class="mt-2 block text-xs font-semibold leading-tight sm:text-sm" :class="sub === @js($sub) && 'text-brand-800'">{{ $sub }}</span>
                <span class="text-xs text-stone-500 tnum">{{ $list->where('category', $sub)->count() }}@if (\App\Support\Catalog::restriction($slug, $sub)) · soon @endif</span>
            </button>
        @endforeach
    </div>
    <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
        <h2 class="font-display text-2xl font-semibold" x-text="sub || 'Everything in {{ $d['name'] }}'">Everything in {{ $d['name'] }}</h2>
        <select x-model="sort" aria-label="Sort products" class="rounded-full border-0 bg-white py-2 pl-4 pr-9 text-sm ring-1 ring-stone-300"><option value="featured">Featured</option><option value="low">Price: low to high</option><option value="high">Price: high to low</option></select>
    </div>

    <div class="mt-6 grid grid-cols-2 gap-4 md:grid-cols-3 md:gap-6 lg:grid-cols-4">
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
                    <x-art :pattern="$m['pattern']" :photo="$m['photo'] ?? null" class="h-12 w-12 rounded-lg shrink-0"/>
                    <div class="min-w-0"><p class="truncate font-medium text-sm">{{ $m['name'] }}</p><p class="text-xs text-stone-500">{{ $m['district'] }} · ★ {{ $m['rating'] }}</p></div>
                </a>
            @endforeach
        </div>
    </section>

    <section class="mt-16">
        <h2 class="font-display text-2xl font-semibold">More departments</h2>
        <div class="mt-5 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
            @foreach (collect($demo['departments'])->except($slug)->take(6) as $dslug => $dep)
                <a href="/shop/category/{{ $dslug }}" class="group overflow-hidden rounded-2xl bg-white ring-1 ring-stone-200/80 transition hover:ring-brand-300 hover:shadow-lg"><x-art :pattern="$dep['pattern']" :photo="$dep['photo'] ?? null" class="aspect-square"/><p class="p-3 text-sm font-semibold leading-tight group-hover:text-brand-700">{{ $dep['name'] }}</p></a>
            @endforeach
        </div>
    </section>
</div>
@endsection
