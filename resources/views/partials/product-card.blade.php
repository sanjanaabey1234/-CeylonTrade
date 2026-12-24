@php
    $m = $demo['makers'][$p['maker']];
    $soon = ! empty($p['restrict']);
@endphp
<a href="/shop/product/{{ $slug }}" class="group flex h-full flex-col overflow-hidden rounded-2xl bg-white ring-1 ring-stone-200/80 transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-brand-950/10 hover:ring-brand-300">
    <x-art :pattern="$p['pattern']" :photo="$p['photo']" class="aspect-square w-full border-b border-stone-100">
        @if ($soon)
            <span class="absolute left-2.5 top-2.5 rounded-full bg-brand-950/90 px-2.5 py-1 text-[11px] font-semibold text-white">Coming soon</span>
        @elseif ($p['stock'] <= 2)
            <span class="absolute left-2.5 top-2.5 rounded-full bg-saffron-600 px-2.5 py-1 text-[11px] font-semibold text-white">Only {{ $p['stock'] }} left</span>
        @endif
        @if (! $soon && in_array(false, $p['ships'], true))
            <span x-show="!{{ json_encode($p['ships']) }}[dest]" x-cloak class="absolute right-2.5 top-2.5 rounded-full bg-rose-700 px-2.5 py-1 text-[11px] font-semibold text-white">Not to <span x-text="dest"></span></span>
        @endif
        @unless ($p['photo'])<span class="absolute bottom-2.5 left-2.5 rounded-full bg-white/90 px-2.5 py-1 text-[11px] font-medium text-stone-700">Drawing · photo to come</span>@endunless
    </x-art>
    <div class="flex flex-1 flex-col p-3.5">
        <p class="truncate text-xs text-stone-500">{{ $p['category'] }}</p>
        <p class="mt-1 line-clamp-2 text-sm font-semibold leading-snug text-stone-900 group-hover:text-brand-700">{{ $p['name'] }}</p>
        <div class="mt-auto pt-2.5">
            <p class="text-lg font-semibold leading-none tnum {{ $soon ? 'text-stone-500' : 'text-brand-900' }}">{{ usd($p['price']) }}</p>
            <p class="mt-1.5 truncate text-xs text-stone-500">{{ $m['name'] }}, {{ $m['district'] }}</p>
        </div>
    </div>
</a>
