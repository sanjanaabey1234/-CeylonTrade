@extends('layouts.base', ['title' => 'Screen map'])

@php
    $portals = [
        ['Customer', 'Responsive web · UK & Australia buyers', 'cart', 'bg-saffron-500', [
            ['Storefront home', '/shop'], ['All categories (27 departments)', '/shop/categories'], ['Category: Handmade & crafts', '/shop/category/handmade'], ['Category: Mobiles & tablets', '/shop/category/mobiles'], ['Catalogue & search', '/shop/catalogue'], ['Sellers & makers directory', '/shop/makers'], ['Product page (handmade)', '/shop/product/batik-wall-hanging'], ['Product page (electronics)', '/shop/product/nova-a55-smartphone'], ['Store page', '/shop/maker/colombo-mobile'], ['Maker page', '/shop/maker/kandy-batik'],
            ['Cart & destination check', '/shop/cart'], ['Checkout (tax line + duties notice)', '/shop/checkout'], ['PayHere hosted page', '/shop/pay'], ['Order confirmed', '/shop/confirmed'],
            ['Wholesale: bulk prices', '/wholesale'], ['Wholesale: product page', '/shop/product/handloom-table-runner?buy=wholesale'], ['Wholesale: bulk cart', '/wholesale/cart'], ['Wholesale: request a quotation', '/wholesale/rfq'],
            ['Customer dashboard', '/account'], ['Wholesale orders', '/account/wholesale'], ['Wholesale order WS-0001', '/account/wholesale/WS-0001'], ['Quotations', '/account/rfqs'], ['Answer quotation RFQ-0006', '/account/rfqs/RFQ-0006'], ['Business profile', '/account/business'], ['Payments', '/account/payments'],
            ['My orders', '/account/orders'], ['Tracking, confirm or dispute', '/account/orders/CT-0001'], ['Refund requests', '/account/refunds'], ['Reviews', '/account/reviews'],
            ['Profile & address book', '/account/profile'], ['Notifications & support', '/account/support'], ['Sign-up / login', '/login'],
        ]],
        ['Maker (supplier)', 'Mobile-first web app · Kandy Batik Studio', 'tag', 'bg-brand-600', [
            ['Dashboard', '/maker'], ['Registration & verification', '/maker/verification'], ['Business profile', '/maker/profile'], ['Bank account', '/maker/bank'],
            ['Products & stock', '/maker/products'], ['Product editor', '/maker/products/create'], ['Retail & wholesale settings', '/maker/selling'], ['Wholesale orders', '/maker/wholesale'], ['Wholesale order WS-0001', '/maker/wholesale/WS-0001'], ['Quotation requests', '/maker/rfqs'], ['Sales report', '/maker/reports'], ['Where it can ship', '/maker/eligibility'], ['Orders', '/maker/orders'],
            ['Order CT-0041: accept & pack', '/maker/orders/CT-0041'], ['Transport booking & approval', '/maker/transport'], ['Handover evidence', '/maker/handover'],
            ['Earnings', '/maker/earnings'], ['Payout history', '/maker/payouts'], ['Disputes & refunds', '/maker/disputes'],
        ]],
        ['Shipping agent', 'Web · Lanka Parcel Agents, Colombo', 'plane', 'bg-sky-600', [
            ['Dashboard', '/agent'], ['Registration & verification', '/agent/verification'], ['Company & warehouses', '/agent/company'], ['Services & destinations', '/agent/services'],
            ['Rate cards', '/agent/rates'], ['Quotation queue', '/agent/quotes'], ['Incoming shipments', '/agent/incoming'], ['Warehouse receipt', '/agent/receipt'],
            ['Export documents', '/agent/documents'], ['Dispatch & tracking', '/agent/dispatch'], ['Financials', '/agent/financials'],
        ]],
        ['Local transport provider', 'Mobile-first · Kandy Hill Couriers', 'truck', 'bg-violet-600', [
            ['Jobs', '/driver'], ['Collection (photos, signature)', '/driver/collect'], ['Warehouse delivery', '/driver/deliver'], ['Earnings', '/driver/earnings'],
            ['Service areas & capacity', '/driver/areas'], ['Bank details', '/driver/bank'], ['Registration & verification', '/driver/verification'],
        ]],
        ['Admin', 'Operations · Compliance · Finance · Finance lead', 'shield', 'bg-stone-700', [
            ['Dashboard & Gate 2 KPIs', '/admin'], ['Retail vs wholesale', '/admin/business-model'], ['Wholesale orders', '/admin/wholesale'], ['Wholesale order WS-0001', '/admin/wholesale/WS-0001'], ['Quotation requests', '/admin/rfqs'], ['Business buyers', '/admin/buyers'], ['Categories', '/admin/categories'], ['Shipping & freight', '/admin/shipments'], ['Retail orders', '/admin/orders'], ['Order CT-0001 (status, ledger, evidence)', '/admin/orders/CT-0001'], ['Verification queues', '/admin/verification'],
            ['Product approval', '/admin/products'], ['Countries & eligibility', '/admin/eligibility'], ['Payments & ledger explorer', '/admin/ledger'], ['Settlements (weekly batch)', '/admin/settlements'],
            ['Refunds, disputes, chargebacks', '/admin/cases'], ['Commission & fees', '/admin/commission'], ['Tax (UK VAT, AU GST)', '/admin/tax'], ['Fraud monitoring', '/admin/fraud'],
            ['Reports', '/admin/reports'], ['Audit log', '/admin/audit'], ['Risk register (D12)', '/admin/risks'], ['Launch roadmap (D12)', '/admin/roadmap'], ['Configuration & support', '/admin/config'],
        ]],
    ];
    $docs = [
        ['D1', 'Business concept', '/how-it-works'], ['D2', 'Order workflow', '/journey'], ['D3', 'Roles & screens', '/'], ['D4', 'Payments & ledger', '/admin/ledger'],
        ['D5', 'Revenue model', '/admin/reports'], ['D6', 'Legal research', '/admin/eligibility'], ['D7', 'Agreements', '/sell'], ['D8', 'SRS', '/shop/checkout'],
        ['D9', 'Database', '/admin/orders/CT-0001'], ['D10', 'Market', '/shop'], ['D11', 'Investor KPIs', '/admin'], ['D12', 'Risks & roadmap', '/admin/risks'],
    ];
