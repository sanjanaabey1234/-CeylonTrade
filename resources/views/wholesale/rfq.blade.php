@extends('layouts.shop', ['title' => 'Request a quotation'])

@php
    use App\Support\Trade;
    $offers = collect($demo['products'])->map(fn ($p) => ($o = Trade::offer($p)) ? ['name' => $p['name'], 'dept' => $p['dept'], 'moq' => $o['moq'], 'tiers' => $o['tiers'], 'reason' => $o['reason']] : null)->filter();
    $pick = $offers->has((string) request('product')) ? request('product') : $offers->keys()->first();
    $input = 'block w-full rounded-lg border-0 bg-white py-2 px-3 text-sm ring-1 ring-inset ring-stone-300 focus:ring-2 focus:ring-brand-600';
@endphp

@section('content')
<div class="mx-auto max-w-3xl px-4 py-10" x-data="rfqForm(@js($offers), @js($pick), @js(max(0, (int) request('qty'))))">
    <x-page-header title="Request a quotation" subtitle="Tell us what you need. The supplier answers with a price, lead time and freight cost."/>
    @include('partials.wholesale-note')
    <x-card>
        <div class="grid gap-4 sm:grid-cols-2">
            <div class="sm:col-span-2"><x-field label="Product">
                <select class="{{ $input }}" x-model="slug" @change="qty = offer.moq">
                    @foreach ($demo['departments'] as $ds => $d)
                        @if ($offers->where('dept', $ds)->isNotEmpty())<optgroup label="{{ $d['name'] }}">@foreach ($offers->where('dept', $ds) as $s => $o)<option value="{{ $s }}" @selected($s === $pick)>{{ $o['name'] }}</option>@endforeach</optgroup>@endif
                    @endforeach
                </select></x-field>
                <p x-show="offer.reason" class="mt-1 text-xs text-stone-500" x-text="offer.reason"></p>
            </div>
            <div><x-field label="Quantity *"><input type="number" min="1" step="1" class="{{ $input }}" x-model.number="qty"></x-field>
                <p class="mt-1 text-xs" :class="qtyOk ? 'text-stone-500' : 'text-rose-700'" x-text="'Minimum ' + offer.moq + ' for this product'"></p></div>
            <div><x-field label="Your target price each (USD)"><input type="number" min="0" step="0.01" class="{{ $input }}" x-model.number="target"></x-field>
                <p class="mt-1 text-xs text-stone-500" x-text="listed ? 'Listed bulk price at this quantity: $' + listed.toFixed(2) : 'No listed bulk price'"></p></div>
            <x-field label="Deliver to"><select class="{{ $input }}" x-model="dest"><option value="GB">United Kingdom</option><option value="AU">Australia</option></select></x-field>
            <x-field label="Freight"><select class="{{ $input }}" x-model="freight"><option>Air</option><option>Sea</option><option>Not sure</option></select></x-field>
            <div class="sm:col-span-2"><x-field label="Details" hint="Colours, sizes, labels, packing, or a date you need it by."><textarea rows="3" class="{{ $input }}" x-model="note"></textarea></x-field></div>
        </div>
        <x-btn size="lg" class="mt-6 w-full" x-bind:disabled="!qtyOk" @click="send()">Send request</x-btn>
    </x-card>
</div>
<script>
function rfqForm(offers, slug, qty) {
    return {
        slug, qty: qty || offers[slug].moq, target: '', freight: 'Air', note: '',
        get offer() { return offers[this.slug] },
        get qtyOk() { return Number.isInteger(this.qty) && this.qty >= this.offer.moq },
        get listed() { return this.offer.tiers.reduce((u, t) => this.qty >= t[0] ? t[1] : u, null) },
        send() {
            const sent = readStore('ct_rfqs');
            sent.unshift({ no: 'NEW-' + (sent.length + 1), name: this.offer.name, qty: this.qty, price: this.target || null, kind: 'Awaiting supplier' });
            localStorage.setItem('ct_rfqs', JSON.stringify(sent));
            location.href = '/account/rfqs';
        },
    };
}
</script>
@endsection
