@extends('layouts.base')

@section('body')
<div x-data="{ dest: localStorage.getItem('ct_dest') || 'GB', menu: false }" x-init="$watch('dest', v => localStorage.setItem('ct_dest', v))" class="min-h-screen flex flex-col">
    <header class="sticky top-0 z-40 bg-white/90 backdrop-blur border-b border-stone-200">
        <div class="mx-auto flex h-16 max-w-7xl items-center gap-3 px-4 sm:gap-6">
            <a href="/shop" class="flex shrink-0 items-center gap-2.5">
                <span class="arch grid h-10 w-8 place-items-center bg-brand-800 pt-1 font-display text-lg text-white">C</span>
                <span class="leading-tight"><span class="block font-display text-lg font-semibold text-brand-950">Ceylon Trade</span><span class="hidden text-xs text-stone-500 sm:block">Sri Lanka’s marketplace</span></span>
            </a>
            <form action="/shop/catalogue" role="search" class="relative hidden flex-1 md:block">
                <x-icon name="search" class="absolute left-4 top-3 h-5 w-5 text-stone-400"/>
                <input name="q" value="{{ request('q') }}" aria-label="Search products" placeholder="Search tea, batik, phones…" class="h-11 w-full rounded-full border-0 bg-stone-100 pl-12 pr-4 text-sm ring-1 ring-transparent placeholder:text-stone-500 focus:bg-white focus:ring-2 focus:ring-brand-600">
            </form>
            <div class="ml-auto flex items-center gap-2">
                <label class="hidden sm:flex items-center gap-1.5 rounded-lg ring-1 ring-stone-200 px-2 py-1.5 text-xs text-stone-600">
                    <x-icon name="globe" class="h-4 w-4"/> Ships to
                    <select x-model="dest" class="border-0 bg-transparent p-0 pr-5 text-xs font-semibold text-stone-900 focus:ring-0">
                        <option value="GB">United Kingdom</option>
                        <option value="AU">Australia</option>
                    </select>
                </label>
                <a href="/account" class="p-2 rounded-lg hover:bg-stone-100" title="My account"><x-icon name="user"/></a>
                <a href="/shop/cart" class="relative p-2 rounded-lg hover:bg-stone-100" title="Cart">
                    <x-icon name="cart"/>
                    <span class="absolute -top-0.5 -right-0.5 grid h-4 w-4 place-items-center rounded-full bg-saffron-600 text-[10px] font-bold text-white">2</span>
                </a>
            </div>
        </div>
        <div class="border-t border-stone-100">
            <div class="mx-auto max-w-7xl px-4">            <nav class="hidden items-center gap-7 text-sm font-medium text-stone-700 md:flex" aria-label="Main">
                <div x-data="{ mega: false, grp: 0 }" @mouseenter="mega = true" @mouseleave="mega = false" @keydown.escape="mega = false">
                    <button @click="mega = !mega" class="flex items-center gap-1.5 py-3 hover:text-brand-700" :aria-expanded="mega" :class="mega && 'text-brand-700'">
                        <x-icon name="list" class="h-4 w-4"/> Categories
                    </button>
                    <div x-show="mega" x-cloak x-transition.opacity class="absolute left-0 right-0 top-full border-b border-stone-200 bg-white shadow-xl">
                        <div class="mx-auto max-w-7xl px-4 grid grid-cols-[230px_1fr] min-h-[340px]">
                            <ul class="border-r border-stone-100 py-4 pr-3">
                                @foreach (\App\Support\Catalog::GROUPS as $gname => $gslugs)
                                    <li>
                                        <button type="button" @mouseenter="grp = {{ $loop->index }}" @click="grp = {{ $loop->index }}" class="flex w-full items-center justify-between rounded-lg px-3 py-2 text-left text-sm" :class="grp === {{ $loop->index }} ? 'bg-brand-50 text-brand-800 font-semibold' : 'text-stone-700 hover:bg-stone-50'">
                                            <span class="flex items-center gap-2"><x-art :photo="$demo['departments'][$gslugs[0]]['photo']" class="h-8 w-8 rounded-lg"/>{{ $gname }}</span>
                                            <span class="text-stone-400">›</span>
                                        </button>
                                    </li>
                                @endforeach
                                <li class="mt-3 border-t border-stone-100 pt-3 px-3"><a href="/shop/categories" class="text-sm font-semibold text-brand-700 hover:underline">All {{ count($demo['departments']) }} departments →</a></li>
                            </ul>
                            @foreach (\App\Support\Catalog::GROUPS as $gname => $gslugs)
                                <div x-show="grp === {{ $loop->index }}" class="max-h-[70vh] overflow-y-auto py-5 pl-6 grid gap-x-6 gap-y-5 {{ count($gslugs) === 1 ? 'grid-cols-1' : 'grid-cols-3' }} content-start">
                                    @foreach ($gslugs as $dslug)
                                        @php $dep = $demo['departments'][$dslug]; @endphp
                                        <div>
                                            <a href="/shop/category/{{ $dslug }}" class="flex items-center gap-2 font-semibold text-stone-900 hover:text-brand-700">
                                                <x-art :pattern="$dep['pattern']" :photo="$dep['photo']" class="h-10 w-10 shrink-0 rounded-lg ring-1 ring-stone-200"/>{{ $dep['name'] }}
                                            </a>
                                            @if (count($gslugs) === 1)
                                            <ul class="mt-3 grid grid-cols-4 gap-1 text-sm font-medium">
                                                @foreach ($dep['subs'] as $sub => $rk)
                                                    <li><a href="/shop/category/{{ $dslug }}?c={{ urlencode($sub) }}" class="flex items-center gap-3 rounded-xl p-1.5 text-stone-800 hover:bg-brand-50 hover:text-brand-800"><x-art :photo="\App\Support\ProductPhotos::path($dslug, $sub)" class="h-14 w-14 shrink-0 rounded-lg ring-1 ring-stone-200"/><span class="leading-tight">{{ $sub }}@if ($rk)<span class="block text-xs font-normal text-stone-500">Coming soon</span>@endif</span></a></li>
                                                @endforeach
                                            </ul>
                                            @else
                                            <ul class="mt-1.5 space-y-1 pl-12 text-xs font-normal text-stone-500 ">
                                                @foreach ($dep['subs'] as $sub => $rk)
                                                    <li><a href="/shop/category/{{ $dslug }}?c={{ urlencode($sub) }}" class="hover:text-brand-700">{{ $sub }}</a>@if ($rk) <span class="rounded bg-stone-100 px-1 text-[9px] font-semibold text-stone-500">SOON</span>@endif</li>
                                                @endforeach
                                            </ul>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                        <div class="border-t border-stone-100 bg-stone-50 py-3 text-center text-xs text-stone-500">
                            Electronics, fashion, home, groceries and more from verified Sri Lankan sellers, plus a handmade range from village workshops. Items marked <span class="font-semibold">SOON</span> need an export permit or a dangerous-goods courier first.
                        </div>
                    </div>
                </div>
                <a href="/shop/catalogue" class="hover:text-brand-700">Shop all</a>
                <a href="/shop/category/handmade" class="hover:text-brand-700">Handmade</a>
                <a href="/shop/category/electronics" class="hover:text-brand-700">Electronics</a>
                <a href="/wholesale" class="hover:text-brand-700">Wholesale</a>
                <a href="/shop/makers" class="hover:text-brand-700">Sellers</a>
                <a href="/sell" class="hover:text-brand-700">Sell with us</a>
            </nav>
            </div>
        </div>
        <div class="border-t border-stone-100 px-4 py-2 md:hidden">
            <form action="/shop/catalogue" role="search" class="relative">
                <x-icon name="search" class="absolute left-3.5 top-2.5 h-5 w-5 text-stone-400"/>
                <input name="q" value="{{ request('q') }}" aria-label="Search products" placeholder="Search tea, batik, phones…" class="h-10 w-full rounded-full border-0 bg-stone-100 pl-11 pr-4 text-sm focus:ring-2 focus:ring-brand-600">
            </form>
            <nav class="-mx-4 mt-1 flex gap-1 overflow-x-auto px-3 text-sm font-medium text-stone-700" style="scrollbar-width:none" aria-label="Shop">
                @foreach ([['Categories', '/shop/categories'], ['Shop all', '/shop/catalogue'], ['Handmade', '/shop/category/handmade'], ['Wholesale', '/wholesale'], ['Sellers', '/shop/makers'], ['Sell with us', '/sell']] as [$l, $h])
                    <a href="{{ $h }}" class="whitespace-nowrap rounded-full px-3 py-2 {{ request()->is(ltrim($h, '/')) ? 'bg-brand-50 text-brand-800' : '' }}">{{ $l }}</a>
                @endforeach
            </nav>
        </div>
    </header>

    <main class="flex-1">@yield('content')</main>

    <footer class="mt-16 bg-brand-950 text-brand-100">
        <div class="mx-auto max-w-7xl px-4 py-12 grid gap-8 md:grid-cols-5 text-sm">
            <div class="md:col-span-2">
                <p class="font-display text-xl text-white">Ceylon Trade Marketplace</p>
                <p class="mt-2 max-w-md text-brand-200/80">Verified Sri Lankan sellers and makers, one USD payment, export handled. You buy from [Company] (Pvt) Ltd, the seller and exporter of record; every product page names the seller or maker behind it.</p>
            </div>
            <div>
                <p class="font-semibold text-white">Shop</p>
                <ul class="mt-2 space-y-1 text-brand-200/80">
                    @foreach (array_intersect_key($demo['departments'], array_flip(['handmade', 'mobiles', 'electronics', 'womens-fashion', 'home-living', 'grocery', 'beauty'])) as $dslug => $dep)
                        <li><a href="/shop/category/{{ $dslug }}" class="hover:text-white">{{ $dep['name'] }}</a></li>
                    @endforeach
                    <li><a href="/shop/categories" class="text-saffron-300 hover:text-white">All categories →</a></li>
                </ul>
            </div>
            <div>
                <p class="font-semibold text-white">Customers</p>
                <ul class="mt-2 space-y-1 text-brand-200/80">
                    <li><a href="/account/orders" class="hover:text-white">Track an order</a></li>
                    <li><a href="/wholesale" class="hover:text-white">Wholesale buyers</a></li>
                    <li><a href="/account/refunds" class="hover:text-white">Refunds & disputes</a></li>
                    <li><a href="/how-it-works" class="hover:text-white">Taxes & delivery</a></li>
                </ul>
            </div>
            <div>
                <p class="font-semibold text-white">Partners</p>
                <ul class="mt-2 space-y-1 text-brand-200/80">
                    <li><a href="/sell" class="hover:text-white">Sell with us</a></li>
                    <li><a href="/agent" class="hover:text-white">Shipping agent portal</a></li>
                    <li><a href="/driver" class="hover:text-white">Transport provider app</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-white/10 py-4 text-center text-xs text-brand-300/70">Prototype · working name · prices in USD · UK VAT shown at checkout on orders of £135 or less</div>
    </footer>
</div>
@endsection
