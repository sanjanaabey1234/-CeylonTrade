@extends('layouts.base', ['title' => 'CT-0001 replay'])

@php
    // Each stop shows what every role sees on that date (D2, D3, D4).
    $stops = [
        ['7 Sep', 'Customer pays $108 on PayHere’s hosted page', 'Payment confirmed',
            ['Customer' => 'Paid $108.00 (product $60, shipping $30, UK VAT $18). Order received.', 'Maker' => 'New order alert by SMS and app: 2 items, accept within 48 h.', 'Transporter' => '—', 'Shipping agent' => '—', 'Finance' => 'Deposit $90 · VAT payable $18 · fee $4.64 · allocations total $108.00 ✓'],
            ['bank' => 0, 'out' => 0, 'owed' => 0, 'vat' => 18, 'margin' => 0]],
        ['8 Sep', 'Maker accepts and books transport for LKR 800', 'Transport booked',
            ['Customer' => 'Maker confirmed your items.', 'Maker' => '“Transport LKR 800 (about $2.40). Your earnings: $46.80” → Approved.', 'Transporter' => 'New job: pickup Thu 9 Sep 10:00–12:00, Kandy → Colombo 15, LKR 800.', 'Shipping agent' => 'Expected arrival Fri 10 Sep.', 'Finance' => 'Transport payable LKR 800 pending'],
            ['bank' => 0, 'out' => 0, 'owed' => 0, 'vat' => 18, 'margin' => 0]],
        ['9 Sep', 'Driver collects one carton, 0.95 kg, 4 photos, maker signs', 'Goods collected',
            ['Customer' => 'Collected from the maker.', 'Maker' => 'Handover signed; 4 photos stored.', 'Transporter' => 'Collection recorded with GPS and time.', 'Shipping agent' => 'Driver ETA Fri 14:00.', 'Finance' => 'PayHere settles $103.36 to the Seylan USD account'],
            ['bank' => 103.36, 'out' => 0, 'owed' => 0, 'vat' => 18, 'margin' => 0]],
        ['10 Sep', 'Agent weighs 0.96 kg (within tolerance), good condition', 'Warehouse received',
            ['Customer' => 'At the export warehouse in Colombo.', 'Maker' => 'Earnings $46.80 pending: available 14 days after delivery.', 'Transporter' => 'Delivered; LKR 800 available for Tuesday’s batch.', 'Shipping agent' => 'Receipt saved: 1 package, 0.96 kg, 35 × 25 × 6 cm.', 'Finance' => 'Title passes to the company. Maker payable $46.80 pending; transport payable available.'],
            ['bank' => 103.36, 'out' => 0, 'owed' => 49.20, 'vat' => 18, 'margin' => 0]],
        ['13 Sep', 'Export declaration lodged; parcel posted with Sri Lanka Post', 'Internationally dispatched',
            ['Customer' => 'Dispatched. Tracking RR 482 113 905 LK, delivery 20–24 Sep.', 'Maker' => 'Your parcel has left Sri Lanka.', 'Transporter' => '—', 'Shipping agent' => 'Tracking entered; $27.60 available.', 'Finance' => 'Agent payable $27.60 available'],
            ['bank' => 103.36, 'out' => 0, 'owed' => 76.80, 'vat' => 18, 'margin' => 0]],
        ['14 Sep', 'Weekly batch: transporter LKR 800, agent LKR 9,070', 'Payouts paid',
            ['Customer' => 'In transit.', 'Maker' => '$46.80 still pending (by design).', 'Transporter' => 'Paid 14 Sep · LKR 800 · bank ref.', 'Shipping agent' => 'Charge $30.00 − referral $2.40 = $27.60 paid (LKR 9,070 at Rs. 328.62).', 'Finance' => 'Builder ≠ approver ✓ · $30.03 out incl. $0.03 FX'],
            ['bank' => 73.33, 'out' => 30.03, 'owed' => 46.80, 'vat' => 18, 'margin' => 0]],
        ['22 Sep', 'Royal Mail delivery scan', 'Delivered',
            ['Customer' => 'Delivered. “All good” or open a dispute within 14 days.', 'Maker' => 'Delivered: your $46.80 becomes available on 6 Oct.', 'Transporter' => '—', 'Shipping agent' => 'Proof of delivery received.', 'Finance' => 'Dispute window open until 6 Oct'],
            ['bank' => 73.33, 'out' => 30.03, 'owed' => 46.80, 'vat' => 18, 'margin' => 0]],
        ['6 Oct', 'Window closes with no dispute', 'Completed',
            ['Customer' => 'Order completed. Thanks for your review!', 'Maker' => '$46.80 available: paid in next Tuesday’s batch.', 'Transporter' => '—', 'Shipping agent' => '—', 'Finance' => 'Revenue $60 + $30 recognised; cost of goods $49.20'],
            ['bank' => 73.33, 'out' => 30.03, 'owed' => 46.80, 'vat' => 18, 'margin' => 8.53]],
        ['12 Oct', 'Maker paid LKR 15,379 at Rs. 328.62', 'Payout paid',
            ['Customer' => '—', 'Maker' => 'Paid 12 Oct · $46.80 → LKR 15,379 · statement PDF.', 'Transporter' => '—', 'Shipping agent' => '—', 'Finance' => 'Reconciled. Company margin $8.53; VAT $18 paid at the next UK return.'],
            ['bank' => 26.53, 'out' => 76.83, 'owed' => 0, 'vat' => 18, 'margin' => 8.53]],
    ];
