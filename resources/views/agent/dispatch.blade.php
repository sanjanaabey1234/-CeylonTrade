@extends('layouts.portal', ['portal' => 'agent', 'title' => 'Dispatch & tracking'])

@section('content')
<x-page-header title="Dispatch & tracking" subtitle="Entering tracking marks the order Internationally dispatched and makes your payable available for the next Tuesday batch."/>
<x-card :pad="false">
    <x-table :head="['Order', 'Destination', '>Weight', 'Tracking', 'Last event', 'Status']">
        @foreach ([['CT-0001', 'Manchester, GB', '0.96 kg', 'RR 482 113 905 LK', 'Delivered 22 Sep', 'Delivered'], ['CT-0033', 'Brisbane, AU', '0.88 kg', 'RR 482 771 320 LK', 'Departed Colombo 9 Oct', 'Internationally dispatched'], ['CT-0027', 'Birmingham, GB', '1.20 kg', 'RR 482 650 017 LK', 'No event for 7 days', 'Delayed']] as $r)
            <tr>@foreach ($r as $k => $c)<td class="px-4 py-2.5 {{ $k === 2 ? 'text-right tnum' : '' }}">@if ($k === 5)<x-badge>{{ $c }}</x-badge>@else{{ $c }}@endif</td>@endforeach</tr>
        @endforeach
    </x-table>
</x-card>
<x-card class="mt-6" title="Dispatch CT-0036 (Glasgow)" x-data="{ t: '' }">
    <div class="flex flex-wrap items-end gap-4"><div class="w-64"><x-field label="Sri Lanka Post tracking number"><input x-model="t" placeholder="RR 000 000 000 LK" class="block w-full rounded-lg border-0 py-2 px-3 text-sm ring-1 ring-stone-300"></x-field></div><x-photo label="Lodgement receipt" class="w-32"/>
        <x-btn x-bind:disabled="t.length < 8" @click="$dispatch('toast', 'CT-0036 dispatched. Customer emailed with tracking.')">Mark dispatched</x-btn></div>
</x-card>
@endsection
