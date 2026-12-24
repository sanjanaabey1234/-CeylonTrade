@extends('layouts.portal', ['portal' => 'agent', 'title' => 'Company & warehouses'])

@section('content')
<x-page-header title="Company & warehouses"/>
<div class="grid gap-6 lg:grid-cols-2">
    <x-card title="Company">
        <div class="grid sm:grid-cols-2 gap-4"><x-field label="Legal name" value="Lanka Parcel Agents (Pvt) Ltd"/><x-field label="Registration" value="PV 00123456"/><x-field label="Operations contact" value="Chaminda P."/><x-field label="Phone" value="011 000 0000"/></div>
    </x-card>
    <x-card title="Warehouses">
        <div class="space-y-3 text-sm">
            <div class="rounded-lg p-3 ring-1 ring-stone-200"><p class="font-semibold">Colombo 15 export warehouse <x-badge tone="brand">Primary</x-badge></p><p class="text-stone-500">45 Port Access Road, Colombo 15 · Mon–Sat 8:00–17:00 · CCTV · calibrated scale (cert. Jun 2027)</p></div>
            <div class="rounded-lg p-3 ring-1 ring-stone-200"><p class="font-semibold">Katunayake airport cargo desk</p><p class="text-stone-500">For courier services (Phase 3)</p></div>
            <x-btn variant="secondary" size="sm"><x-icon name="plus" class="h-4 w-4"/> Add warehouse</x-btn>
        </div>
    </x-card>
</div>
@endsection
