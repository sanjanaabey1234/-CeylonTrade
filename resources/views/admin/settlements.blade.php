@extends('layouts.portal', ['portal' => 'admin', 'title' => 'Settlements'])

@php
    $avail = collect($demo['batch'])->filter(fn ($b) => $b['state'] === 'Available');
    $held = collect($demo['batch'])->reject(fn ($b) => $b['state'] === 'Available');
@endphp

@section('content')
<div x-data="{ state: 'draft', get role() { return this.$store.admin.role } }">
<x-page-header title="Settlement batch 2027-10-12" subtitle="Weekly Tuesday batch. Only Available payables are included. The person who builds a batch can’t approve it (four-eyes, D4).">
    <span class="rounded-full px-3 py-1 text-sm font-medium ring-1" :class="state === 'approved' ? 'bg-emerald-50 text-emerald-700 ring-emerald-200' : 'bg-sky-50 text-sky-700 ring-sky-200'" x-text="state === 'approved' ? 'Approved · locked' : 'Draft · built by Dilini R. (Finance) 09:12'"></span>
</x-page-header>

<div class="grid gap-4 sm:grid-cols-4 mb-6">
    <x-stat label="Lines to pay" value="{{ $avail->count() }}" :hint="'USD '.number_format($avail->sum('usd'), 2)"/>
    <x-stat label="LKR to transfer" value="{{ number_format($avail->sum('lkr')) }}" hint="at Rs 328.62 (Seylan buying rate 09:00)"/>
    <x-stat label="Held" value="{{ $held->count() }}" :hint="'USD '.number_format($held->sum('usd'), 2)" tone="amber"/>
    <div class="rounded-xl bg-white ring-1 ring-stone-200 shadow-sm px-5 py-4"><p class="text-xs font-medium uppercase tracking-wide text-stone-500">Acting as</p><p class="mt-1.5 text-2xl font-semibold" x-text="role"></p><p class="mt-1 text-xs text-stone-500">Switch sub-role in the sidebar</p></div>
</div>

<x-card :pad="false">
    <x-table :head="['Payee', 'Type', 'Orders', '>USD', '>LKR', 'State']">
        @foreach ($demo['batch'] as $b)
            <tr class="{{ $b['state'] !== 'Available' ? 'bg-amber-50/40' : '' }}"><td class="px-4 py-2.5 font-medium">{{ $b['payee'] }}</td><td class="px-4 py-2.5">{{ $b['type'] }}</td><td class="px-4 py-2.5 text-xs">{{ $b['orders'] }}</td><td class="px-4 py-2.5 text-right tnum">{{ usd($b['usd']) }}</td><td class="px-4 py-2.5 text-right tnum">{{ number_format($b['lkr']) }}</td><td class="px-4 py-2.5"><x-badge>{{ $b['state'] }}</x-badge></td></tr>
        @endforeach
        <tr class="font-semibold"><td class="px-4 py-2.5" colspan="3">Total to pay (Available)</td><td class="px-4 py-2.5 text-right tnum">{{ usd($avail->sum('usd')) }}</td><td class="px-4 py-2.5 text-right tnum">{{ number_format($avail->sum('lkr')) }}</td><td></td></tr>
    </x-table>
</x-card>

<div class="mt-6 grid gap-6 lg:grid-cols-2">
    <x-card title="Approve">
        <template x-if="state === 'approved'"><p class="text-sm text-emerald-700">Approved by Finance lead at <span x-text="new Date().toTimeString().slice(0, 5)"></span>. The batch is locked; the SLIPS bank file is generated and payees are notified.</p></template>
        <div x-show="state === 'draft'">
            <p class="text-sm text-stone-600" x-show="role === 'Finance'">You built this batch, so you can’t approve it. A <strong>Finance lead</strong> must approve. <span class="text-stone-400">(Switch role in the sidebar to try.)</span></p>
            <p class="text-sm text-stone-600" x-show="role === 'Operations' || role === 'Compliance'">Your role can view settlements but not approve them.</p>
            <p class="text-sm text-stone-600" x-show="role === 'Finance lead'">Check the totals against the ledger, then approve. Approval is logged with your name.</p>
            <div class="mt-4 flex gap-2">
                <x-btn x-bind:disabled="role !== 'Finance lead'" @click="state = 'approved'; $dispatch('toast', 'Batch 2027-10-12 approved and locked')">Approve batch</x-btn>
                <x-btn variant="secondary" x-bind:disabled="role !== 'Finance'" @click="$dispatch('toast', 'Batch rebuilt from current Available payables')">Rebuild</x-btn>
            </div>
        </div>
    </x-card>
    <x-card title="Open question in the documents">
        <p class="text-sm text-stone-700">D4 and D7 set a <strong>$10 minimum payout</strong>, but D2 and D8 pay the transporter’s LKR 800 (about $2.43) on its own in the 14 Sep batch, and this batch includes Kandy Hill Couriers at $4.87. The prototype follows the worked example (pays it). Decide which rule wins, or whether the minimum applies to makers only.</p>
    </x-card>
</div>
</div>
@endsection
