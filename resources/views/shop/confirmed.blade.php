@extends('layouts.shop', ['title' => 'Order confirmed'])

@section('content')
<div class="mx-auto max-w-3xl px-4 py-14 text-center">
    <span class="mx-auto grid h-16 w-16 place-items-center rounded-full bg-emerald-100 text-emerald-700"><x-icon name="check" class="h-8 w-8"/></span>
    <h1 class="mt-5 font-display text-3xl font-semibold">Thank you, your order is confirmed</h1>
    <p class="mt-2 text-stone-600">Order <strong>CT-0001</strong> · paid $108.00 once · Tue 7 Sep 2027, 21:14 UK time</p>
    <div class="mt-8 text-left rounded-2xl bg-white ring-1 ring-stone-200 p-6">
        <p class="font-semibold">What happens next</p>
        <ol class="mt-4 space-y-4 text-sm">
            @foreach ([['Kandy Batik Studio confirms your items', 'Usually within 48 hours'], ['A local driver collects and takes them to our Colombo export warehouse', 'We photograph and weigh your parcel'], ['Export paperwork and Sri Lanka Post air parcel', 'You get a tracking number'], ['Delivered to Manchester', 'About 7–12 days after dispatch. Tap “All good” or open a dispute within 14 days.']] as $k => [$t, $s])
                <li class="flex gap-3"><span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-brand-100 text-xs font-bold text-brand-800">{{ $k + 1 }}</span><div><p class="font-medium">{{ $t }}</p><p class="text-stone-500">{{ $s }}</p></div></li>
            @endforeach
        </ol>
    </div>
    <div class="mt-8 flex justify-center gap-3"><x-btn href="/account/orders/CT-0001">Track your order</x-btn><x-btn variant="secondary" href="/shop">Keep shopping</x-btn></div>
</div>
@endsection
