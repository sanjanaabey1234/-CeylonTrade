@extends('layouts.shop', ['title' => 'Bulk cart'])

@php
    use App\Support\Trade;
    $offers = collect($demo['products'])->map(fn ($p) => ($o = Trade::offer($p)) && $o['mode'] === 'open' ? ['name' => $p['name'], 'maker' => $demo['makers'][$p['maker']]['name'], 'moq' => $o['moq'], 'tiers' => $o['tiers'], 'lead' => $o['lead']] : null)->filter();
@endphp

@section('content')
<div class="mx-auto max-w-6xl px-4 py-10" x-data="bulkCart(@js($offers), {{ Trade::WHOLESALE_MIN_ORDER }}, {{ Trade::DEPOSIT }})">
    @include('partials.cart-tabs', ['on' => 'wholesale'])
    @include('partials.wholesale-note')
    <div x-show="!lines.length" x-cloak class="rounded-xl bg-white p-10 text-center ring-1 ring-stone-200">
        <p class="font-semibold">Your bulk cart is empty</p><p class="mt-1 text-sm text-stone-500">Open a product, choose Wholesale and pick a quantity.</p>
        <x-btn class="mt-4" href="/wholesale">See bulk prices</x-btn>
    </div>
    <div x-show="lines.length" x-cloak class="grid gap-8 lg:grid-cols-[1fr_340px]">
        <x-card title="Products" subtitle="The price changes when you reach the next quantity.">
            <div class="-my-4">
                <template x-for="l in lines" :key="l.slug">
                    <div class="flex flex-wrap items-center gap-4 border-b border-stone-100 py-4 last:border-0">
                        <div class="min-w-[200px] flex-1"><a :href="'/shop/product/' + l.slug + '?buy=wholesale'" class="font-medium hover:underline" x-text="offers[l.slug].name"></a><p class="text-xs text-stone-500" x-text="offers[l.slug].maker + ' · minimum ' + offers[l.slug].moq"></p>
                            <p x-show="!unit(l)" class="mt-1 text-xs text-rose-700" x-text="'Order at least ' + offers[l.slug].moq + ' for the wholesale price.'"></p></div>
                        <input type="number" min="1" step="1" :aria-label="'Quantity of ' + offers[l.slug].name" x-model.number="l.qty" @change="save()" class="w-24 rounded-lg border-0 px-3 py-2 text-sm ring-1 ring-stone-300">
                        <div class="w-28 text-right"><p class="font-semibold tnum" x-text="unit(l) ? money(unit(l) * l.qty) : '—'"></p><p class="text-xs text-stone-500 tnum" x-text="unit(l) ? money(unit(l)) + ' each' : ''"></p></div>
                        <button @click="lines = lines.filter(x => x !== l); save()" :aria-label="'Remove ' + offers[l.slug].name"><x-icon name="x" class="h-4 w-4 text-stone-500"/></button>
                    </div>
                </template>
            </div>
        </x-card>
        <x-card title="Summary">
            <dl class="space-y-2 text-sm">
                <div class="flex justify-between"><dt>Products</dt><dd class="tnum" x-text="money(total)"></dd></div>
                <div class="flex justify-between text-stone-500"><dt>Freight</dt><dd>quoted for this order</dd></div>
                <div class="flex justify-between text-stone-500"><dt>Import VAT and duty</dt><dd>paid by you</dd></div>
                <div class="flex justify-between border-t pt-2"><dt>30% deposit, before freight</dt><dd class="tnum" x-text="money(total * deposit)"></dd></div>
            </dl>
            <p x-show="valid && total < min" class="mt-4 rounded-lg bg-amber-50 p-3 text-sm text-amber-900" x-text="'Wholesale orders start at ' + money(min) + '. Add ' + money(min - total) + ' more.'"></p>
            <x-btn size="lg" class="mt-5 w-full" x-bind:disabled="!valid || total < min" @click="send()">Request proforma invoice</x-btn>
            <p class="mt-3 text-xs text-stone-500">We confirm stock, lead time and freight first. You pay nothing now.</p>
        </x-card>
    </div>
</div>
<script>
function bulkCart(offers, min, deposit) {
    return {
        offers, min, deposit,
        lines: readStore('ct_ws_cart').filter(l => offers[l.slug]),
        unit(l) { return Number.isInteger(l.qty) ? offers[l.slug].tiers.reduce((u, t) => l.qty >= t[0] ? t[1] : u, null) : null },
        get valid() { return this.lines.length > 0 && this.lines.every(l => this.unit(l)) },
        get total() { return this.lines.reduce((s, l) => s + (this.unit(l) ?? 0) * l.qty, 0) },
        money: v => '$' + v.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }),
        save() { localStorage.setItem('ct_ws_cart', JSON.stringify(this.lines)) },
        send() {
            const sent = readStore('ct_rfqs');
            for (const l of this.lines) sent.unshift({ no: 'NEW-' + (sent.length + 1), name: offers[l.slug].name, qty: l.qty, price: this.unit(l), kind: 'Proforma requested' });
            localStorage.setItem('ct_rfqs', JSON.stringify(sent));
            this.lines = []; this.save();
            location.href = '/account/rfqs';
        },
    };
}
</script>
@endsection
