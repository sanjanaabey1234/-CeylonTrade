@extends('layouts.portal', ['portal' => 'maker', 'title' => 'Add product'])

@php
    $input = 'block w-full rounded-lg border-0 bg-white py-2 px-3 text-sm ring-1 ring-inset ring-stone-300 focus:ring-2 focus:ring-brand-600';
@endphp

@section('content')
<x-page-header title="Add a product" subtitle="Choose a category first. The form then asks only for what that type of product needs."/>

<div class="grid gap-6 lg:grid-cols-[1fr_340px]" x-data="productForm(@js(\App\Support\ProductForm::config($demo['rates'])))">
    <div class="space-y-6 min-w-0">
        <x-card title="Category">
            <div class="grid sm:grid-cols-2 gap-4">
                <x-field label="Main category">
                    <select id="pf-dept" class="{{ $input }}" x-model="deptSlug" @change="pickDept()">
                        <template x-for="d in departments" :key="d.slug"><option :value="d.slug" :selected="d.slug === deptSlug" x-text="d.name"></option></template>
                    </select>
                </x-field>
                <x-field label="Product type">
                    <select id="pf-sub" class="{{ $input }}" x-model="subName" @change="refresh()">
                        <template x-for="s in dept.subs" :key="dept.slug + s.name"><option :value="s.name" :selected="s.name === subName" x-text="s.name + (s.restriction ? ' (not open yet)' : '')"></option></template>
                    </select>
                </x-field>
            </div>
            <div x-show="sub.restriction" x-cloak class="mt-4 rounded-lg bg-rose-50 p-3 text-sm text-rose-800 ring-1 ring-rose-200"><strong>Can’t be sold yet:</strong> <span x-text="sub.restriction"></span></div>
        </x-card>

        <x-card title="Details">
            <div class="grid sm:grid-cols-2 gap-4">
                @foreach ([
                    ['name', 'Name', 'text', null, true], ['price', 'Price (USD)', 'number', 'You receive this less 18% commission and local transport.', false],
                    ['stock', 'Stock', 'number', null, false], ['weight', 'Packed weight (g)', 'number', 'Include the packaging.', false], ['size', 'Packed size (cm)', 'text', null, false],
                ] as [$key, $label, $type, $hint, $wide])
                    <div class="{{ $wide ? 'sm:col-span-2' : '' }}">
                        <x-field :label="$label.' *'" :hint="$hint">
                            <input id="pf-{{ $key }}" type="{{ $type }}" @if ($type === 'number') min="0" step="{{ $key === 'price' ? '0.01' : '1' }}" @endif class="{{ $input }}" :class="errors.{{ $key }} && '!ring-rose-400'" x-model="base.{{ $key }}" :placeholder="hintFor('{{ $key }}')">
                        </x-field>
                        <p x-show="errors.{{ $key }}" x-cloak x-text="errors.{{ $key }}" class="mt-1 text-xs text-rose-700"></p>
                    </div>
                @endforeach
                <div class="sm:col-span-2">
                    <x-field label="Description *"><textarea id="pf-description" rows="3" class="{{ $input }}" :class="errors.description && '!ring-rose-400'" x-model="base.description" :placeholder="dept.example.description"></textarea></x-field>
                    <p x-show="errors.description" x-cloak x-text="errors.description" class="mt-1 text-xs text-rose-700"></p>
                </div>
            </div>
        </x-card>

        <x-card title="How do you want to sell it?" subtitle="One product can be sold both ways. Wholesale opens after retail; you can set it up now.">
            <div id="pf-sell" tabindex="-1" class="flex flex-wrap gap-6 text-sm">
                <label class="flex items-center gap-2"><input type="checkbox" x-model="sell.retail" class="rounded text-brand-700"> Retail: single items</label>
                <label class="flex items-center gap-2"><input type="checkbox" x-model="sell.wholesale" class="rounded text-brand-700"> Wholesale: bulk orders</label>
            </div>
            <div x-show="sell.wholesale" x-cloak class="mt-4 grid gap-4 sm:grid-cols-4">
                <label class="block text-sm font-medium text-stone-700">Minimum quantity<input type="number" min="2" step="1" x-model.number="sell.moq" class="mt-1 {{ $input }}"></label>
                @foreach ([1, 3, 6] as $i => $times)
                    <label class="block text-sm font-medium text-stone-700"><span x-text="'Each, from ' + (sell.moq > 1 ? sell.moq * {{ $times }} : '…')"></span><input type="number" min="0.01" step="0.01" x-model.number="sell.tiers[{{ $i }}]" class="mt-1 {{ $input }}"></label>
                @endforeach
                <p class="text-xs text-stone-500 sm:col-span-4">Prices in USD. Commission on wholesale is planned at 6–10%, depending on order value.</p>
            </div>
            <p x-show="errors.sell" x-cloak x-text="errors.sell" class="mt-2 text-xs text-rose-700"></p>
        </x-card>

        <section class="rounded-xl bg-white ring-1 ring-stone-200 shadow-sm">
            <header class="border-b border-stone-100 px-5 py-3.5">
                <h3 class="font-semibold text-stone-900"><span x-text="sub.name"></span> details</h3>
                <p class="text-xs text-stone-500 mt-0.5">Buyers see these on the product page. Fields marked * are required.</p>
            </header>
            <div class="grid gap-4 p-5 sm:grid-cols-2">
                <template x-for="f in fields" :key="dept.slug + sub.name + f.key">
                    <div :class="f.type === 'chips' && 'sm:col-span-2'" role="group" :aria-labelledby="'pf-l-' + f.key">
                        <label :id="'pf-l-' + f.key" :for="f.type === 'chips' ? null : 'pf-' + f.key" class="block text-sm font-medium text-stone-700" x-text="f.label + (f.required ? ' *' : '')"></label>
                        <template x-if="f.type === 'select'">
                            <select :id="'pf-' + f.key" class="mt-1 {{ $input }}" :class="errors[f.key] && '!ring-rose-400'" x-model="extra[f.key]">
                                <option value="">Choose…</option>
                                <template x-for="o in f.options" :key="o"><option :value="o" :selected="extra[f.key] === o" x-text="o"></option></template>
                            </select>
                        </template>
                        <template x-if="f.type === 'chips'">
                            <div class="mt-1.5 flex flex-wrap gap-2">
                                <template x-for="o in f.options" :key="o">
                                    <label class="inline-flex cursor-pointer items-center rounded-full px-3 py-1.5 text-sm ring-1 focus-within:ring-2 focus-within:ring-brand-600" :class="(extra[f.key] ?? []).includes(o) ? 'bg-brand-50 ring-brand-300 text-brand-800' : 'ring-stone-300'"><input type="checkbox" class="sr-only" :value="o" x-model="extra[f.key]"><span x-text="o"></span></label>
                                </template>
                            </div>
                        </template>
                        <template x-if="!['select', 'chips'].includes(f.type)">
                            <input :id="'pf-' + f.key" :type="f.type" :min="f.type === 'number' ? 0 : null" :step="f.type === 'number' ? 'any' : null" class="mt-1 {{ $input }}" :class="errors[f.key] && '!ring-rose-400'" x-model="extra[f.key]" :placeholder="f.placeholder">
                        </template>
                        <p x-show="f.hint" x-text="f.hint" class="mt-1 text-xs text-stone-500"></p>
                        <p x-show="errors[f.key]" x-text="errors[f.key]" class="mt-1 text-xs text-rose-700"></p>
                    </div>
                </template>
            </div>
        </section>

        <section id="pf-materials" tabindex="-1" class="rounded-xl bg-white ring-1 ring-stone-200 shadow-sm">
            <header class="border-b border-stone-100 px-5 py-3.5">
                <h3 class="font-semibold text-stone-900" x-text="dept.materialsTitle + ' *'"></h3>
                <p class="text-xs text-stone-500 mt-0.5">Tick everything the product contains (D6 restricted-materials list).</p>
            </header>
            <div class="p-5">
                <div class="flex flex-wrap gap-2">
                    <template x-for="m in dept.materials" :key="dept.slug + m"><label class="inline-flex cursor-pointer items-center rounded-full px-3 py-1.5 text-sm ring-1 focus-within:ring-2 focus-within:ring-brand-600" :class="mats.includes(m) ? (blocked[m] ? 'bg-rose-50 ring-rose-300 text-rose-800' : 'bg-brand-50 ring-brand-300 text-brand-800') : 'ring-stone-300'"><input type="checkbox" :value="m" x-model="mats" class="sr-only"><span x-text="m"></span></label></template>
                </div>
                <p x-show="errors.materials" x-cloak x-text="errors.materials" class="mt-2 text-xs text-rose-700"></p>
                <div x-show="badMats.length" x-cloak class="mt-4 space-y-1 rounded-lg bg-rose-50 p-3 text-sm text-rose-800 ring-1 ring-rose-200">
                    <p class="font-semibold">Can’t be listed at launch</p>
                    <template x-for="m in badMats" :key="m"><p><strong x-text="m + ':'"></strong> <span x-text="blocked[m]"></span></p></template>
                </div>
            </div>
        </section>

        <x-card title="Photos" subtitle="The shots buyers expect for this type of product.">
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-5">
                <template x-for="p in dept.photos" :key="dept.slug + p">
                    <div class="aspect-[4/3] rounded-lg bg-gradient-to-br from-stone-200 to-stone-300 relative overflow-hidden flex items-center justify-center text-stone-500">
                        <x-icon name="camera" class="h-7 w-7 opacity-60"/>
                        <span class="absolute bottom-1 left-1 right-1 rounded bg-black/55 px-1.5 py-0.5 text-[10px] text-white truncate" x-text="p"></span>
                    </div>
                </template>
                <div class="aspect-[4/3] rounded-lg border-2 border-dashed border-stone-300 grid place-items-center text-stone-500"><x-icon name="upload" class="h-5 w-5"/></div>
            </div>
        </x-card>
    </div>

    <aside class="space-y-4">
        <x-card title="Eligibility check">
            <ul class="space-y-2 text-sm">
                @foreach (['GB' => 'United Kingdom', 'AU' => 'Australia'] as $code => $country)
                    <li>
                        <div class="flex justify-between">{{ $country }} <span x-text="isBlocked ? 'Blocked' : 'Eligible'" :class="isBlocked ? 'text-rose-700' : 'text-emerald-700'" class="font-medium"></span></div>
                        <p class="text-xs text-stone-500" x-show="!isBlocked">Shipping: <span x-text="shipping('{{ $code }}')"></span></p>
                    </li>
                @endforeach
            </ul>
            <p class="mt-3 text-xs text-stone-500">Prices come from the rate card and use the packed weight.</p>
        </x-card>
        <x-btn class="w-full" size="lg" x-bind:disabled="isBlocked" @click="submit()">Submit for approval</x-btn>
        <p x-show="Object.keys(errors).length" x-cloak role="alert" class="text-sm text-rose-700"><span x-text="Object.keys(errors).length"></span> to fix before you can submit.</p>
    </aside>
