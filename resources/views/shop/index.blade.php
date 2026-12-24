@extends('layouts.shop', ['title' => 'Sri Lanka’s marketplace'])

@section('content')
<section class="relative overflow-hidden bg-brand-950 text-white">
    <x-art pattern="batik" class="absolute inset-0 opacity-25"/>
    <div class="relative mx-auto max-w-7xl px-4 py-20 md:py-28 grid md:grid-cols-2 gap-10 items-center">
        <div>
            <p class="text-saffron-300 font-semibold text-sm">Verified sellers · export handled · tracked to your door</p>
            <h1 class="mt-3 font-display text-4xl md:text-6xl font-semibold leading-[1.05]">Shop Sri Lanka, delivered to your door.</h1>
            <p class="mt-5 text-lg text-brand-100 max-w-lg">Phones, electronics, fashion, home, groceries, beauty, toys and more from verified Sri Lankan sellers, plus authentic handmade crafts. One USD price, taxes shown at checkout, photo evidence at every handover.</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <x-btn variant="accent" size="lg" href="/shop/catalogue">Shop all products</x-btn>
                <a href="/how-it-works" class="inline-flex items-center rounded-lg px-5 py-3 font-medium ring-1 ring-white/30 hover:bg-white/10">How it works</a>
            </div>
        </div>
        <div class="hidden md:grid grid-cols-2 gap-4">
            <x-art pattern="phone" class="aspect-[3/4] rounded-2xl shadow-2xl translate-y-6" label="Smartphones · from $24"/>
            <x-art pattern="batik2" class="aspect-[3/4] rounded-2xl shadow-2xl" label="Handmade batik · Kandy"/>
        </div>
    </div>
</section>

<section class="border-b border-stone-200 bg-white">
    <div class="mx-auto max-w-7xl px-4 py-5 grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
        @foreach ([['shield', 'Verified sellers', 'Business, NIC and stock checks'], ['receipt', 'One price, taxes shown', 'UK VAT included at checkout'], ['map', 'Tracked door to door', 'Photos at every handover'], ['undo', '14-day dispute window', 'Refund or replacement']] as [$i, $t, $s])
            <div class="flex items-center gap-3"><span class="grid h-9 w-9 place-items-center rounded-lg bg-brand-50 text-brand-700"><x-icon :name="$i" class="h-5 w-5"/></span><div><p class="font-semibold text-stone-900">{{ $t }}</p><p class="text-xs text-stone-500">{{ $s }}</p></div></div>
        @endforeach
    </div>
</section>


<section class="mx-auto max-w-7xl px-4 pt-14">
    <div class="flex items-end justify-between">
        <div><h2 class="font-display text-3xl font-semibold">Shop by category</h2><p class="text-stone-600 text-sm mt-1">{{ count($demo['departments']) }} departments, from mobiles and fashion to groceries, toys and handmade crafts.</p></div>
        <a href="/shop/categories" class="text-sm font-medium text-brand-700 hover:underline">All categories →</a>
    </div>
    @foreach (\App\Support\Catalog::GROUPS as $gname => $gslugs)
        <p class="mt-8 text-xs font-semibold uppercase tracking-wide text-stone-500">{{ $gname }}</p>
        <div class="mt-3 grid grid-cols-3 sm:grid-cols-4 lg:grid-cols-6 gap-4">
            @foreach ($gslugs as $dslug)
                @php $dep = $demo['departments'][$dslug]; @endphp
                <a href="/shop/category/{{ $dslug }}" class="group text-center">
                    <x-art :pattern="$dep['pattern']" class="mx-auto aspect-square w-full max-w-[120px] rounded-full ring-1 ring-stone-200 group-hover:ring-4 group-hover:ring-brand-200 transition"/>
                    <p class="mt-2 text-sm font-medium leading-tight group-hover:text-brand-700">{{ $dep['name'] }}</p>
                </a>
            @endforeach
        </div>
    @endforeach
