@props(['head' => []])
<div class="overflow-x-auto scroll-thin">
    <table {{ $attributes->merge(['class' => 'min-w-full text-sm']) }}>
        <thead>
            <tr class="border-b border-stone-200 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">
                @foreach ($head as $h)
                    <th class="px-4 py-2.5 whitespace-nowrap {{ str_starts_with($h, '>') ? 'text-right' : '' }}">{{ ltrim($h, '>') }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody class="divide-y divide-stone-100">{{ $slot }}</tbody>
    </table>
</div>
