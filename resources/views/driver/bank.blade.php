@extends('layouts.phone', ['title' => 'Driver bank'])
@section('heading', 'Bank details')

@section('content')
<div class="rounded-xl bg-white p-4 ring-1 ring-stone-200 text-sm space-y-1"><p class="text-stone-500">Paid to</p><p class="font-semibold">Kandy Hill Couriers</p><p>Bank of Ceylon, Kandy · •••• 7720</p><x-badge>Verified</x-badge></div>
<div class="rounded-xl bg-amber-50 p-4 text-sm text-amber-900 ring-1 ring-amber-200">Changing your bank account pauses payouts for 72 hours and needs a one-time code sent to your registered phone.</div>
<x-btn variant="secondary" class="w-full" @click="$dispatch('toast', 'OTP sent to 071 ••• 5521 (prototype)')">Change bank account</x-btn>
@endsection
