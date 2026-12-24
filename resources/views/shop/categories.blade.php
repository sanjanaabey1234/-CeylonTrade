@extends('layouts.shop', ['title' => 'All categories'])

@php $all = collect($demo['products'])->filter(fn ($p) => in_array($p['status'], ['Live', 'Coming soon'])); @endphp

@section('content')
<div class="mx-auto max-w-7xl px-4 py-10">
    <nav class="text-xs text-stone-500"><a href="/shop" class="hover:underline">Home</a> / <span class="text-stone-700">Categories</span></nav>
    <h1 class="mt-2 font-display text-4xl font-semibold text-brand-950 md:text-5xl">All categories</h1>
    <p class="mt-1 text-sm text-stone-600">{{ count($demo['departments']) }} departments, {{ collect($demo['departments'])->sum(fn ($d) => count($d['subs'])) }} categories, {{ $all->count() }} products. Categories marked “Coming soon” need an export permit or a dangerous-goods courier before they can be sold.</p>

    <div class="mt-6 flex flex-wrap gap-2 text-sm">
        @foreach (\App\Support\Catalog::GROUPS as $gname => $gslugs)
            <a href="#{{ \Illuminate\Support\Str::slug($gname) }}" class="rounded-full bg-white px-3 py-1 ring-1 ring-stone-300 hover:ring-brand-500">{{ $gname }}</a>
        @endforeach
    </div>

    @foreach (\App\Support\Catalog::GROUPS as $gname => $gslugs)
        <section id="{{ \Illuminate\Support\Str::slug($gname) }}" class="scroll-mt-32">
            <h2 class="mt-10 font-display text-2xl font-semibold">{{ $gname }}</h2>
            <div class="mt-4 grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($gslugs as $dslug)
                    @php
                        $dep = $demo['departments'][$dslug];
                        $inDept = $all->where('dept', $dslug);
                    @endphp
                    <article class="rise overflow-hidden rounded-3xl bg-white ring-1 ring-stone-200/80 {{ $dslug === 'handmade' ? 'sm:col-span-2 lg:col-span-3' : '' }}">
                        <a href="/shop/category/{{ $dslug }}" class="group flex items-center gap-4 p-4">
                            <x-art :pattern="$dep['pattern']" :photo="$dep['photo']" class="arch h-32 w-28 shrink-0 ring-1 ring-stone-200"/>
                            <span><span class="block font-display text-2xl font-semibold leading-tight text-brand-950 group-hover:text-brand-700">{{ $dep['name'] }}</span><span class="mt-1 block text-sm text-stone-600">{{ $dep['blurb'] }}</span><span class="mt-2 block text-sm font-semibold text-brand-700">Shop {{ $inDept->count() }} products</span></span>
                        </a>
                        <ul class="grid grid-cols-2 gap-x-3 gap-y-1 border-t border-stone-100 p-3 {{ $dslug === 'handmade' ? 'sm:grid-cols-3 lg:grid-cols-4' : '' }}">
                            @foreach ($dep['subs'] as $sub => $rk)
                                <li><a href="/shop/category/{{ $dslug }}?c={{ urlencode($sub) }}" class="flex items-center gap-2.5 rounded-xl p-1.5 text-sm leading-tight text-stone-800 hover:bg-brand-50 hover:text-brand-800">
                                    <x-art :photo="\App\Support\ProductPhotos::path($dslug, $sub)" class="h-12 w-12 shrink-0 rounded-lg ring-1 ring-stone-200"/>
                                    <span>{{ $sub }}<span class="block text-xs text-stone-500">{{ $rk ? 'Coming soon' : $inDept->where('category', $sub)->count().' products' }}</span></span>
                                </a></li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </div>
        </section>
    @endforeach
</div>
@endsection
