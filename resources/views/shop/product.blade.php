@extends('layouts.shop', ['title' => $p['name']])

@php
    $m = $p['maker_data'];
    $offer = \App\Support\Trade::offer($p);
    $buy = $offer && request('buy') === 'wholesale' ? 'wholesale' : 'retail';
    $dep = $demo['departments'][$p['dept']];
    $related = collect($demo['products'])->filter(fn ($r, $s) => $s !== $p['slug'] && $r['dept'] === $p['dept'] && in_array($r['status'], ['Live', 'Coming soon']))
        ->sortBy(fn ($r) => ($r['photo'] ? 0 : 2) + ($r['category'] === $p['category'] ? 0 : 1))->take(4);
@endphp

@section('content')
<div class="mx-auto max-w-7xl px-4 py-10" x-data="{ qty: 1, shot: 0, buy: '{{ $buy }}' }">
    <nav class="text-xs text-stone-500"><a href="/shop" class="hover:underline">Home</a> / <a href="/shop/category/{{ $p['dept'] }}" class="hover:underline">{{ $dep['name'] }}</a> / <a href="/shop/category/{{ $p['dept'] }}?c={{ urlencode($p['category']) }}" class="hover:underline">{{ $p['category'] }}</a> / <span class="text-stone-700">{{ $p['name'] }}</span></nav>
    <div class="mt-6 grid gap-10 lg:grid-cols-2">
        <div>
            @if ($p['photo'])
            <div class="lg:sticky lg:top-36" x-data="{ x: 50, y: 50, on: false }">
                <div class="aspect-square overflow-hidden rounded-3xl bg-white ring-1 ring-stone-200" :class="on ? 'cursor-zoom-out' : 'cursor-zoom-in'" @click="on = !on" @mouseleave="on = false" @mousemove="x = $event.offsetX / $el.clientWidth * 100; y = $event.offsetY / $el.clientHeight * 100">
                    <img src="{{ $p['photo'] }}" alt="{{ $p['name'] }}" width="640" height="640" fetchpriority="high" class="pointer-events-none h-full w-full object-cover transition-transform duration-300" :style="on && `transform: scale(2); transform-origin: ${x}% ${y}%`">
                </div>
                <p class="mt-2 text-xs text-stone-500">Example photo. Click it to zoom in.</p>
            </div>
            @else
            <x-art :pattern="$p['pattern']" class="aspect-square rounded-3xl ring-1 ring-stone-200"/>
            <p class="mt-2 text-xs text-stone-500">This is a drawing. A real photo will be added before the product goes on sale.</p>
            @endif
        </div>
        <div>
            <a href="/shop/maker/{{ $p['maker'] }}" class="text-sm font-medium text-brand-700 hover:underline">{{ $m['name'] }} · {{ $m['district'] }}</a>
            <h1 class="mt-1 font-display text-4xl font-semibold text-brand-950 md:text-5xl">{{ $p['name'] }}</h1>
            <p class="mt-2 text-sm text-stone-500">★ {{ $m['rating'] }} · {{ $m['reviews'] }} verified-purchase reviews</p>
            @if ($offer)
            <div class="mt-5 grid max-w-sm grid-cols-2 gap-1 rounded-lg bg-stone-100 p-1 text-sm">
                <button type="button" @click="buy = 'retail'" :aria-pressed="buy === 'retail'" class="rounded-md py-2" :class="buy === 'retail' ? 'bg-white shadow font-semibold' : 'text-stone-600'">Retail · from 1</button>
                <button type="button" @click="buy = 'wholesale'" :aria-pressed="buy === 'wholesale'" class="rounded-md py-2" :class="buy === 'wholesale' ? 'bg-white shadow font-semibold' : 'text-stone-600'">Wholesale · from {{ $offer['moq'] }}</button>
            </div>
            <div x-show="buy === 'wholesale'" @if ($buy === 'retail') x-cloak @endif>@include('partials.product-wholesale')</div>
            @endif
            <div x-show="buy === 'retail'" @if ($buy === 'wholesale') x-cloak @endif>
            <p class="mt-5 text-3xl font-semibold tnum">{{ usd($p['price']) }}</p>
            <p class="text-xs text-stone-500">Shipping and any destination tax are added at checkout.</p>

            @if (! empty($p['restrict']))
            <div class="mt-5 rounded-xl bg-amber-50 p-4 text-sm text-amber-900 ring-1 ring-amber-200">
                <p class="font-semibold">Coming soon: not for sale yet</p>
                <p class="mt-1">{{ $p['restrict'] }}</p>
            </div>
            <div class="mt-6 flex gap-3" x-data="{ on: false }">
                <x-btn size="lg" variant="secondary" class="flex-1" x-show="!on" @click="on = true; $dispatch('toast', 'We’ll email you when this goes on sale')"><x-icon name="bell" class="h-4 w-4"/> Notify me when available</x-btn>
                <p x-show="on" x-cloak class="flex-1 rounded-lg bg-emerald-50 px-4 py-3 text-sm text-emerald-800">You’re on the list for this item.</p>
                <x-btn size="lg" variant="ghost" href="/shop/category/{{ $p['dept'] }}">Browse {{ $dep['name'] }}</x-btn>
            </div>
            @else
            <div class="mt-5 rounded-xl p-4 text-sm" :class="{{ json_encode($p['ships']) }}[dest] ? 'bg-emerald-50 text-emerald-900' : 'bg-rose-50 text-rose-900'">
                <template x-if="{{ json_encode($p['ships']) }}[dest]">
                    <p><strong>Ships to <span x-text="dest === 'GB' ? 'the United Kingdom' : 'Australia'"></span></strong> by Sri Lanka Post air parcel, about 7–12 days.
                        <span x-show="dest === 'GB'">UK VAT (20%) is added at checkout on orders of £135 or less.</span>
                        <span x-show="dest === 'AU'">No GST is charged at checkout yet. Other import charges may apply.</span></p>
                </template>
                <template x-if="!{{ json_encode($p['ships']) }}[dest]"><p><strong>This item can’t be shipped to your country.</strong> {{ $p['desc'] }}</p></template>
            </div>

            <div class="mt-6 flex items-center gap-3">
                <div class="flex items-center rounded-lg ring-1 ring-stone-300">
                    <button class="px-3 py-2" @click="qty = Math.max(1, qty - 1)">−</button><span class="w-8 text-center tnum" x-text="qty"></span><button class="px-3 py-2" @click="qty = Math.min({{ $p['stock'] }}, qty + 1)">+</button>
                </div>
                <x-btn size="lg" class="flex-1" x-bind:disabled="!{{ json_encode($p['ships']) }}[dest]" @click="$dispatch('toast', 'Added to cart: ' + qty + ' × {{ addslashes($p['name']) }}'); setTimeout(() => location.href = '/shop/cart', 900)">Add to cart</x-btn>
            </div>
            <p class="mt-2 text-xs text-stone-500">{{ $p['stock'] }} in stock · {{ $p['dept'] === 'handmade' ? 'handmade, small variations are normal' : 'sealed, with the manufacturer’s warranty where stated' }}</p>
            @endif
            </div>

            <div class="mt-8 space-y-4 text-sm">
                <p class="text-stone-700">{{ $p['desc'] }}</p>
                <dl class="grid grid-cols-2 gap-x-6 gap-y-2 rounded-xl bg-white ring-1 ring-stone-200 p-4">
                    <dt class="text-stone-500">Materials</dt><dd>{{ implode(', ', $p['materials']) }}</dd>
                    <dt class="text-stone-500">Size</dt><dd>{{ $p['dims'] }}</dd>
                    <dt class="text-stone-500">Packed weight</dt><dd>{{ number_format($p['weight']) }} g</dd>
                    <dt class="text-stone-500">Origin</dt><dd>{{ $m['district'] }}, Sri Lanka</dd>
                    <dt class="text-stone-500">Seller</dt><dd>[Company] (Pvt) Ltd, {{ $m['type'] === 'Store' ? 'supplied' : 'made' }} by {{ $m['name'] }}</dd>
                </dl>
                <div class="rounded-xl bg-saffron-50 p-4">
                    <p class="font-semibold text-saffron-900">{{ $m['type'] === 'Store' ? 'About the seller' : 'The maker’s story' }}</p>
                    <p class="mt-1 text-saffron-900/80">{{ $m['story'] }}</p>
                </div>
            </div>
        </div>
    </div>

    @if ($related->isNotEmpty())
    <section class="mt-14">
        <div class="flex items-end justify-between">
            <h2 class="font-display text-2xl font-semibold">More in {{ $dep['name'] }}</h2>
            <a href="/shop/category/{{ $p['dept'] }}" class="text-sm font-medium text-brand-700 hover:underline">See all →</a>
        </div>
        <div class="mt-5 grid grid-cols-2 md:grid-cols-4 gap-6">
            @foreach ($related as $rslug => $rp)
                @include('partials.product-card', ['slug' => $rslug, 'p' => $rp])
            @endforeach
        </div>
    </section>
    @endif

    <section class="mt-14">
        <h2 class="font-display text-2xl font-semibold">Reviews</h2>
        <div class="mt-4 grid md:grid-cols-3 gap-4">
            @foreach ([['A. Perera', 'Manchester', 'Beautiful colours, exactly like the photos. It arrived in two weeks, well packed.', 'Order CT-0001'], ['S. Rajan', 'Melbourne', 'Lovely to know exactly who made it. Tracking was clear the whole way.', 'Order CT-0014'], ['J. Thomas', 'Leeds', 'Quality is excellent. I was asked before an extra postage charge, which I appreciated.', 'Order CT-0031']] as [$n, $c, $t, $o])
                <div class="rounded-xl bg-white ring-1 ring-stone-200 p-4 text-sm"><p class="text-saffron-500">★★★★★</p><p class="mt-2 text-stone-700">{{ $t }}</p><p class="mt-3 text-xs text-stone-500">{{ $n }}, {{ $c }} · <x-badge tone="green">Verified purchase</x-badge></p></div>
            @endforeach
        </div>
    </section>
</div>
@endsection
