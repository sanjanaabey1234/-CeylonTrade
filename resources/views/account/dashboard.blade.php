@extends('layouts.account', ['title' => 'My account'])

@php
    $mine = collect($demo['wholesale'])->where('buyer', \App\Support\TradeDemo::BUYER);
    $rfqs = collect($demo['rfqs'])->where('buyer', \App\Support\TradeDemo::BUYER);
@endphp

@section('page')
<x-page-header title="My account" subtitle="Shop for yourself and buy in bulk for your business from one account."/>
<div class="grid gap-6 lg:grid-cols-2">
    <x-card title="Retail" subtitle="For you and your family">
        <ul class="divide-y divide-stone-100 text-sm">
            @foreach ([['Orders on the way', '1', '/account/orders'], ['Items in your cart', '2', '/shop/cart'], ['Waiting for payment', '1', '/account/orders/CT-0041'], ['Products to review', '1', '/account/reviews'], ['Open complaints', '1', '/account/refunds']] as [$l, $v, $h])
                <li><a href="{{ $h }}" class="flex justify-between py-2.5 hover:text-brand-700"><span>{{ $l }}</span><span class="font-semibold tnum">{{ $v }}</span></a></li>
            @endforeach
        </ul>
        <x-btn class="mt-4" href="/shop">Shop retail</x-btn>
    </x-card>
    <x-card title="Wholesale" :subtitle="\App\Support\TradeDemo::BUYER">
        <ul class="divide-y divide-stone-100 text-sm">
            @foreach ([['Open wholesale orders', $mine->count(), '/account/wholesale'], ['Quotations to answer', $rfqs->where('status', 'Awaiting buyer')->count(), '/account/rfqs'], ['Requests with suppliers', $rfqs->where('status', 'Awaiting supplier')->count(), '/account/rfqs'], ['Balance still to pay', usd($mine->sum(fn ($o) => $o['split']['total'] - \App\Support\TradeDemo::paid($o))), '/account/payments'], ['Business check', 'Verified', '/account/business']] as [$l, $v, $h])
                <li><a href="{{ $h }}" class="flex justify-between py-2.5 hover:text-brand-700"><span>{{ $l }}</span><span class="font-semibold tnum">{{ $v }}</span></a></li>
            @endforeach
        </ul>
        <div class="mt-4 flex flex-wrap gap-2"><x-btn href="/wholesale">Buy in bulk</x-btn><x-btn variant="secondary" href="/wholesale/rfq">Request a quotation</x-btn></div>
        <p class="mt-3 text-xs text-stone-500">Preview: wholesale opens after retail.</p>
    </x-card>
</div>
@endsection
