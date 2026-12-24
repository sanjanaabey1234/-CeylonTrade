@extends('layouts.portal', ['portal' => 'maker', 'title' => 'Maker dashboard'])

@section('content')
<x-page-header eyebrow="Ayubowan, Nirmala" title="Kandy Batik Studio" subtitle="{{ \App\Support\Demo::TODAY }} · today is payout day. Your CT-0001 earnings are in this batch.">
    <x-btn href="/maker/products/create"><x-icon name="plus" class="h-4 w-4"/> Add product</x-btn>
</x-page-header>
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <x-stat label="Paying today" value="LKR 15,379" hint="$46.80 at Rs 328.62 · CT-0001" tone="green"/>
    <x-stat label="Pending" value="$66.48" hint="CT-0033 in transit to Brisbane"/>
    <x-stat label="Orders to act on" value="1" hint="CT-0041 once payment clears" tone="amber"/>
    <x-stat label="Rating" value="4.9 ★" hint="38 reviews · 0 disputes"/>
</div>
<div class="mt-6 grid gap-6 lg:grid-cols-[1fr_340px]">
    <x-card title="Orders" subtitle="Accept within 48 hours. Book transport once packed.">
        <x-slot:actions><x-btn variant="ghost" size="sm" href="/maker/orders">All orders</x-btn></x-slot:actions>
        <x-table :head="['Order', 'Ships to', 'Items', 'Status', 'Next step']">
            @foreach ([['CT-0041', 'Bristol, UK', 'Batik scarf', 'Pending payment', 'Wait for payment'], ['CT-0033', 'Brisbane, AU', '2 items', 'Internationally dispatched', 'None: with the agent'], ['CT-0001', 'Manchester, UK', '2 items', 'Completed', 'Paid today']] as [$n, $to, $it, $st, $nx])
                <tr><td class="px-4 py-2.5"><a href="/maker/orders/{{ $n }}" class="font-medium text-brand-700 hover:underline">{{ $n }}</a></td><td class="px-4 py-2.5">{{ $to }}</td><td class="px-4 py-2.5">{{ $it }}</td><td class="px-4 py-2.5"><x-badge>{{ $st }}</x-badge></td><td class="px-4 py-2.5 text-stone-500">{{ $nx }}</td></tr>
            @endforeach
        </x-table>
    </x-card>
    <div class="space-y-4">
        <x-card title="To do">
            <ul class="space-y-3 text-sm">
                <li class="flex gap-2"><x-icon name="tag" class="h-4 w-4 text-amber-600 mt-0.5"/> <span>1 wholesale quotation to answer (preview). <a href="/maker/rfqs" class="underline text-brand-700">Open</a></span></li>
                <li class="flex gap-2"><x-icon name="tag" class="h-4 w-4 text-amber-600 mt-0.5"/> Batik scarf stock is low (5). <a href="/maker/products" class="underline text-brand-700">Update</a></li>
                <li class="flex gap-2"><x-icon name="camera" class="h-4 w-4 text-brand-600 mt-0.5"/> Add a workshop photo to your profile</li>
                <li class="flex gap-2"><x-icon name="file" class="h-4 w-4 text-brand-600 mt-0.5"/> Commission is 18% from 1 Sep 2027 (not backdated)</li>
            </ul>
        </x-card>
        <x-card title="Need help?"><p class="text-sm text-stone-600">Call the maker line 077 000 0000 (Sinhala, Tamil, English) or ask your field officer.</p></x-card>
    </div>
</div>
@endsection
