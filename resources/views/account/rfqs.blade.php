@extends('layouts.account', ['title' => 'Quotations'])

@section('page')
<x-page-header title="Quotations" subtitle="Your requests and the prices suppliers offered."><x-btn href="/wholesale/rfq"><x-icon name="plus" class="h-4 w-4"/> New request</x-btn></x-page-header>
@include('partials.wholesale-note')
<x-card :pad="false" x-data="{ sent: readStore('ct_rfqs') }">
    <x-table :head="['Request', 'Product', '>Quantity', '>Your price', '>Quoted price', 'Status']">
        <template x-for="r in sent" :key="r.no">
            <tr><td class="px-4 py-2.5 font-medium" x-text="r.no"></td><td class="px-4 py-2.5" x-text="r.name"></td><td class="px-4 py-2.5 text-right tnum" x-text="r.qty"></td><td class="px-4 py-2.5 text-right tnum" x-text="r.price ? '$' + Number(r.price).toFixed(2) : '—'"></td><td class="px-4 py-2.5 text-right">—</td><td class="px-4 py-2.5"><x-badge tone="amber"><span x-text="r.kind"></span></x-badge></td></tr>
        </template>
        @foreach (collect($demo['rfqs'])->where('buyer', \App\Support\TradeDemo::BUYER) as $r)
            <tr class="hover:bg-stone-50"><td class="px-4 py-2.5"><a href="/account/rfqs/{{ $r['no'] }}" class="whitespace-nowrap font-medium text-brand-700 hover:underline">{{ $r['no'] }}</a></td><td class="px-4 py-2.5">{{ $demo['products'][$r['product']]['name'] }}</td><td class="px-4 py-2.5 text-right tnum">{{ $r['qty'] }}</td><td class="px-4 py-2.5 text-right tnum">{{ usd($r['target']) }}</td><td class="px-4 py-2.5 text-right tnum">{{ usd($r['quote']['unit'] ?? null) }}</td><td class="px-4 py-2.5"><x-badge>{{ $r['status'] }}</x-badge></td></tr>
        @endforeach
    </x-table>
</x-card>
@endsection
