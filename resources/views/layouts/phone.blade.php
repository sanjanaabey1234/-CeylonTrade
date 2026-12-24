@extends('layouts.base')

@section('body')
<div class="min-h-[calc(100vh-2.25rem)] bg-gradient-to-b from-stone-200 to-stone-300 md:py-8">
    <p class="hidden md:block text-center text-xs text-stone-600 mb-3">Transport provider app · mobile-first (installable web app, D9) · Sinhala and Tamil from Phase 3</p>
    <div class="mx-auto max-w-[400px] min-h-[760px] bg-stone-50 md:rounded-[2.2rem] md:ring-8 md:ring-stone-900 md:shadow-2xl overflow-hidden flex flex-col">
        <div class="bg-brand-800 text-white px-5 pt-5 pb-4">
            <div class="flex items-center justify-between text-xs text-brand-200"><span>Kandy Hill Couriers</span><span>Ruwan · Van CAB-4471</span></div>
            <h1 class="mt-2 font-display text-xl font-semibold">@yield('heading')</h1>
        </div>
        <div class="flex-1 overflow-y-auto scroll-thin p-4 space-y-4">@yield('content')</div>
        <nav class="grid grid-cols-4 border-t border-stone-200 bg-white text-[11px]">
            @foreach ([['Jobs', '/driver', 'truck'], ['Collect', '/driver/collect', 'camera'], ['Deliver', '/driver/deliver', 'check'], ['Earnings', '/driver/earnings', 'wallet']] as [$l, $h, $i])
                <a href="{{ $h }}" class="flex flex-col items-center gap-0.5 py-2.5 {{ '/'.request()->path() === $h ? 'text-brand-700 font-semibold' : 'text-stone-500' }}"><x-icon :name="$i" class="h-5 w-5"/>{{ $l }}</a>
            @endforeach
        </nav>
    </div>
    <p class="text-center text-xs text-stone-600 mt-3"><a class="underline" href="/driver/areas">Service areas</a> · <a class="underline" href="/driver/bank">Bank details</a> · <a class="underline" href="/driver/verification">Verification</a></p>
</div>
@endsection
