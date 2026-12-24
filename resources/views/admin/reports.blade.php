@extends('layouts.portal', ['portal' => 'admin', 'title' => 'Reports'])

@section('content')
<x-page-header title="Reports" subtitle="Unit economics from the CT-0001 worked example, plus a simple monthly model you can adjust."/>
<div class="grid gap-6 lg:grid-cols-2">
    <x-card title="Unit economics: one UK order (CT-0001)" :pad="false">
        <x-table :head="['Line', '>USD', '>% of $90 net sale']">
            @foreach ([['Product revenue', 60.00], ['Shipping revenue', 30.00], ['Cost of item (maker + transport)', -49.20], ['Shipping cost (agent)', -27.60], ['PayHere fee', -4.64], ['FX loss on payout', -0.03]] as [$l, $v])
                <tr><td class="px-4 py-2">{{ $l }}</td><td class="px-4 py-2 text-right tnum">{{ usd($v, true) }}</td><td class="px-4 py-2 text-right tnum text-stone-500">{{ number_format($v / 90 * 100, 1) }}%</td></tr>
            @endforeach
            <tr class="font-semibold"><td class="px-4 py-2">Contribution</td><td class="px-4 py-2 text-right tnum">$8.53</td><td class="px-4 py-2 text-right tnum">9.5%</td></tr>
        </x-table>
        <p class="px-5 py-3 text-xs text-stone-500">VAT ($18) is excluded: it is collected for HMRC and is not revenue.</p>
    </x-card>
    <x-card title="Monthly model" x-data="{ orders: 80, value: 60, cac: 22, fixed: 2500,
            contrib() { return this.orders * (this.value * 0.18 + 2.40 - (this.value + 30 + (this.value + 30) * 0.2) * 0.043 - 0.03) },
            mkt() { return this.orders * 0.93 * this.cac } }">
        <div class="grid grid-cols-2 gap-4 text-sm">
            <label>Orders a month <input type="range" min="20" max="500" step="10" x-model.number="orders" class="w-full accent-brand-700"><span class="tnum font-semibold" x-text="orders"></span></label>
            <label>Product value per order <input type="range" min="30" max="120" x-model.number="value" class="w-full accent-brand-700"><span class="tnum font-semibold" x-text="'$' + value"></span></label>
            <label>Cost per new customer <input type="range" min="5" max="40" x-model.number="cac" class="w-full accent-brand-700"><span class="tnum font-semibold" x-text="'$' + cac"></span></label>
            <label>Fixed costs a month <input type="range" min="500" max="8000" step="100" x-model.number="fixed" class="w-full accent-brand-700"><span class="tnum font-semibold" x-text="'$' + fixed.toLocaleString()"></span></label>
        </div>
        <dl class="mt-5 space-y-1.5 text-sm border-t pt-4">
            <div class="flex justify-between"><dt>Contribution (18% + 8% referral − fees)</dt><dd class="tnum" x-text="'$' + contrib().toFixed(0)"></dd></div>
            <div class="flex justify-between"><dt>Marketing (93% new customers)</dt><dd class="tnum" x-text="'−$' + mkt().toFixed(0)"></dd></div>
            <div class="flex justify-between"><dt>Fixed costs</dt><dd class="tnum" x-text="'−$' + fixed"></dd></div>
            <div class="flex justify-between font-semibold text-base"><dt>Monthly result</dt><dd class="tnum" :class="contrib() - mkt() - fixed >= 0 ? 'text-emerald-700' : 'text-rose-700'" x-text="(contrib() - mkt() - fixed < 0 ? '−$' : '$') + Math.abs(contrib() - mkt() - fixed).toFixed(0)"></dd></div>
        </dl>
        <p class="mt-3 text-xs text-stone-500">Retail only. Simplified: shipping assumed $30 per order with the 8% referral, fee 4.3% of the gross incl. VAT. Plug in the D5 scenario inputs to compare.</p>
    </x-card>
    <x-card title="Wholesale monthly model" subtitle="All inputs are assumptions." class="lg:col-span-2" x-data="{ orders: 4, value: 3400, freight: 480, fixed: 800, rates: {{ \Illuminate\Support\Js::from(\App\Support\Trade::WHOLESALE_COMMISSION) }},
            get rate() { return this.rates.reduce((x, t) => this.value >= t[0] ? t[1] : x, 0) },
            get contrib() { return this.orders * (this.value * this.rate + this.freight * {{ \App\Support\Trade::FREIGHT_REFERRAL }} - {{ 2 * \App\Support\Trade::WIRE_FEE }}) },
            money: v => (v < 0 ? '−$' : '$') + Math.abs(Math.round(v)).toLocaleString('en-US') }">
        <div class="grid gap-6 md:grid-cols-2">
            <div class="grid grid-cols-2 gap-4 text-sm">
                @foreach ([['orders', 'Orders a month', 0, 40, 1], ['value', 'Product value per order', 1000, 20000, 100], ['freight', 'Freight per order', 100, 3000, 20], ['fixed', 'Extra fixed costs a month', 0, 5000, 100]] as [$k, $l, $min, $max, $step])
                    <label>{{ $l }} <input type="range" min="{{ $min }}" max="{{ $max }}" step="{{ $step }}" x-model.number="{{ $k }}" class="w-full accent-brand-700"><span class="tnum font-semibold" x-text="{{ $k === 'orders' ? 'orders' : "money($k)" }}"></span></label>
                @endforeach
            </div>
            <dl class="space-y-1.5 text-sm">
                <div class="flex justify-between"><dt>Commission rate</dt><dd class="tnum" x-text="Math.round(rate * 100) + '%'"></dd></div>
                <div class="flex justify-between"><dt>Contribution after bank charges</dt><dd class="tnum" x-text="money(contrib)"></dd></div>
                <div class="flex justify-between"><dt>Extra fixed costs</dt><dd class="tnum" x-text="money(-fixed)"></dd></div>
                <div class="flex justify-between border-t pt-2 text-base font-semibold"><dt>Monthly result</dt><dd class="tnum" :class="contrib >= fixed ? 'text-emerald-700' : 'text-rose-700'" x-text="money(contrib - fixed)"></dd></div>
            </dl>
        </div>
    </x-card>
</div>
@endsection
