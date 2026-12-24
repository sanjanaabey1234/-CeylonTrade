@extends('layouts.portal', ['portal' => 'agent', 'title' => 'Verification'])

@section('content')
<x-page-header title="Verification" subtitle="Freight forwarders and customs house agents must be licensed before they handle parcels."><x-badge class="text-sm">Verified</x-badge></x-page-header>
<x-card>
    <ul class="divide-y divide-stone-100 text-sm">
        @foreach ([['Company registration', 'PV 00123456', 'Verified'], ['Sri Lanka Customs CHA licence', 'CHA/2025/0789 · expires 31 Mar 2028', 'Verified'], ['Sri Lanka Post contract (bulk parcel)', 'Account SLP-B-2231', 'Verified'], ['Directors’ NIC and beneficial owners', '2 directors', 'Verified'], ['Insurance: goods in custody', 'LKR 5,000,000 · Ceylinco', 'Verified'], ['Agent Agreement v1.1', 'Signed 14 Jul 2027', 'Signed'], ['Bank account (USD or LKR)', 'Sampath ••••9032 · name matches', 'Verified']] as [$c, $d, $s])
            <li class="flex items-center gap-3 py-2.5"><x-icon name="check" class="h-4 w-4 text-emerald-600"/><div class="flex-1"><p class="font-medium">{{ $c }}</p><p class="text-xs text-stone-500">{{ $d }}</p></div><x-badge>{{ $s }}</x-badge></li>
        @endforeach
    </ul>
</x-card>
@endsection
