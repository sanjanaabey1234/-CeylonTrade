@extends('layouts.portal', ['portal' => 'admin', 'title' => 'Configuration & support'])

@section('content')
<x-page-header title="Configuration & support" subtitle="Platform settings. Changes to money rules need Finance lead approval and are audited."/>
<div class="grid gap-6 lg:grid-cols-2">
    <x-card title="Order & payout rules">
        <div class="grid sm:grid-cols-2 gap-4">
            <x-field label="Maker response time (h)" value="48"/><x-field label="Quote lock (h)" value="48"/>
            <x-field label="Dispute window (days after delivery)" value="14"/><x-field label="Weight tolerance (g)" value="50"/>
            <x-field label="Payout day" value="Tuesday"/><x-field label="Minimum payout (USD)" value="10.00" hint="See open question on Settlements"/>
            <x-field label="Bank-change hold (h)" value="72"/><x-field label="Refund second-approval above (USD)" value="50.00"/>
        </div>
        <x-btn class="mt-5" @click="$dispatch('toast', 'Saved as pending change: needs Finance lead approval')">Save</x-btn>
    </x-card>
    <x-card title="Integrations">
        <ul class="divide-y divide-stone-100 text-sm">
            @foreach ([['PayHere', 'Live · PLUS plan · webhook signature check on', 'Connected'], ['Seylan Bank USD account', 'SLIPS bulk file export', 'Connected'], ['Sri Lanka Post tracking', 'Daily CSV import (no API yet)', 'Manual'], ['Email / SMS', 'Transactional + OTP (Dialog SMS)', 'Connected'], ['Exchange rate', 'Seylan buying rate, entered 09:00 Tuesdays', 'Manual']] as [$n, $d, $s])
                <li class="flex items-center justify-between py-2.5"><div><p class="font-medium">{{ $n }}</p><p class="text-xs text-stone-500">{{ $d }}</p></div><x-badge :tone="$s === 'Manual' ? 'amber' : 'green'">{{ $s }}</x-badge></li>
            @endforeach
        </ul>
    </x-card>
    <x-card title="Staff & roles (least privilege)" :pad="false">
        <x-table :head="['Person', 'Role', '2FA']">
            @foreach ([['Chathuri S.', 'Operations'], ['Nuwan P.', 'Compliance'], ['Dilini R.', 'Finance'], ['Asanka W.', 'Finance lead'], ['Founder', 'Super admin (break-glass)']] as [$p, $r])
                <tr><td class="px-4 py-2">{{ $p }}</td><td class="px-4 py-2">{{ $r }}</td><td class="px-4 py-2"><x-badge tone="green">On</x-badge></td></tr>
            @endforeach
        </x-table>
    </x-card>
    <x-card title="Support inbox">
        <ul class="space-y-2 text-sm">
            <li class="flex justify-between"><span>SUP-0187 · “When will my AU parcel arrive?” · CT-0033</span><x-badge>Open</x-badge></li>
            <li class="flex justify-between"><span>SUP-0185 · Maker asks about commission change</span><x-badge>Answered</x-badge></li>
            <li class="flex justify-between"><span>SUP-0181 · Extra postage question · CT-0031</span><x-badge>Open</x-badge></li>
        </ul>
    </x-card>
</div>
@endsection
