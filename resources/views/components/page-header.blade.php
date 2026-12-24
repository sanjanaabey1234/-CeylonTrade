@props(['title', 'subtitle' => null, 'eyebrow' => null])
<div class="mb-6 flex flex-wrap items-end justify-between gap-4">
    <div>
        @if ($eyebrow)<p class="text-xs font-semibold uppercase tracking-wider text-brand-700">{{ $eyebrow }}</p>@endif
        <h1 class="font-display text-2xl md:text-3xl font-semibold text-stone-900">{{ $title }}</h1>
        @if ($subtitle)<p class="mt-1 max-w-3xl text-sm text-stone-600">{{ $subtitle }}</p>@endif
    </div>
    @if ($slot->isNotEmpty())<div class="flex flex-wrap items-center gap-2">{{ $slot }}</div>@endif
</div>
