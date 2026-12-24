@extends('layouts.shop', ['title' => 'Checkout'])

@section('content')
<div class="mx-auto max-w-6xl px-4 py-10" x-data="{ svc: new URLSearchParams(location.search).get('svc') || 'air', agree: false, pc: 'M14 5HX',
        ship() { return this.dest === 'GB' ? (this.svc === 'air' ? 30 : 58) : (this.svc === 'air' ? 20 : 49) },
        tax() { return this.dest === 'GB' ? Math.round((60 + this.ship()) * 0.2 * 100) / 100 : 0 },
        total() { return 60 + this.ship() + this.tax() },
        pcOk() { return this.dest === 'GB' ? /^[A-Z]{1,2}[0-9][A-Z0-9]? ?[0-9][A-Z]{2}$/i.test(this.pc.trim()) : /^[0-9]{4}$/.test(this.pc.trim()) } }"
     x-init="$watch('dest', v => pc = v === 'GB' ? 'M14 5HX' : '3000')">
    <ol class="flex items-center gap-2 text-xs text-stone-500"><li>Cart</li><li>→</li><li class="font-semibold text-brand-800">Checkout</li><li>→</li><li>Payment (PayHere)</li><li>→</li><li>Confirmed</li></ol>
    <h1 class="mt-2 font-display text-3xl font-semibold">Checkout</h1>
    <div class="mt-8 grid gap-8 lg:grid-cols-[1fr_380px]">
        <div class="space-y-6">
            <x-card title="Contact">
                <div class="grid sm:grid-cols-2 gap-4"><x-field label="Email" value="a.perera@example.co.uk"/><x-field label="Phone" value="+44 7700 900123"/></div>
                <p class="mt-3 text-xs text-stone-500">Checking out as a guest. <a href="/login" class="text-brand-700 underline">Sign in</a> to save addresses.</p>
            </x-card>
            <x-card title="Delivery address">
                <div class="grid sm:grid-cols-2 gap-4">
                    <x-field label="Full name" value="A. Perera"/>
                    <x-field label="Country"><select x-model="dest" class="block w-full rounded-lg border-0 py-2 ring-1 ring-stone-300 text-sm"><option value="GB">United Kingdom</option><option value="AU">Australia</option></select></x-field>
                    <div class="sm:col-span-2"><x-field label="Address" value="12 Wilmslow Road"/></div>
                    <x-field label="City" x-bind:value="dest === 'GB' ? 'Manchester' : 'Melbourne'"/>
                    <x-field label="Postcode" hint="Validated for the destination (FR-CHK-01)"><input x-model="pc" class="block w-full rounded-lg border-0 py-2 px-3 text-sm ring-1 ring-inset focus:ring-2" :class="pcOk() ? 'ring-stone-300 focus:ring-brand-600' : 'ring-rose-400 focus:ring-rose-500'"></x-field>
                </div>
                <p x-show="!pcOk()" class="mt-2 text-xs text-rose-600">That postcode doesn’t look right for <span x-text="dest === 'GB' ? 'the UK' : 'Australia'"></span>.</p>
            </x-card>
            <x-card title="Shipping option">
                <div class="flex items-center justify-between text-sm">
                    <div><p class="font-medium" x-text="svc === 'air' ? 'Sri Lanka Post air parcel · about 7–12 days' : 'Express courier · 3–5 days'"></p><p class="text-xs text-stone-500">Locked quote · expires in 47 h · <a href="/shop/cart" class="underline">change</a></p></div>
                    <span class="font-semibold tnum" x-text="'$' + ship().toFixed(2)"></span>
                </div>
            </x-card>
            <x-card title="Before you pay">
                <ul class="space-y-1.5 text-sm text-stone-700 list-disc pl-5">
                    <li>Seller: [Company] (Pvt) Ltd, Sri Lanka, as seller and exporter of record. Maker: Kandy Batik Studio.</li>
                    <li>Cancel free until the maker hands your items to transport. After that, you get a refund less transport already performed. Your statutory rights in your own country still apply.</li>
                    <li>Delivery is shown as a range, not a promise. There’s a 14-day dispute window after delivery.</li>
                </ul>
                <label class="mt-4 flex items-start gap-3 rounded-lg bg-stone-50 p-3 text-sm ring-1 ring-stone-200">
                    <input type="checkbox" x-model="agree" class="mt-0.5 rounded text-brand-700 focus:ring-brand-600">
                    <span x-show="dest === 'GB'"><strong>Duties notice.</strong> UK VAT is included in this total. No UK customs duty applies to this order today, but other import charges or handling fees may be payable on delivery.</span>
                    <span x-show="dest === 'AU'" x-cloak><strong>Duties notice.</strong> We don’t charge Australian GST at checkout yet. Import charges or handling fees may be payable on delivery.</span>
                </label>
            </x-card>
        </div>

        <aside class="lg:sticky lg:top-24 self-start">
            <x-card title="Order total">
                <div class="flex gap-3 pb-4 border-b border-stone-100">
                    <x-art pattern="batik" :photo="$demo['products']['batik-wall-hanging']['photo']" class="h-14 w-14 rounded-lg"/><x-art pattern="stripes" class="h-14 w-14 rounded-lg"/>
                    <p class="text-xs text-stone-500 self-center">Wall hanging $42.00<br>Table runner $18.00</p>
                </div>
                <dl class="mt-4 space-y-2 text-sm">
                    <div class="flex justify-between"><dt>Products</dt><dd class="tnum">$60.00</dd></div>
                    <div class="flex justify-between"><dt>Shipping</dt><dd class="tnum" x-text="'$' + ship().toFixed(2)"></dd></div>
                    <div class="flex justify-between" x-show="dest === 'GB'"><dt>UK VAT (20%)</dt><dd class="tnum" x-text="'$' + tax().toFixed(2)"></dd></div>
                    <div class="flex justify-between border-t border-stone-200 pt-3 text-base font-semibold"><dt>Total (USD)</dt><dd class="tnum" x-text="'$' + total().toFixed(2)"></dd></div>
                </dl>
                <x-btn size="lg" class="mt-5 w-full" x-bind:disabled="!agree || !pcOk()" @click="location.href = '/shop/pay?amount=' + total().toFixed(2)">
                    <x-icon name="lock" class="h-4 w-4"/> <span x-text="'Pay $' + total().toFixed(2)"></span>
                </x-btn>
                <p x-show="!agree" class="mt-2 text-xs text-center text-stone-500">Tick the duties notice to continue.</p>
                <p class="mt-3 text-xs text-stone-500 text-center">You’ll pay once, on PayHere’s secure page. We never see or store your card number.</p>
                <p class="mt-3 rounded-md bg-brand-50 px-2 py-1.5 text-[11px] text-brand-800"><strong>Prototype check:</strong> AT-01 (UK) → $108.00 · AT-02 (Australia, GST not registered) → $80.00</p>
            </x-card>
        </aside>
    </div>
</div>
@endsection
