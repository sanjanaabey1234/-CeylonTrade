@extends('layouts.account', ['title' => 'Business profile'])

@section('page')
<x-page-header title="Business profile" subtitle="We check a business once, before its first wholesale order."><x-badge>Verified</x-badge></x-page-header>
@include('partials.wholesale-note')
<div class="grid gap-6 lg:grid-cols-2">
    <x-card title="Business details">
        <div class="space-y-4">
            <x-field label="Registered name" :value="\App\Support\TradeDemo::BUYER"/>
            <x-field label="Country" value="United Kingdom"/>
            <x-field label="Company number" value="00000000 (sample)"/>
            <x-field label="VAT number" value="GB 000 0000 00 (sample)" hint="Used on the invoice. Leave blank if you are not registered."/>
            <x-field label="What you sell" value="Homeware shop"/>
            <x-btn @click="$dispatch('toast', 'Business details sent for checking')">Save changes</x-btn>
        </div>
    </x-card>
    <x-card title="Checks">
        <ul class="space-y-3 text-sm">
            @foreach (['Company is registered and active', 'VAT number matches the company name', 'Delivery address belongs to the business', 'Name is not on a sanctions list', 'Contact person can order for the business'] as $c)
                <li class="flex gap-2"><x-icon name="check" class="h-5 w-5 text-emerald-600"/> {{ $c }}</li>
            @endforeach
        </ul>
    </x-card>
</div>
@endsection
