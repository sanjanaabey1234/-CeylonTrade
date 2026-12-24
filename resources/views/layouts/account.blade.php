@extends('layouts.shop')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 grid gap-8 lg:grid-cols-[240px_1fr]">
    <aside x-data="{ nav: false }">
        <div class="flex items-center gap-3 rounded-xl bg-white ring-1 ring-stone-200 p-4">
            <span class="grid h-10 w-10 place-items-center rounded-full bg-saffron-100 text-saffron-700 font-semibold">AP</span>
            <div class="text-sm"><p class="font-semibold">A. Perera</p><p class="text-stone-500 text-xs">Manchester, UK</p></div>
        </div>
        <button type="button" @click="nav = !nav" :aria-expanded="nav" class="mt-3 flex w-full items-center justify-between rounded-lg bg-white px-4 py-2.5 text-sm font-medium ring-1 ring-stone-200 lg:hidden">Account menu <x-icon name="list" class="h-4 w-4"/></button>
        <nav class="mt-4 space-y-5 lg:!block" x-show="nav" x-cloak>
            @foreach (\App\Support\Demo::nav('account') as $group => $links)
                <div>
                    <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-stone-400">{{ $group }}</p>
                    @foreach ($links as [$label, $href, $icon])
                        <a href="{{ $href }}" class="mt-1 flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm {{ '/'.request()->path() === $href ? 'bg-brand-50 text-brand-800 font-semibold' : 'text-stone-600 hover:bg-stone-100' }}">
                            <x-icon :name="$icon" class="h-4 w-4"/> {{ $label }}
                        </a>
                    @endforeach
                </div>
            @endforeach
        </nav>
    </aside>
    <div>@yield('page')</div>
</div>
@endsection
