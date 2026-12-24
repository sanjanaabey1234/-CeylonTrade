@extends('layouts.portal', ['portal' => 'agent', 'title' => 'Rate cards'])

@section('content')
<x-page-header title="Rate cards" subtitle="Your all-in price per weight step (postage + handling + documents), quoted in LKR and shown to customers in USD at Rs 333 (planning rate)."><x-btn variant="secondary" @click="$dispatch('toast', 'New version saved as draft; Operations approves before it goes live')">Upload new card</x-btn></x-page-header>
<x-card title="Rate card RC-2027-02 · valid 1 Sep – 31 Dec 2027" subtitle="Locked quotes stay valid for 48 h even if a new card is published.">
    <x-table :head="['Destination', 'Service', 'Weight step', '>LKR', '>USD at checkout']">
        @foreach ($demo['rates'] as [$c, $s, $w, $lkr, $u])
            <tr><td class="px-4 py-2.5">{{ $c === 'GB' ? 'United Kingdom' : 'Australia' }}</td><td class="px-4 py-2.5">{{ $s }}</td><td class="px-4 py-2.5">{{ $w }}</td><td class="px-4 py-2.5 text-right tnum">{{ $lkr ? number_format($lkr) : 'TBC' }}</td><td class="px-4 py-2.5 text-right tnum">{{ usd($u) }}</td></tr>
        @endforeach
    </x-table>
    <p class="mt-4 text-xs text-stone-500">The company keeps an 8% referral fee from the shipping charge (e.g. $30.00 − $2.40 = $27.60 to you). AU steps other than 501–1,000 g are still to be confirmed with Sri Lanka Post.</p>
</x-card>
@endsection
