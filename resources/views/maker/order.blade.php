@extends('layouts.portal', ['portal' => 'maker', 'title' => $o['no']])

@php $fresh = in_array($o['status'], ['Payment confirmed', 'Pending payment']); @endphp

@section('content')
<div x-data="{ st: '{{ $fresh ? 'new' : 'done' }}', decline: false, left: 47 * 3600 + 12 * 60 }" x-init="setInterval(() => left > 0 && left--, 1000)">
<x-page-header :title="'Order '.$o['no']" :subtitle="'Placed '.$o['placed'].' · ships to '.$o['city'].', '.$o['country']">
    <template x-if="st === 'new'"><span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1 text-sm font-medium text-amber-800 ring-1 ring-amber-200"><x-icon name="clock" class="h-4 w-4"/> Respond within <span class="tnum" x-text="Math.floor(left / 3600) + ' h ' + String(Math.floor(left % 3600 / 60)).padStart(2, '0') + ' min'"></span></span></template>
    <x-badge class="text-sm" x-show="st !== 'new'">{{ $fresh ? 'Supplier confirmed' : $o['status'] }}</x-badge>
</x-page-header>

<div class="grid gap-6 lg:grid-cols-[1fr_340px]">
    <div class="space-y-6">
        <x-card title="Items to make ready">
            @php $items = $o['no'] === 'CT-0001' ? $demo['ct']['items'] : [[$o['no'] === 'CT-0040' ? 'brass-oil-lamp' : 'batik-silk-scarf', 1, $o['product']]]; @endphp
            @foreach ($items as [$slug, $q, $price])
                @php $p = $demo['products'][$slug]; @endphp
                <div class="flex items-center gap-4 py-2"><x-art :pattern="$p['pattern']" :photo="$p['photo'] ?? null" class="h-16 w-16 rounded-lg"/><div class="flex-1"><p class="font-medium">{{ $p['name'] }}</p><p class="text-xs text-stone-500">Qty {{ $q }} · {{ $p['weight'] }} g · {{ $p['dims'] }}</p></div><p class="tnum">{{ usd($price) }}</p></div>
            @endforeach
        </x-card>

        <x-card title="Accept this order?" x-show="st === 'new'">
            <p class="text-sm text-stone-600">Accept if every item is in stock and you can pack it within 2 days. If you don’t respond in 48 hours, the order is cancelled and the customer refunded.</p>
            <div class="mt-4 flex gap-2"><x-btn @click="st = 'accepted'; $dispatch('toast', 'Order accepted. Pack it, then book transport.')">Accept order</x-btn><x-btn variant="danger" @click="decline = true">Decline</x-btn></div>
            <div x-show="decline" x-cloak class="mt-4 space-y-3"><x-field label="Reason"><select class="block w-full rounded-lg border-0 py-2 ring-1 ring-stone-300 text-sm"><option>Out of stock</option><option>Damaged in workshop</option><option>Can’t make in time</option></select></x-field><x-btn variant="danger" @click="st = 'declined'; decline = false; $dispatch('toast', 'Order declined. The customer gets a full refund.')">Confirm decline</x-btn></div>
        </x-card>
        <div x-show="st === 'declined'" x-cloak class="rounded-xl bg-rose-50 p-4 text-sm text-rose-800 ring-1 ring-rose-200">Declined. The customer is refunded in full. Repeated declines affect your listing.</div>

        <x-card title="Packing guide" subtitle="The parcel is weighed at the warehouse. Tolerance is ±50 g (D2).">
            <ol class="list-decimal pl-5 space-y-1.5 text-sm text-stone-700">
                <li>Wrap textiles in tissue and a sealed plastic bag (monsoon rain).</li>
                <li>Use a strong carton about 35 × 25 × 6 cm. No branding needed; we label it.</li>
                <li>Put the printed packing slip inside. Don’t seal: the driver photographs the contents.</li>
                <li>Declared weight for this order: <strong>{{ $o['no'] === 'CT-0001' ? '0.95 kg' : '0.30 kg' }}</strong>. Shipping was priced on this.</li>
            </ol>
            <x-btn variant="secondary" size="sm" class="mt-4" @click="$dispatch('toast', 'Packing slip PDF printed (prototype)')"><x-icon name="file" class="h-4 w-4"/> Print packing slip</x-btn>
        </x-card>
    </div>
    <aside class="space-y-4">
        <x-card title="Your earnings preview">
            @php $tr = 2.40; $c = round($o['product'] * 0.18, 2); $e = $o['product'] - $c - $tr; @endphp
            <dl class="space-y-1.5 text-sm"><div class="flex justify-between"><dt>Product price</dt><dd class="tnum">{{ usd($o['product']) }}</dd></div><div class="flex justify-between text-stone-500"><dt>Commission 18%</dt><dd class="tnum">−{{ usd($c) }}</dd></div><div class="flex justify-between text-stone-500"><dt>Local transport</dt><dd class="tnum">−{{ usd($tr) }}</dd></div><div class="flex justify-between border-t pt-2 font-semibold"><dt>You receive</dt><dd class="tnum">{{ usd($e) }}</dd></div></dl>
            <p class="mt-2 text-xs text-stone-500">≈ {{ lkr($e * \App\Support\Demo::RATE_BUY) }} at today’s rate. Final LKR uses the rate on payout day.</p>
        </x-card>
        <x-btn class="w-full" href="/maker/transport" x-show="st !== 'new' && st !== 'declined'"><x-icon name="truck" class="h-4 w-4"/> Book transport</x-btn>
        <x-card title="Status history">
            <ul class="text-xs space-y-2 text-stone-600">
                @if ($o['no'] === 'CT-0001')
                    @foreach (array_slice($demo['timeline'], 0, 6) as $t)<li><span class="font-medium text-stone-800">{{ $t['status'] }}</span> · {{ $t['date'] }}</li>@endforeach
                @else
                    <li><span class="font-medium text-stone-800">{{ $o['status'] }}</span> · {{ $o['placed'] }}</li>
                @endif
            </ul>
        </x-card>
    </aside>
</div>
</div>
@endsection
