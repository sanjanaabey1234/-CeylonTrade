@extends('layouts.base')

@php
    $who = [
        'maker' => ['Maker portal', 'Kandy Batik Studio', 'KB', 'Verified · Kandy'],
        'agent' => ['Shipping agent portal', 'Lanka Parcel Agents', 'LP', 'Colombo 15 warehouse'],
        'admin' => ['Admin console', 'Ceylon Trade staff', 'CT', 'Role-based access'],
    ][$portal];
@endphp

@section('body')
<div x-data="{ side: false }" class="min-h-[calc(100vh-2.25rem)] lg:grid lg:grid-cols-[264px_1fr]">
    <aside :class="side ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'" class="fixed lg:sticky top-0 lg:top-0 z-40 h-screen lg:h-[calc(100vh-2.25rem)] w-64 lg:w-auto bg-brand-950 text-brand-100 flex flex-col transition-transform overflow-y-auto scroll-thin">
        <div class="px-5 py-5 border-b border-white/10">
            <a href="/" class="flex items-center gap-2">
                <span class="grid h-8 w-8 place-items-center rounded-lg bg-saffron-500 text-white font-display">C</span>
                <span class="font-display font-semibold text-white">{{ $who[0] }}</span>
            </a>
            <div class="mt-4 flex items-center gap-3 rounded-lg bg-white/5 p-2.5">
                <span class="grid h-9 w-9 place-items-center rounded-md bg-brand-700 text-xs font-bold text-white">{{ $who[2] }}</span>
                <div class="text-xs leading-tight"><p class="font-semibold text-white">{{ $who[1] }}</p><p class="text-brand-300">{{ $who[3] }}</p></div>
            </div>
            @if ($portal === 'admin')
                <label class="mt-3 block text-[11px] text-brand-300">Acting as sub-role (D3)
                    <select x-data x-model="$store.admin.role" class="mt-1 w-full rounded-md border-0 bg-white/10 py-1.5 text-xs text-white focus:ring-saffron-400">
                        <option class="text-stone-900">Operations</option>
                        <option class="text-stone-900">Compliance</option>
                        <option class="text-stone-900">Finance</option>
                        <option class="text-stone-900">Finance lead</option>
                    </select>
                </label>
            @endif
        </div>
        <nav class="flex-1 px-3 py-4 space-y-5 text-sm">
            @foreach (\App\Support\Demo::nav($portal) as $group => $links)
                <div>
                    <p class="px-2 text-[11px] font-semibold uppercase tracking-wider text-brand-400/80">{{ $group }}</p>
                    @foreach ($links as [$label, $href, $icon])
                        @php $active = '/'.request()->path() === $href; @endphp
                        <a href="{{ $href }}" class="mt-0.5 flex items-center gap-2.5 rounded-md px-2 py-1.5 {{ $active ? 'bg-white/10 text-white font-medium' : 'text-brand-200/80 hover:bg-white/5 hover:text-white' }}">
                            <x-icon :name="$icon" class="h-4 w-4 {{ $active ? 'text-saffron-300' : '' }}"/> {{ $label }}
                        </a>
                    @endforeach
                </div>
            @endforeach
        </nav>
        <div class="px-5 py-4 border-t border-white/10 text-[11px] text-brand-400">Prototype · {{ \App\Support\Demo::TODAY }}</div>
    </aside>
    <div x-show="side" x-cloak @click="side = false" class="fixed inset-0 z-30 bg-black/40 lg:hidden"></div>

    <div class="min-w-0">
        <div class="lg:hidden sticky top-0 z-20 flex items-center gap-3 bg-white border-b border-stone-200 px-4 h-12">
            <button @click="side = true" class="p-1"><x-icon name="list"/></button>
            <span class="font-semibold text-sm">{{ $who[0] }}</span>
        </div>
        <main class="mx-auto max-w-[1180px] px-4 md:px-8 py-8">@yield('content')</main>
    </div>
</div>
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.store('admin', {
            role: localStorage.getItem('ct_admin_role') || 'Finance',
            init() { Alpine.effect(() => localStorage.setItem('ct_admin_role', this.role)); },
        });
    });
</script>
@endsection
