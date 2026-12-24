@extends('layouts.portal', ['portal' => 'agent', 'title' => 'Services & destinations'])

@section('content')
<x-page-header title="Services & destinations" subtitle="Which services you offer, and to where. Only Active destinations appear at checkout."/>
<x-card :pad="false">
    <x-table :head="['Service', 'Carrier', 'Destination', 'Transit', 'Tracking', 'Status']">
        @foreach ([['Air parcel', 'Sri Lanka Post → Royal Mail', 'United Kingdom', '7–12 days', 'Yes', 'Active'], ['Air parcel', 'Sri Lanka Post → Australia Post', 'Australia', '8–14 days', 'Yes', 'Active'], ['Express courier', 'Courier partner', 'United Kingdom', '3–5 days', 'Yes', 'Phase 3'], ['Air parcel (IOSS)', 'Sri Lanka Post', 'Germany / EU', '10–15 days', 'Yes', 'Phase 4']] as $r)
            <tr>@foreach ($r as $k => $c)<td class="px-4 py-2.5">@if ($k === 5)<x-badge>{{ $c }}</x-badge>@else{{ $c }}@endif</td>@endforeach</tr>
        @endforeach
    </x-table>
</x-card>
@endsection