@endphp

@section('body')
<div class="bg-brand-950 text-white">
    <div class="mx-auto max-w-7xl px-4 py-14 grid gap-10 lg:grid-cols-[1.2fr_1fr] items-center">
        <div>
            <p class="text-saffron-300 text-sm font-semibold tracking-wide">CEYLON TRADE MARKETPLACE · WORKING NAME</p>
            <h1 class="mt-3 font-display text-4xl md:text-5xl font-semibold leading-tight">Sri Lankan makers, the world’s doorstep, one payment.</h1>
            <p class="mt-4 text-brand-200 max-w-xl">A clickable prototype of every screen in D3, filled with the reference order <strong class="text-white">CT-0001</strong>: two pieces from a Kandy batik studio to a household in Manchester. It runs on Laravel with no live payments. The legal structure is Option B, where the company is the seller and exporter of record.</p>
            <div class="mt-6 flex flex-wrap gap-3">
                <x-btn variant="accent" size="lg" href="/journey">Replay CT-0001 day by day <x-icon name="arrow" class="h-4 w-4"/></x-btn>
                <a href="/shop" class="inline-flex items-center gap-1.5 rounded-lg px-5 py-3 font-medium ring-1 ring-white/30 hover:bg-white/10">Open the storefront</a>
            </div>
        </div>
        <div class="rounded-2xl bg-white/5 ring-1 ring-white/10 p-6">
            <p class="text-sm text-brand-200">Where the customer’s $108.00 goes</p>
            @php $split = [['Maker (LKR 15,379)', 46.80, 'bg-brand-400'], ['Shipping agent', 27.60, 'bg-sky-400'], ['UK VAT to HMRC', 18.00, 'bg-stone-400'], ['Company keeps', 8.56, 'bg-saffron-400'], ['Card fees (PayHere)', 4.64, 'bg-rose-400'], ['Transport provider', 2.40, 'bg-violet-400']]; @endphp
            <div class="mt-3 flex h-4 overflow-hidden rounded-full">
                @foreach ($split as [$l, $v, $c])<div class="{{ $c }}" style="width: {{ $v / 108 * 100 }}%" title="{{ $l }}"></div>@endforeach
            </div>
            <dl class="mt-4 space-y-1.5 text-sm">
                @foreach ($split as [$l, $v, $c])
                    <div class="flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-sm {{ $c }}"></span><dt class="text-brand-100">{{ $l }}</dt><dd class="ml-auto tnum font-medium">{{ usd($v) }}</dd></div>
                @endforeach
            </dl>
            <p class="mt-4 text-xs text-brand-300">Revenue $13.20 (18% commission $10.80 + 8% shipping referral $2.40) less card fees $4.64 = $8.56 before overheads (D1, D5).</p>
        </div>
    </div>
</div>

<div class="mx-auto max-w-7xl px-4 py-10">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h2 class="font-display text-2xl font-semibold">Screen map</h2>
            <p class="text-sm text-stone-600">Five account types share one backend and one ledger (D3). Click any screen; use “Viewing as” at the top to switch roles.</p>
        </div>
    </div>
    <div class="mt-6 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
        @foreach ($portals as [$name, $sub, $icon, $color, $links])
            <x-card class="{{ $loop->last ? 'xl:col-span-1' : '' }}">
                <div class="flex items-center gap-3">
                    <span class="grid h-10 w-10 place-items-center rounded-lg {{ $color }} text-white"><x-icon :name="$icon"/></span>
                    <div><p class="font-semibold text-stone-900">{{ $name }}</p><p class="text-xs text-stone-500">{{ $sub }}</p></div>
                    <x-badge tone="gray" class="ml-auto">{{ count($links) }} screens</x-badge>
                </div>
                <ul class="mt-4 grid grid-cols-1 gap-0.5 text-sm">
                    @foreach ($links as [$l, $h])
                        <li><a href="{{ $h }}" class="group flex items-center justify-between rounded-md px-2 py-1.5 hover:bg-brand-50"><span class="text-stone-700 group-hover:text-brand-800">{{ $l }}</span><x-icon name="arrow" class="h-3.5 w-3.5 text-stone-300 group-hover:text-brand-600"/></a></li>
                    @endforeach
                </ul>
            </x-card>
        @endforeach
        <x-card title="Built from the 12 documents" subtitle="Where each document shows up in the prototype">
            <div class="grid grid-cols-2 gap-2 text-sm">
                @foreach ($docs as [$d, $l, $h])
                    <a href="{{ $h }}" class="flex items-center gap-2 rounded-lg ring-1 ring-stone-200 px-2.5 py-2 hover:ring-brand-400"><span class="rounded bg-stone-900 px-1.5 py-0.5 text-[10px] font-bold text-white">{{ $d }}</span><span class="text-stone-700">{{ $l }}</span></a>
                @endforeach
            </div>
        </x-card>
    </div>
</div>
@endsection
