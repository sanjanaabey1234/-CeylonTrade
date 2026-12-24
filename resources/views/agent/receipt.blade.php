@extends('layouts.portal', ['portal' => 'agent', 'title' => 'Warehouse receipt'])

@section('content')
<x-page-header title="Warehouse receipt · CT-0001" subtitle="Weigh, check condition and photograph. Recording the receipt transfers title to the company (Option B) and makes the transporter’s pay available."/>
<div class="grid gap-6 lg:grid-cols-[1fr_360px]" x-data="{ kg: 0.96, cond: 'Good', saved: false, rates: [25.5, 30, 34.5, 39],
        step(k) { return Math.max(1, Math.ceil(Math.round(k * 1000) / 500)) },
        over() { return this.step(this.kg) > this.step(0.95) && this.kg - 0.95 > 0.05 },
        extra() { return (this.rates[Math.min(this.step(this.kg), 4) - 1] - this.rates[1]).toFixed(2) } }">
    <div class="space-y-6">
        <x-card title="Measurements">
            <div class="grid sm:grid-cols-3 gap-4">
                <x-field label="Declared (paid for)" value="0.95 kg" readonly/>
                <x-field label="Measured weight (kg)"><input type="number" step="0.01" x-model.number="kg" class="block w-full rounded-lg border-0 py-2 px-3 text-sm ring-1 ring-inset ring-stone-300 focus:ring-2 focus:ring-brand-600"></x-field>
                <x-field label="Carton (cm)" value="35 × 25 × 6"/>
            </div>
            <div class="mt-3 flex flex-wrap gap-2 text-xs"><span class="text-stone-500">Try:</span>@foreach ([0.96, 0.99, 1.08, 1.60] as $w)<button class="rounded-full px-2.5 py-1 ring-1 ring-stone-300 hover:bg-stone-50" @click="kg = {{ $w }}">{{ $w }} kg</button>@endforeach</div>
            <div class="mt-4 rounded-lg p-3 text-sm" :class="over() ? 'bg-amber-50 text-amber-900 ring-1 ring-amber-200' : 'bg-emerald-50 text-emerald-800 ring-1 ring-emerald-200'">
                <p x-show="!over()"><strong>Within tolerance.</strong> Same weight step (501–1,000 g), no change to the customer.</p>
                <p x-show="over()" x-cloak><strong>Next weight step.</strong> The parcel now costs <span x-text="'$' + extra()"></span> more to post. The customer must approve the extra postage (or cancel for a full refund) before dispatch. Dispatch is blocked.</p>
            </div>
        </x-card>
        <x-card title="Condition">
            <div class="flex gap-2">@foreach (['Good', 'Damaged', 'Opened'] as $c)<button class="rounded-lg px-4 py-2 text-sm ring-1" :class="cond === '{{ $c }}' ? 'ring-2 ring-brand-600 bg-brand-50 font-semibold' : 'ring-stone-300'" @click="cond = '{{ $c }}'">{{ $c }}</button>@endforeach</div>
            <div class="mt-4 grid grid-cols-4 gap-3"><x-photo label="Arrival" meta="14:18"/><x-photo label="Scale" meta="14:20"/><template x-if="cond !== 'Good'"><div class="aspect-[4/3] rounded-lg border-2 border-dashed border-rose-300 grid place-items-center text-center text-xs text-rose-600 p-2">Add damage photos (at least 3 required)</div></template></div>
            <p x-show="cond !== 'Good'" x-cloak class="mt-3 text-sm text-rose-700">A damage case will be opened. The maker and transporter are notified and their payouts for this order are held.</p>
        </x-card>
    </div>
    <aside class="space-y-4">
        <x-card title="Order">
            <dl class="text-sm grid grid-cols-2 gap-2"><dt class="text-stone-500">Maker</dt><dd>Kandy Batik Studio</dd><dt class="text-stone-500">Transporter</dt><dd>Kandy Hill Couriers</dd><dt class="text-stone-500">Destination</dt><dd>Manchester, GB</dd><dt class="text-stone-500">Service</dt><dd>SL Post air parcel</dd><dt class="text-stone-500">Items</dt><dd>2</dd></dl>
        </x-card>
        <x-btn class="w-full" size="lg" x-show="!saved" @click="saved = true; $dispatch('toast', over() ? 'Receipt saved. Customer asked to approve extra postage.' : 'Receipt saved. Title passed to the company; transporter payable is now available.')">Record receipt</x-btn>
        <div x-show="saved" x-cloak class="rounded-xl p-4 text-sm ring-1" :class="over() ? 'bg-amber-50 ring-amber-200 text-amber-900' : 'bg-emerald-50 ring-emerald-200 text-emerald-800'">
            <span x-show="!over()">Recorded at 14:20. Next: <a href="/agent/documents" class="underline">export documents</a>.</span>
            <span x-show="over()">Recorded. Status: Awaiting customer. Dispatch unlocks when they approve.</span>
        </div>
    </aside>
</div>
@endsection
