@extends('layouts.shop', ['title' => $m['name']])

@section('content')
<div class="flex h-56 gap-1 md:h-72">@forelse ($m['photos'] as $ph)<x-art :photo="$ph" :eager="true" class="flex-1 {{ $loop->index > 1 ? 'hidden md:block' : '' }}"/>@empty<x-art :pattern="$m['pattern']" class="flex-1"/>@endforelse</div>
<div class="mx-auto max-w-7xl px-4">
    <div class="-mt-14 relative rounded-2xl bg-white ring-1 ring-stone-200 shadow-sm p-6 md:flex gap-6 items-center">
        <span class="grid h-20 w-20 shrink-0 place-items-center rounded-xl bg-brand-700 font-display text-3xl text-white">{{ substr($m['name'], 0, 1) }}</span>
        <div class="mt-4 md:mt-0">
            <h1 class="font-display text-3xl font-semibold">{{ $m['name'] }}</h1>
            <p class="text-sm text-stone-600">{{ $m['craft'] }} · {{ $m['district'] }} district · {{ $m['artisans'] }} {{ $m['type'] === 'Store' ? 'staff · trading since' : 'artisans · making since' }} {{ $m['since'] }}</p>
            <div class="mt-2 flex gap-2"><x-badge :tone="$m['type'] === 'Store' ? 'blue' : 'green'">✓ Verified {{ $m['type'] === 'Store' ? 'store' : 'maker' }}</x-badge><x-badge tone="gray">★ {{ $m['rating'] }} ({{ $m['reviews'] }})</x-badge></div>
        </div>
    </div>
    <div class="mt-10 grid gap-10 lg:grid-cols-[1fr_2fr]">
        <div>
            <h2 class="font-display text-xl font-semibold">Our story</h2>
            <p class="mt-2 text-stone-700">{{ $m['story'] }}</p>
            <div class="mt-4 grid grid-cols-2 gap-3">
                @if ($m['type'] === 'Store')<x-photo label="Showroom"/><x-photo label="Packing area"/>@else<x-photo label="Workshop"/><x-photo label="At the loom"/>@endif
            </div>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-6 content-start">
            @foreach (collect($demo['products'])->filter(fn ($p) => $p['maker'] === $slug && in_array($p['status'], ['Live', 'Coming soon'])) as $slug2 => $p)
                @include('partials.product-card', ['slug' => $slug2])
            @endforeach
        </div>
    </div>
</div>
@endsection
