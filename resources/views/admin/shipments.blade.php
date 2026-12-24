@extends('layouts.portal', ['portal' => 'admin', 'title' => 'Shipping & freight'])

@section('content')
<x-page-header title="Shipping & freight" subtitle="Retail parcels and wholesale freight in one list, so late shipments are easy to spot."/>
<div x-data="{ f: 'All' }">
    <div class="mb-4 flex gap-2">@foreach (['All', 'Retail', 'Wholesale'] as $f)<button @click="f = '{{ $f }}'" class="rounded-lg px-3 py-2 text-sm ring-1" :class="f === '{{ $f }}' ? 'bg-brand-700 text-white ring-brand-700' : 'bg-white ring-stone-300'">{{ $f }}</button>@endforeach</div>
    <x-card :pad="false">
        <x-table :head="['Order', 'Type', 'To', 'Method', 'Status', 'Next']">
            @foreach (collect($demo['orders'])->whereNotIn('status', ['Pending payment', 'Payment confirmed', 'Completed']) as $o)
                <tr x-show="f !== 'Wholesale'"><td class="px-4 py-2.5"><a href="/admin/orders/{{ $o['no'] }}" class="font-medium text-brand-700 hover:underline">{{ $o['no'] }}</a></td><td class="px-4 py-2.5">Retail</td><td class="px-4 py-2.5">{{ $o['city'] }}, {{ $o['country'] }}</td><td class="px-4 py-2.5">Air parcel</td><td class="px-4 py-2.5"><x-badge>{{ $o['status'] }}</x-badge></td><td class="px-4 py-2.5 text-stone-500">{{ $o['next'] }}</td></tr>
            @endforeach
            @foreach ($demo['wholesale'] as $o)
                <tr x-show="f !== 'Retail'"><td class="px-4 py-2.5"><a href="/admin/wholesale/{{ $o['no'] }}" class="font-medium text-brand-700 hover:underline">{{ $o['no'] }}</a></td><td class="px-4 py-2.5">Wholesale <span class="text-xs text-stone-500">(preview)</span></td><td class="px-4 py-2.5">{{ $o['city'] }}, {{ $o['country'] }}</td><td class="px-4 py-2.5">{{ $o['mode'] }}</td><td class="px-4 py-2.5"><x-badge tone="blue">{{ \App\Support\TradeDemo::STAGES[$o['stage']][0] }}</x-badge></td><td class="px-4 py-2.5 text-stone-500">Due {{ $o['eta'] }}</td></tr>
            @endforeach
        </x-table>
    </x-card>
</div>
@endsection
