@extends('layouts.shop', ['title' => 'Cart'])

@php
    $items = [['batik-wall-hanging', 1], ['handloom-table-runner', 1]];
@endphp

@section('content')
<div class="mx-auto max-w-6xl px-4 py-10" x-data="{ svc: 'air', removed: true,
        ship() { return this.dest === 'GB' ? (this.svc === 'air' ? 30 : 58) : (this.svc === 'air' ? 20 : 49) } }">
    @include('partials.cart-tabs', ['on' => 'retail'])
    <div class="grid gap-8 lg:grid-cols-[1fr_360px]">
        <div class="space-y-5">
            <div x-show="removed" class="flex items-start gap-3 rounded-xl bg-amber-50 p-4 text-sm text-amber-900 ring-1 ring-amber-200">
                <x-icon name="alert" class="h-5 w-5 shrink-0"/>
                <div><p class="font-semibold">“Carved kolam mask” was removed from your cart</p><p>This item can’t be shipped to <span x-text="dest === 'GB' ? 'the United Kingdom' : 'Australia'"></span>: timber items need a Forest Department export permit (eligibility check, step 8).</p></div>
                <button @click="removed = false" class="ml-auto"><x-icon name="x" class="h-4 w-4"/></button>
            </div>

            <x-card title="Kandy Batik Studio" subtitle="Ships from Kandy via our Colombo export warehouse">
                <div class="divide-y divide-stone-100">
                    @foreach ($items as [$slug, $qty])
                        @php $p = $demo['products'][$slug]; @endphp
                        <div class="flex gap-4 py-3 first:pt-0">
                            <x-art :pattern="$p['pattern']" :photo="$p['photo'] ?? null" class="h-20 w-20 rounded-lg shrink-0"/>
                            <div class="flex-1"><a href="/shop/product/{{ $slug }}" class="font-medium hover:underline">{{ $p['name'] }}</a><p class="text-xs text-stone-500">{{ $p['dims'] }} · {{ $p['weight'] }} g</p><x-badge tone="green" class="mt-1.5">Eligible for <span x-text="dest"></span></x-badge></div>
                            <div class="text-right"><p class="font-semibold tnum">{{ usd($p['price']) }}</p><p class="text-xs text-stone-500">Qty {{ $qty }}</p></div>
                        </div>
                    @endforeach
                </div>
            </x-card>

            <x-card title="Shipping" subtitle="Quotes come from the shipping agent’s rate card for the packed weight (0.95 kg, 35 × 25 × 6 cm). The price is locked for 48 hours.">
                <div class="space-y-3 text-sm">
                    <label class="flex items-center gap-3 rounded-xl p-4 ring-1 cursor-pointer" :class="svc === 'air' ? 'ring-2 ring-brand-600 bg-brand-50/50' : 'ring-stone-200'">
                        <input type="radio" value="air" x-model="svc" class="text-brand-700 focus:ring-brand-600">
                        <div class="flex-1"><p class="font-semibold">Sri Lanka Post air parcel <x-badge tone="brand">Recommended</x-badge></p><p class="text-xs text-stone-500">Lanka Parcel Agents · tracked · about 7–12 days</p></div>
                        <span class="font-semibold tnum" x-text="'$' + (dest === 'GB' ? 30 : 20).toFixed(2)"></span>
                    </label>
                    <label class="flex items-center gap-3 rounded-xl p-4 ring-1 cursor-pointer" :class="svc === 'express' ? 'ring-2 ring-brand-600 bg-brand-50/50' : 'ring-stone-200'">
                        <input type="radio" value="express" x-model="svc" class="text-brand-700 focus:ring-brand-600">
                        <div class="flex-1"><p class="font-semibold">Express courier</p><p class="text-xs text-stone-500">Courier partner · 3–5 days · illustrative price</p></div>
                        <span class="font-semibold tnum" x-text="'$' + (dest === 'GB' ? 58 : 49).toFixed(2)"></span>
                    </label>
                    <p class="text-xs text-stone-500 flex items-center gap-1.5"><x-icon name="clock" class="h-3.5 w-3.5"/> Quote Q-2027-0907-114 expires in 47 h 52 min. If the parcel weighs more at the warehouse, we ask you before charging extra.</p>
                </div>
            </x-card>
        </div>

        <aside>
            <x-card title="Summary">
                <dl class="space-y-2 text-sm">
                    <div class="flex justify-between"><dt>Products</dt><dd class="tnum">$60.00</dd></div>
                    <div class="flex justify-between"><dt>Shipping</dt><dd class="tnum" x-text="'$' + ship().toFixed(2)"></dd></div>
                    <div class="flex justify-between text-stone-500"><dt>Tax</dt><dd>calculated at checkout</dd></div>
                </dl>
                <x-btn size="lg" class="mt-5 w-full" x-bind:href="'/shop/checkout?svc=' + svc" href="/shop/checkout">Continue to checkout</x-btn>
                <p class="mt-3 text-xs text-stone-500 text-center">You buy from [Company] (Pvt) Ltd. Each product names its maker.</p>
            </x-card>
        </aside>
    </div>
</div>
@endsection
