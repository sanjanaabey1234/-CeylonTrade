@extends('layouts.shop', ['title' => 'Sri Lanka’s marketplace'])

@php
    use App\Support\Catalog;
    use App\Support\ProductPhotos;
    $all = $demo['products'];
    $live = collect($all)->filter(fn ($p) => $p['status'] === 'Live' && $p['photo']);
    $pick = fn (string $dept, int $n) => $live->where('dept', $dept)->unique('category')
        ->sortBy(fn ($p) => array_search($p['category'], array_keys($demo['departments'][$dept]['subs'])))->take($n);
    $popular = ['mobiles', 'womens-fashion', 'home-living', 'grocery', 'electronics', 'toys'];
    $studio = $demo['makers']['kandy-batik'];
@endphp

@section('content')
<section class="relative overflow-hidden bg-[#f2eadb]">
    <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 py-12 md:py-16 lg:grid-cols-[1fr_1.15fr]">
        <div>
            <h1 class="font-display text-5xl font-semibold leading-[1.02] text-brand-950 sm:text-6xl xl:text-7xl">Shop Sri Lanka, delivered to your door.</h1>
            <p class="mt-5 max-w-md text-lg text-stone-700">Village crafts, Ceylon tea, fashion, phones and everything for the home. One price in dollars, tracked all the way.</p>
            <div class="mt-8 flex flex-wrap items-center gap-3">
                <x-btn size="lg" href="/shop/catalogue">Shop all products</x-btn>
                <a href="/shop/category/handmade" class="rounded-lg px-4 py-3 font-medium text-brand-900 underline decoration-saffron-500 decoration-2 underline-offset-4 hover:decoration-brand-700">See handmade</a>
            </div>
        </div>
        <div class="grid grid-cols-3 items-end gap-3 sm:gap-4">
            @foreach ([['brass-elephant', ''], ['kanjivaram-silk-saree', 'mb-8 sm:mb-14'], ['dilmah-ceylon-tea', 'mb-3']] as [$s, $lift])
                <a href="/shop/product/{{ $s }}" class="group block {{ $lift }}">
                    <x-art :photo="$all[$s]['photo']" :eager="true" :alt="$all[$s]['name']" class="arch aspect-[3/5] shadow-xl shadow-brand-950/15"/>
                    <span class="mt-3 block text-center text-xs font-medium leading-tight text-brand-950 sm:text-sm">{{ $all[$s]['name'] }}<span class="block text-stone-600 tnum">{{ usd($all[$s]['price']) }}</span></span>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="border-b border-stone-200 bg-white">
    <div class="mx-auto grid max-w-7xl grid-cols-2 gap-4 px-4 py-5 text-sm md:grid-cols-4">
        @foreach ([['shield', 'Verified sellers', 'Business, NIC and stock checks'], ['receipt', 'Taxes shown first', 'UK VAT included at checkout'], ['map', 'Tracked door to door', 'Photos at every handover'], ['undo', '14 days to raise a problem', 'Refund or replacement']] as [$i, $t, $s])
            <div class="flex items-center gap-3"><x-icon :name="$i" class="h-6 w-6 shrink-0 text-brand-600"/><div><p class="font-semibold text-stone-900">{{ $t }}</p><p class="text-xs text-stone-500">{{ $s }}</p></div></div>
        @endforeach
    </div>
</section>

<section class="mx-auto max-w-7xl px-4 pt-14">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <h2 class="font-display text-3xl font-semibold md:text-4xl">What are you looking for?</h2>
        <a href="/shop/categories" class="text-sm font-semibold text-brand-700 hover:underline">All {{ count($demo['departments']) }} categories</a>
    </div>
</section>

<section class="mt-7 bg-brand-950 text-white">
    <div class="mx-auto max-w-7xl px-4 py-10">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div><h3 class="font-display text-2xl font-semibold md:text-3xl">Handmade & crafts</h3><p class="mt-1 text-sm text-brand-100">From named village workshops, in small batches.</p></div>
            <a href="/shop/category/handmade" class="text-sm font-semibold text-saffron-300 hover:underline">Shop all handmade</a>
        </div>
        <div class="rail mt-7 gap-4" tabindex="0" aria-label="Handmade subcategories">
            @foreach (array_keys($demo['departments']['handmade']['subs']) as $sub)
                @include('partials.arch', ['dslug' => 'handmade', 'dark' => true])
            @endforeach
        </div>
    </div>
</section>

