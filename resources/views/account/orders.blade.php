@extends('layouts.account', ['title' => 'My orders'])

@section('page')
<x-page-header title="My orders" subtitle="Every order shows where it is, who has it and what happens next."/>
<div class="space-y-4">
    @foreach ([['CT-0001', 'Completed', '7 Sep 2027', 108.00, 'Delivered 22 Sep · you confirmed “All good”', ['batik-wall-hanging', 'handloom-table-runner']], ['CT-0024', 'Internationally dispatched', '28 Sep 2027', 61.20, 'Tracking RR 482 559 120 LK · arriving 8–13 Oct', ['beeralu-lace-mats']], ['CT-0041', 'Pending payment', '12 Oct 2027', 69.00, 'Waiting for PayHere to confirm your payment', ['batik-elephant-panel']]] as [$no, $st, $date, $tot, $next, $pats])
        <a href="/account/orders/{{ collect($demo['orders'])->pluck('no')->contains($no) ? $no : 'CT-0001' }}" class="flex flex-wrap items-center gap-4 rounded-xl bg-white p-4 ring-1 ring-stone-200 hover:ring-brand-400">
            <div class="flex -space-x-3">@foreach ($pats as $pt)<x-art :pattern="$demo['products'][$pt]['pattern']" :photo="$demo['products'][$pt]['photo']" class="h-14 w-14 rounded-lg ring-2 ring-white"/>@endforeach</div>
            <div class="flex-1 min-w-[200px]"><p class="font-semibold">{{ $no }} <x-badge class="ml-1">{{ $st }}</x-badge></p><p class="text-sm text-stone-500">Placed {{ $date }} · {{ $next }}</p></div>
            <p class="font-semibold tnum">{{ usd($tot) }}</p><x-icon name="arrow" class="h-4 w-4 text-stone-400"/>
        </a>
    @endforeach
</div>
@endsection
