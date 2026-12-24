@extends('layouts.portal', ['portal' => 'admin', 'title' => 'Refunds, disputes, chargebacks'])

@section('content')
<x-page-header title="Refunds, disputes & chargebacks" subtitle="Evidence-first decisions. Refunds above $50 need a second approver."/>
<div class="grid gap-6 lg:grid-cols-[1fr_360px]" x-data="{ out: null }">
    <x-card title="DSP-0003 · CT-0019 · dented brass lamp base" subtitle="Opened 9 Oct by K. Fernando, London · $127.20 paid · maker payout $59.92 held">
        <p class="text-sm font-semibold mb-2">Evidence by hand-off</p>
        <div class="grid grid-cols-4 gap-3"><x-photo label="Maker pack" meta="27 Sep"/><x-photo label="Collection" meta="28 Sep"/><x-photo label="Warehouse: Good" meta="29 Sep"/><x-photo label="Customer: dent" meta="9 Oct"/></div>
        <p class="mt-4 text-sm text-stone-600">Warehouse recorded “Good” with 2 photos and no dent visible. Box crushed on arrival per customer photo. Points to damage in international transit, so the maker is not liable (Supply Agreement cl. 9).</p>
        <x-table class="mt-4" :head="['Party', 'Liable?', 'Action']">
            <tr><td class="px-4 py-2">Maker</td><td class="px-4 py-2">No</td><td class="px-4 py-2">Release $59.92 held payout</td></tr>
            <tr><td class="px-4 py-2">Company</td><td class="px-4 py-2">Yes (title passed)</td><td class="px-4 py-2">Refund customer; claim from Sri Lanka Post / insurer</td></tr>
        </x-table>
    </x-card>
    <aside class="space-y-4">
        <x-card title="Decision">
            <div class="space-y-2 text-sm">
                @foreach (['Full refund $127.20', 'Partial refund $40.00 (keep item)', 'Replacement from maker', 'Reject dispute'] as $opt)
                    <label class="flex items-center gap-2"><input type="radio" name="o" value="{{ $opt }}" x-model="out" class="text-brand-700"> {{ $opt }}</label>
                @endforeach
            </div>
            <x-btn class="mt-4 w-full" x-bind:disabled="!out" @click="$dispatch('toast', 'Sent to Finance lead for second approval: ' + out)">Submit for approval</x-btn>
        </x-card>
        <x-card title="Other cases">
            <ul class="text-sm space-y-2"><li class="flex justify-between">DSP-0002 · CT-0007 cancel <x-badge>Refunded</x-badge></li><li class="flex justify-between">CB-0001 · chargeback <x-badge tone="gray">None yet</x-badge></li></ul>
            <p class="mt-3 text-xs text-stone-500">Chargebacks: respond within PayHere’s deadline with the evidence pack; 1% rolling reserve on PLUS plan.</p>
        </x-card>
    </aside>
</div>
@endsection
