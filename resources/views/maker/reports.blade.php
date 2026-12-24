@extends('layouts.portal', ['portal' => 'maker', 'title' => 'Sales report'])

@php
    $retail = collect($demo['makerEarnings'])->filter(fn ($e) => $e[5] !== null);
    $bulk = collect($demo['wholesale'])->where('maker', 'kandy-batik')->pluck('split');
    $rows = [
        ['Retail', $retail->count(), $retail->sum(2), $retail->sum(3), $retail->sum(4), $retail->sum(5)],
        ['Wholesale (preview)', $bulk->count(), $bulk->sum('product'), $bulk->sum('commission'), $bulk->sum('transport'), $bulk->sum('supplier')],
    ];
@endphp

@section('content')
<x-page-header title="Sales report" subtitle="Orders since launch on 1 September, with every deduction. Orders still waiting for payment are left out."/>
<x-card :pad="false">
    <x-table :head="['Channel', '>Orders', '>Sales', '>Commission', '>Commission rate', '>Transport', '>You receive', '>Average order']">
        @foreach ($rows as [$n, $c, $sales, $com, $tr, $net])
            <tr><td class="px-4 py-3 font-medium">{{ $n }}</td><td class="px-4 py-3 text-right tnum">{{ $c }}</td><td class="px-4 py-3 text-right tnum">{{ usd($sales) }}</td><td class="px-4 py-3 text-right tnum">{{ usd(-$com) }}</td><td class="px-4 py-3 text-right tnum">{{ round($com / $sales * 100, 1) }}%</td><td class="px-4 py-3 text-right tnum">{{ usd(-$tr) }}</td><td class="px-4 py-3 text-right tnum font-semibold">{{ usd($net) }}</td><td class="px-4 py-3 text-right tnum">{{ usd($sales / $c) }}</td></tr>
        @endforeach
    </x-table>
</x-card>
<p class="mt-4 text-sm text-stone-500">See each order in <a href="/maker/earnings" class="text-brand-700 underline">Earnings & commission</a> and bank payments in <a href="/maker/payouts" class="text-brand-700 underline">Payout history</a>.</p>
@endsection
