@extends('layouts.shop')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 grid gap-8 lg:grid-cols-[240px_1fr]">
    <aside>
        <div class="flex items-center gap-3 rounded-xl bg-white ring-1 ring-stone-200 p-4">
            <span class="grid h-10 w-10 place-items-center rounded-full bg-saffron-100 text-saffron-700 font-semibold">AP</span>
            <div class="text-sm"><p class="font-semibold">A. Perera</p><p class="text-stone-500 text-xs">Manchester, UK</p></div>
        </div>
        <nav class="mt-4 space-y-5">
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
