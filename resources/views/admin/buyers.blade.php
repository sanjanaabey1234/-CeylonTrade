@extends('layouts.portal', ['portal' => 'admin', 'title' => 'Business buyers'])

@section('content')
<x-page-header title="Business buyers" subtitle="Only verified businesses can place wholesale orders. Retail customers don’t need this check."/>
@include('partials.wholesale-note')
<div class="space-y-4">
    @foreach (\App\Support\TradeDemo::buyers() as [$n, $where, $type, $checks, $st])
        <x-card x-data="{ d: null }"><div class="flex flex-wrap items-start gap-4">
            <div class="min-w-[260px] flex-1"><p class="font-semibold">{{ $n }} <x-badge class="ml-1">{{ $st }}</x-badge></p><p class="text-sm text-stone-600">{{ $type }} · {{ $where }}</p><p class="mt-1 text-xs text-stone-500">{{ $checks }}</p></div>
            @if ($st !== 'Verified')
                <div class="flex gap-2" x-show="!d"><x-btn size="sm" @click="d = 'Approved'">Approve</x-btn><x-btn size="sm" variant="secondary" @click="d = 'More info requested'">Ask for more</x-btn><x-btn size="sm" variant="danger" @click="d = 'Rejected'">Reject</x-btn></div>
                <span x-show="d" x-cloak class="text-sm font-medium" x-text="d + ' · logged to audit'"></span>
            @endif
        </div></x-card>
    @endforeach
</div>
@endsection
