@extends('layouts.shop', ['title' => 'Sellers & makers'])

@php $all = collect($demo['products'])->filter(fn ($p) => in_array($p['status'], ['Live', 'Coming soon'])); @endphp

@section('content')
<div class="mx-auto max-w-7xl px-4 py-10" x-data="{ type: null, district: null }">
    <nav class="text-xs text-stone-500"><a href="/shop" class="hover:underline">Home</a> / <span class="text-stone-700">Sellers & makers</span></nav>
    <h1 class="mt-2 font-display text-3xl font-semibold">Sellers & makers</h1>
    <p class="mt-1 text-sm text-stone-600">{{ collect($demo['makers'])->where('type', 'Store')->count() }} verified stores and {{ collect($demo['makers'])->where('type', 'Maker')->count() }} artisan workshops across Sri Lanka. Every seller passed business-registration or NIC, bank-name and premises checks.</p>
    <div class="mt-6 flex flex-wrap gap-2">
        @foreach ([null => 'All sellers', 'Store' => 'Stores', 'Maker' => 'Artisan makers'] as $t => $label)
            <button @click="type = @js($t ?: null)" class="rounded-full px-3 py-1 text-sm font-medium ring-1" :class="type === @js($t ?: null) ? 'bg-stone-900 text-white ring-stone-900' : 'bg-white ring-stone-300'">{{ $label }}</button>
        @endforeach
    </div>
    <div class="mt-3 flex flex-wrap gap-2">
        <button @click="district = null" class="rounded-full px-3 py-1 text-xs ring-1" :class="!district ? 'bg-brand-700 text-white ring-brand-700' : 'bg-white ring-stone-300'">All districts</button>
        @foreach (collect($demo['makers'])->pluck('district')->unique()->sort() as $dist)
            <button @click="district = @js($dist)" class="rounded-full px-3 py-1 text-xs ring-1" :class="district === @js($dist) ? 'bg-brand-700 text-white ring-brand-700' : 'bg-white ring-stone-300'">{{ $dist }}</button>
        @endforeach
    </div>
    <div class="mt-8 grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach (collect($demo['makers'])->sortBy(fn ($m) => $m['type'] === 'Store' ? 1 : 0) as $mslug => $m)
            @php $mine = $all->where('maker', $mslug); @endphp
            <a href="/shop/maker/{{ $mslug }}" x-show="(!district || district === @js($m['district'])) && (!type || type === @js($m['type']))" class="group overflow-hidden rounded-2xl bg-white ring-1 ring-stone-200 hover:ring-brand-400">
                <div class="flex h-36 gap-0.5">@forelse (array_slice($m['photos'], 0, 3) as $ph)<x-art :photo="$ph" class="flex-1"/>@empty<x-art :pattern="$m['pattern']" class="flex-1"/>@endforelse</div>
                <div class="p-4">
                    <p class="font-semibold group-hover:text-brand-700">{{ $m['name'] }}</p>
                    <p class="text-xs text-stone-500">{{ $m['craft'] }} · {{ $m['district'] }} · since {{ $m['since'] }}</p>
                    <p class="mt-2 line-clamp-2 text-sm text-stone-600">{{ $m['story'] }}</p>
                    <div class="mt-3 flex items-center gap-2 text-xs"><x-badge :tone="$m['type'] === 'Store' ? 'blue' : 'green'">✓ Verified {{ $m['type'] === 'Store' ? 'store' : 'maker' }}</x-badge><span class="text-stone-500">★ {{ $m['rating'] }} · {{ $mine->count() }} products</span></div>
                </div>
            </a>
        @endforeach
    </div>
</div>
@endsection
