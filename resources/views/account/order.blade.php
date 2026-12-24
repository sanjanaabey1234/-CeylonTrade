@extends('layouts.account', ['title' => $o['no']])

@php
    $ct = $o['no'] === 'CT-0001';
    $steps = [['Paid', '7 Sep'], ['Maker confirmed', '8 Sep'], ['Collected', '9 Sep'], ['At export warehouse', '10 Sep'], ['Dispatched', '13 Sep'], ['Delivered', '22 Sep'], ['Completed', '6 Oct']];
@endphp

@section('page')
<div x-data="{ dispute: false, ok: {{ $ct ? 'true' : 'false' }} }">
<x-page-header :title="'Order '.$o['no']" :subtitle="'Placed '.$o['placed'].' · sold by [Company] (Pvt) Ltd · made by '.$o['maker']">
    <x-badge class="text-sm">{{ $o['status'] }}</x-badge>
</x-page-header>

<x-card>
    <ol class="grid grid-cols-7 gap-1 text-center text-[11px]">
        @foreach ($steps as $k => [$s, $d])
            @php $done = $ct || $k < 2; @endphp
            <li><div class="h-1.5 rounded-full {{ $done ? 'bg-brand-600' : 'bg-stone-200' }}"></div><p class="mt-2 font-medium {{ $done ? 'text-stone-800' : 'text-stone-400' }}">{{ $s }}</p><p class="text-stone-400">{{ $ct ? $d : '' }}</p></li>
        @endforeach
    </ol>
</x-card>

<div class="mt-6 grid gap-6 xl:grid-cols-[1fr_340px]">
    <x-card title="Tracking history" subtitle="Hand-offs are photographed and logged (custody chain).">
        <ol class="relative border-l-2 border-stone-200 ml-2 space-y-5">
            @foreach (array_reverse(array_filter($demo['timeline'], fn ($t) => ! in_array($t['status'], ['Weekly batch paid', 'Maker payout scheduled', 'Shipping quote confirmed']))) as $t)
                <li class="ml-5"><span class="absolute -left-[7px] mt-1 h-3 w-3 rounded-full bg-brand-600 ring-4 ring-white"></span>
                    <p class="text-sm font-semibold">{{ $t['status'] === 'Customer confirmation pending' ? 'You confirmed “All good”' : $t['status'] }}</p>
                    <p class="text-xs text-stone-500">{{ $t['date'] }} · {{ $t['by'] }}</p>
                    <p class="text-sm text-stone-600 mt-0.5">{{ preg_replace('/\. Title passes.*$/', '', $t['note']) }}</p>
                </li>
            @endforeach
        </ol>
    </x-card>

    <div class="space-y-6">
        <x-card title="Items">
            @foreach ($ct ? $demo['ct']['items'] : [] as [$slug, $q, $price])
                @php $p = $demo['products'][$slug]; @endphp
                <div class="flex items-center gap-3 py-2"><x-art :pattern="$p['pattern']" :photo="$p['photo'] ?? null" class="h-12 w-12 rounded-md"/><p class="flex-1 text-sm">{{ $p['name'] }}</p><p class="tnum text-sm">{{ usd($price) }}</p></div>
            @endforeach
            <dl class="mt-3 border-t pt-3 text-sm space-y-1">
                <div class="flex justify-between"><dt>Products</dt><dd class="tnum">{{ usd($o['product']) }}</dd></div>
                <div class="flex justify-between"><dt>Shipping (SL Post air)</dt><dd class="tnum">{{ usd($o['shipping']) }}</dd></div>
                <div class="flex justify-between"><dt>UK VAT</dt><dd class="tnum">{{ usd($o['tax']) }}</dd></div>
                <div class="flex justify-between font-semibold"><dt>Paid</dt><dd class="tnum">{{ usd($o['total']) }}</dd></div>
            </dl>
            <p class="mt-3 text-xs text-stone-500">Tracking RR 482 113 905 LK · <a href="#" class="underline" @click.prevent="$dispatch('toast', 'Invoice INV-CT-0001.pdf downloaded (prototype)')">VAT invoice</a></p>
        </x-card>
        <x-card title="Is everything OK?" subtitle="Dispute window: 22 Sep – 6 Oct (14 days after delivery)">
            <template x-if="ok"><p class="text-sm text-emerald-700 flex items-center gap-2"><x-icon name="check" class="h-4 w-4"/> You confirmed this order on 23 Sep. Thank you!</p></template>
            <div class="flex gap-2" x-show="!ok"><x-btn @click="ok = true; $dispatch('toast', 'Thanks! The maker will be paid in the next batch.')">All good</x-btn><x-btn variant="danger" @click="dispute = true">Report a problem</x-btn></div>
            <button x-show="ok" class="mt-3 text-xs text-stone-500 underline" @click="ok = false">Replay as if still within the window</button>
            <div x-show="dispute" x-cloak class="mt-4 space-y-3">
                <x-field label="What went wrong?"><select class="block w-full rounded-lg border-0 py-2 ring-1 ring-stone-300 text-sm"><option>Item damaged</option><option>Item missing</option><option>Not as described</option><option>Not delivered</option></select></x-field>
                <x-field label="Tell us more"><textarea rows="3" class="block w-full rounded-lg border-0 ring-1 ring-stone-300 text-sm">The table runner has a small tear on one edge.</textarea></x-field>
                <div class="rounded-lg border-2 border-dashed border-stone-300 p-4 text-center text-xs text-stone-500"><x-icon name="upload" class="mx-auto h-5 w-5"/>Add photos of the item and the packaging (required)</div>
                <x-btn variant="danger" class="w-full" @click="dispute = false; $dispatch('toast', 'Dispute DSP-0004 opened. The maker payout is held while we review.')">Open dispute</x-btn>
            </div>
        </x-card>
        <x-card title="Leave a review"><a href="/account/reviews" class="text-sm text-brand-700 underline">You reviewed this order ★★★★★</a></x-card>
    </div>
</div>
</div>
@endsection
