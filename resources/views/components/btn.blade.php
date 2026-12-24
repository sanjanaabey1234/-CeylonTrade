@props(['variant' => 'primary', 'href' => null, 'size' => 'md'])
@php
    $v = [
        'primary' => 'bg-brand-700 text-white hover:bg-brand-800 shadow-sm disabled:bg-stone-300 disabled:cursor-not-allowed',
        'secondary' => 'bg-white text-stone-700 ring-1 ring-inset ring-stone-300 hover:bg-stone-50',
        'accent' => 'bg-saffron-500 text-white hover:bg-saffron-600 shadow-sm',
        'danger' => 'bg-white text-rose-700 ring-1 ring-inset ring-rose-300 hover:bg-rose-50',
        'ghost' => 'text-brand-700 hover:bg-brand-50',
    ][$variant];
    $s = $size === 'sm' ? 'px-2.5 py-1.5 text-xs' : ($size === 'lg' ? 'px-5 py-3 text-base' : 'px-3.5 py-2 text-sm');
    $cls = "inline-flex items-center justify-center gap-1.5 rounded-lg font-medium transition $v $s";
@endphp
@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $cls]) }}>{{ $slot }}</a>
@else
    <button type="button" {{ $attributes->merge(['class' => $cls]) }}>{{ $slot }}</button>
@endif
