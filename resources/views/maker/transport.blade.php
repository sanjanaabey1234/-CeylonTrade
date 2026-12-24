@extends('layouts.portal', ['portal' => 'maker', 'title' => 'Transport booking'])

@section('content')
<x-page-header title="Book local transport" subtitle="Order CT-0001 · 1 carton, 0.95 kg · Kandy → Colombo 15 export warehouse (Lanka Parcel Agents)"/>
<div class="grid gap-6 lg:grid-cols-[1fr_340px]" x-data="{ pick: 'khc', ok: false }">
    <x-card title="Available transporters" subtitle="Verified providers covering Kandy district. Prices are fixed per job in LKR.">
        <div class="space-y-3">
            @foreach ([['khc', 'Kandy Hill Couriers', 'Van · collects tomorrow 9–12', 800, '4.8 ★ · 212 jobs'], ['sxt', 'Southern Express Transport', 'Lorry share · Thu', 1200, '4.6 ★ · 95 jobs'], ['rpd', 'Rapid Three-wheel Kandy', 'Today 4–6 pm (to Kandy hub only)', 600, '4.2 ★ · 40 jobs · needs hub transfer']] as [$id, $n, $w, $lkr, $r])
                <label class="flex items-center gap-4 rounded-xl p-4 ring-1 cursor-pointer" :class="pick === '{{ $id }}' ? 'ring-2 ring-brand-600 bg-brand-50/40' : 'ring-stone-200'">
                    <input type="radio" value="{{ $id }}" x-model="pick" class="text-brand-700">
                    <div class="flex-1"><p class="font-semibold">{{ $n }}</p><p class="text-xs text-stone-500">{{ $w }} · {{ $r }}</p></div>
                    <div class="text-right"><p class="font-semibold tnum">{{ lkr($lkr) }}</p><p class="text-xs text-stone-500 tnum">≈ {{ usd($lkr / 333) }}</p></div>
                </label>
            @endforeach
        </div>
    </x-card>
    <aside class="space-y-4">
        <x-card title="Your earnings after transport">
            <dl class="space-y-1.5 text-sm">
                <div class="flex justify-between"><dt>Product price</dt><dd class="tnum">$60.00</dd></div>
                <div class="flex justify-between text-stone-500"><dt>Commission 18%</dt><dd class="tnum">−$10.80</dd></div>
                <div class="flex justify-between text-stone-500"><dt>Transport</dt><dd class="tnum" x-text="'−$' + ({khc: 800, sxt: 1200, rpd: 600}[pick] / 333).toFixed(2)"></dd></div>
                <div class="flex justify-between border-t pt-2 font-semibold"><dt>You receive</dt><dd class="tnum" x-text="'$' + (49.20 - {khc: 800, sxt: 1200, rpd: 600}[pick] / 333).toFixed(2)"></dd></div>
            </dl>
            <p class="mt-2 text-xs text-stone-500">Transport is deducted from your earnings (D4). LKR 800 at Rs 333 = $2.40.</p>
        </x-card>
        <x-btn class="w-full" size="lg" x-show="!ok" @click="ok = true; $dispatch('toast', 'Transport booked with Kandy Hill Couriers. Pickup Thu 9 Sep, 9–12.')">Approve & book</x-btn>
        <div x-show="ok" x-cloak class="rounded-xl bg-emerald-50 p-4 text-sm text-emerald-800 ring-1 ring-emerald-200">Booked. Driver Ruwan will call before arriving. Have the parcel open for photos. <a href="/maker/handover" class="underline">See handover</a></div>
    </aside>
</div>
@endsection
