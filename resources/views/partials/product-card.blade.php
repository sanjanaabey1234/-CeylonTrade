@php
    $m = $demo['makers'][$p['maker']];
    $soon = ! empty($p['restrict']);
@endphp
<a href="/shop/product/{{ $slug }}" class="group block">
    <x-art :pattern="$p['pattern']" class="aspect-[4/5] rounded-xl ring-1 ring-stone-200 group-hover:ring-brand-400 transition {{ $soon ? 'opacity-80' : '' }}">
        <span class="absolute top-2 left-2 max-w-[60%] truncate rounded-full bg-white/90 px-2 py-0.5 text-[10px] font-semibold text-stone-700">{{ $p['category'] }}</span>
        @if ($soon)
            <span class="absolute top-2 right-2 rounded-full bg-stone-800 px-2 py-0.5 text-[10px] font-semibold text-white">Coming soon</span>
        @else
            <span class="absolute top-2 right-2 rounded-full px-2 py-0.5 text-[10px] font-semibold" :class="dest && {{ json_encode($p['ships']) }}[dest] ? 'bg-emerald-600 text-white' : 'bg-rose-600 text-white'"
                  x-text="dest && {{ json_encode($p['ships']) }}[dest] ? 'Ships to ' + dest : 'Not to ' + dest"></span>
        @endif
        @if (! $soon && $p['stock'] <= 2)
            <span class="absolute bottom-2 left-2 rounded bg-saffron-500 px-1.5 py-0.5 text-[10px] font-semibold text-white">Only {{ $p['stock'] }} left</span>
        @endif
    </x-art>
    <p class="mt-2.5 text-sm font-medium text-stone-900 group-hover:text-brand-800 leading-snug">{{ $p['name'] }}</p>
    <p class="text-xs text-stone-500">{{ $m['name'] }} · {{ $m['district'] }}</p>
    <p class="mt-1 font-semibold tnum {{ $soon ? 'text-stone-400' : '' }}">{{ usd($p['price']) }}</p>
</a>
