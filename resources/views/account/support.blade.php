@extends('layouts.account', ['title' => 'Help & support'])

@section('page')
<x-page-header title="Help & support" subtitle="We reply within one working day (Sri Lanka time, UTC+5:30)."/>
<div class="grid gap-6 lg:grid-cols-[1fr_360px]">
    <x-card title="Frequently asked">
        <div class="divide-y divide-stone-100" x-data="{ open: 0 }">
            @foreach ([['Will I pay anything on delivery?', 'For the UK, VAT is already included. No customs duty applies to this kind of order today, but Royal Mail can charge a handling fee in rare cases. For Australia, GST is not charged at checkout yet; import charges may apply.'], ['Why is shipping one price for the whole order?', 'All items from one maker are packed together and posted as one Sri Lanka Post air parcel, priced by its weight step.'], ['What if my parcel weighs more at the warehouse?', 'Within tolerance, nothing changes. If it moves to the next weight step, we ask you to approve the extra postage or cancel for a full refund.'], ['When does the maker get paid?', 'After you confirm, or 14 days after delivery if you do nothing, in our weekly Tuesday batch.'], ['Can I cancel?', 'Yes, free until the maker hands the parcel to the transporter.']] as $k => [$q, $a])
                <div class="py-3"><button class="flex w-full justify-between text-left text-sm font-medium" @click="open = open === {{ $k }} ? -1 : {{ $k }}">{{ $q }}<span x-text="open === {{ $k }} ? '−' : '+'"></span></button><p x-show="open === {{ $k }}" x-cloak class="mt-2 text-sm text-stone-600">{{ $a }}</p></div>
            @endforeach
        </div>
    </x-card>
    <x-card title="Contact us">
        <div class="space-y-3"><x-field label="Order (optional)"><select class="block w-full rounded-lg border-0 py-2 ring-1 ring-stone-300 text-sm"><option>CT-0001</option><option>CT-0024</option><option>None</option></select></x-field>
            <x-field label="Message"><textarea rows="4" class="block w-full rounded-lg border-0 ring-1 ring-stone-300 text-sm"></textarea></x-field>
            <x-btn class="w-full" @click="$dispatch('toast', 'Ticket SUP-0188 created')">Send</x-btn></div>
    </x-card>
</div>
@endsection
