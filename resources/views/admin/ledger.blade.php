@extends('layouts.portal', ['portal' => 'admin', 'title' => 'Payments & ledger'])

@section('content')
<x-page-header title="Payments & ledger" subtitle="Double-entry, append-only (D4, D9). Every PayHere payment, payout and refund posts balanced entries."><x-btn variant="secondary" @click="$dispatch('toast', 'ledger_2027-10.csv exported (prototype)')">Export CSV</x-btn></x-page-header>
<div class="grid gap-4 sm:grid-cols-4 mb-6">
    <x-stat label="Daily reconciliation" value="Matched" hint="PayHere settlement 9 Sep = $103.36" tone="green"/>
    <x-stat label="Customer deposits" value="$612.40" hint="Orders not yet complete"/>
    <x-stat label="UK VAT payable" value="$165.30" hint="Due with Q4 return"/>
    <x-stat label="Payables available" value="$161.51" hint="In today’s batch"/>
</div>
<x-card title="CT-0001 journal" subtitle="Worked example from D4. Debits always equal credits." :pad="false">
    @include('admin.partials.ledger-table')
</x-card>
<x-card title="Recent PayHere payments" class="mt-6" :pad="false">
    <x-table :head="['Payment', 'Order', '>Gross', '>Fee', 'Webhook', 'Status']">
        @foreach ([['PH-320011874', 'CT-0040', 58.00, 2.49, 'Signature ✓ · 11 Oct 08:12', 'Captured'], ['PH-320011902', 'CT-0041', 69.00, null, 'Waiting', 'Pending payment'], ['PH-320009915', 'CT-0001', 108.00, 4.64, 'Signature ✓ · 7 Sep 21:14', 'Settled']] as [$id, $o, $g, $f, $w, $s])
            <tr><td class="px-4 py-2 font-mono text-xs">{{ $id }}</td><td class="px-4 py-2">{{ $o }}</td><td class="px-4 py-2 text-right tnum">{{ usd($g) }}</td><td class="px-4 py-2 text-right tnum">{{ usd($f) }}</td><td class="px-4 py-2 text-xs">{{ $w }}</td><td class="px-4 py-2"><x-badge>{{ $s }}</x-badge></td></tr>
        @endforeach
    </x-table>
</x-card>
@endsection