@endphp

@section('body')
<div class="mx-auto max-w-6xl px-4 py-10" x-data="{ i: 0, n: {{ count($stops) }}, play: null,
        toggle() { if (this.play) { clearInterval(this.play); this.play = null } else { this.play = setInterval(() => { this.i = (this.i + 1) % this.n }, 2200) } } }">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <a href="/" class="text-sm text-brand-700 hover:underline">← Screen map</a>
            <h1 class="mt-1 font-display text-3xl font-semibold">Order CT-0001, day by day</h1>
            <p class="text-sm text-stone-600 mt-1">Kandy → Manchester · 2 items · $108 paid once · 35 days from payment to the maker’s payout (D2).</p>
        </div>
        <div class="flex gap-2">
            <x-btn variant="secondary" @click="i = Math.max(0, i - 1)">← Back</x-btn>
            <x-btn variant="secondary" @click="toggle()"><span x-text="play ? 'Pause' : 'Auto-play'"></span></x-btn>
            <x-btn @click="i = Math.min(n - 1, i + 1)">Next day →</x-btn>
        </div>
    </div>

    <ol class="mt-8 grid grid-cols-9 gap-1">
        @foreach ($stops as $k => $s)
            <li>
                <button @click="i = {{ $k }}" class="w-full text-left">
                    <span class="block h-1.5 rounded-full transition" :class="i >= {{ $k }} ? 'bg-brand-600' : 'bg-stone-200'"></span>
                    <span class="mt-2 block text-xs font-semibold" :class="i === {{ $k }} ? 'text-brand-800' : 'text-stone-500'">{{ $s[0] }}</span>
                    <span class="hidden md:block text-[11px] text-stone-500 leading-tight">{{ $s[2] }}</span>
                </button>
            </li>
        @endforeach
    </ol>

    @foreach ($stops as $k => $s)
        <div x-show="i === {{ $k }}" x-cloak class="mt-8 grid gap-6 lg:grid-cols-[1fr_320px]">
            <div>
                <div class="rounded-xl bg-brand-950 text-white p-5">
                    <p class="text-xs text-brand-300">{{ $s[0] }} 2027 · status → <span class="font-semibold text-saffron-300">{{ $s[2] }}</span></p>
                    <p class="mt-1 font-display text-xl">{{ $s[1] }}</p>
                </div>
                <div class="mt-4 grid gap-3 sm:grid-cols-2">
                    @foreach ($s[3] as $role => $text)
                        <div class="rounded-xl bg-white ring-1 ring-stone-200 p-4 {{ $text === '—' ? 'opacity-50' : '' }}">
                            <p class="text-xs font-semibold uppercase tracking-wide text-stone-500">{{ $role }} sees</p>
                            <p class="mt-1.5 text-sm text-stone-800">{{ $text }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
            <x-card title="Money held (D4)" subtitle="Company USD account for this order">
                @php $m = $s[4]; @endphp
                <dl class="space-y-3 text-sm">
                    <div class="flex justify-between"><dt class="text-stone-600">Cash in bank</dt><dd class="font-semibold tnum">{{ usd($m['bank']) }}</dd></div>
                    <div class="flex justify-between"><dt class="text-stone-600">Paid out</dt><dd class="tnum">{{ usd($m['out']) }}</dd></div>
                    <div class="flex justify-between"><dt class="text-stone-600">Owed to maker, transport, agent</dt><dd class="tnum">{{ usd($m['owed']) }}</dd></div>
                    <div class="flex justify-between"><dt class="text-stone-600">UK VAT held for HMRC</dt><dd class="tnum">{{ usd($m['vat']) }}</dd></div>
                    <div class="flex justify-between border-t border-stone-100 pt-3"><dt class="font-medium">Company margin earned</dt><dd class="font-semibold tnum text-brand-700">{{ usd($m['margin']) }}</dd></div>
                </dl>
                <p class="mt-4 text-xs text-stone-500">Nobody is shown as paid until the bank confirms the transfer. Customer money is restricted float, not company revenue.</p>
            </x-card>
        </div>
    @endforeach
</div>
@endsection
