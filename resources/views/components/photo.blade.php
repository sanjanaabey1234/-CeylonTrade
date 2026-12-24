@props(['label' => 'Photo', 'meta' => null])
<div {{ $attributes->merge(['class' => 'aspect-[4/3] rounded-lg bg-gradient-to-br from-stone-200 to-stone-300 relative overflow-hidden flex items-center justify-center text-stone-500']) }}>
    <x-icon name="camera" class="h-7 w-7 opacity-60"/>
    <span class="absolute bottom-1 left-1 right-1 rounded bg-black/55 px-1.5 py-0.5 text-[10px] text-white truncate">{{ $label }}@if ($meta) · {{ $meta }}@endif</span>
</div>
