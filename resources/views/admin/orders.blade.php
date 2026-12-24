@extends('layouts.portal', ['portal' => 'admin', 'title' => 'Order board'])

@section('content')
<x-page-header title="Retail orders" subtitle="All retail orders by status (D8 order states). Click an order for its timeline, money and evidence."/>
<div x-data="{ q: '', f: 'All' }">
    <div class="mb-4 flex flex-wrap gap-2">
        <input x-model="q" placeholder="Search order, customer or maker" class="w-72 rounded-lg border-0 py-2 px-3 text-sm ring-1 ring-stone-300">
        @foreach (['All', 'Exceptions', 'GB', 'AU'] as $f)<button @click="f = '{{ $f }}'" class="rounded-lg px-3 py-2 text-sm ring-1" :class="f === '{{ $f }}' ? 'bg-brand-700 text-white ring-brand-700' : 'ring-stone-300 bg-white'">{{ $f }}</button>@endforeach
    </div>
    <x-card :pad="false">
        <x-table :head="['Order', 'Placed', 'Customer', 'Maker', '>Total', 'Status', 'Next']">
            @foreach ($demo['orders'] as $o)
                <tr x-show="('{{ strtolower($o['no'].' '.$o['customer'].' '.$o['maker']) }}').includes(q.toLowerCase()) && (f === 'All' || (f === 'Exceptions' && {{ $o['flag'] ? 'true' : 'false' }}) || f === '{{ $o['country'] }}')" class="hover:bg-stone-50">
                    <td class="px-4 py-2.5"><a href="/admin/orders/{{ $o['no'] }}" class="font-medium text-brand-700 hover:underline">{{ $o['no'] }}</a> @if ($o['flag'])<x-icon name="alert" class="inline h-3.5 w-3.5 text-amber-600"/>@endif</td>
                    <td class="px-4 py-2.5 whitespace-nowrap">{{ $o['placed'] }}</td><td class="px-4 py-2.5">{{ $o['customer'] }} <span class="text-xs text-stone-400">{{ $o['city'] }}, {{ $o['country'] }}</span></td><td class="px-4 py-2.5">{{ $o['maker'] }}</td>
                    <td class="px-4 py-2.5 text-right tnum">{{ usd($o['total']) }}</td><td class="px-4 py-2.5"><x-badge>{{ $o['status'] }}</x-badge></td><td class="px-4 py-2.5 text-xs text-stone-500">{{ $o['next'] }}</td>
                </tr>
            @endforeach
        </x-table>
    </x-card>
</div>
@endsection
