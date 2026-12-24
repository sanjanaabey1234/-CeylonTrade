@extends('layouts.portal', ['portal' => 'agent', 'title' => 'Agent dashboard'])

@section('content')
<x-page-header eyebrow="Lanka Parcel Agents (Pvt) Ltd" title="Warehouse today" subtitle="{{ \App\Support\Demo::TODAY }} · Colombo 15 export warehouse"><x-btn href="/agent/receipt"><x-icon name="scale" class="h-4 w-4"/> Record a receipt</x-btn></x-page-header>
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <x-stat label="Arriving" value="2" hint="CT-0038 Wed · CT-0040 after acceptance"/>
    <x-stat label="To document" value="1" hint="CT-0036 received 11 Oct"/>
    <x-stat label="Waiting on customer" value="1" hint="CT-0031 weighed 1.60 kg" tone="amber"/>
    <x-stat label="Paying today" value="LKR 21,163" hint="$64.40 · 3 dispatched orders" tone="green"/>
</div>
<div class="mt-6 grid gap-6 lg:grid-cols-2">
    <x-card title="Pipeline">
        <x-table :head="['Order', 'Destination', 'Stage', 'Next']">
            @foreach (collect($demo['orders'])->whereIn('status', ['Transport booked', 'Warehouse received', 'Awaiting customer', 'Internationally dispatched', 'Delayed']) as $o)
                <tr><td class="px-4 py-2 font-medium">{{ $o['no'] }}</td><td class="px-4 py-2">{{ $o['city'] }}, {{ $o['country'] }}</td><td class="px-4 py-2"><x-badge>{{ $o['status'] }}</x-badge></td><td class="px-4 py-2 text-xs text-stone-500">{{ $o['next'] }}</td></tr>
            @endforeach
        </x-table>
    </x-card>
    <x-card title="Service levels (Agent Agreement, D7)">
        <ul class="space-y-3 text-sm">
            @foreach ([['Receipt recorded within 4 working hours', '98%', 'green'], ['Dispatch within 2 working days of receipt', '94%', 'green'], ['Tracking uploaded on dispatch', '100%', 'green'], ['Quotes answered within 24 h', '86%', 'amber']] as [$l, $v, $t])
                <li class="flex justify-between"><span>{{ $l }}</span><x-badge :tone="$t">{{ $v }}</x-badge></li>
            @endforeach
        </ul>
    </x-card>
</div>
@endsection
