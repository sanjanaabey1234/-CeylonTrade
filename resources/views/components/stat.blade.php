@props(['label', 'value', 'hint' => null, 'tone' => null])
<div {{ $attributes->merge(['class' => 'rounded-xl bg-white ring-1 ring-stone-200 shadow-sm px-5 py-4']) }}>
    <p class="text-xs font-medium uppercase tracking-wide text-stone-500">{{ $label }}</p>
    <p class="mt-1.5 text-2xl font-semibold tnum {{ ['green' => 'text-emerald-700', 'red' => 'text-rose-700', 'amber' => 'text-amber-700'][$tone] ?? 'text-stone-900' }}">{{ $value }}</p>
    @if ($hint)<p class="mt-1 text-xs text-stone-500">{{ $hint }}</p>@endif
</div>
