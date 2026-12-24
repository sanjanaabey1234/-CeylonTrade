@extends('layouts.portal', ['portal' => 'admin', 'title' => 'Verification queues'])

@section('content')
<x-page-header title="Verification queues" subtitle="Makers, shipping agents and transporters. Decisions need the reviewer to be someone other than the field officer who onboarded them."/>
<div class="space-y-4">
    @foreach ([['Maker', 'Ratnapura Gem-cut Woodcraft', 'NIC ✓ · Bank name ✓ · Products: wooden boxes', 'Products need Forest Department permit: likely decline or limit to non-timber items', 'amber'], ['Transporter', 'Southern Express Transport', 'NIC ✓ · Licence ✓ · Insurance ✓ · Police clearance pending', 'Waiting for police clearance', 'blue'], ['Maker', 'Hambantota Reed Weavers', 'NIC ✓ · Bank: name mismatch (account in spouse’s name)', 'Ask for own account or a signed third-party payout consent', 'red']] as [$type, $n, $ch, $note, $t])
        <x-card x-data="{ d: null }">
            <div class="flex flex-wrap items-start gap-4">
                <x-badge :tone="$t">{{ $type }}</x-badge>
                <div class="flex-1 min-w-[260px]"><p class="font-semibold">{{ $n }}</p><p class="text-sm text-stone-600">{{ $ch }}</p><p class="text-xs text-stone-500 mt-1">{{ $note }}</p></div>
                <div class="flex gap-2" x-show="!d"><x-btn size="sm" @click="d = 'Approved'">Approve</x-btn><x-btn size="sm" variant="secondary" @click="d = 'More info requested'">Ask for more</x-btn><x-btn size="sm" variant="danger" @click="d = 'Rejected'">Reject</x-btn></div>
                <span x-show="d" x-cloak class="text-sm font-medium" x-text="d + ' · logged to audit'"></span>
            </div>
        </x-card>
    @endforeach
</div>
@endsection
