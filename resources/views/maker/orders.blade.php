@extends('layouts.portal', ['portal' => 'maker', 'title' => 'Orders'])

@section('content')
<x-page-header title="Retail orders" subtitle="You see the destination city and items, never the customer’s full address or payment details."/>
<x-card :pad="false">
    <x-table :head="['Order', 'Placed', 'Ships to', '>Your price', 'Status', 'Next step']">
        @foreach (collect($demo['orders'])->where('maker', 'Kandy Batik Studio')->concat([['no' => 'CT-0009', 'placed' => '15 Sep 2027', 'city' => 'London', 'country' => 'GB', 'product' => 42.00, 'status' => 'Completed', 'next' => 'Paid 5 Oct']]) as $o)
            <tr><td class="px-4 py-2.5"><a href="/maker/orders/{{ in_array($o['no'], ['CT-0001', 'CT-0033', 'CT-0041']) ? $o['no'] : 'CT-0001' }}" class="font-medium text-brand-700 hover:underline">{{ $o['no'] }}</a></td><td class="px-4 py-2.5">{{ $o['placed'] }}</td><td class="px-4 py-2.5">{{ $o['city'] }}, {{ $o['country'] }}</td><td class="px-4 py-2.5 text-right tnum">{{ usd($o['product']) }}</td><td class="px-4 py-2.5"><x-badge>{{ $o['status'] }}</x-badge></td><td class="px-4 py-2.5 text-stone-500">{{ $o['next'] }}</td></tr>
        @endforeach
    </x-table>
</x-card>
<p class="mt-4 text-sm text-stone-500">Prototype tip: open <a class="underline text-brand-700" href="/maker/orders/CT-0040">CT-0040</a> to try accepting a fresh order (48-hour clock).</p>
@endsection
