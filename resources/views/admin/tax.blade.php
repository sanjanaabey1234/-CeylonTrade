@extends('layouts.portal', ['portal' => 'admin', 'title' => 'Tax'])

@php
    $gb = collect($demo['orders'])->where('country', 'GB')->where('tax', '>', 0);
    $au = collect($demo['orders'])->where('country', 'AU');
    $audRate = 1.50;
@endphp

@section('content')
<x-page-header title="Tax" subtitle="UK VAT is collected at checkout on consignments ≤ £135 (seller is liable). Australian GST registration is tracked against A$75,000 (D6)."/>
<div class="grid gap-6 lg:grid-cols-2">
    <x-card title="UK VAT return data · orders in this prototype" :pad="false">
        <x-table :head="['Order', 'Placed', '>Net (product + shipping)', '>VAT 20%']">
            @foreach ($gb as $o)
                <tr><td class="px-4 py-2">{{ $o['no'] }}</td><td class="px-4 py-2">{{ $o['placed'] }}</td><td class="px-4 py-2 text-right tnum">{{ usd($o['product'] + $o['shipping']) }}</td><td class="px-4 py-2 text-right tnum">{{ usd($o['tax']) }}</td></tr>
            @endforeach
            <tr class="font-semibold"><td class="px-4 py-2" colspan="2">Box 1 (output VAT) · Box 6 (sales)</td><td class="px-4 py-2 text-right tnum">{{ usd($gb->sum(fn ($o) => $o['product'] + $o['shipping'])) }}</td><td class="px-4 py-2 text-right tnum">{{ usd($gb->sum('tax')) }}</td></tr>
        </x-table>
        <p class="px-5 py-3 text-xs text-stone-500">Converted to GBP at HMRC’s monthly rate on filing. Filed quarterly via Making Tax Digital by the tax adviser.</p>
    </x-card>
    <x-card title="Australian GST registration tracker">
        @php $aud = $au->sum('total') * $audRate; @endphp
        <p class="text-sm text-stone-600">AU sales in the last 12 months: <strong class="tnum">A${{ number_format($aud, 2) }}</strong> of A$75,000 ({{ number_format($aud / 75000 * 100, 2) }}%)</p>
        <div class="mt-3 h-3 rounded-full bg-stone-100 overflow-hidden"><div class="h-full bg-brand-600" style="width: {{ max(1, $aud / 75000 * 100) }}%"></div></div>
        <p class="mt-3 text-xs text-stone-500">Converted at an illustrative A$1.50 per USD. Alert at 80% (A$60,000); register and start charging 10% GST before crossing.</p>
        <x-table class="mt-4" :head="['Order', '>USD', 'Status']">
            @foreach ($au as $o)<tr><td class="px-4 py-2">{{ $o['no'] }}</td><td class="px-4 py-2 text-right tnum">{{ usd($o['total']) }}</td><td class="px-4 py-2"><x-badge>{{ $o['status'] }}</x-badge></td></tr>@endforeach
        </x-table>
    </x-card>
</div>
@endsection
