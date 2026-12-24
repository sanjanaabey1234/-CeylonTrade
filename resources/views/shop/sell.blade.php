@extends('layouts.shop', ['title' => 'Sell with us'])

@section('content')
<section class="bg-gradient-to-br from-saffron-50 to-brand-50">
    <div class="mx-auto max-w-6xl px-4 py-16 grid lg:grid-cols-2 gap-10 items-center">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-saffron-700">For Sri Lankan makers · ශ්‍රී ලංකා · இலங்கை</p>
            <h1 class="mt-2 font-display text-4xl font-semibold">Sell your craft to the UK and Australia. We handle export.</h1>
            <p class="mt-4 text-stone-700">List your products, pack them, and hand them to a local driver. We sell to the overseas customer, do the export paperwork and pay you in rupees to your bank every week.</p>
            <div class="mt-6 flex gap-3"><x-btn size="lg" href="/maker/verification">Apply as a maker</x-btn><x-btn size="lg" variant="secondary" href="/maker">See the maker portal</x-btn></div>
            <p class="mt-3 text-xs text-stone-500">Also: <a href="/agent/verification" class="underline">shipping agents</a> · <a href="/driver/verification" class="underline">local transporters</a></p>
        </div>
        <x-card title="Example: Kandy Batik Studio, order CT-0001">
            <dl class="space-y-2 text-sm">
                <div class="flex justify-between"><dt>Your product price</dt><dd class="tnum">$60.00</dd></div>
                <div class="flex justify-between text-stone-500"><dt>Commission 18%</dt><dd class="tnum">−$10.80</dd></div>
                <div class="flex justify-between text-stone-500"><dt>Local transport (LKR 800)</dt><dd class="tnum">−$2.40</dd></div>
                <div class="flex justify-between border-t pt-2 font-semibold"><dt>You receive</dt><dd class="tnum">$46.80 = LKR 15,379</dd></div>
            </dl>
            <p class="mt-3 text-xs text-stone-500">Paid in the Tuesday batch after the customer confirms or 14 days pass. Bank changes are held 72 hours for your safety.</p>
        </x-card>
    </div>
</section>
<div class="mx-auto max-w-6xl px-4 pt-14 grid md:grid-cols-2 gap-8">
    <x-card title="Sell retail" subtitle="Open first">
        <p class="text-sm text-stone-700">Sell single items to customers abroad from your stock. 18% commission. We collect, export and pay you every week.</p>
    </x-card>
    <x-card title="Sell wholesale" subtitle="Opens after retail">
        <p class="text-sm text-stone-700">Set a minimum quantity and lower bulk prices, or answer quotation requests. You start work after the buyer pays a 30% deposit. Use the same products and the same account.</p>
    </x-card>
</div>
<div class="mx-auto max-w-6xl px-4 py-8 grid md:grid-cols-2 gap-8">
    <x-card title="Supply Agreement: key terms (D7)">
        <ul class="space-y-2 text-sm list-disc pl-5 text-stone-700">
            <li>You sell each ordered item to [Company] (Pvt) Ltd at the listed price less 18% commission. Rates are never backdated.</li>
            <li>Title passes to us at collection, after the driver’s photos are uploaded.</li>
            <li>You warrant the item is handmade by you, matches the listing, and contains no restricted materials.</li>
            <li>Confirm orders within 48 hours. Repeated late or declined orders lead to review.</li>
            <li>If an item is wrong or badly packed, you may bear the refund cost after a fair investigation.</li>
            <li>Weekly LKR payouts; minimum payout and holds as stated in your agreement.</li>
        </ul>
    </x-card>
    <x-card title="What you need to apply">
        <ul class="space-y-3 text-sm">
            @foreach ([['user', 'NIC (front and back) and a selfie'], ['building', 'Business registration if you have one (not required for individuals)'], ['bank', 'Sri Lankan bank account in your name'], ['camera', 'Photos of your workshop and three sample products'], ['sign', 'Accept the Supply Agreement online']] as [$i, $t])
                <li class="flex gap-3"><x-icon :name="$i" class="h-5 w-5 text-brand-700"/> {{ $t }}</li>
            @endforeach
        </ul>
    </x-card>
</div>
@endsection
