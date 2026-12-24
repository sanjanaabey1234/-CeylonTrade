@extends('layouts.portal', ['portal' => 'maker', 'title' => 'Handover evidence'])

@section('content')
<x-page-header title="Handover evidence" subtitle="Photos and signatures at every hand-off protect you if a customer reports damage."/>
<div class="grid gap-6 lg:grid-cols-2">
    <x-card title="CT-0001 · collected Thu 9 Sep, 10:05" subtitle="Kandy Hill Couriers · Ruwan · Van CAB-4471">
        <div class="grid grid-cols-4 gap-3"><x-photo label="Contents" meta="10:02"/><x-photo label="Sealed" meta="10:03"/><x-photo label="Label" meta="10:04"/><x-photo label="Scale 0.95 kg" meta="10:04"/></div>
        <dl class="mt-4 grid grid-cols-2 gap-2 text-sm"><dt class="text-stone-500">Cartons</dt><dd>1</dd><dt class="text-stone-500">Weight at pickup</dt><dd>0.95 kg</dd><dt class="text-stone-500">GPS</dt><dd>7.2906° N, 80.6337° E</dd><dt class="text-stone-500">Your signature</dt><dd class="font-display italic">N. Jayawardena</dd></dl>
    </x-card>
    <x-card title="CT-0001 · received at warehouse Fri 10 Sep, 14:20" subtitle="Lanka Parcel Agents, Colombo 15">
        <div class="grid grid-cols-4 gap-3"><x-photo label="Arrival" meta="14:18"/><x-photo label="Scale 0.96 kg" meta="14:20"/></div>
        <p class="mt-4 text-sm">Condition: <x-badge>Good</x-badge> · Weight within ±50 g tolerance. From this point the goods belong to [Company] and the risk is ours (Supply Agreement, title transfer).</p>
    </x-card>
</div>
@endsection
