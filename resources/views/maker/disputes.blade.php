@extends('layouts.portal', ['portal' => 'maker', 'title' => 'Disputes & refunds'])

@section('content')
<x-page-header title="Disputes & refunds" subtitle="When a customer reports a problem, your payout for that order is held while we review the evidence."/>
<x-card><div class="py-6 text-center"><span class="mx-auto grid h-12 w-12 place-items-center rounded-full bg-emerald-50 text-emerald-600"><x-icon name="check" class="h-6 w-6"/></span><p class="mt-3 font-semibold">No open disputes</p><p class="text-sm text-stone-500">Kandy Batik Studio has had 0 disputes in 38 orders.</p></div></x-card>
<x-card title="How disputes work (D7)" class="mt-6">
    <ol class="list-decimal pl-5 space-y-1.5 text-sm text-stone-700">
        <li>The customer opens a dispute with photos within 14 days of delivery.</li>
        <li>We compare your handover photos, the driver’s and the warehouse’s with the customer’s.</li>
        <li>You have 3 days to reply with your side.</li>
        <li>If the item left you damaged or not as described, the refund may be recovered from your earnings. If it was damaged later, we or the carrier bear it.</li>
    </ol>
</x-card>
@endsection
