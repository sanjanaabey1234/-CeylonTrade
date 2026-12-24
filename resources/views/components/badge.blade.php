@props(['tone' => null, 'status' => null])
@php
    $t = $tone ?? tone($status ?? (string) $slot);
    $c = [
        'green' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
        'amber' => 'bg-amber-50 text-amber-800 ring-amber-600/25',
        'red' => 'bg-rose-50 text-rose-700 ring-rose-600/20',
        'blue' => 'bg-sky-50 text-sky-700 ring-sky-600/20',
        'purple' => 'bg-violet-50 text-violet-700 ring-violet-600/20',
        'brand' => 'bg-brand-50 text-brand-700 ring-brand-600/20',
        'gray' => 'bg-stone-100 text-stone-600 ring-stone-500/20',
    ][$t] ?? 'bg-stone-100 text-stone-600 ring-stone-500/20';
@endphp
<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1 whitespace-nowrap rounded-full px-2 py-0.5 text-xs font-medium ring-1 ring-inset $c"]) }}>{{ $slot }}</span>
