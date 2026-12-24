@extends('layouts.account', ['title' => 'Profile & addresses'])

@section('page')
<x-page-header title="Profile & addresses"/>
<div class="grid gap-6 lg:grid-cols-2">
    <x-card title="Profile">
        <div class="space-y-4"><x-field label="Name" value="A. Perera"/><x-field label="Email" value="a.perera@example.co.uk"/><x-field label="Phone" value="+44 7700 900123"/>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" checked class="rounded text-brand-700"> Email me about new makers (marketing consent, can be withdrawn any time)</label>
            <x-btn @click="$dispatch('toast', 'Profile saved')">Save</x-btn></div>
    </x-card>
    <x-card title="Address book">
        <div class="space-y-3 text-sm">
            <div class="rounded-lg p-3 ring-2 ring-brand-600"><p class="font-semibold">Home <x-badge tone="brand">Default</x-badge></p><p class="text-stone-600">A. Perera, 12 Wilmslow Road, Manchester M14 5HX, United Kingdom</p></div>
            <div class="rounded-lg p-3 ring-1 ring-stone-200"><p class="font-semibold">Sister (gift)</p><p class="text-stone-600">N. Perera, 4 Lygon Street, Carlton VIC 3053, Australia</p></div>
            <x-btn variant="secondary" size="sm"><x-icon name="plus" class="h-4 w-4"/> Add address</x-btn>
        </div>
    </x-card>
    <x-card title="Your data (UK GDPR / PDPA)">
        <div class="flex flex-wrap gap-2"><x-btn variant="secondary" size="sm" @click="$dispatch('toast', 'Data export requested: ready within 30 days')">Download my data</x-btn><x-btn variant="danger" size="sm" @click="$dispatch('toast', 'Deletion requested. Order and tax records are kept 7 years as required by law.')">Delete my account</x-btn></div>
    </x-card>
</div>
@endsection
