@extends('layouts.shop', ['title' => 'Wholesale'])

@php
    use App\Support\Trade;
    $offers = collect($demo['products'])->map(fn ($p) => $p + ['offer' => Trade::offer($p)])->filter(fn ($p) => $p['offer']);
@endphp

@section('content')
<section class="bg-brand-950 text-white">
    <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 py-14 md:grid-cols-[1.2fr_1fr]"><div>
        <p class="text-sm font-semibold text-saffron-300">For shops, importers, hotels and corporate buyers</p>
        <h1 class="mt-2 max-w-2xl font-display text-4xl font-semibold md:text-5xl">Buy from Sri Lanka in bulk.</h1>
        <p class="mt-4 max-w-xl text-brand-100">Lower prices as quantity goes up, or ask for a quotation. We inspect the goods in Colombo and handle export.</p>
        <div class="mt-6 flex flex-wrap gap-3">
            <x-btn variant="accent" size="lg" href="/wholesale/rfq">Request a quotation</x-btn>
            <a href="/account/business" class="inline-flex items-center rounded-lg px-5 py-3 font-medium ring-1 ring-white/30 hover:bg-white/10">Verify your business</a>
        </div>
        </div>
        <div class="hidden grid-cols-3 items-end gap-3 md:grid">
            @foreach ([['handmade', 'Baskets & weaving', 1], ['grocery', 'Tea & coffee', 1], ['handmade', 'Batik & handloom', 3]] as [$ds, $sub, $n])
                <x-art :photo="\App\Support\ProductPhotos::path($ds, $sub, $n)" :eager="true" class="arch aspect-[3/5] {{ $loop->index === 1 ? 'mb-8' : '' }}"/>
            @endforeach
        </div>
    </div>
</section>
<div class="mx-auto max-w-7xl px-4 py-10">
    @include('partials.wholesale-note')
    <div class="grid gap-4 md:grid-cols-4">
        @foreach ([['tag', 'Choose a quantity', 'Order at the bulk price, or ask for a quotation.'], ['bank', 'Pay 30% deposit', 'By bank transfer, against a proforma invoice.'], ['shield', 'We inspect', 'You see the report, then pay the other 70%.'], ['plane', 'Freight to you', 'By air or sea. You pay import VAT and duty.']] as [$i, $t, $d])
            <div class="rounded-xl bg-white p-4 ring-1 ring-stone-200"><x-icon :name="$i" class="h-5 w-5 text-brand-700"/><p class="mt-2 font-semibold">{{ $t }}</p><p class="text-sm text-stone-600">{{ $d }}</p></div>
        @endforeach
    </div>

    <div class="mt-10" x-data="{ dept: 'handmade' }">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <h2 class="font-display text-2xl font-semibold">Bulk prices by category</h2>
            <label class="text-sm">Category
                <select x-model="dept" class="ml-2 rounded-lg border-0 py-2 pl-3 pr-8 text-sm ring-1 ring-stone-300">
                    @foreach ($demo['departments'] as $slug => $d)<option value="{{ $slug }}">{{ $d['name'] }}</option>@endforeach
                </select>
            </label>
        </div>
        <div class="mt-6 grid grid-cols-2 gap-6 md:grid-cols-3 lg:grid-cols-4">
            @foreach ($offers as $slug => $p)
                @php $of = $p['offer']; @endphp
                <a x-show="dept === '{{ $p['dept'] }}'" @if ($p['dept'] !== 'handmade') x-cloak @endif href="/shop/product/{{ $slug }}?buy=wholesale" class="group block">
                    <x-art :pattern="$p['pattern']" :photo="$p['photo'] ?? null" class="aspect-square rounded-2xl ring-1 ring-stone-200 group-hover:ring-brand-400"/>
                    <p class="mt-2.5 text-sm font-medium leading-snug group-hover:text-brand-800">{{ $p['name'] }}</p>
                    <p class="text-xs text-stone-500">{{ $demo['makers'][$p['maker']]['name'] }}</p>
                    @if ($of['mode'] === 'open')
                        <p class="mt-1 font-semibold tnum">{{ usd(end($of['tiers'])[1]) }} – {{ usd($of['tiers'][0][1]) }}</p>
                    @else
                        <p class="mt-1 font-semibold">Price by quotation</p>
                    @endif
                    <p class="text-xs text-stone-500">Minimum {{ $of['moq'] }} · about {{ $of['lead'] }} days to make ready</p>
                </a>
            @endforeach
        </div>
    </div>
</div>
@endsection