</div>

<script>
function productForm(config) {
    const first = config.departments[0];
    const sample = { name: first.example.name, price: '16.00', stock: '6', weight: String(first.example.weight), size: first.example.size, description: first.example.description };
    return {
        ...config,
        deptSlug: first.slug, subName: first.subs[0].name,
        base: { ...sample }, extra: {}, mats: ['Cotton'], errors: {},
        sell: { retail: true, wholesale: false, moq: 50, tiers: ['', '', ''] },
        sellError() {
            const { retail, wholesale, moq, tiers: [a, b, c] } = this.sell;
            if (!retail && !wholesale) return 'Choose retail, wholesale or both.';
            if (!wholesale) return '';
            if (!Number.isInteger(moq) || moq < 2) return 'Enter a minimum quantity of 2 or more.';
            if (![a, b, c].every(v => v > 0)) return 'Fill in all three bulk prices.';
            if (Number(this.base.price) > 0 && a >= Number(this.base.price)) return 'Bulk prices must be below the retail price.';
            return b > a || c > b ? 'The price should fall as the quantity rises.' : '';
        },
        init() { this.refresh(true) },
        get dept() { return this.departments.find(d => d.slug === this.deptSlug) },
        get sub() { return this.dept.subs.find(s => s.name === this.subName) ?? this.dept.subs[0] },
        get asked() { return this.sub.fields.map(f => ({ ...this.fieldDefs[f.key], ...f })) },
        fieldDefs: config.fields,
        fields: [],
        get badMats() { return this.mats.filter(m => this.blocked[m]) },
        get isBlocked() { return this.badMats.length > 0 || !!this.sub.restriction },
        pickDept() {
            this.subName = this.dept.subs[0].name;
            this.refresh();
        },
        // Keeps answers the new product type also asks for, and drops the rest.
        refresh(initial = false) {
            const kept = {};
            for (const f of this.asked) kept[f.key] = this.extra[f.key] ?? (f.type === 'chips' ? [] : '');
            this.extra = kept;
            this.fields = this.asked;
            this.mats = this.mats.filter(m => this.dept.materials.includes(m));
            this.errors = {};
            // The sample product only makes sense for the category it opened with.
            if (!initial) for (const k in sample) if (this.base[k] === sample[k]) this.base[k] = '';
        },
        hintFor(key) { return { price: 'e.g. 16.00', stock: 'e.g. 6' }[key] ?? 'e.g. ' + this.dept.example[key] },
        shipping(country) {
            const g = Math.ceil(Number(this.base.weight));
            if (!(g > 0)) return 'enter the packed weight';
            const step = this.rates[country].find(([min, max]) => g >= min && g <= max);
            return step ? '$' + step[2].toFixed(2) : 'needs a quotation at this weight';
        },
        submit() {
            const e = {};
            for (const k of ['name', 'price', 'stock', 'weight', 'size', 'description']) if (!String(this.base[k] ?? '').trim()) e[k] = 'Fill this in.';
            for (const k of ['price', 'weight']) if (!e[k] && !(Number(this.base[k]) > 0)) e[k] = 'Enter a number above 0.';
            if (!e.stock && !(Number(this.base.stock) >= 0)) e.stock = 'Enter 0 or more.';
            for (const f of this.fields) {
                const v = this.extra[f.key];
                if (f.required && !(Array.isArray(v) ? v.length : String(v ?? '').trim())) e[f.key] = f.type === 'chips' ? 'Choose at least one.' : f.type === 'select' ? 'Choose an option.' : 'Fill this in.';
                else if (f.type === 'number' && v !== '' && !(Number(v) > 0)) e[f.key] = 'Enter a number above 0.';
            }
            if (this.sellError()) e.sell = this.sellError();
            if (!this.mats.length) e.materials = 'Tick at least one.';
            this.errors = e;
            const bad = Object.keys(e)[0];
            if (!bad) return this.$dispatch('toast', 'Sent to Compliance for approval');
            const el = document.getElementById('pf-' + bad) ?? document.getElementById('pf-l-' + bad);
            el?.scrollIntoView({ block: 'center' });
            el?.focus?.({ preventScroll: true });
        },
    };
}
</script>
@endsection
