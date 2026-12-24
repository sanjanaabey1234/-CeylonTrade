@extends('layouts.phone', ['title' => 'Driver jobs'])
@section('heading', 'Jobs')

@section('content')
<div class="rounded-xl bg-white p-4 ring-1 ring-stone-200" x-data="{ taken: false }">
    <div class="flex justify-between"><x-badge tone="amber">New offer</x-badge><span class="font-semibold tnum">LKR 800</span></div>
    <p class="mt-2 font-semibold">CT-0038 · Molagoda Clay House</p>
    <p class="text-sm text-stone-500">Molagoda, Kegalle → Colombo 15 warehouse · 1 carton · 0.70 kg · Wed 13 Oct, 9–12</p>
    <div class="mt-3 flex gap-2" x-show="!taken"><x-btn class="flex-1" @click="taken = true; $dispatch('toast', 'Job accepted')">Accept</x-btn><x-btn variant="secondary" class="flex-1" @click="$dispatch('toast', 'Job passed to the next provider')">Pass</x-btn></div>
    <p x-show="taken" x-cloak class="mt-3 text-sm text-emerald-700">Accepted. It’s in your schedule for Wednesday.</p>
</div>
<p class="text-xs font-semibold uppercase tracking-wider text-stone-400 pt-2">Today</p>
@foreach ([['CT-0034', 'Kandy Batik Studio, Peradeniya Rd', 'Collected 09:40', 'Collected', '/driver/deliver'], ['CT-0036', 'Jaffna Palmyrah Crafts (hub pickup, Kandy)', 'Delivered 15:10', 'Delivered', '/driver/earnings']] as [$no, $from, $t, $s, $h])
    <a href="{{ $h }}" class="block rounded-xl bg-white p-4 ring-1 ring-stone-200"><div class="flex justify-between"><p class="font-semibold">{{ $no }}</p><x-badge>{{ $s }}</x-badge></div><p class="text-sm text-stone-500">{{ $from }}</p><p class="text-xs text-stone-400">{{ $t }}</p></a>
@endforeach
<p class="text-xs font-semibold uppercase tracking-wider text-stone-400 pt-2">Replay</p>
<a href="/driver/collect" class="block rounded-xl bg-white p-4 ring-1 ring-brand-300"><div class="flex justify-between"><p class="font-semibold">CT-0001 · Kandy Batik Studio</p><x-badge tone="blue">Thu 9 Sep</x-badge></div><p class="text-sm text-stone-500">22 Peradeniya Road, Kandy → Colombo 15 · LKR 800</p></a>
@endsection
