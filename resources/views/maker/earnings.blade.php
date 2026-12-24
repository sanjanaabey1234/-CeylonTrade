@extends('layouts.portal', ['portal' => 'maker', 'title' => 'Earnings'])

@section('content')
<x-page-header title="Earnings & commission" subtitle="Money moves from Pending to Available when the order completes (customer confirms, or 14 days after delivery)."/>
<div class="grid gap-4 sm:grid-cols-3 mb-6"><x-stat label="Available (paying today)" value="$46.80" hint="LKR 15,379" tone="green"/><x-stat label="Pending" value="$66.48" hint="1 order in transit"/><x-stat label="Paid this year" value="$1,284.60" hint="LKR 425,940"/></div>
<x-card title="Retail" :pad="false">
    <x-table :head="['Order', 'Date', '>Price', '>Commission 18%', '>Transport', '>Earnings', 'State']">
        @foreach ($demo['makerEarnings'] as [$no, $d, $p, $c, $t, $e, $s])
            <tr><td class="px-4 py-2.5 font-medium">{{ $no }}</td><td class="px-4 py-2.5">{{ $d }}</td><td class="px-4 py-2.5 text-right tnum">{{ usd($p) }}</td><td class="px-4 py-2.5 text-right tnum">−{{ usd($c) }}</td><td class="px-4 py-2.5 text-right tnum">{{ $t ? '−'.usd($t) : '—' }}</td><td class="px-4 py-2.5 text-right tnum font-semibold">{{ usd($e) }}</td><td class="px-4 py-2.5"><x-badge>{{ $s }}</x-badge></td></tr>
        @endforeach
    </x-table>
</x-card>
<x-card title="Wholesale (preview)" subtitle="90% is released after inspection and the buyer’s balance. The last 10% follows the 14-day claim window." class="mt-6" :pad="false">
    <x-table :head="['Order', 'Date', '>Product value', '>Commission', '>Transport', '>Earnings', 'State']">
        @foreach (collect($demo['wholesale'])->where('maker', 'kandy-batik') as $o)
            @php $s = $o['split']; @endphp
            <tr><td class="px-4 py-2.5"><a href="/maker/wholesale/{{ $o['no'] }}" class="font-medium text-brand-700 hover:underline">{{ $o['no'] }}</a></td><td class="px-4 py-2.5">{{ $o['placed'] }}</td><td class="px-4 py-2.5 text-right tnum">{{ usd($s['product']) }}</td><td class="px-4 py-2.5 text-right tnum">{{ usd(-$s['commission']) }} ({{ $s['rate'] * 100 }}%)</td><td class="px-4 py-2.5 text-right tnum">{{ usd(-$s['transport']) }}</td><td class="px-4 py-2.5 text-right tnum font-semibold">{{ usd($s['supplier']) }}</td><td class="px-4 py-2.5"><x-badge>Pending · in production</x-badge></td></tr>
        @endforeach
    </x-table>
</x-card>
@endsection
