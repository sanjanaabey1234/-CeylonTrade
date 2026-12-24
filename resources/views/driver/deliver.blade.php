@extends('layouts.phone', ['title' => 'Warehouse delivery'])
@section('heading', 'Deliver to warehouse')

@section('content')
<div x-data="{ code: '', done: false }" class="space-y-4">
    <div class="rounded-xl bg-white p-4 ring-1 ring-stone-200 text-sm"><p class="font-semibold">Lanka Parcel Agents · Colombo 15</p><p class="text-stone-500">45 Port Access Road · open until 17:00</p><p class="mt-2">Carrying: <strong>CT-0001</strong> (1 carton, 0.95 kg)</p></div>
    <div class="rounded-xl bg-white p-4 ring-1 ring-stone-200"><p class="text-sm font-semibold">Warehouse staff hand-off code</p><p class="text-xs text-stone-500">Ask the receiving clerk for the 4-digit code on their screen.</p><input x-model="code" maxlength="4" placeholder="• • • •" class="mt-2 block w-full rounded-lg border-0 py-3 text-center text-2xl tracking-[0.5em] ring-1 ring-stone-300"></div>
    <x-btn class="w-full" size="lg" x-show="!done" x-bind:disabled="code.length < 4" @click="done = true; $dispatch('toast', 'Handed over. LKR 800 is now available for Tuesday’s batch.')">Confirm hand-over</x-btn>
    <div x-show="done" x-cloak class="rounded-xl bg-emerald-50 p-4 text-sm text-emerald-800 ring-1 ring-emerald-200">Hand-over recorded Fri 10 Sep, 14:18. The warehouse will weigh and photograph it. Your LKR 800 moves to <strong>Available</strong> once they record the receipt.</div>
</div>
@endsection
