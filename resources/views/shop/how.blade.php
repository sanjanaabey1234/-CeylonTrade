@extends('layouts.shop', ['title' => 'How it works'])

@section('content')
<section class="bg-brand-900 text-white">
    <div class="mx-auto max-w-5xl px-4 py-16">
        <p class="text-xs font-semibold uppercase tracking-wider text-saffron-300">How Ceylon Trade works</p>
        <h1 class="mt-2 font-display text-4xl font-semibold max-w-2xl">One order, one payment, one export. Every maker paid in rupees.</h1>
        <p class="mt-4 max-w-2xl text-brand-100">We buy each handmade item from its Sri Lankan maker and sell it to you as seller and exporter of record. A local driver brings it to our Colombo warehouse, where a licensed shipping agent checks, packs and sends it by Sri Lanka Post air parcel.</p>
    </div>
</section>

<div class="mx-auto max-w-5xl px-4 py-14 space-y-14">
    <div class="grid md:grid-cols-4 gap-4">
        @foreach ([['cart', 'You order', 'Pay once in USD by card on PayHere. UK VAT is included; duties notice shown before you pay.'], ['box', 'The maker packs', 'The maker confirms within 48 hours and packs to our guide.'], ['truck', 'Collected locally', 'A verified transporter collects with photos and delivers to the export warehouse.'], ['plane', 'Shipped abroad', 'The agent weighs, documents (CN23, invoice) and dispatches with tracking.']] as $k => [$i, $t, $d])
            <div class="rounded-xl bg-white p-5 ring-1 ring-stone-200">
                <span class="grid h-10 w-10 place-items-center rounded-lg bg-brand-50 text-brand-700"><x-icon :name="$i" class="h-5 w-5"/></span>
                <p class="mt-3 text-xs text-stone-400 font-semibold">STEP {{ $k + 1 }}</p>
                <p class="font-semibold">{{ $t }}</p><p class="mt-1 text-sm text-stone-600">{{ $d }}</p>
            </div>
        @endforeach
    </div>

    <div class="grid lg:grid-cols-2 gap-8 items-start">
        <div>
            <h2 class="font-display text-2xl font-semibold">Where your $108 goes</h2>
            <p class="mt-2 text-stone-600 text-sm">Order CT-0001 to Manchester: a batik wall hanging and a handloom table runner from Kandy Batik Studio. Figures from the business plan (D4), all in USD at Rs 328.62 per dollar.</p>
            <x-table class="mt-5" :head="['Line', '>Amount', 'Paid to']">
                @foreach ([['UK VAT 20% (held for HMRC)', 18, 'HMRC via the UK VAT return'], ['PayHere fee (4.3%)', 4.64, 'PayHere'], ['Maker: product $60 less 18% commission and transport', 46.80, 'Kandy Batik Studio · LKR 15,379'], ['Shipping agent: $30 less 8% referral', 27.60, 'Lanka Parcel Agents · LKR 9,070'], ['Local transport LKR 800', 2.40, 'Kandy Hill Couriers'], ['Company margin', 8.56, '[Company] (Pvt) Ltd']] as [$l, $a, $w])
                    <tr><td class="px-4 py-2">{{ $l }}</td><td class="px-4 py-2 text-right tnum font-medium">{{ usd($a) }}</td><td class="px-4 py-2 text-stone-500 text-xs">{{ $w }}</td></tr>
                @endforeach
                <tr class="font-semibold"><td class="px-4 py-2">Total paid by customer</td><td class="px-4 py-2 text-right tnum">$108.00</td><td></td></tr>
            </x-table>
        </div>
        <div class="space-y-4">
            <x-card title="Who does what (Option B)">
                <ul class="space-y-3 text-sm">
                    <li><strong>[Company] (Pvt) Ltd</strong> — seller and exporter of record. Takes your payment, files UK VAT, handles refunds and disputes.</li>
                    <li><strong>Makers</strong> — verified Sri Lankan artisans who sell to us under a Supply Agreement and are paid in LKR.</li>
                    <li><strong>Local transporters</strong> — collect from the maker and deliver to the warehouse, paid in LKR per job.</li>
                    <li><strong>Shipping agent</strong> — licensed freight forwarder who receives, weighs, documents and dispatches.</li>
                </ul>
            </x-card>
            <x-card title="Our promises to you">
                <ul class="space-y-2 text-sm list-disc pl-5 text-stone-700">
                    <li>The price you see includes UK VAT. Duties notice before you pay.</li>
                    <li>If the parcel ends up heavier, we ask before charging more.</li>
                    <li>Free cancellation until the maker hands over to transport.</li>
                    <li>14 days after delivery to confirm or open a dispute, with photo evidence at every hand-off.</li>
                    <li>We only list items eligible for your country (no ivory, coral, tortoiseshell or timber without permit).</li>
                </ul>
            </x-card>
        </div>
    </div>
</div>
@endsection
