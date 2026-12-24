@extends('layouts.portal', ['portal' => 'maker', 'title' => 'Bank account'])

@section('content')
<x-page-header title="Bank account" subtitle="Payouts are made in LKR to a Sri Lankan account in your name."/>
<div class="grid gap-6 lg:grid-cols-2" x-data="{ edit: false }">
    <x-card title="Current account">
        <dl class="grid grid-cols-2 gap-3 text-sm"><dt class="text-stone-500">Bank</dt><dd>Commercial Bank, Kandy</dd><dt class="text-stone-500">Account name</dt><dd>N. Jayawardena</dd><dt class="text-stone-500">Account number</dt><dd>•••• •••• 4417</dd><dt class="text-stone-500">Status</dt><dd><x-badge>Verified</x-badge></dd></dl>
        <x-btn variant="secondary" class="mt-5" @click="edit = true">Change bank account</x-btn>
    </x-card>
    <x-card title="Change bank account" x-show="edit" x-cloak>
        <div class="rounded-lg bg-amber-50 p-3 text-sm text-amber-900 ring-1 ring-amber-200 mb-4"><strong>For your safety:</strong> payouts pause for 72 hours after a change. We alert your old phone and email, and a second staff member checks the new account (D4 fraud rules).</div>
        <div class="space-y-3"><x-field label="Bank"><select class="block w-full rounded-lg border-0 py-2 ring-1 ring-stone-300 text-sm"><option>Hatton National Bank</option><option>Bank of Ceylon</option><option>Sampath Bank</option></select></x-field><x-field label="Account number" value=""/><x-field label="Account name (must match your NIC)" value="N. Jayawardena"/><x-field label="One-time code sent to 071 ••• 4412" value=""/>
            <x-btn @click="edit = false; $dispatch('toast', 'Change requested. Payouts held until Fri 15 Oct, 10:00.')">Submit change</x-btn></div>
    </x-card>
</div>
@endsection
