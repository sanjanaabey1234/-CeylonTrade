@extends('layouts.portal', ['portal' => 'admin', 'title' => 'Fraud monitoring'])

@section('content')
<x-page-header title="Fraud monitoring" subtitle="Rules from D4 and D12: bank-change holds, first-order holds, velocity, mismatched names."/>
<div class="grid gap-4 sm:grid-cols-3 mb-6"><x-stat label="Open alerts" value="3" tone="amber"/><x-stat label="Payouts held" value="$81.30" hint="2 lines in today’s batch"/><x-stat label="3-D Secure rate" value="100%" tone="green"/></div>
<x-card :pad="false">
    <x-table :head="['When', 'Rule', 'Subject', 'Detail', 'Action']">
        @foreach ([['11 Oct 18:40', 'Bank change', 'Molagoda Clay House', 'BOC → HNB · alerts sent to old phone and email', 'Hold 72 h (auto)'], ['10 Oct 22:05', 'Card velocity', 'Customer #2231 (Leicester)', '4 cards tried in 10 minutes', 'Blocked at PayHere'], ['8 Oct 11:15', 'First order hold', 'Galle Handloom House', 'New maker, first sale CT-0031', 'Pay after completion only'], ['2 Oct 09:00', 'Name mismatch', 'Hambantota Reed Weavers', 'Bank holder ≠ NIC name', 'Verification on hold']] as $r)
            <tr>@foreach ($r as $k => $c)<td class="px-4 py-2.5 {{ $k === 3 ? 'text-xs text-stone-600' : '' }}">@if ($k === 1)<x-badge tone="amber">{{ $c }}</x-badge>@else{{ $c }}@endif</td>@endforeach</tr>
        @endforeach
    </x-table>
</x-card>
@endsection
