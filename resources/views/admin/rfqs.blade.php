@extends('layouts.portal', ['portal' => 'admin', 'title' => 'Quotation requests'])

@section('content')
<x-page-header title="Quotation requests" subtitle="Watch for slow replies and prices far from the target. Step in when a deal is stuck."/>
@include('partials.wholesale-note')
<x-card :pad="false">
    <x-table :head="['Request', 'Sent', 'Buyer', 'Supplier', 'Product', '>Quantity', '>Target', '>Quoted', 'Status', '']">
        @foreach ($demo['rfqs'] as $r)
            @php $p = $demo['products'][$r['product']]; @endphp
            <tr><td class="px-4 py-2.5 whitespace-nowrap font-medium">{{ $r['no'] }}</td><td class="px-4 py-2.5 whitespace-nowrap">{{ $r['sent'] }}</td><td class="px-4 py-2.5">{{ $r['buyer'] }}</td><td class="px-4 py-2.5">{{ $demo['makers'][$p['maker']]['name'] }}</td><td class="px-4 py-2.5">{{ $p['name'] }}</td><td class="px-4 py-2.5 text-right tnum">{{ $r['qty'] }}</td><td class="px-4 py-2.5 text-right tnum">{{ usd($r['target']) }}</td><td class="px-4 py-2.5 text-right tnum">{{ usd($r['quote']['unit'] ?? null) }}</td><td class="px-4 py-2.5"><x-badge>{{ $r['status'] }}</x-badge></td>
                <td class="px-4 py-2.5">@if ($r['status'] !== 'Order confirmed')<x-btn size="sm" variant="secondary" @click="$dispatch('toast', 'Reminder sent for {{ $r['no'] }}')">Remind</x-btn>@endif</td></tr>
        @endforeach
    </x-table>
</x-card>
@endsection
