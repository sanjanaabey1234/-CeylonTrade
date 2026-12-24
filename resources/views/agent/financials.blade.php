@extends('layouts.portal', ['portal' => 'agent', 'title' => 'Financials'])

@section('content')
<x-page-header title="Financials" subtitle="You’re paid the shipping charge less the 8% referral fee, once a parcel is dispatched with tracking."/>
<div class="grid gap-4 sm:grid-cols-3 mb-6"><x-stat label="In today’s batch" value="$64.40" hint="LKR 21,163 at Rs 328.62" tone="green"/><x-stat label="Available next week" value="$18.40" hint="CT-0033"/><x-stat label="Paid this quarter" value="$612.30"/></div>
<x-card title="Statement">
    <x-table :head="['Order', 'Dispatched', '>Shipping charged', '>Referral 8%', '>Your payable', 'Paid']">
        <tr><td class="px-4 py-2.5 font-medium">CT-0001</td><td class="px-4 py-2.5">13 Sep</td><td class="px-4 py-2.5 text-right tnum">$30.00</td><td class="px-4 py-2.5 text-right tnum">−$2.40</td><td class="px-4 py-2.5 text-right tnum font-semibold">$27.60</td><td class="px-4 py-2.5">14 Sep · LKR 9,070</td></tr>
        <tr><td class="px-4 py-2.5 font-medium">CT-0029, CT-0030, CT-0033</td><td class="px-4 py-2.5">6–9 Oct</td><td class="px-4 py-2.5 text-right tnum">$70.00</td><td class="px-4 py-2.5 text-right tnum">−$5.60</td><td class="px-4 py-2.5 text-right tnum font-semibold">$64.40</td><td class="px-4 py-2.5"><x-badge>Scheduled 12 Oct</x-badge></td></tr>
    </x-table>
</x-card>
@endsection
