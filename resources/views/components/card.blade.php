@props(['title' => null, 'subtitle' => null, 'pad' => true])
<section {{ $attributes->merge(['class' => 'rounded-xl bg-white ring-1 ring-stone-200 shadow-sm']) }}>
    @if ($title || isset($actions))
        <header class="flex items-start justify-between gap-4 border-b border-stone-100 px-5 py-3.5">
            <div>
                @if ($title)<h3 class="font-semibold text-stone-900">{{ $title }}</h3>@endif
                @if ($subtitle)<p class="text-xs text-stone-500 mt-0.5">{{ $subtitle }}</p>@endif
            </div>
            @isset($actions)<div class="flex items-center gap-2 shrink-0">{{ $actions }}</div>@endisset
        </header>
    @endif
    <div class="{{ $pad ? 'p-5' : '' }}">{{ $slot }}</div>
</section>
