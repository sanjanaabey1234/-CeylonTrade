@extends('layouts.portal', ['portal' => 'maker', 'title' => 'Retail & wholesale settings'])

@section('content')
<x-page-header title="Retail & wholesale settings" subtitle="Choose how each product is sold. Turn wholesale on only if you can make the minimum quantity on time."/>
@include('partials.wholesale-note')
<x-card :pad="false">
    <x-table class="[&_td]:!px-3 [&_th]:!px-3" :head="['Product', '>Price', 'Retail', 'Bulk', 'Minimum', 'Bulk price at 1×, 3×, 6×', '']">
        @foreach (collect($demo['products'])->where('maker', 'kandy-batik') as $slug => $p)
            @if ($of = \App\Support\Trade::offer($p))
            <tr x-data="{ retail: true, bulk: true, moq: {{ $of['moq'] }}, t: @js(array_column($of['tiers'], 1)), saved: true,
                    get error() {
                        if (!this.retail && !this.bulk) return 'Turn on at least one.';
                        if (!this.bulk) return '';
                        if (!Number.isInteger(this.moq) || this.moq < 2) return 'Minimum must be 2 or more.';
                        if (!this.t.every(v => v > 0 && v < {{ $p['price'] }})) return 'Bulk prices must be below retail.';
                        return this.t[1] > this.t[0] || this.t[2] > this.t[1] ? 'Price should fall as quantity rises.' : '';
                    } }" @input="saved = false" @change="saved = false">
                <td class="px-4 py-2.5 min-w-[180px]"><a href="/shop/product/{{ $slug }}?buy=wholesale" class="font-medium hover:underline">{{ $p['name'] }}</a><p x-show="error" x-cloak class="text-xs text-rose-700" x-text="error"></p></td>
                <td class="px-4 py-2.5 text-right tnum">{{ usd($p['price']) }}</td>
                <td class="px-4 py-2.5"><input type="checkbox" x-model="retail" aria-label="Sell {{ $p['name'] }} retail" class="rounded text-brand-700"></td>
                <td class="px-4 py-2.5"><input type="checkbox" x-model="bulk" aria-label="Sell {{ $p['name'] }} wholesale" class="rounded text-brand-700"></td>
                <td class="px-4 py-2.5"><input type="number" min="2" x-model.number="moq" :disabled="!bulk" aria-label="Minimum quantity" class="w-16 rounded-lg border-0 px-2 py-1.5 text-sm ring-1 ring-stone-300 disabled:opacity-40"></td>
                <td class="px-4 py-2.5"><div class="flex gap-2">@foreach ([0, 1, 2] as $i)<input type="number" min="0.01" step="0.01" x-model.number="t[{{ $i }}]" :disabled="!bulk" aria-label="Bulk price {{ $i + 1 }}" class="w-[4.75rem] rounded-lg border-0 px-2 py-1.5 text-sm ring-1 ring-stone-300 disabled:opacity-40">@endforeach</div></td>
                <td class="px-4 py-2.5"><x-btn size="sm" x-bind:disabled="saved || !!error" @click="saved = true; $dispatch('toast', 'Saved. New prices apply to new orders only.')">Save</x-btn></td>
            </tr>
            @endif
        @endforeach
    </x-table>
</x-card>
@endsection
