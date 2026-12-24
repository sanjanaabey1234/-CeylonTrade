{{-- Wholesale side of the product page. $p = product, $offer = Trade::offer() --}}
<div x-data="{ bulk: {{ $offer['moq'] }}, tiers: @js($offer['tiers']),
        get ok() { return Number.isInteger(this.bulk) && this.bulk >= {{ $offer['moq'] }} },
        get unit() { return this.ok ? this.tiers.reduce((u, t) => this.bulk >= t[0] ? t[1] : u, null) : null },
        add() {
            const cart = readStore('ct_ws_cart'), line = cart.find(l => l.slug === '{{ $p['slug'] }}');
            line ? line.qty = this.bulk : cart.push({ slug: '{{ $p['slug'] }}', qty: this.bulk });
            localStorage.setItem('ct_ws_cart', JSON.stringify(cart));
            location.href = '/wholesale/cart';
        } }">
    @if ($offer['mode'] === 'open')
        <table class="mt-5 w-full overflow-hidden rounded-xl bg-white text-sm ring-1 ring-stone-200">
            <thead class="bg-stone-50 text-left text-xs text-stone-500"><tr><th class="px-4 py-2 font-semibold">Quantity</th><th class="px-4 py-2 text-right font-semibold">Price each</th><th class="px-4 py-2 text-right font-semibold">Below retail</th></tr></thead>
            <tbody class="divide-y divide-stone-100">
                @foreach ($offer['tiers'] as $k => [$from, $unit])
                    <tr :class="unit === {{ $unit }} && 'bg-brand-50 font-semibold'"><td class="px-4 py-2 tnum">{{ $from }}{{ isset($offer['tiers'][$k + 1]) ? ' – '.($offer['tiers'][$k + 1][0] - 1) : ' or more' }}</td><td class="px-4 py-2 text-right tnum">{{ usd($unit) }}</td><td class="px-4 py-2 text-right tnum">{{ round((1 - $unit / $p['price']) * 100) }}%</td></tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="mt-5 rounded-xl bg-white p-4 text-sm ring-1 ring-stone-200"><p class="font-semibold">Price by quotation</p><p class="mt-1 text-stone-600">{{ $offer['reason'] }}</p></div>
    @endif
    <div class="mt-5 flex flex-wrap items-end gap-3">
        <label class="text-sm font-medium">Quantity<input type="number" min="{{ $offer['moq'] }}" step="1" x-model.number="bulk" class="mt-1 block w-28 rounded-lg border-0 px-3 py-2.5 text-sm ring-1 ring-stone-300"></label>
        @if ($offer['mode'] === 'open')
            <x-btn size="lg" class="flex-1" x-bind:disabled="!ok" @click="add()">Add to bulk cart</x-btn>
        @endif
        <a :href="'/wholesale/rfq?product={{ $p['slug'] }}&qty=' + (ok ? bulk : {{ $offer['moq'] }})" class="inline-flex flex-1 items-center justify-center whitespace-nowrap rounded-lg px-5 py-3 text-base font-medium {{ $offer['mode'] === 'open' ? 'text-brand-700 ring-1 ring-inset ring-stone-300 hover:bg-stone-50' : 'bg-brand-700 text-white hover:bg-brand-800' }}">Request a quotation</a>
    </div>
    <p class="mt-2 text-sm" x-show="unit" x-text="bulk + ' × $' + (unit ?? 0).toFixed(2) + ' = $' + ((unit ?? 0) * bulk).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ', before freight'"></p>
    <p class="mt-2 text-sm text-rose-700" x-show="!ok" x-cloak>The minimum order is {{ $offer['moq'] }}.</p>
    <p class="mt-2 text-xs text-stone-500">Ready in about {{ $offer['lead'] }} days; the supplier confirms. Freight is quoted for each order. You pay import VAT and duty. Preview: wholesale opens after retail.</p>
</div>
