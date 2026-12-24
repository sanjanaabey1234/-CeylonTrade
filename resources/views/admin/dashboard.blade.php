@extends('layouts.portal', ['portal' => 'admin', 'title' => 'Admin dashboard'])

@section('content')
<x-page-header eyebrow="Phase 3 · live trading" title="Operations overview" subtitle="{{ \App\Support\Demo::TODAY }} · Gate 2 review at end of month 3 (D11)"><x-btn href="/admin/settlements"><x-icon name="wallet" class="h-4 w-4"/> Today’s payout batch</x-btn></x-page-header>
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <x-stat label="GMV this month" value="$2,356" hint="41 orders in September"/>
    <x-stat label="Customer float held" value="$612.40" hint="Restricted: not for operating costs"/>
    <x-stat label="Needs attention" value="4" hint="1 dispute · 1 delay · 1 weight · 1 bank change" tone="amber"/>
    <x-stat label="Ledger balanced" value="Yes" hint="Daily reconciliation 06:00 · PayHere = bank" tone="green"/>
</div>
<div class="mt-6 grid gap-6 lg:grid-cols-[1fr_380px]">
    <x-card title="Gate 2 KPIs (D11)" subtitle="Decision: continue, fix, or stop. Targets set before launch.">
        <x-table :head="['KPI', 'Target', 'Actual', '']">
            @foreach ($demo['kpis'] as [$k, $def, $t, $a, $tone])
                <tr><td class="px-4 py-2"><p class="font-medium">{{ $k }}</p><p class="text-xs text-stone-500">{{ $def }}</p></td><td class="px-4 py-2 text-stone-600">{{ $t }}</td><td class="px-4 py-2 tnum font-medium">{{ $a }}</td><td class="px-4 py-2"><x-badge :tone="$tone">{{ ['green' => 'On track', 'amber' => 'Watch', 'red' => 'Off track'][$tone] }}</x-badge></td></tr>
            @endforeach
        </x-table>
    </x-card>
    <div class="space-y-4">
        <x-card title="Exceptions">
            <ul class="space-y-3 text-sm">
                @foreach (collect($demo['orders'])->whereNotNull('flag') as $o)
                    <li><a href="/admin/orders/{{ $o['no'] }}" class="flex gap-3 hover:bg-stone-50 rounded-lg -m-1 p-1"><x-icon name="alert" class="h-4 w-4 mt-0.5 text-amber-600"/><span><span class="font-medium">{{ $o['no'] }} · {{ $o['status'] }}</span><br><span class="text-stone-500">{{ $o['flag'] }}</span></span></a></li>
                @endforeach
                <li class="flex gap-3"><x-icon name="bank" class="h-4 w-4 mt-0.5 text-amber-600"/><span><span class="font-medium">Molagoda Clay House</span><br><span class="text-stone-500">Bank details changed 11 Oct · payout held until 14 Oct</span></span></li>
            </ul>
        </x-card>
        <x-card title="Queues">
            <ul class="space-y-2 text-sm">
                <li class="flex justify-between"><a href="/admin/verification" class="hover:underline">Verification</a><x-badge tone="amber">3</x-badge></li>
                <li class="flex justify-between"><a href="/admin/products" class="hover:underline">Product approval</a><x-badge tone="amber">2</x-badge></li>
                <li class="flex justify-between"><a href="/admin/cases" class="hover:underline">Disputes & refunds</a><x-badge tone="red">1</x-badge></li>
                <li class="flex justify-between"><a href="/admin/settlements" class="hover:underline">Settlement to approve</a><x-badge tone="blue">1</x-badge></li>
                <li class="flex justify-between"><a href="/admin/buyers" class="hover:underline">Business buyers (preview)</a><x-badge tone="amber">2</x-badge></li>
            </ul>
        </x-card>
    </div>
</div>
@endsection
