@extends('layouts.shop', ['title' => 'Shop all'])

@php
    $list = collect($demo['products'])->filter(fn ($p) => in_array($p['status'], ['Live', 'Coming soon']));
    $items = $list->map(fn ($p, $slug) => [
        'd' => $p['dept'], 'c' => $p['category'], 'price' => $p['price'], 'soon' => ! empty($p['restrict']), 'ships' => $p['ships'],
        'text' => ' '.preg_replace('/[^\pL\pN]+/u', ' ', mb_strtolower($p['name'].' '.$p['category'].' '.$demo['departments'][$p['dept']]['name'].' '.$demo['makers'][$p['maker']]['name'].' '.implode(' ', $p['materials']))),
        'region' => $demo['makers'][$p['maker']]['district'],
    ])->values();
    $top = (int) ceil($list->max('price') / 10) * 10;
    $regions = $list->map(fn ($p) => $demo['makers'][$p['maker']]['district'])->unique()->sort()->values();
@endphp

@section('content')
<div class="mx-auto max-w-7xl px-4 py-10"
     x-data="{ items: @js($items), q: @js(request('q', '')), dept: @js(request('d')), sub: @js(request('c')), max: {{ $top }}, ships: false, avail: 'all', sort: 'featured', regions: @js($regions), open: @js(request('d')),
        show(p) {
            return (!this.dept || p.d === this.dept) && (!this.sub || p.c === this.sub) && p.price <= this.max
                && this.q.toLowerCase().split(/[^\p{L}\p{N}]+/u).filter(Boolean).every(w => p.text.includes(' ' + w)) && (!this.ships || p.ships[this.dest])
                && (this.avail === 'all' || (this.avail === 'live') === !p.soon) && this.regions.includes(p.region);
        },
        order(p, i) { return this.sort === 'low' ? Math.round(p.price * 100) : this.sort === 'high' ? 100000 - Math.round(p.price * 100) : (p.soon ? 1000 + i : i) },
        count() { return this.items.filter(p => this.show(p)).length },
        pick(d, c = null) { this.dept = d; this.sub = c; this.open = d } }">
    <nav class="text-xs text-stone-500"><a href="/shop" class="hover:underline">Home</a> / <a href="/shop/categories" class="hover:underline">Categories</a> / <span class="text-stone-700">Shop all</span></nav>
    <div class="mt-2 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="font-display text-4xl font-semibold text-brand-950 md:text-5xl">Shop all</h1>
            <p class="text-sm text-stone-600 mt-1">{{ $list->count() }} products in {{ count($demo['departments']) }} departments from {{ count($demo['makers']) }} verified sellers and makers.</p>
        </div>
        <div class="flex items-center gap-3 text-sm">
            <span class="text-stone-500"><span class="font-semibold text-stone-900 tnum" x-text="count()"></span> results</span>
            <select x-model="sort" class="rounded-lg border-0 py-2 pl-3 pr-8 text-sm ring-1 ring-stone-300 focus:ring-2 focus:ring-brand-600">
                <option value="featured">Sort: Featured</option><option value="low">Price: low to high</option><option value="high">Price: high to low</option>
            </select>
        </div>
    </div>

    <div class="mt-6 grid gap-8 lg:grid-cols-[250px_1fr]">
        <aside class="space-y-6 text-sm">
            <label class="relative block"><x-icon name="search" class="absolute left-3 top-2.5 h-4 w-4 text-stone-400"/><input x-model="q" placeholder="Search tea, silver, batik…" class="w-full rounded-lg border-0 py-2 pl-9 ring-1 ring-stone-300 text-sm focus:ring-2 focus:ring-brand-600"></label>

            <div>
                <p class="font-semibold text-stone-900">Department</p>
                <div class="mt-2 space-y-0.5">
                    <button @click="pick(null)" class="flex w-full justify-between rounded px-2 py-1 text-left" :class="!dept ? 'bg-brand-50 text-brand-800 font-medium' : 'hover:bg-stone-100'"><span>All departments</span><span class="text-xs text-stone-400 tnum">{{ $list->count() }}</span></button>
                    @foreach ($demo['departments'] as $dslug => $dep)
                        @php $inDept = $list->where('dept', $dslug); @endphp
                        <div>
                            <button @click="pick(@js($dslug))" class="flex w-full justify-between rounded px-2 py-1 text-left" :class="dept === @js($dslug) && !sub ? 'bg-brand-50 text-brand-800 font-medium' : 'hover:bg-stone-100'">
                                <span>{{ $dep['name'] }}</span><span class="text-xs text-stone-400 tnum">{{ $inDept->count() }}</span>
                            </button>
                            <div x-show="open === @js($dslug)" x-cloak class="ml-3 border-l border-stone-200 pl-2">
                                @foreach (array_keys($dep['subs']) as $sub)
                                    <button @click="pick(@js($dslug), @js($sub))" class="flex w-full justify-between rounded px-2 py-0.5 text-left text-xs" :class="sub === @js($sub) ? 'text-brand-800 font-semibold' : 'text-stone-600 hover:text-stone-900'">
                                        <span>{{ $sub }}</span><span class="text-stone-400 tnum">{{ $inDept->where('category', $sub)->count() }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div>
                <p class="font-semibold text-stone-900">Availability</p>
                <div class="mt-2 grid grid-cols-3 gap-1 rounded-lg bg-stone-100 p-1 text-xs">
                    @foreach (['all' => 'All', 'live' => 'Buy now', 'soon' => 'Coming soon'] as $k => $l)
                        <button @click="avail = '{{ $k }}'" class="rounded-md py-1.5" :class="avail === '{{ $k }}' ? 'bg-white shadow font-semibold' : 'text-stone-600'">{{ $l }}</button>
                    @endforeach
                </div>
            </div>

            <div>
                <p class="font-semibold text-stone-900">Max price: <span class="tnum" x-text="'$' + max"></span></p>
                <input type="range" min="10" max="{{ $top }}" step="5" x-model.number="max" class="mt-2 w-full accent-brand-700">
            </div>

            <div>
                <p class="font-semibold text-stone-900">Seller region</p>
                <div class="mt-1 grid grid-cols-2 gap-x-2">
                    @foreach ($regions as $r)
                        <label class="mt-1.5 flex items-center gap-2 text-stone-600"><input type="checkbox" value="{{ $r }}" x-model="regions" class="rounded text-brand-700 focus:ring-brand-600"> {{ $r }}</label>
                    @endforeach
                </div>
            </div>
            <label class="flex items-center gap-2 rounded-lg bg-brand-50 p-3 text-brand-900"><input type="checkbox" x-model="ships" class="rounded text-brand-700 focus:ring-brand-600"> Only items that ship to me (<span x-text="dest"></span>)</label>
        </aside>

        <div>
            <div class="mb-4 flex flex-wrap gap-2" x-show="dept || sub || q" x-cloak>
                <template x-if="dept"><button @click="pick(null)" class="inline-flex items-center gap-1 rounded-full bg-stone-100 px-3 py-1 text-xs"><span x-text="@js(collect($demo['departments'])->map(fn ($d) => $d['name']))[dept]"></span> <x-icon name="x" class="h-3 w-3"/></button></template>
                <template x-if="sub"><button @click="sub = null" class="inline-flex items-center gap-1 rounded-full bg-stone-100 px-3 py-1 text-xs"><span x-text="sub"></span> <x-icon name="x" class="h-3 w-3"/></button></template>
                <template x-if="q"><button @click="q = ''" class="inline-flex items-center gap-1 rounded-full bg-stone-100 px-3 py-1 text-xs">“<span x-text="q"></span>” <x-icon name="x" class="h-3 w-3"/></button></template>
            </div>
            <div class="grid grid-cols-2 gap-4 md:grid-cols-3 md:gap-5 xl:grid-cols-4 content-start">
                @foreach ($list as $slug => $p)
                    <div x-show="show(items[{{ $loop->index }}])" :style="'order:' + order(items[{{ $loop->index }}], {{ $loop->index }})">
                        @include('partials.product-card')
                    </div>
                @endforeach
            </div>
            <div x-show="count() === 0" x-cloak class="rounded-xl bg-white p-10 text-center ring-1 ring-stone-200">
                <p class="font-semibold">No products match these filters</p>
                <button @click="pick(null); q = ''; max = {{ $top }}; ships = false; avail = 'all'; regions = @js($regions)" class="mt-2 text-sm text-brand-700 underline">Clear all filters</button>
            </div>
        </div>
    </div>
</div>
@endsection
