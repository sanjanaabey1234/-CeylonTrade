@extends('layouts.portal', ['portal' => 'admin', 'title' => 'Product approval'])

@section('content')
<x-page-header title="Product approval" subtitle="Compliance checks materials, permits and photos before a listing goes live."/>
<div class="grid gap-4 md:grid-cols-2">
    @foreach (['handmade-paper-journal', 'kolam-mask'] as $slug)
        @php $p = $demo['products'][$slug]; @endphp
        <x-card x-data="{ d: '{{ $p['status'] === 'Blocked' ? 'Blocked' : '' }}' }">
            <div class="flex gap-4"><x-art :pattern="$p['pattern']" :photo="$p['photo'] ?? null" class="h-24 w-24 rounded-lg"/><div class="flex-1"><p class="font-semibold">{{ $p['name'] }}</p><p class="text-sm text-stone-500">{{ $demo['makers'][$p['maker']]['name'] }} · {{ usd($p['price']) }} · {{ $p['weight'] }} g</p><p class="mt-1 text-xs">Materials: {{ implode(', ', $p['materials']) }}</p></div></div>
            @if ($slug === 'kolam-mask')
                <div class="mt-4 rounded-lg bg-rose-50 p-3 text-sm text-rose-800 ring-1 ring-rose-200">Kaduru wood: wooden masks need a Forest Department export permit. Excluded at launch (D6). Rejected 5 Oct by Nuwan P.</div>
            @else
                <div class="mt-4 rounded-lg bg-emerald-50 p-3 text-sm text-emerald-800 ring-1 ring-emerald-200">Recycled cotton paper and palmyrah: no export permit found. Check the cover isn’t treated with restricted dyes.</div>
            @endif
            <div class="mt-4 flex items-center gap-2" x-show="!d"><x-btn size="sm" @click="d = 'Approved'">Approve</x-btn><x-btn size="sm" variant="danger" @click="d = 'Blocked'">Reject</x-btn></div>
            <p x-show="d" class="mt-4"><x-badge x-text="d">{{ $p['status'] }}</x-badge></p>
        </x-card>
    @endforeach
</div>
@endsection
