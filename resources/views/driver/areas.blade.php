@extends('layouts.phone', ['title' => 'Service areas'])
@section('heading', 'Service areas')

@section('content')
<div class="rounded-xl bg-white p-4 ring-1 ring-stone-200 space-y-2 text-sm">
    @foreach ([['Kandy', 800, true], ['Matale', 1100, true], ['Kegalle', 900, true], ['Nuwara Eliya', 1500, false]] as [$d, $p, $on])
        <label class="flex items-center justify-between"><span class="flex items-center gap-2"><input type="checkbox" @checked($on) class="rounded text-brand-700"> {{ $d }} → Colombo</span><span class="tnum text-stone-500">{{ lkr($p) }}</span></label>
    @endforeach
</div>
<div class="rounded-xl bg-white p-4 ring-1 ring-stone-200 text-sm"><p class="font-semibold">Vehicle</p><p class="text-stone-500">Van CAB-4471 · max 300 kg · covered</p><p class="mt-2 font-semibold">Working days</p><p class="text-stone-500">Mon–Sat</p></div>
@endsection
