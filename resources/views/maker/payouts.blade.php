@extends('layouts.portal', ['portal' => 'maker', 'title' => 'Payout history'])

@section('content')
<x-page-header title="Payout history" subtitle="Weekly batches every Tuesday. USD converted at the bank’s buying rate on the day."/>
<x-card :pad="false">
    <x-table :head="['Batch', 'Orders', '>USD', '>Rate', '>LKR', 'Bank ref', 'Status']">
        <tr><td class="px-4 py-2.5 font-medium">Tue 12 Oct 2027</td><td class="px-4 py-2.5">CT-0001</td><td class="px-4 py-2.5 text-right tnum">$46.80</td><td class="px-4 py-2.5 text-right tnum">328.62</td><td class="px-4 py-2.5 text-right tnum">15,379</td><td class="px-4 py-2.5 text-stone-400">after approval</td><td class="px-4 py-2.5"><x-badge>Scheduled</x-badge></td></tr>
        <tr><td class="px-4 py-2.5 font-medium">Tue 5 Oct 2027</td><td class="px-4 py-2.5">CT-0009</td><td class="px-4 py-2.5 text-right tnum">$32.04</td><td class="px-4 py-2.5 text-right tnum">329.10</td><td class="px-4 py-2.5 text-right tnum">10,544</td><td class="px-4 py-2.5">SLIPS 7781203</td><td class="px-4 py-2.5"><x-badge>Paid</x-badge></td></tr>
        <tr><td class="px-4 py-2.5 font-medium">Tue 21 Sep 2027</td><td class="px-4 py-2.5">CT-0003, CT-0005</td><td class="px-4 py-2.5 text-right tnum">$88.56</td><td class="px-4 py-2.5 text-right tnum">330.40</td><td class="px-4 py-2.5 text-right tnum">29,260</td><td class="px-4 py-2.5">SLIPS 7712088</td><td class="px-4 py-2.5"><x-badge>Paid</x-badge></td></tr>
    </x-table>
</x-card>
<p class="mt-4 text-xs text-stone-500">Each payout comes with a remittance statement (PDF) listing orders, deductions and rate. Tax: we don’t withhold tax on supplier payments; keep these for your own records.</p>
@endsection
