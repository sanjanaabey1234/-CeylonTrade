@extends('layouts.portal', ['portal' => 'admin', 'title' => 'Launch roadmap'])

@section('content')
<x-page-header title="Launch roadmap" subtitle="Four phases with a go / no-go gate between each (D11, D12)."/>
<div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
    @foreach ($demo['roadmap'] as [$ph, $name, $when, $budget, $items, $gate, $status])
        <x-card class="{{ str_contains($status, 'progress') || str_contains($status, 'Live') ? 'ring-2 ring-brand-500' : '' }}">
            <p class="text-xs font-semibold uppercase tracking-wider text-brand-700">{{ $ph }}</p>
            <p class="font-display text-lg font-semibold">{{ $name }}</p>
            <p class="text-xs text-stone-500">{{ $when }} · {{ $budget }}</p>
            <x-badge class="mt-2">{{ $status }}</x-badge>
            <ul class="mt-4 space-y-2 text-sm text-stone-700 list-disc pl-4">@foreach ($items as $it)<li>{{ $it }}</li>@endforeach</ul>
            @if ($gate)<p class="mt-4 rounded-lg bg-stone-50 p-3 text-xs text-stone-600 ring-1 ring-stone-200"><strong>Gate:</strong> {{ $gate }}</p>@endif
        </x-card>
    @endforeach
</div>
@endsection
