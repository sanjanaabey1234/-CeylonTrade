@extends('layouts.account', ['title' => 'Payments'])

@section('page')
<x-page-header title="Payments" subtitle="Retail orders are paid by card. Wholesale orders are paid by bank transfer in two parts."/>
<x-card title="Wholesale" :pad="false">
    <x-table :head="['Order', 'Part', '>Amount', 'Method', 'Status']">
        @foreach (collect($demo['wholesale'])->where('buyer', \App\Support\TradeDemo::BUYER) as $o)
            @foreach ([['Deposit 30%', $o['split']['deposit'], 'Paid'], ['Balance 70%', $o['split']['balance'], $o['stage'] > 3 ? 'Paid' : 'Due after inspection']] as [$part, $amt, $st])
                <tr><td class="px-4 py-2.5"><a class="font-medium text-brand-700 hover:underline" href="/account/wholesale/{{ $o['no'] }}">{{ $o['no'] }}</a></td><td class="px-4 py-2.5">{{ $part }}</td><td class="px-4 py-2.5 text-right tnum">{{ usd($amt) }}</td><td class="px-4 py-2.5">Bank transfer</td><td class="px-4 py-2.5"><x-badge>{{ $st }}</x-badge></td></tr>
            @endforeach
        @endforeach
    </x-table>
</x-card>
<x-card title="Retail" class="mt-6" :pad="false">
    <x-table :head="['Order', 'Date', '>Amount', 'Method', 'Status']">
        @foreach ([['CT-0041', '12 Oct 2027', 69.00, 'Pending payment'], ['CT-0024', '28 Sep 2027', 61.20, 'Paid'], ['CT-0001', '7 Sep 2027', 108.00, 'Paid']] as [$no, $d, $amt, $st])
            <tr><td class="px-4 py-2.5 font-medium">{{ $no }}</td><td class="px-4 py-2.5">{{ $d }}</td><td class="px-4 py-2.5 text-right tnum">{{ usd($amt) }}</td><td class="px-4 py-2.5">Card, PayHere</td><td class="px-4 py-2.5"><x-badge>{{ $st }}</x-badge></td></tr>
        @endforeach
    </x-table>
</x-card>
@endsection
