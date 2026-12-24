@extends('layouts.portal', ['portal' => 'admin', 'title' => 'Order '.$o['no']])

@php $ct = $o['no'] === 'CT-0001'; @endphp

@section('content')
<x-page-header eyebrow="Order detail" :title="$o['no'].' · '.$o['customer'].', '.$o['city']" :subtitle="'Placed '.$o['placed'].' · '.$o['maker'].' · '.usd($o['total']).' paid'">
    <x-badge class="text-sm">{{ $o['status'] }}</x-badge>
    <x-btn variant="secondary" size="sm" @click="$dispatch('toast', 'Internal note added')">Add note</x-btn>
</x-page-header>
@if ($o['flag'])<div class="mb-6 rounded-xl bg-amber-50 p-4 text-sm text-amber-900 ring-1 ring-amber-200 flex gap-2"><x-icon name="alert" class="h-5 w-5"/> {{ $o['flag'] }}</div>@endif

@if ($ct)
<div class="grid gap-6 xl:grid-cols-[1fr_400px]">
    <x-card title="Status timeline (39-step workflow, D2)" subtitle="Every change is written to order_status_history with who and when.">
        <ol class="relative border-l-2 border-stone-200 ml-2 space-y-5">
            @foreach ($demo['timeline'] as $t)
                <li class="ml-5"><span class="absolute -left-[7px] mt-1 h-3 w-3 rounded-full bg-brand-600 ring-4 ring-white"></span>
                    <div class="flex flex-wrap items-center gap-2"><p class="text-sm font-semibold">{{ $t['status'] }}</p><span class="text-[10px] text-stone-400">steps {{ $t['steps'] }}</span></div>
                    <p class="text-xs text-stone-500">{{ $t['date'] }} · {{ $t['by'] }}</p>
                    <p class="text-sm text-stone-600">{{ $t['note'] }}</p>
                    @if ($t['money'])<p class="mt-1 inline-block rounded bg-brand-50 px-2 py-0.5 text-xs text-brand-800">{{ $t['money'] }}</p>@endif
                </li>
            @endforeach
        </ol>
    </x-card>
    <div class="space-y-6">
        <x-card title="Payment allocations" subtitle="payment_allocations · minor units · must sum to the payment">
            <x-table :head="['Type', 'Payee', '>Amount']">
                @foreach ($demo['allocations'] as [$type, $payee, $cents])
                    <tr><td class="px-3 py-1.5"><code class="text-xs">{{ $type }}</code></td><td class="px-3 py-1.5 text-xs">{{ $payee }}</td><td class="px-3 py-1.5 text-right tnum">{{ number_format($cents) }}</td></tr>
                @endforeach
            </x-table>
            <p class="mt-3 text-xs text-stone-500">Customer-facing lines product 6,000 + shipping 3,000 + tax 1,800 = <strong>10,800 = $108.00</strong> ✓. Fee, commission, referral and transport are internal splits.</p>
        </x-card>
        <x-card title="Who gets what">
            <dl class="space-y-1.5 text-sm">
                @foreach ([['Maker (Kandy Batik Studio)', '$46.80 · LKR 15,379'], ['Agent (Lanka Parcel Agents)', '$27.60 · LKR 9,070'], ['Transport (Kandy Hill Couriers)', '$2.40 · LKR 800'], ['HMRC (UK VAT)', '$18.00'], ['PayHere fee', '$4.64'], ['Company margin', '$8.56 → $8.53 after FX']] as [$a, $b])
                    <div class="flex justify-between gap-4"><dt class="text-stone-600">{{ $a }}</dt><dd class="tnum font-medium text-right">{{ $b }}</dd></div>
                @endforeach
            </dl>
        </x-card>
        <x-card title="Evidence (custody chain)">
            <div class="grid grid-cols-3 gap-2"><x-photo label="Maker pack" meta="9 Sep"/><x-photo label="Collection" meta="9 Sep 10:05"/><x-photo label="Scale 0.95" meta="9 Sep"/><x-photo label="Warehouse" meta="10 Sep 14:20"/><x-photo label="Scale 0.96" meta="10 Sep"/><x-photo label="POD" meta="22 Sep"/></div>
        </x-card>
    </div>
</div>
<x-card class="mt-6" title="Ledger entries for this order" subtitle="Double-entry, append-only. Corrections are reversing entries, never edits.">
    @include('admin.partials.ledger-table')
</x-card>
@else
<div class="grid gap-6 lg:grid-cols-2">
    <x-card title="Summary">
        <dl class="grid grid-cols-2 gap-2 text-sm"><dt class="text-stone-500">Products</dt><dd class="tnum">{{ usd($o['product']) }}</dd><dt class="text-stone-500">Shipping</dt><dd class="tnum">{{ usd($o['shipping']) }}</dd><dt class="text-stone-500">Tax</dt><dd class="tnum">{{ $o['tax'] ? usd($o['tax']).' UK VAT' : 'None (AU, not GST-registered)' }}</dd><dt class="text-stone-500">Total</dt><dd class="tnum font-semibold">{{ usd($o['total']) }}</dd><dt class="text-stone-500">Next step</dt><dd>{{ $o['next'] }}</dd></dl>
    </x-card>
    <x-card title="Actions">
        <div class="flex flex-wrap gap-2">
            @if ($o['status'] === 'Disputed')<x-btn href="/admin/cases">Open case DSP-0003</x-btn>@endif
            @if ($o['status'] === 'Delayed')<x-btn @click="$dispatch('toast', 'Carrier enquiry raised with Sri Lanka Post')">Raise carrier enquiry</x-btn>@endif
            @if ($o['status'] === 'Awaiting customer')<x-btn @click="$dispatch('toast', 'Reminder sent to J. Thomas: approve $9.00 extra postage')">Remind customer</x-btn>@endif
            <x-btn variant="secondary" @click="$dispatch('toast', 'Customer message sent')">Message customer</x-btn>
            <x-btn variant="danger" @click="$dispatch('toast', 'Refund needs Finance approval (four-eyes)')">Refund</x-btn>
        </div>
        <p class="mt-4 text-xs text-stone-500">Full timeline, allocations and ledger are filled in for <a href="/admin/orders/CT-0001" class="underline">CT-0001</a>, the worked example.</p>
    </x-card>
</div>
@endif
@endsection
