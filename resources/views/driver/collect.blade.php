@extends('layouts.phone', ['title' => 'Collection'])
@section('heading', 'Collect CT-0001')

@section('content')
<div x-data="{ photos: 0, cartons: 1, kg: 0.95, signed: false, done: false }" class="space-y-4">
    <div class="rounded-xl bg-white p-4 ring-1 ring-stone-200 text-sm"><p class="font-semibold">Kandy Batik Studio</p><p class="text-stone-500">22 Peradeniya Road, Kandy · 077 ••• 4412</p><a href="#" class="mt-2 inline-flex items-center gap-1 text-brand-700 text-xs" @click.prevent="$dispatch('toast', 'Opening maps (prototype)')"><x-icon name="map" class="h-3.5 w-3.5"/> Navigate</a></div>
    <div class="rounded-xl bg-white p-4 ring-1 ring-stone-200">
        <p class="text-sm font-semibold">1. Photos (at least 4)</p>
        <div class="mt-2 grid grid-cols-4 gap-2"><template x-for="i in 4"><button @click="photos = Math.max(photos, i)" class="aspect-square rounded-lg grid place-items-center text-[10px]" :class="i <= photos ? 'bg-emerald-100 text-emerald-700' : 'bg-stone-100 text-stone-400'"><span x-text="i <= photos ? '✓' : ['Open', 'Sealed', 'Label', 'Scale'][i - 1]"></span></button></template></div>
    </div>
    <div class="rounded-xl bg-white p-4 ring-1 ring-stone-200 grid grid-cols-2 gap-3">
        <label class="text-sm font-semibold">2. Cartons<input type="number" x-model.number="cartons" class="mt-1 block w-full rounded-lg border-0 py-2 ring-1 ring-stone-300"></label>
        <label class="text-sm font-semibold">Weight (kg)<input type="number" step="0.01" x-model.number="kg" class="mt-1 block w-full rounded-lg border-0 py-2 ring-1 ring-stone-300"></label>
    </div>
    <div class="rounded-xl bg-white p-4 ring-1 ring-stone-200"><p class="text-sm font-semibold">3. Maker signature</p><button @click="signed = true" class="mt-2 h-20 w-full rounded-lg border-2 border-dashed border-stone-300 font-display italic text-xl" :class="signed ? 'text-stone-800' : 'text-stone-300'" x-text="signed ? 'N. Jayawardena' : 'Tap to sign'"></button></div>
    <x-btn class="w-full" size="lg" x-show="!done" x-bind:disabled="photos < 4 || !signed" @click="done = true; $dispatch('toast', 'Collected 10:05. Maker and warehouse notified.')">Confirm collection</x-btn>
    <div x-show="done" x-cloak class="rounded-xl bg-emerald-50 p-4 text-sm text-emerald-800 ring-1 ring-emerald-200">Collected at 10:05 · GPS saved. Next: <a href="/driver/deliver" class="underline">deliver to warehouse</a>.</div>
</div>
@endsection
