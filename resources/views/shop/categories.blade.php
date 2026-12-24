@extends('layouts.shop', ['title' => 'All categories'])

@php $all = collect($demo['products'])->filter(fn ($p) => in_array($p['status'], ['Live', 'Coming soon'])); @endphp

@section('content')
<div class="mx-auto max-w-7xl px-4 py-10">
    <nav class="text-xs text-stone-500"><a href="/shop" class="hover:underline">Home</a> / <span class="text-stone-700">Categories</span></nav>
    <h1 class="mt-2 font-display text-3xl font-semibold">All categories</h1>
    <p class="mt-1 text-sm text-stone-600">{{ count($demo['departments']) }} departments, {{ collect($demo['departments'])->sum(fn ($d) => count($d['subs'])) }} categories, {{ $all->count() }} products. Categories marked <span class="font-semibold">SOON</span> need an export permit or a dangerous-goods courier before they can be sold.</p>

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
                    <div class="overflow-hidden rounded-2xl bg-white ring-1 ring-stone-200 hover:ring-brand-400 transition {{ $dslug === 'handmade' ? 'sm:col-span-2 lg:col-span-3' : '' }}">
                        <a href="/shop/category/{{ $dslug }}" class="block">
                            <x-art :pattern="$dep['pattern']" class="h-28">
                                <span class="absolute bottom-3 left-4 font-display text-2xl font-semibold {{ in_array($dep['pattern'], ['batik', 'batik2', 'brass', 'gem', 'wood']) ? 'text-white' : 'text-stone-900' }} drop-shadow-sm">{{ $dep['name'] }}</span>
                            </x-art>
                        </a>
                        <div class="p-4">
                            <p class="text-sm text-stone-600">{{ $dep['blurb'] }}</p>
                            <ul class="mt-3 flex flex-wrap gap-1.5">
                                @foreach ($dep['subs'] as $sub => $rk)
                                    <li><a href="/shop/category/{{ $dslug }}?c={{ urlencode($sub) }}" class="inline-block rounded-full bg-stone-100 px-2.5 py-1 text-xs text-stone-700 hover:bg-brand-50 hover:text-brand-800">{{ $sub }} <span class="text-stone-400">{{ $inDept->where('category', $sub)->count() }}</span>@if ($rk) <span class="font-semibold text-stone-500">· SOON</span>@endif</a></li>
                                @endforeach
                            </ul>
                            <a href="/shop/category/{{ $dslug }}" class="mt-4 inline-block text-sm font-medium text-brand-700 hover:underline">Shop {{ $inDept->count() }} products →</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endforeach
</div>
@endsection
