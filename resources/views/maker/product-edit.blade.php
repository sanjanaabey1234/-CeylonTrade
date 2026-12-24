@extends('layouts.portal', ['portal' => 'maker', 'title' => 'Add product'])

@section('content')
<x-page-header title="Add a product" subtitle="Accurate weight and size give the customer the right shipping price. Materials decide where it can ship."/>
<div class="grid gap-6 lg:grid-cols-[1fr_340px]" x-data="{ mats: ['Cotton'], all: ['Cotton', 'Silk', 'Wax-resist dyes', 'Wood', 'Ebony', 'Shell or coral', 'Leather', 'Brass', 'Clay'], bad: ['Wood', 'Ebony', 'Shell or coral', 'Leather'],
        blocked() { return this.mats.filter(m => this.bad.includes(m)) } }">
    <div class="space-y-6">
        <x-card title="Details">
            <div class="grid sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2"><x-field label="Name" value="Batik cushion cover"/></div>
                <x-field label="Category" hint="Categories marked (permit) can’t be sold yet. Handmade products go under Handmade & crafts."><select class="block w-full rounded-lg border-0 py-2 ring-1 ring-stone-300 text-sm">@foreach ($demo['departments'] as $dslug => $dep)<optgroup label="{{ $dep['name'] }}">@foreach (array_keys($dep['subs']) as $sub)<option @selected($sub === 'Batik & handloom')>{{ $sub }}{{ \App\Support\Catalog::restriction($dslug, $sub) ? ' (permit)' : '' }}</option>@endforeach</optgroup>@endforeach</select></x-field>
                <x-field label="Price (USD)" value="16.00" hint="You receive this less 18% commission and local transport."/>
                <x-field label="Packed weight (g)" value="150"/><x-field label="Size (cm)" value="45 × 45"/>
                <x-field label="Stock" value="6"/><x-field label="Making time" value="Ready to ship"/>
                <div class="sm:col-span-2"><x-field label="Description"><textarea rows="3" class="block w-full rounded-lg border-0 ring-1 ring-stone-300 text-sm">Hand-waxed batik cushion cover in indigo and saffron. Cover only, zip closure.</textarea></x-field></div>
            </div>
        </x-card>
        <x-card title="Materials" subtitle="Tick everything the product contains (D6 restricted-materials list).">
            <div class="flex flex-wrap gap-2">
                <template x-for="m in all"><label class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-sm ring-1 cursor-pointer" :class="mats.includes(m) ? (bad.includes(m) ? 'bg-rose-50 ring-rose-300 text-rose-800' : 'bg-brand-50 ring-brand-300 text-brand-800') : 'ring-stone-300'"><input type="checkbox" :value="m" x-model="mats" class="sr-only"><span x-text="m"></span></label></template>
            </div>
            <div x-show="blocked().length" x-cloak class="mt-4 rounded-lg bg-rose-50 p-3 text-sm text-rose-800 ring-1 ring-rose-200"><strong>Can’t be listed at launch:</strong> <span x-text="blocked().join(', ')"></span> needs an export permit (Forest Department / wildlife rules) or is prohibited. Remove it or contact Compliance.</div>
        </x-card>
        <x-card title="Photos"><div class="grid grid-cols-4 gap-3"><x-photo label="Front"/><x-photo label="Detail"/><x-photo label="Scale"/><div class="aspect-[4/3] rounded-lg border-2 border-dashed border-stone-300 grid place-items-center text-xs text-stone-500"><x-icon name="upload" class="h-5 w-5"/></div></div></x-card>
    </div>
    <aside class="space-y-4">
        <x-card title="Eligibility check">
            <ul class="space-y-2 text-sm">
                <li class="flex justify-between">United Kingdom <span x-text="blocked().length ? 'Blocked' : 'Eligible'" :class="blocked().length ? 'text-rose-700' : 'text-emerald-700'" class="font-medium"></span></li>
                <li class="flex justify-between">Australia <span x-text="blocked().length ? 'Blocked' : 'Eligible'" :class="blocked().length ? 'text-rose-700' : 'text-emerald-700'" class="font-medium"></span></li>
            </ul>
            <p class="mt-3 text-xs text-stone-500">Shipping price at 150 g: UK $25.50 · AU $20.00 (rate card)</p>
        </x-card>
        <x-btn class="w-full" size="lg" x-bind:disabled="blocked().length > 0" @click="$dispatch('toast', 'Sent to Compliance for approval')">Submit for approval</x-btn>
    </aside>
</div>
@endsection
