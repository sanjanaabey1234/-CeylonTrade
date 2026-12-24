@extends('layouts.portal', ['portal' => 'maker', 'title' => 'Products & stock'])

@section('content')
<x-page-header title="Products & stock" subtitle="New listings and changes to materials go to Compliance before they go live."><x-btn href="/maker/products/create"><x-icon name="plus" class="h-4 w-4"/> Add product</x-btn></x-page-header>
<x-card :pad="false">
    <x-table :head="['Product', 'Category', '>Price', '>Weight', 'Stock', 'Ships to', 'Status']">
        @foreach (collect($demo['products'])->where('maker', 'kandy-batik') as $slug => $p)
            <tr x-data="{ s: {{ $p['stock'] }} }"><td class="px-4 py-2.5"><div class="flex items-center gap-3"><x-art :pattern="$p['pattern']" :photo="$p['photo'] ?? null" class="h-10 w-10 rounded-md"/><a href="/shop/product/{{ $slug }}" class="font-medium hover:underline">{{ $p['name'] }}</a></div></td>
                <td class="px-4 py-2.5">{{ $p['category'] }}</td><td class="px-4 py-2.5 text-right tnum">{{ usd($p['price']) }}</td><td class="px-4 py-2.5 text-right tnum">{{ $p['weight'] }} g</td>
                <td class="px-4 py-2.5"><div class="inline-flex items-center rounded-md ring-1 ring-stone-300"><button class="px-2" @click="s = Math.max(0, s - 1)">−</button><span class="w-7 text-center tnum" x-text="s"></span><button class="px-2" @click="s++">+</button></div></td>
                <td class="px-4 py-2.5"><x-badge tone="green">UK</x-badge> <x-badge tone="green">AU</x-badge></td><td class="px-4 py-2.5"><x-badge>{{ $p['status'] }}</x-badge></td></tr>
        @endforeach
        <tr><td class="px-4 py-2.5"><div class="flex items-center gap-3"><x-art pattern="batik" :photo="$demo['products']['batik-wall-hanging']['photo']" class="h-10 w-10 rounded-md"/><span class="font-medium">Batik cushion cover (draft)</span></div></td><td class="px-4 py-2.5">Batik</td><td class="px-4 py-2.5 text-right tnum">$16.00</td><td class="px-4 py-2.5 text-right tnum">150 g</td><td class="px-4 py-2.5">6</td><td class="px-4 py-2.5 text-stone-400">checking…</td><td class="px-4 py-2.5"><x-badge>Pending approval</x-badge></td></tr>
    </x-table>
</x-card>
@endsection
