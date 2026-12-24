@extends('layouts.phone', ['title' => 'Driver earnings'])
@section('heading', 'Earnings')

@section('content')
<div class="grid grid-cols-2 gap-3"><div class="rounded-xl bg-white p-4 ring-1 ring-stone-200"><p class="text-xs text-stone-500">Paying today</p><p class="text-xl font-semibold tnum text-emerald-700">LKR 1,600</p></div><div class="rounded-xl bg-white p-4 ring-1 ring-stone-200"><p class="text-xs text-stone-500">This month</p><p class="text-xl font-semibold tnum">LKR 7,200</p></div></div>
<div class="rounded-xl bg-white ring-1 ring-stone-200 divide-y divide-stone-100 text-sm">
    @foreach ([['CT-0034', '12 Oct', 800, 'Scheduled today'], ['CT-0033', '6 Oct', 800, 'Scheduled today'], ['CT-0001', '9 Sep', 800, 'Paid 14 Sep']] as [$n, $d, $a, $s])
        <div class="flex items-center justify-between p-3"><div><p class="font-medium">{{ $n }}</p><p class="text-xs text-stone-500">{{ $d }}</p></div><div class="text-right"><p class="tnum">{{ lkr($a) }}</p><x-badge>{{ $s }}</x-badge></div></div>
    @endforeach
</div>
<p class="text-xs text-stone-500">Jobs are fixed-price in LKR. You’re paid every Tuesday for jobs received at the warehouse by Monday night.</p>
@endsection
