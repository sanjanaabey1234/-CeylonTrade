@extends('layouts.portal', ['portal' => 'agent', 'title' => 'Incoming shipments'])

@section('content')
<x-page-header title="Incoming shipments" subtitle="Parcels on their way from makers, with the declared weight the customer paid for."/>
<x-card :pad="false">
    <x-table :head="['Order', 'From', 'Transporter', 'ETA', '>Declared', 'Destination', '']">
        @foreach ([['CT-0038', 'Molagoda Clay House, Kegalle', 'Southern Express Transport', 'Wed 13 Oct', '0.70 kg', 'Manchester, GB'], ['CT-0040', 'Pilimathalawa Brassworks, Kandy', 'Not booked yet', 'Awaiting maker', '0.80 kg', 'Sydney, AU'], ['CT-0001 (replay)', 'Kandy Batik Studio, Kandy', 'Kandy Hill Couriers', 'Fri 10 Sep', '0.95 kg', 'Manchester, GB']] as $r)
            <tr>@foreach ($r as $c)<td class="px-4 py-2.5 {{ $loop->index === 4 ? 'text-right tnum' : '' }}">{{ $c }}</td>@endforeach<td class="px-4 py-2.5"><x-btn size="sm" variant="secondary" href="/agent/receipt">Receive</x-btn></td></tr>
        @endforeach
    </x-table>
</x-card>
@endsection
