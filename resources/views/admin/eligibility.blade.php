@extends('layouts.portal', ['portal' => 'admin', 'title' => 'Countries & eligibility'])

@section('content')
<x-page-header title="Countries & eligibility" subtitle="One country at a time (D10, D12). A country goes live only when tax, duty and carrier set-up are confirmed."/>
<x-card title="Destinations" :pad="false">
    <x-table :head="['Code', 'Country', 'Status', 'Tax', 'Rule', 'Registration']">
        @foreach ($demo['destinations'] as [$c, $n, $s, $t, $r, $reg])
            <tr><td class="px-4 py-2.5 font-mono text-xs">{{ $c }}</td><td class="px-4 py-2.5 font-medium">{{ $n }}</td><td class="px-4 py-2.5"><x-badge>{{ $s }}</x-badge></td><td class="px-4 py-2.5">{{ $t }}</td><td class="px-4 py-2.5 text-xs text-stone-600 max-w-sm">{{ $r }}</td><td class="px-4 py-2.5 text-xs">{{ $reg }}</td></tr>
        @endforeach
    </x-table>
</x-card>
<x-card title="Materials matrix (Sri Lanka export side)" class="mt-6" :pad="false">
    <x-table :head="['Material', 'Rule', 'Listing', 'Evidence']">
        @foreach ($demo['materials'] as [$m, $r, $l, $e])
            <tr><td class="px-4 py-2.5">{{ $m }}</td><td class="px-4 py-2.5 text-xs text-stone-600">{{ $r }}</td><td class="px-4 py-2.5"><x-badge :tone="$l === 'Allowed' ? 'green' : 'red'">{{ $l }}</x-badge></td><td class="px-4 py-2.5 text-xs">{{ $e }}</td></tr>
        @endforeach
    </x-table>
</x-card>
@endsection
