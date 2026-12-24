@extends('layouts.base', ['title' => 'PayHere'])

@section('body')
<div class="min-h-[calc(100vh-2.25rem)] bg-[#f4f6fb] py-10 px-4" x-data="{ amount: new URLSearchParams(location.search).get('amount') || '108.00', busy: false, failed: false }">
    <div class="mx-auto max-w-md">
        <p class="text-center text-xs text-stone-500 mb-3">Simulated hosted payment page. In production this is PayHere’s own page; the order is confirmed only by a signed webhook (FR-PAY-01).</p>
        <div class="rounded-2xl bg-white shadow-xl overflow-hidden">
            <div class="bg-[#1d3b8b] px-6 py-4 text-white flex items-center justify-between"><span class="font-bold tracking-wide">PayHere <span class="font-normal text-blue-200 text-xs">sandbox</span></span><x-icon name="lock" class="h-4 w-4"/></div>
            <div class="p-6">
                <p class="text-sm text-stone-500">Paying [Company] (Pvt) Ltd · order CT-0001</p>
                <p class="mt-1 text-3xl font-semibold tnum">USD <span x-text="amount"></span></p>
                <div class="mt-6 space-y-3">
                    <x-field label="Card number" value="4916 2178 6123 0001"/>
                    <div class="grid grid-cols-2 gap-3"><x-field label="Expiry" value="09 / 29"/><x-field label="CVV" value="123"/></div>
                    <x-field label="Name on card" value="A PERERA"/>
                </div>
                <div x-show="failed" x-cloak class="mt-4 rounded-lg bg-rose-50 p-3 text-sm text-rose-800">Payment didn’t go through. You haven’t been charged.</div>
                <button class="mt-6 w-full rounded-lg bg-[#1d3b8b] py-3 font-semibold text-white hover:bg-[#162f70] disabled:opacity-60" :disabled="busy"
                        @click="busy = true; failed = false; setTimeout(() => location.href = '/shop/confirmed', 1400)">
                    <span x-show="!busy">Pay USD <span x-text="amount"></span></span><span x-show="busy">Checking 3-D Secure…</span>
                </button>
                <button class="mt-2 w-full text-xs text-stone-500 hover:underline" @click="failed = true">Simulate a declined card</button>
            </div>
            <div class="border-t border-stone-100 px-6 py-3 text-[11px] text-stone-500">3.3% + 1% foreign-currency fee charged to the merchant ($4.64 on $108.00) · settled in USD to Seylan Bank</div>
        </div>
    </div>
</div>
@endsection