<section class="mx-auto max-w-7xl space-y-10 px-4 py-12">
    @foreach (collect(Catalog::GROUPS)->skip(1) as $gname => $gslugs)
        <div class="grid gap-4 lg:grid-cols-[170px_1fr] lg:gap-8">
            <h3 class="font-display text-xl font-semibold text-brand-950 lg:pt-3">{{ $gname }}</h3>
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 md:gap-4 {{ count($gslugs) === 6 ? 'lg:grid-cols-6' : 'lg:grid-cols-5' }}">
                @foreach ($gslugs as $dslug)
                    @php $dep = $demo['departments'][$dslug]; @endphp
                    <a href="/shop/category/{{ $dslug }}" class="rise group overflow-hidden rounded-2xl bg-white ring-1 ring-stone-200/80 transition hover:shadow-lg hover:ring-brand-300">
                        <x-art :pattern="$dep['pattern']" :photo="$dep['photo']" class="aspect-square"/>
                        <span class="block px-3 py-3 text-sm font-semibold leading-tight text-stone-900 group-hover:text-brand-700">{{ $dep['name'] }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    @endforeach
</section>

<section class="bg-white py-14">
    <div class="mx-auto max-w-7xl px-4" x-data="{ tab: '{{ $popular[0] }}' }">
        <h2 class="font-display text-3xl font-semibold md:text-4xl">Popular this week</h2>
        <div class="mt-5 flex flex-wrap gap-2">
            @foreach ($popular as $dslug)
                <button type="button" @click="tab = '{{ $dslug }}'" :aria-pressed="tab === '{{ $dslug }}'" class="rounded-full px-4 py-2 text-sm font-medium transition" :class="tab === '{{ $dslug }}' ? 'bg-brand-900 text-white' : 'bg-stone-100 text-stone-700 hover:bg-stone-200'">{{ $demo['departments'][$dslug]['name'] }}</button>
            @endforeach
        </div>
        @foreach ($popular as $dslug)
            <div x-show="tab === '{{ $dslug }}'" @if (! $loop->first) x-cloak @endif class="mt-7 grid grid-cols-2 gap-4 md:grid-cols-4 md:gap-6">
                @foreach ($pick($dslug, 4) as $slug => $p)
                    @include('partials.product-card')
                @endforeach
            </div>
        @endforeach
    </div>
</section>

<section class="mx-auto max-w-7xl px-4 py-14">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <h2 class="font-display text-3xl font-semibold md:text-4xl">Made by hand in Sri Lanka</h2>
        <a href="/shop/category/handmade" class="text-sm font-semibold text-brand-700 hover:underline">All handmade</a>
    </div>
    <div class="mt-7 grid grid-cols-2 gap-4 md:grid-cols-4 md:gap-6">
        @foreach ($pick('handmade', 8) as $slug => $p)
            <div class="rise">@include('partials.product-card')</div>
        @endforeach
    </div>
</section>

<section class="bg-[#f2eadb]">
    <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 py-14 md:grid-cols-2">
        <div class="grid mx-auto w-full max-w-md grid-cols-2 gap-5">
            <x-art :photo="$all['batik-wall-hanging']['photo']" alt="Batik elephant wall hanging" class="arch aspect-[3/5]"/>
            <x-art :photo="$all['batik-dress']['photo']" alt="Batik dress" class="arch mt-16 aspect-[3/5] self-start"/>
        </div>
        <div>
            <h2 class="font-display text-3xl font-semibold text-brand-950 md:text-4xl">Meet {{ $studio['name'] }}</h2>
            <p class="mt-4 max-w-lg text-lg text-stone-700">{{ $studio['story'] }}</p>
            <p class="mt-4 text-sm text-stone-600">★ {{ $studio['rating'] }} from {{ $studio['reviews'] }} verified-purchase reviews</p>
            <x-btn variant="secondary" size="lg" class="mt-6" href="/shop/maker/kandy-batik">Visit the studio’s shop</x-btn>
        </div>
    </div>
</section>

<section class="mx-auto max-w-7xl px-4 py-14">
    <h2 class="font-display text-3xl font-semibold md:text-4xl">Gifts for the season</h2>
    <p class="mt-1 text-stone-600">For Sinhala and Tamil New Year, Vesak, Deepavali and Christmas.</p>
    <div class="mt-7 grid gap-4 md:grid-cols-3">
        @foreach ([['Lanterns, lights and wreaths', 'handmade', 'Festive crafts', 1], ['Sweets and biscuits', 'grocery', 'Snacks & sweets', 1], ['Gift sets, ready to give', 'handmade', 'Handmade gift sets', 3]] as [$t, $ds, $sub, $n])
            <a href="/shop/category/{{ $ds }}?c={{ urlencode($sub) }}" class="group grid grid-cols-[1fr_1.1fr] items-center overflow-hidden rounded-2xl bg-white ring-1 ring-stone-200/80 transition hover:shadow-lg hover:ring-brand-300">
                <span class="p-5 font-display text-xl font-semibold leading-tight text-brand-950 group-hover:text-brand-700">{{ $t }}</span>
                <x-art :photo="ProductPhotos::path($ds, $sub, $n)" class="aspect-square"/>
            </a>
        @endforeach
    </div>
    <div class="mt-10 flex flex-wrap items-center justify-between gap-5 rounded-3xl bg-brand-950 p-7 text-white md:p-10">
        <div><h2 class="font-display text-2xl font-semibold md:text-3xl">Buying for a business?</h2><p class="mt-1 text-brand-100">See bulk prices and request quotations. Preview: wholesale opens after retail.</p></div>
        <x-btn variant="accent" size="lg" href="/wholesale">See wholesale</x-btn>
    </div>
</section>
@endsection
