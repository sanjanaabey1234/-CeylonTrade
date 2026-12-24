@extends('layouts.portal', ['portal' => 'maker', 'title' => 'Quotation requests'])

@php $input = 'mt-1 block w-full rounded-lg border-0 py-2 px-3 text-sm ring-1 ring-stone-300'; @endphp

@section('content')
<x-page-header title="Quotation requests" subtitle="Answer within 3 working days. You see what you would receive before you send a price."/>
@include('partials.wholesale-note')
<div class="space-y-5">
    @foreach (collect($demo['rfqs'])->filter(fn ($r) => $demo['products'][$r['product']]['maker'] === 'kandy-batik') as $r)
        @php $p = $demo['products'][$r['product']]; $q = $r['quote']; @endphp
        <x-card :title="$r['no'].' · '.$p['name']" :subtitle="'Buyer in '.$r['country'].' · sent '.$r['sent']">
            <x-slot:actions><x-badge>{{ $r['status'] }}</x-badge></x-slot:actions>
            <div class="grid gap-6 lg:grid-cols-2">
                <dl class="space-y-2 text-sm">@foreach ([['Quantity', $r['qty']], ['Buyer’s target price', usd($r['target']).' each'], ['Your retail price', usd($p['price']).' each'], ['Freight', $r['freight'].', priced by the shipping agent'], ['Details', $r['note']]] as [$l, $v])<div class="flex justify-between gap-6"><dt class="text-stone-500">{{ $l }}</dt><dd class="text-right">{{ $v }}</dd></div>@endforeach</dl>
                @if ($r['status'] === 'Awaiting supplier')
                    <div x-data="{ unit: {{ $r['target'] }}, lead: 45, transport: 30, sent: false, rates: @js(\App\Support\Trade::WHOLESALE_COMMISSION),
                            get value() { return this.unit * {{ $r['qty'] }} },
                            get rate() { return this.rates.reduce((x, t) => this.value >= t[0] ? t[1] : x, 0) },
                            get ok() { return this.unit > 0 && this.lead > 0 && this.transport >= 0 && this.transport !== '' },
                            money: v => '$' + v.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) }">
                        <div x-show="!sent">
                            <div class="grid grid-cols-3 gap-3 text-sm">
                                <label>Price each<input type="number" min="0.01" step="0.01" x-model.number="unit" class="{{ $input }}"></label>
                                <label>Days to make<input type="number" min="1" x-model.number="lead" class="{{ $input }}"></label>
                                <label>Transport (USD)<input type="number" min="0" x-model.number="transport" class="{{ $input }}"></label>
                            </div>
                            <dl class="mt-4 space-y-1.5 text-sm" x-show="ok">
                                <div class="flex justify-between"><dt>Product value</dt><dd class="tnum" x-text="money(value)"></dd></div>
                                <div class="flex justify-between text-stone-500"><dt x-text="'Commission ' + Math.round(rate * 100) + '%'"></dt><dd class="tnum" x-text="'−' + money(value * rate)"></dd></div>
                                <div class="flex justify-between text-stone-500"><dt>Transport to Colombo</dt><dd class="tnum" x-text="'−' + money(transport)"></dd></div>
                                <div class="flex justify-between border-t pt-2 font-semibold"><dt>You receive</dt><dd class="tnum" x-text="money(value * (1 - rate) - transport)"></dd></div>
                            </dl>
                            <div class="mt-4 flex gap-2"><x-btn class="flex-1" x-bind:disabled="!ok" @click="sent = 'Quotation sent. We add freight, then the buyer has 14 days to answer.'">Send quotation</x-btn><x-btn variant="danger" @click="sent = 'Declined. The buyer has been told.'">Decline</x-btn></div>
                        </div>
                        <p x-show="sent" x-cloak role="status" class="rounded-lg bg-emerald-50 p-3 text-sm text-emerald-800" x-text="sent"></p>
                    </div>
                @else
                    <div class="text-sm"><p class="font-medium">You quoted {{ usd($q['unit']) }} each, ready in {{ $q['lead'] }} days.</p><p class="mt-1 text-stone-500">“{{ $q['message'] }}”</p>
                        @if ($order = collect($demo['wholesale'])->firstWhere('rfq', $r['no']))<x-btn size="sm" variant="secondary" class="mt-3" href="/maker/wholesale/{{ $order['no'] }}">Open order {{ $order['no'] }}</x-btn>@else<p class="mt-3 text-stone-500">Waiting for the buyer until {{ $q['until'] }}.</p>@endif</div>
                @endif
            </div>
        </x-card>
    @endforeach
</div>
@endsection
