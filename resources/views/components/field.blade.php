@props(['label', 'hint' => null, 'value' => null, 'type' => 'text', 'name' => null])
<label class="block">
    <span class="text-sm font-medium text-stone-700">{{ $label }}</span>
    @if ($slot->isNotEmpty())
        <div class="mt-1">{{ $slot }}</div>
    @else
        <input type="{{ $type }}" value="{{ $value }}" {{ $attributes->merge(['class' => 'mt-1 block w-full rounded-lg border-0 py-2 px-3 text-sm ring-1 ring-inset ring-stone-300 focus:ring-2 focus:ring-brand-600']) }}>
    @endif
    @if ($hint)<span class="mt-1 block text-xs text-stone-500">{{ $hint }}</span>@endif
</label>
