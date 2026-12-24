@extends('layouts.portal', ['portal' => 'maker', 'title' => 'Where it can ship'])

@section('content')
<x-page-header title="Where your products can ship" subtitle="Based on materials and each country’s rules. Set by Compliance; you can’t override it."/>
<div class="grid gap-6 lg:grid-cols-2">
    <x-card title="Destinations">
        <x-table :head="['Country', 'Status', 'Tax at checkout']">
            @foreach ($demo['destinations'] as [$c, $n, $s, $t])
                <tr><td class="px-4 py-2">{{ $n }}</td><td class="px-4 py-2"><x-badge>{{ $s }}</x-badge></td><td class="px-4 py-2 text-stone-600">{{ $t }}</td></tr>
            @endforeach
        </x-table>
    </x-card>
    <x-card title="Materials rules (Sri Lanka export)">
        <x-table :head="['Material', 'Rule', 'Listing']">
            @foreach ($demo['materials'] as [$m, $r, $l])
                <tr><td class="px-4 py-2">{{ $m }}</td><td class="px-4 py-2 text-xs text-stone-600">{{ $r }}</td><td class="px-4 py-2"><x-badge :tone="$l === 'Allowed' ? 'green' : 'red'">{{ $l }}</x-badge></td></tr>
            @endforeach
        </x-table>
    </x-card>
</div>
@endsection