</section>
<section class="mx-auto max-w-7xl px-4 py-14">
    <div class="flex items-end justify-between">
        <div><h2 class="font-display text-3xl font-semibold">Handmade in Sri Lanka</h2><p class="text-stone-600 text-sm mt-1">Small batches from named village workshops. Most pieces ship within 7 days.</p></div>
        <a href="/shop/category/handmade" class="text-sm font-medium text-brand-700 hover:underline">All handmade →</a>
    </div>
    <div class="mt-8 grid grid-cols-2 md:grid-cols-4 gap-6">
        @foreach (collect($demo['products'])->filter(fn ($p) => $p['status'] === 'Live' && $p['dept'] === 'handmade')->take(8) as $slug => $p)
            @include('partials.product-card')
        @endforeach
    </div>
</section>

@foreach (['mobiles' => 'Latest phones and accessories', 'electronics' => 'TVs, audio, cameras and wearables', 'womens-fashion' => 'New season styles', 'grocery' => 'Sri Lankan pantry favourites'] as $dslug => $tag)
    <section class="mx-auto max-w-7xl px-4 pb-14">
        <div class="flex items-end justify-between">
            <div><h2 class="font-display text-2xl font-semibold">Popular in {{ $demo['departments'][$dslug]['name'] }}</h2><p class="text-stone-600 text-sm mt-1">{{ $tag }}</p></div>
            <a href="/shop/category/{{ $dslug }}" class="text-sm font-medium text-brand-700 hover:underline">See all →</a>
        </div>
        <div class="mt-6 grid grid-cols-2 md:grid-cols-4 gap-6">
            @foreach (collect($demo['products'])->where('dept', $dslug)->where('status', 'Live')->take(4) as $slug => $p)
                @include('partials.product-card')
            @endforeach
        </div>
    </section>
@endforeach
<section class="mx-auto max-w-7xl px-4 pb-14">
    <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl bg-brand-950 p-6 text-white md:p-8">
        <div><h2 class="font-display text-2xl font-semibold">Buying for a business?</h2><p class="mt-1 text-sm text-brand-100">See bulk prices and request quotations. Preview: wholesale opens after retail.</p></div>
        <x-btn variant="accent" href="/wholesale">See wholesale</x-btn>
    </div>
</section>
<section class="bg-saffron-50">
    <div class="mx-auto max-w-7xl px-4 py-14 grid md:grid-cols-[1fr_1.2fr] gap-10 items-center">
        <x-art pattern="batik" class="aspect-[4/3] rounded-2xl" label="Kandy Batik Studio workshop"/>
        <div>
            <p class="text-sm font-semibold text-saffron-700">Meet the maker</p>
            <h2 class="mt-2 font-display text-3xl font-semibold">{{ $demo['makers']['kandy-batik']['name'] }}</h2>
            <p class="mt-3 text-stone-700">{{ $demo['makers']['kandy-batik']['story'] }}</p>
            <p class="mt-3 text-sm text-stone-600">★ {{ $demo['makers']['kandy-batik']['rating'] }} from {{ $demo['makers']['kandy-batik']['reviews'] }} verified-purchase reviews</p>
            <x-btn variant="secondary" class="mt-6" href="/shop/maker/kandy-batik">Visit the studio’s shop</x-btn>
        </div>
    </div>
</section>

<section class="mx-auto max-w-7xl px-4 py-14">
    <h2 class="font-display text-3xl font-semibold">Gifts for the season</h2>
    <p class="text-stone-600 text-sm mt-1">For Sinhala and Tamil New Year, Vesak, Deepavali and Christmas.</p>
    <div class="mt-6 grid md:grid-cols-3 gap-5">
        @foreach ([['Light a pahana', 'brass', 'handmade?c=Festive+crafts'], ['Avurudu sweets & tea', 'grocery', 'grocery?c=Snacks+%26+sweets'], ['Watches & gold', 'watch', 'watches-jewellery']] as [$t, $pat, $c])
            <a href="/shop/category/{{ $c }}" class="group"><x-art :pattern="$pat" class="aspect-[16/9] rounded-xl"><span class="absolute bottom-3 left-4 font-display text-2xl text-white drop-shadow">{{ $t }}</span></x-art></a>
        @endforeach
    </div>
</section>
@endsection
