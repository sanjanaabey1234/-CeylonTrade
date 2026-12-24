@extends('layouts.account', ['title' => 'Returns & refunds'])

@section('page')
<x-page-header title="Returns, refunds & disputes" subtitle="Refunds go back to your card through PayHere. Your statutory rights in your own country still apply."/>
<div class="grid gap-6 lg:grid-cols-2">
    <x-card title="Your cases">
        <x-table :head="['Case', 'Order', 'Reason', 'Status', '>Refund']">
            <tr><td class="px-4 py-2 font-medium">DSP-0002</td><td class="px-4 py-2">CT-0007</td><td class="px-4 py-2">Cancelled before collection</td><td class="px-4 py-2"><x-badge>Refunded</x-badge></td><td class="px-4 py-2 text-right tnum">$54.00</td></tr>
            <tr><td class="px-4 py-2 font-medium">DSP-0004</td><td class="px-4 py-2">CT-0024</td><td class="px-4 py-2">Late delivery query</td><td class="px-4 py-2"><x-badge>Open</x-badge></td><td class="px-4 py-2 text-right">—</td></tr>
        </x-table>
    </x-card>
    <x-card title="Refund policy (D6, D7)">
        <x-table :head="['When you cancel or report', 'What you get back']">
            @foreach ([['Before the maker hands to transport', 'Full refund, including VAT'], ['After collection, before dispatch', 'Refund less local transport already performed'], ['After dispatch', 'Return at your cost, or keep and dispute if faulty'], ['Damaged, missing or not as described (within 14 days, with photos)', 'Full refund or replacement after review'], ['Not delivered (tracking shows lost)', 'Full refund; we claim from the carrier']] as [$w, $g])
                <tr><td class="px-4 py-2">{{ $w }}</td><td class="px-4 py-2 text-stone-600">{{ $g }}</td></tr>
            @endforeach
        </x-table>
    </x-card>
</div>
@endsection
