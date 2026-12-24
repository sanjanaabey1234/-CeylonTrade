@extends('layouts.account', ['title' => $r['no']])

@php
    $p = $demo['products'][$r['product']];
    $q = $r['quote'];
    $s = $q ? \App\Support\Trade::wholesaleSplit($q['unit'] * $r['qty'], $q['freight'], $q['transport']) : null;
@endphp

@section('page')
<x-page-header eyebrow="Quotation request" :title="$r['no']" :subtitle="$p['name'].' · '.$demo['makers'][$p['maker']]['name']"><x-badge>{{ $r['status'] }}</x-badge></x-page-header>
@include('partials.wholesale-note')
<div class="grid gap-6 lg:grid-cols-2">
    <x-card title="You asked for" :subtitle="$r['sent']">
        <dl class="space-y-2 text-sm">@foreach ([['Quantity', $r['qty']], ['Target price each', usd($r['target'])], ['Freight', $r['freight']], ['Details', $r['note']]] as [$l, $v])<div class="flex justify-between gap-6"><dt class="text-stone-500">{{ $l }}</dt><dd class="text-right">{{ $v }}</dd></div>@endforeach</dl>
    </x-card>
    @if ($q)
        <x-card title="Supplier’s quotation" :subtitle="$r['status'] === 'Awaiting buyer' ? 'Valid until '.$q['until'] : 'Accepted'" x-data="{ state: '', price: {{ $r['target'] }} }">
            <p class="text-sm text-stone-600">“{{ $q['message'] }}”</p>
            <dl class="mt-4 space-y-2 text-sm">
                @foreach ([['Products: '.$r['qty'].' × '.usd($q['unit']), usd($s['product'])], ['Freight ('.strtolower($r['freight']).')', usd($q['freight'])], ['Total', usd($s['total'])], ['Deposit now (30%)', usd($s['deposit'])], ['Balance after inspection (70%)', usd($s['balance'])], ['Ready in', $q['lead'].' days after deposit']] as $i => [$l, $v])
                    <div class="flex justify-between {{ $i === 2 ? 'border-t pt-2 font-semibold' : '' }}"><dt>{{ $l }}</dt><dd class="tnum">{{ $v }}</dd></div>
                @endforeach
            </dl>
            <p class="mt-3 text-xs text-stone-500">Import VAT and duty are not included.</p>
            @if ($r['status'] === 'Awaiting buyer')
                <div class="mt-5" x-show="!state">
                    <x-btn class="w-full" @click="state = 'Accepted. Your proforma invoice with bank details is being prepared.'">Accept quotation</x-btn>
                    <div class="mt-3 flex gap-2"><input type="number" step="0.01" min="0.01" x-model.number="price" aria-label="Your price each" class="w-28 rounded-lg border-0 px-3 py-2 text-sm ring-1 ring-stone-300"><x-btn variant="secondary" class="flex-1" x-bind:disabled="!(price > 0)" @click="state = 'New price of $' + price.toFixed(2) + ' each sent to the supplier.'">Offer a different price</x-btn></div>
                    <x-btn variant="ghost" class="mt-2 w-full" @click="state = 'Declined. The supplier has been told.'">Decline</x-btn>
                </div>
                <p x-show="state" x-cloak role="status" class="mt-5 rounded-lg bg-emerald-50 p-3 text-sm text-emerald-800" x-text="state"></p>
            @elseif ($order = collect($demo['wholesale'])->firstWhere('rfq', $r['no']))
                <x-btn class="mt-5 w-full" variant="secondary" href="/account/wholesale/{{ $order['no'] }}">Open order {{ $order['no'] }}</x-btn>
            @endif
        </x-card>
    @else
        <x-card title="Supplier’s quotation"><p class="text-sm text-stone-600">Not answered yet. Suppliers have 3 working days to reply.</p></x-card>
    @endif
</div>
@endsection
